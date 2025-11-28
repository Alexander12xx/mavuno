<?php
session_start();
include "db.php";

// Block access if not logged in
if (!isset($_SESSION['rider_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch rider deliveries
$stmt = $conn->prepare("SELECT id, customer_name, product_name, status FROM orders WHERE rider_id = ?");
$stmt->bind_param("i", $_SESSION['rider_id']);
$stmt->execute();
$result = $stmt->get_result();
$orders = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Rider Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['rider_name']); ?>!</h2>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
  </div>

  <h4>Your Deliveries</h4>
  <?php if (count($orders) > 0): ?>
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Product</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $order): ?>
            <tr>
              <td><?= $order['id']; ?></td>
              <td><?= htmlspecialchars($order['customer_name']); ?></td>
              <td><?= htmlspecialchars($order['product_name']); ?></td>
              <td>
                <span class="badge bg-<?= $order['status'] === "Delivered" ? "success" : "warning"; ?>">
                  <?= htmlspecialchars($order['status']); ?>
                </span>
              </td>
              <td>
                <?php if ($order['status'] === "On Delivery"): ?>
                  <form method="POST" action="mark_delivered.php" class="d-inline">
                    <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                    <button class="btn btn-sm btn-success">Mark Delivered</button>
                  </form>
                <?php else: ?>
                  <span class="text-muted">Completed</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="alert alert-info">You have no deliveries assigned yet.</div>
  <?php endif; ?>
</div>
</body>
</html>