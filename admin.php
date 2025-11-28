<?php

session_start();

include 'db.php'; // Must provide $conn (MySQLi)

// Session timeout

$timeout_duration = 900;

if (!isset($_SESSION['admin_logged_in'])) {

    header("Location: admin_login.php");

    exit();

}

if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {

    session_unset();

    session_destroy();

    header("Location: admin_login.php?timeout=1");

    exit();

}

$_SESSION['LAST_ACTIVITY'] = time();

// Fetch orders including status + delivery_date + assigned rider + tracking code + user info

$result = $conn->query("

    SELECT o.id, o.customer_name, o.product_name, o.quantity, o.order_date,

           o.phone, o.location, o.status, o.delivery_date, o.rider_id, 

           o.price, o.total_amount, o.tracking_code, o.user_id,

           u.fullname as user_fullname, u.email as user_email,

           p.name as product_name_actual, p.price as product_price

    FROM orders o

    LEFT JOIN users u ON o.user_id = u.id

    LEFT JOIN products p ON o.product_name = p.name

    ORDER BY o.order_date DESC

");

$orders = $result->fetch_all(MYSQLI_ASSOC);

// Fetch products

$products = $conn->query("SELECT * FROM products");

// Fetch riders

$riders_res = $conn->query("SELECT id, name FROM riders");

$riders = $riders_res->fetch_all(MYSQLI_ASSOC);

// Fetch users

$users_res = $conn->query("SELECT id, fullname, email, phone FROM users ORDER BY created_at DESC");

$users = $users_res->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>

<html>

<head>

    <title>Admin Dashboard</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>

        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 20px; }

        h1 { color: #2c3e50; margin-bottom: 10px; }

        h2 { margin-top: 30px; color: #333; }

        a { text-decoration: none; }

        .logout { float: right; color: #e74c3c; font-weight: bold; }

        table { border-collapse: collapse; width: 100%; margin-top: 15px; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }

        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; font-size: 14px; }

        th { background: #2c3e50; color: #fff; }

        tr:nth-child(even) { background: #f9f9f9; }

        .form-box { margin: 20px 0; padding: 15px; background: #fff; border: 1px solid #ddd; border-radius: 8px; }

        input, button, select { padding: 8px; margin: 5px; }

        button { background: #27ae60; color: white; border: none; border-radius: 4px; cursor: pointer; }

        button:hover { background: #1e8449; }

        .remove-btn { background: #e74c3c; }

        .edit-btn { background: #f39c12; }

        .msg { color: green; font-weight: bold; }

        .nav-tabs .nav-link.active { background: #2c3e50; color: white; }

        .tab-content { background: white; padding: 20px; border-radius: 0 0 8px 8px; }

        .tracking-code { font-family: monospace; background: #f8f9fa; padding: 2px 6px; border-radius: 4px; }

        .user-badge { background: #e3f2fd; color: #1976d2; padding: 2px 8px; border-radius: 12px; font-size: 12px; }

    </style>

</head>

<body>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>Admin Dashboard</h1>

        <a href="logout.php" class="btn btn-danger logout">Logout</a>

    </div>

    <?php if (isset($_GET['msg'])): ?>

        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']); ?></div>

    <?php endif; ?>

    

    <?php if (isset($_GET['wa'])): ?>

        <div class="alert alert-info">

            <a href="<?= urldecode($_GET['wa']); ?>" target="_blank" class="btn btn-success">

                <i class="fab fa-whatsapp"></i> Notify Rider via WhatsApp

            </a>

        </div>

    <?php endif; ?>

    <!-- Navigation Tabs -->

    <ul class="nav nav-tabs" id="adminTabs" role="tablist">

        <li class="nav-item" role="presentation">

            <button class="nav-link active" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab">

                <i class="fas fa-shopping-cart"></i> Orders

            </button>

        </li>

        <li class="nav-item" role="presentation">

            <button class="nav-link" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab">

                <i class="fas fa-apple-alt"></i> Products

            </button>

        </li>

        <li class="nav-item" role="presentation">

            <button class="nav-link" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button" role="tab">

                <i class="fas fa-users"></i> Users

            </button>

        </li>

        <li class="nav-item" role="presentation">

            <button class="nav-link" id="feedback-tab" data-bs-toggle="tab" data-bs-target="#feedback" type="button" role="tab">

                <i class="fas fa-comments"></i> Feedback

            </button>

        </li>

    </ul>

    <!-- Tab Content -->

    <div class="tab-content" id="adminTabsContent">

        

        <!-- Orders Tab -->

        <div class="tab-pane fade show active" id="orders" role="tabpanel">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h2>Orders Management</h2>

                <span class="badge bg-primary"><?= count($orders); ?> orders</span>

            </div>

            

            <div class="table-responsive">

                <table class="table table-striped table-bordered">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>

                            <th>Tracking Code</th>

                            <th>Customer</th>

                            <th>User Account</th>

                            <th>Product</th>

                            <th>Price (KSh)</th>

                            <th>Quantity</th>

                            <th>Total (KSh)</th>

                            <th>Phone</th>

                            <th>Location</th>

                            <th>Date</th>

                            <th>Rider</th>

                            <th>Status</th>

                            <th>Delivery Date</th>

                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($orders as $row): ?>

                        <?php 

                        $total = $row['total_amount'] ?: ($row['price'] * $row['quantity']); 

                        

                        // Convert UTC → Nairobi

                        $order_time = new DateTime($row['order_date'], new DateTimeZone('UTC'));

                        $order_time->setTimezone(new DateTimeZone('Africa/Nairobi'));

                        $formatted_date = $order_time->format('Y-m-d H:i:s');

                        ?>

                        <tr>

                            <td><?= $row['id']; ?></td>

                            <td>

                                <code class="tracking-code"><?= $row['tracking_code']; ?></code>

                            </td>

                            <td><?= htmlspecialchars($row['customer_name']); ?></td>

                            <td>

                                <?php if ($row['user_id']): ?>

                                    <span class="user-badge">

                                        <i class="fas fa-user"></i> 

                                        <?= htmlspecialchars($row['user_fullname'] ?: 'User #'.$row['user_id']); ?>

                                    </span>

                                <?php else: ?>

                                    <span class="text-muted">Guest</span>

                                <?php endif; ?>

                            </td>

                            <td><?= htmlspecialchars($row['product_name']); ?></td>

                            <td><?= number_format($row['price'], 2); ?></td>

                            <td><?= $row['quantity']; ?></td>

                            <td><strong><?= number_format($total, 2); ?></strong></td>

                            <td><?= htmlspecialchars($row['phone']); ?></td>

                            <td><?= htmlspecialchars($row['location']); ?></td>

                            <td><?= $formatted_date; ?></td>

                            <td>

                                <div style="display:flex; flex-direction:column; gap:6px; align-items:flex-start;">

                                    <!-- Assign Rider -->

                                    <form method="POST" action="assign_rider.php" style="display:flex; gap:5px; align-items:center;">

                                        <input type="hidden" name="order_id" value="<?= $row['id']; ?>">

                                        <select name="rider_id" class="form-select form-select-sm" required>

                                            <option value="">-- Assign Rider --</option>

                                            <?php foreach ($riders as $rider): ?>

                                                <option value="<?= $rider['id']; ?>" 

                                                    <?= ($row['rider_id'] == $rider['id']) ? 'selected' : ''; ?>>

                                                    <?= htmlspecialchars($rider['name']); ?>

                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                        <button type="submit" class="btn btn-sm btn-primary">Assign</button>

                                    </form>

                                    <!-- Alert Rider (only show if assigned) -->

                                    <?php if ($row['rider_id']): ?>

                                        <?php

                                        // Get rider details

                                        $riderQuery = $conn->prepare("SELECT name, phone FROM riders WHERE id = ?");

                                        $riderQuery->bind_param("i", $row['rider_id']);

                                        $riderQuery->execute();

                                        $riderData = $riderQuery->get_result()->fetch_assoc();

                                        // WhatsApp message

                                        $msg = urlencode("Hello " . $riderData['name'] . ", you have a new delivery:\n" .

                                                         "📦 Order #" . $row['id'] . " (Track: " . $row['tracking_code'] . ")\n" .

                                                         "👤 Customer: " . $row['customer_name'] . "\n" .

                                                         "📍 Location: " . $row['location'] . "\n" .

                                                         "📞 Phone: " . $row['phone']);

                                        $waLink = "https://wa.me/" . $riderData['phone'] . "?text=" . $msg;

                                        ?>

                                        <a href="<?= $waLink; ?>" target="_blank" 

                                           class="btn btn-sm btn-success">

                                            <i class="fab fa-whatsapp"></i> Alert Rider

                                        </a>

                                    <?php endif; ?>

                                </div>

                            </td>

                            <td>

                                <?php if ($row['status'] == 'Pending'): ?>

                                    <span class="badge bg-warning">Pending</span>

                                <?php elseif ($row['status'] == 'On Delivery'): ?>

                                    <span class="badge bg-primary">On Delivery</span>

                                <?php elseif ($row['status'] == 'Delivered'): ?>

                                    <span class="badge bg-success">Delivered</span>

                                <?php else: ?>

                                    <span class="badge bg-secondary"><?= htmlspecialchars($row['status']); ?></span>

                                <?php endif; ?>

                            </td>

                            <td><?= $row['delivery_date'] ? date('M j, Y', strtotime($row['delivery_date'])) : 'Not set'; ?></td>

                            <td>

                                <div class="d-flex flex-column gap-1">

                                    <form method="POST" action="update_order.php" class="d-flex gap-1">

                                        <input type="hidden" name="id" value="<?= $row['id']; ?>">

                                        <select name="status" class="form-select form-select-sm">

                                            <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>

                                            <option value="On Delivery" <?= $row['status'] == 'On Delivery' ? 'selected' : ''; ?>>On Delivery</option>

                                            <option value="Delivered" <?= $row['status'] == 'Delivered' ? 'selected' : ''; ?>>Delivered</option>

                                        </select>

                                        <input type="date" name="delivery_date" value="<?= $row['delivery_date']; ?>" class="form-control form-control-sm">

                                        <button type="submit" class="btn btn-sm btn-primary">Update</button>

                                    </form>

                                    <a href="invoice.php?order_id=<?= $row['id']; ?>" class="btn btn-sm btn-info" target="_blank">

                                        <i class="fas fa-file-invoice"></i> Invoice

                                    </a>

                                </div>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- Products Tab -->

        <div class="tab-pane fade" id="products" role="tabpanel">

            <h2>Add New Product</h2>

            <form method="POST" action="add_product.php" enctype="multipart/form-data" class="form-box">

                <div class="row g-3">

                    <div class="col-md-3">

                        <input type="text" name="name" placeholder="Product Name" class="form-control" required>

                    </div>

                    <div class="col-md-2">

                        <input type="number" step="0.01" name="price" placeholder="Price" class="form-control" required>

                    </div>

                    <div class="col-md-2">

                        <input type="text" name="unit" placeholder="Unit (kg, litre, each)" class="form-control" required>

                    </div>

                    <div class="col-md-3">

                        <input type="url" name="image_url" placeholder="Paste image link (http://...)" class="form-control">

                    </div>

                    <div class="col-md-2">

                        <input type="file" name="image_file" accept="image/*" class="form-control">

                    </div>

                    <div class="col-12">

                        <button type="submit" class="btn btn-success">Add Product</button>

                    </div>

                </div>

            </form>

            <h2 class="mt-4">Products List</h2>

            <div class="table-responsive">

                <table class="table table-striped table-bordered">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>

                            <th>Name</th>

                            <th>Price</th>

                            <th>Unit</th>

                            <th>Image</th>

                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        $products->data_seek(0);

                        while ($row = $products->fetch_assoc()):

                        ?>

                        <tr>

                            <td><?= $row['id']; ?></td>

                            <td><?= $row['name']; ?></td>

                            <td>KSh <?= number_format($row['price'], 2); ?></td>

                            <td><?= $row['unit']; ?></td>

                            <td><img src="<?= $row['image_url']; ?>" width="50" height="50" style="object-fit: cover;"></td>

                            <td>

                                <div class="d-flex gap-1">

                                    <form method="POST" action="delete_product.php" onsubmit="return confirm('Remove this product?');">

                                        <input type="hidden" name="product_name" value="<?= urlencode($row['name']); ?>">

                                        <button class="btn btn-sm btn-danger" type="submit">

                                            <i class="fas fa-trash"></i> Remove

                                        </button>

                                    </form>

                                    <form method="GET" action="edit_product.php">

                                        <input type="hidden" name="product_name" value="<?= urlencode($row['name']); ?>">

                                        <button class="btn btn-sm btn-warning" type="submit">

                                            <i class="fas fa-edit"></i> Edit

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- Users Tab -->

        <div class="tab-pane fade" id="users" role="tabpanel">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h2>Registered Users</h2>

                <span class="badge bg-primary"><?= count($users); ?> users</span>

            </div>

            

            <div class="table-responsive">

                <table class="table table-striped table-bordered">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>

                            <th>Full Name</th>

                            <th>Email</th>

                            <th>Phone</th>

                            <th>Orders Count</th>

                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($users as $user): ?>

                        <?php

                        // Count user's orders

                        $orderCountQuery = $conn->prepare("SELECT COUNT(*) as order_count FROM orders WHERE user_id = ?");

                        $orderCountQuery->bind_param("i", $user['id']);

                        $orderCountQuery->execute();

                        $orderCount = $orderCountQuery->get_result()->fetch_assoc()['order_count'];

                        ?>

                        <tr>

                            <td><?= $user['id']; ?></td>

                            <td><?= htmlspecialchars($user['fullname']); ?></td>

                            <td><?= htmlspecialchars($user['email']); ?></td>

                            <td><?= htmlspecialchars($user['phone']); ?></td>

                            <td>

                                <span class="badge bg-info"><?= $orderCount; ?> orders</span>

                            </td>

                            <td>

                                <a href="user_orders.php?user_id=<?= $user['id']; ?>" class="btn btn-sm btn-primary">

                                    <i class="fas fa-eye"></i> View Orders

                                </a>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- Feedback Tab -->

        <div class="tab-pane fade" id="feedback" role="tabpanel">

            <h2>Customer Feedback</h2>

            <div class="table-responsive">

                <table class="table table-striped table-bordered">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>

                            <th>Name</th>

                            <th>Message</th>

                            <th>Date</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        $feedbacks = $conn->query("SELECT * FROM feedback ORDER BY created_at DESC");

                        while ($fb = $feedbacks->fetch_assoc()):

                        ?>

                        <tr>

                            <td><?= $fb['id']; ?></td>

                            <td><?= htmlspecialchars($fb['name']); ?></td>

                            <td><?= nl2br(htmlspecialchars($fb['message'])); ?></td>

                            <td><?= date('M j, Y H:i', strtotime($fb['created_at'])); ?></td>

                        </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

    // Activate the first tab by default

    var firstTab = new bootstrap.Tab(document.getElementById('orders-tab'));

    firstTab.show();

</script>

</body>

</html>