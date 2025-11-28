<?php
// mark_delivered.php (replace existing file)
session_start();
include "db.php"; // must provide $conn (mysqli)

// Basic checks
if (!isset($_SESSION['rider_id'])) {
    header("Location: login.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['order_id'])) {
    header("Location: rider_dashboard.php");
    exit;
}

$order_id = intval($_POST['order_id']);
$rider_id = intval($_SESSION['rider_id']);

// 1) Fetch order and ensure it exists and is assigned to this rider (or allow unassigned if you want)
$fetch = $conn->prepare("SELECT id, rider_id, customer_name, product_name, quantity, phone, location 
                         FROM orders WHERE id = ? LIMIT 1");
$fetch->bind_param("i", $order_id);
$fetch->execute();
$res = $fetch->get_result();

if (!$res || $res->num_rows === 0) {
    $_SESSION['error'] = "Order not found.";
    header("Location: rider_dashboard.php");
    exit;
}

$order = $res->fetch_assoc();
$fetch->close();

// if you require assignment check uncomment below:
// if (!is_null($order['rider_id']) && intval($order['rider_id']) !== $rider_id) {
//     $_SESSION['error'] = "This order is not assigned to you.";
//     header("Location: rider_dashboard.php");
//     exit;
// }

// 2) Update order to Delivered
$upd = $conn->prepare("UPDATE orders SET status = 'Delivered', delivery_date = NOW() WHERE id = ?");
$upd->bind_param("i", $order_id);
$ok = $upd->execute();
$upd->close();

if (! $ok) {
    $_SESSION['error'] = "Failed to update order: " . $conn->error;
    header("Location: dashboard.php");
    exit;
}

// 3) Build WhatsApp message from available fields
$rider_name = $_SESSION['rider_name'] ?? "Rider#{$rider_id}";

$parts = [];
$parts[] = "✅ Order #{$order_id} delivered by {$rider_name}.";

if (!empty($order['customer_name']))  $parts[] = "Customer: " . $order['customer_name'];
if (!empty($order['product_name']))   $parts[] = "Product: " . $order['product_name'];
if (!empty($order['quantity']))       $parts[] = "Quantity: " . $order['quantity'];
// phone column might be named 'phone' or 'customer_phone' in your DB; we used 'phone' above
if (!empty($order['phone']))          $parts[] = "Customer phone: " . $order['phone'];
if (!empty($order['location']))       $parts[] = "Location: " . $order['location'];

if (count($parts) === 1) { // nothing useful
    $parts[] = "No customer/product details found in DB for this order.";
}

$message = implode("\n", $parts);

// 4) Admin WhatsApp number — MUST be in international format WITHOUT + or leading zeros
// e.g. for Kenya 07xxxxxxxx -> 2547xxxxxxxx
$adminNumber = "254706389206"; // <--- make sure this number is correct and has WhatsApp

// Basic validation of phone string (only digits)
$adminNumberDigits = preg_replace('/\D+/', '', $adminNumber);
if (strlen($adminNumberDigits) < 8) {
    // invalid admin number format
    $_SESSION['message'] = "Order marked delivered, but admin WhatsApp number seems invalid.";
    header("Location: rider_dashboard.php");
    exit;
}

// 5) Build the WhatsApp web URL (api.whatsapp.com is recommended)
$waUrl = "https://api.whatsapp.com/send?phone={$adminNumberDigits}&text=" . urlencode($message);

// Save success message (dashboard fallback)
$_SESSION['message'] = "Order #{$order_id} marked as Delivered. Opening WhatsApp...";

// 6) Output a tiny HTML page that tries to open WhatsApp in a new tab, falls back, and returns to dashboard
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Opening WhatsApp…</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body { font-family: Arial, sans-serif; padding: 30px; text-align:center; }
    .btn { display:inline-block; padding:10px 16px; background:#25D366; color:#fff; border-radius:6px; text-decoration:none; margin:8px 0; }
  </style>
</head>
<body>
  <h2>Notifying admin via WhatsApp…</h2>
  <p>If WhatsApp did not open automatically, click the button below.</p>
  <p><a id="waLink" class="btn" href="<?= htmlspecialchars($waUrl) ?>" target="_blank">Open WhatsApp</a></p>

  <script>
    (function(){
      var wa = <?= json_encode($waUrl) ?>;
      // Try open in new tab (user-click initiated or not — browser may block)
      var opened = window.open(wa, '_blank');

      // If blocked or window didn't open, navigate current tab (fallback)
      if (!opened) {
          window.location.href = wa;
      }

      // After a short delay return to dashboard (rider_dashboard.php)
      setTimeout(function(){
          window.location.href = "dashboard.php";
      }, 2500);
    })();
  </script>
</body>
</html>