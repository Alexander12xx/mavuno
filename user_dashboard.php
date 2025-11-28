<?php

// Enable error reporting

error_reporting(E_ALL);

ini_set('display_errors', 1);

// Start session first

if (session_status() == PHP_SESSION_NONE) {

    session_start();

}

// Include db.php only once

if (!isset($db_included)) {

    include 'db.php';

    $db_included = true;

}

// Check if user is logged in

if (!isLoggedIn()) {

    header('Location: user_login.php');

    exit();

}

// Get user data

$userName = 'User';

$userId = $_SESSION['user_id'];

// Fetch user details from database

if ($conn) {

    $userQuery = $conn->prepare("SELECT fullname, email FROM users WHERE id = ?");

    $userQuery->bind_param("i", $userId);

    $userQuery->execute();

    $userResult = $userQuery->get_result();

    if ($userRow = $userResult->fetch_assoc()) {

        $userName = $userRow['fullname'];

        $_SESSION['user_name'] = $userName;

        $_SESSION['user_email'] = $userRow['email'];

    }

    $userQuery->close();

}

// Fetch user orders

$orders = [];

if ($conn) {

    $query = "SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC";

    $stmt = $conn->prepare($query);

    $stmt->bind_param("i", $userId);

    $stmt->execute();

    $result = $stmt->get_result();

    $orders = $result->fetch_all(MYSQLI_ASSOC);

    $stmt->close();

}

// Admin contact information

$adminPhone = '0706389206';

$adminWhatsApp = 'https://wa.me/254706389206';

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Dashboard - Mavuno Organic Farm</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>

        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

        }

        body {

            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;

            background: #f8f9fa;

            color: #333;

            line-height: 1.6;

        }

        .dashboard-container {

            max-width: 1200px;

            margin: 0 auto;

            padding: 20px;

        }

        .dashboard-header {

            background: linear-gradient(135deg, #2e7d32, #1b5e20);

            color: white;

            padding: 30px;

            border-radius: 15px;

            margin-bottom: 30px;

            box-shadow: 0 5px 15px rgba(0,0,0,0.1);

        }

        .dashboard-header h1 {

            display: flex;

            align-items: center;

            gap: 15px;

            font-size: 2rem;

        }

        .dashboard-header p {

            margin-top: 10px;

            opacity: 0.9;

        }

        .user-info {

            margin-top: 15px;

            padding: 15px;

            background: rgba(255,255,255,0.1);

            border-radius: 8px;

        }

        .stats-grid {

            display: grid;

            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));

            gap: 20px;

            margin-bottom: 30px;

        }

        .stat-card {

            background: white;

            padding: 25px;

            border-radius: 12px;

            box-shadow: 0 3px 10px rgba(0,0,0,0.1);

            text-align: center;

            border-left: 4px solid #4caf50;

        }

        .stat-card i {

            font-size: 2.5rem;

            color: #4caf50;

            margin-bottom: 15px;

        }

        .stat-card h3 {

            font-size: 2rem;

            color: #2e7d32;

            margin-bottom: 5px;

        }

        .stat-card p {

            color: #666;

            font-weight: 600;

        }

        .orders-section {

            background: white;

            border-radius: 12px;

            padding: 25px;

            box-shadow: 0 3px 10px rgba(0,0,0,0.1);

            overflow: hidden;

        }

        .orders-section h2 {

            color: #2e7d32;

            margin-bottom: 20px;

            display: flex;

            align-items: center;

            gap: 10px;

        }

        .orders-table {

            width: 100%;

            border-collapse: collapse;

            min-width: 600px;

        }

        .orders-table th,

        .orders-table td {

            padding: 12px 15px;

            text-align: left;

            border-bottom: 1px solid #e0e0e0;

        }

        .orders-table th {

            background: #f8f9fa;

            font-weight: 600;

            color: #2e7d32;

        }

        .status {

            padding: 6px 12px;

            border-radius: 20px;

            font-size: 0.85rem;

            font-weight: 600;

            white-space: nowrap;

        }

        .status-pending {

            background: #fff3cd;

            color: #856404;

        }

        .status-on-delivery {

            background: #cce7ff;

            color: #004085;

        }

        .status-delivered {

            background: #d4edda;

            color: #155724;

        }

        .admin-alert {

            background: #fff3e0;

            border: 1px solid #ffb74d;

            border-radius: 8px;

            padding: 15px;

            margin: 10px 0;

            display: flex;

            align-items: center;

            gap: 10px;

            font-size: 0.9rem;

        }

        .admin-alert i {

            color: #f57c00;

            font-size: 1.2rem;

        }

        .admin-contact {

            display: flex;

            gap: 10px;

            margin-top: 8px;

            flex-wrap: wrap;

        }

        .contact-btn {

            padding: 8px 15px;

            border: none;

            border-radius: 6px;

            text-decoration: none;

            font-weight: 600;

            font-size: 0.85rem;

            display: inline-flex;

            align-items: center;

            gap: 5px;

            transition: all 0.3s ease;

        }

        .contact-btn.call {

            background: #4caf50;

            color: white;

        }

        .contact-btn.whatsapp {

            background: #25d366;

            color: white;

        }

        .contact-btn:hover {

            transform: translateY(-2px);

            box-shadow: 0 3px 10px rgba(0,0,0,0.2);

        }

        .no-orders {

            text-align: center;

            padding: 40px;

            color: #666;

        }

        .no-orders i {

            font-size: 3rem;

            color: #ddd;

            margin-bottom: 15px;

        }

        .action-buttons {

            display: flex;

            gap: 15px;

            margin-top: 30px;

            flex-wrap: wrap;

        }

        .btn {

            padding: 12px 25px;

            border: none;

            border-radius: 8px;

            font-weight: 600;

            cursor: pointer;

            text-decoration: none;

            display: inline-flex;

            align-items: center;

            gap: 8px;

            transition: all 0.3s ease;

            flex: 1;

            min-width: 200px;

            justify-content: center;

        }

        .btn-primary {

            background: linear-gradient(135deg, #4caf50, #2e7d32);

            color: white;

        }

        .btn-secondary {

            background: #6c757d;

            color: white;

        }

        .btn:hover {

            transform: translateY(-2px);

            box-shadow: 0 5px 15px rgba(0,0,0,0.2);

        }

        /* Mobile Responsive */

        .table-container {

            overflow-x: auto;

            -webkit-overflow-scrolling: touch;

            margin: 0 -25px;

            padding: 0 25px;

        }

        /* Mobile Cards View */

        .orders-cards {

            display: none;

        }

        .order-card {

            background: #f8f9fa;

            border-radius: 10px;

            padding: 20px;

            margin-bottom: 15px;

            border-left: 4px solid #4caf50;

        }

        .order-card-header {

            display: flex;

            justify-content: between;

            align-items: center;

            margin-bottom: 15px;

            flex-wrap: wrap;

            gap: 10px;

        }

        .order-card-id {

            font-weight: bold;

            color: #2e7d32;

        }

        .order-card-tracking {

            background: #e9ecef;

            padding: 4px 8px;

            border-radius: 4px;

            font-family: monospace;

            font-size: 0.9em;

        }

        .order-card-details {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 10px;

            margin-bottom: 15px;

        }

        .order-card-detail {

            display: flex;

            flex-direction: column;

        }

        .order-card-label {

            font-size: 0.8em;

            color: #666;

            font-weight: 600;

            margin-bottom: 2px;

        }

        .order-card-value {

            font-weight: 500;

        }

        @media (max-width: 768px) {

            .dashboard-container {

                padding: 15px;

            }

            

            .dashboard-header {

                padding: 20px;

            }

            

            .dashboard-header h1 {

                font-size: 1.5rem;

            }

            

            .stats-grid {

                grid-template-columns: 1fr;

            }

            

            .orders-table {

                display: none;

            }

            

            .orders-cards {

                display: block;

            }

            

            .action-buttons {

                flex-direction: column;

            }

            

            .btn {

                min-width: auto;

                width: 100%;

            }

            

            .table-container {

                margin: 0 -15px;

                padding: 0 15px;

            }

            

            .admin-contact {

                flex-direction: column;

            }

            

            .contact-btn {

                width: 100%;

                justify-content: center;

            }

        }

        @media (max-width: 480px) {

            .order-card-details {

                grid-template-columns: 1fr;

            }

            

            .order-card-header {

                flex-direction: column;

                align-items: flex-start;

            }

        }

    </style>

</head>

<body>

    <div class="dashboard-container">

        <div class="dashboard-header">

            <h1>

                <i class="fas fa-tachometer-alt"></i>

                Welcome, <?php echo htmlspecialchars($userName); ?>!

            </h1>

            <p>Manage your orders and track your deliveries</p>

            <div class="user-info">

                <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user_email'] ?? 'N/A'); ?></p>

                <p><strong>Member Since:</strong> <?php 

                    if (isset($_SESSION['user_id']) && $conn) {

                        $userQuery = $conn->prepare("SELECT created_at FROM users WHERE id = ?");

                        $userQuery->bind_param("i", $_SESSION['user_id']);

                        $userQuery->execute();

                        $userResult = $userQuery->get_result();

                        if ($userRow = $userResult->fetch_assoc()) {

                            echo date('F Y', strtotime($userRow['created_at']));

                        }

                        $userQuery->close();

                    }

                ?></p>

            </div>

        </div>

        <div class="stats-grid">

            <div class="stat-card">

                <i class="fas fa-shopping-cart"></i>

                <h3><?php echo count($orders); ?></h3>

                <p>Total Orders</p>

            </div>

            <div class="stat-card">

                <i class="fas fa-truck"></i>

                <h3><?php 

                    $delivered = 0;

                    foreach ($orders as $order) {

                        if (isset($order['status']) && $order['status'] === 'Delivered') {

                            $delivered++;

                        }

                    }

                    echo $delivered;

                ?></h3>

                <p>Delivered Orders</p>

            </div>

            <div class="stat-card">

                <i class="fas fa-clock"></i>

                <h3><?php 

                    $pending = 0;

                    foreach ($orders as $order) {

                        if (isset($order['status']) && $order['status'] === 'Pending') {

                            $pending++;

                        }

                    }

                    echo $pending;

                ?></h3>

                <p>Pending Orders</p>

            </div>

        </div>

        <div class="orders-section">

            <h2><i class="fas fa-list-alt"></i> My Orders</h2>

            

            <?php if (!empty($orders)): ?>

                <!-- Desktop Table View -->

                <div class="table-container">

                    <table class="orders-table">

                        <thead>

                            <tr>

                                <th>Order ID</th>

                                <th>Product</th>

                                <th>Quantity</th>

                                <th>Total Amount</th>

                                <th>Status</th>

                                <th>Order Date</th>

                                <th>Tracking Code</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($orders as $order): ?>

                                <tr>

                                    <td>#<?php echo htmlspecialchars($order['id']); ?></td>

                                    <td><?php echo htmlspecialchars($order['product_name']); ?></td>

                                    <td><?php echo htmlspecialchars($order['quantity']); ?></td>

                                    <td>KSh <?php echo number_format($order['total_amount'], 2); ?></td>

                                    <td>

                                        <span class="status status-<?php echo strtolower(str_replace(' ', '-', $order['status'])); ?>">

                                            <?php echo htmlspecialchars($order['status']); ?>

                                        </span>

                                    </td>

                                    <td><?php echo date('M j, Y', strtotime($order['order_date'])); ?></td>

                                    <td>

                                        <code><?php echo htmlspecialchars($order['tracking_code']); ?></code>

                                    </td>

                                </tr>

                                <!-- Admin Alert for each order -->

                                <tr>

                                    <td colspan="7" style="padding: 0;">

                                        <div class="admin-alert">

                                            <i class="fas fa-exclamation-circle"></i>

                                            <div>

                                                <strong>Need help with this order?</strong>

                                                <p>Contact our admin for assistance with order updates, delivery issues, or any questions.</p>

                                                <div class="admin-contact">

                                                    <a href="tel:<?php echo $adminPhone; ?>" class="contact-btn call">

                                                        <i class="fas fa-phone"></i>

                                                        Call Admin: <?php echo $adminPhone; ?>

                                                    </a>

                                                    <a href="<?php echo $adminWhatsApp; ?>" target="_blank" class="contact-btn whatsapp">

                                                        <i class="fab fa-whatsapp"></i>

                                                        WhatsApp Admin

                                                    </a>

                                                </div>

                                            </div>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

                <!-- Mobile Cards View -->

                <div class="orders-cards">

                    <?php foreach ($orders as $order): ?>

                        <div class="order-card">

                            <div class="order-card-header">

                                <div class="order-card-id">Order #<?php echo htmlspecialchars($order['id']); ?></div>

                                <div class="order-card-tracking"><?php echo htmlspecialchars($order['tracking_code']); ?></div>

                            </div>

                            <div class="order-card-details">

                                <div class="order-card-detail">

                                    <span class="order-card-label">Product</span>

                                    <span class="order-card-value"><?php echo htmlspecialchars($order['product_name']); ?></span>

                                </div>

                                <div class="order-card-detail">

                                    <span class="order-card-label">Quantity</span>

                                    <span class="order-card-value"><?php echo htmlspecialchars($order['quantity']); ?></span>

                                </div>

                                <div class="order-card-detail">

                                    <span class="order-card-label">Total Amount</span>

                                    <span class="order-card-value">KSh <?php echo number_format($order['total_amount'], 2); ?></span>

                                </div>

                                <div class="order-card-detail">

                                    <span class="order-card-label">Status</span>

                                    <span class="status status-<?php echo strtolower(str_replace(' ', '-', $order['status'])); ?>">

                                        <?php echo htmlspecialchars($order['status']); ?>

                                    </span>

                                </div>

                                <div class="order-card-detail">

                                    <span class="order-card-label">Order Date</span>

                                    <span class="order-card-value"><?php echo date('M j, Y', strtotime($order['order_date'])); ?></span>

                                </div>

                            </div>

                            <!-- Admin Alert for mobile view -->

                            <div class="admin-alert">

                                <i class="fas fa-exclamation-circle"></i>

                                <div>

                                    <strong>Need help with this order?</strong>

                                    <p>Contact our admin for assistance:</p>

                                    <div class="admin-contact">

                                        <a href="tel:<?php echo $adminPhone; ?>" class="contact-btn call">

                                            <i class="fas fa-phone"></i>

                                            Call: <?php echo $adminPhone; ?>

                                        </a>

                                        <a href="<?php echo $adminWhatsApp; ?>" target="_blank" class="contact-btn whatsapp">

                                            <i class="fab fa-whatsapp"></i>

                                            WhatsApp

                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="no-orders">

                    <i class="fas fa-shopping-cart"></i>

                    <h3>No Orders Yet</h3>

                    <p>You haven't placed any orders yet. Start shopping now!</p>

                </div>

            <?php endif; ?>

            <div class="action-buttons">

                <a href="index.php#products-section" class="btn btn-primary">

                    <i class="fas fa-shopping-basket"></i>

                    Continue Shopping

                </a>

                <a href="track_order.php" class="btn btn-secondary">

                    <i class="fas fa-truck"></i>

                    Track Order

                </a>

            </div>

        </div>

    </div>

</body>

</html>