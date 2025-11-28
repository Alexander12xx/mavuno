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

// Check if admin is logged in

if (!isAdminLoggedIn()) {

    header('Location: admin_login.php');

    exit();

}

// Get user_id from URL

$userId = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

// Fetch user details

$userName = 'Unknown User';

$userEmail = '';

$userPhone = '';

if ($conn && $userId > 0) {

    $userQuery = $conn->prepare("SELECT fullname, email, phone FROM users WHERE id = ?");

    $userQuery->bind_param("i", $userId);

    $userQuery->execute();

    $userResult = $userQuery->get_result();

    if ($userRow = $userResult->fetch_assoc()) {

        $userName = $userRow['fullname'];

        $userEmail = $userRow['email'];

        $userPhone = $userRow['phone'];

    }

    $userQuery->close();

}

// Fetch user orders

$orders = [];

if ($conn && $userId > 0) {

    $query = "SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC";

    $stmt = $conn->prepare($query);

    $stmt->bind_param("i", $userId);

    $stmt->execute();

    $result = $stmt->get_result();

    $orders = $result->fetch_all(MYSQLI_ASSOC);

    $stmt->close();

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Orders - Mavuno Organic Farm</title>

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

        .container {

            max-width: 1200px;

            margin: 0 auto;

            padding: 20px;

        }

        .header {

            background: linear-gradient(135deg, #2e7d32, #1b5e20);

            color: white;

            padding: 30px;

            border-radius: 15px;

            margin-bottom: 30px;

            box-shadow: 0 5px 15px rgba(0,0,0,0.1);

        }

        .header h1 {

            display: flex;

            align-items: center;

            gap: 15px;

            font-size: 2rem;

        }

        .user-info {

            margin-top: 15px;

            padding: 15px;

            background: rgba(255,255,255,0.1);

            border-radius: 8px;

            display: grid;

            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));

            gap: 10px;

        }

        .user-info p {

            margin: 5px 0;

        }

        .orders-section {

            background: white;

            border-radius: 12px;

            padding: 25px;

            box-shadow: 0 3px 10px rgba(0,0,0,0.1);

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

        @media (max-width: 768px) {

            .orders-table {

                font-size: 0.9rem;

                display: block;

                overflow-x: auto;

            }

            .orders-table th,

            .orders-table td {

                padding: 8px 10px;

            }

            .action-buttons {

                flex-direction: column;

            }

            .user-info {

                grid-template-columns: 1fr;

            }

        }

    </style>

</head>

<body>

    <div class="container">

        <div class="header">

            <h1>

                <i class="fas fa-user"></i>

                User Orders: <?php echo htmlspecialchars($userName); ?>

            </h1>

            <div class="user-info">

                <div>

                    <p><strong>User ID:</strong> <?php echo $userId; ?></p>

                    <p><strong>Email:</strong> <?php echo htmlspecialchars($userEmail); ?></p>

                </div>

                <div>

                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($userPhone); ?></p>

                    <p><strong>Total Orders:</strong> <?php echo count($orders); ?></p>

                </div>

            </div>

        </div>

        <div class="orders-section">

            <h2><i class="fas fa-list-alt"></i> Order History</h2>

            

            <?php if (!empty($orders)): ?>

                <table class="orders-table">

                    <thead>

                        <tr>

                            <th>Order ID</th>

                            <th>Product</th>

                            <th>Quantity</th>

                            <th>Total Amount</th>

                            <th>Status</th>

                            <th>Location</th>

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

                                <td><?php echo htmlspecialchars($order['location']); ?></td>

                                <td><?php echo date('M j, Y', strtotime($order['order_date'])); ?></td>

                                <td>

                                    <code><?php echo htmlspecialchars($order['tracking_code']); ?></code>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            <?php else: ?>

                <div class="no-orders">

                    <i class="fas fa-shopping-cart"></i>

                    <h3>No Orders Found</h3>

                    <p>This user hasn't placed any orders yet.</p>

                </div>

            <?php endif; ?>

            <div class="action-buttons">

                <a href="admin.php" class="btn btn-primary">

                    <i class="fas fa-arrow-left"></i>

                    Back to Admin Panel

                </a>

                <a href="admin.php" class="btn btn-secondary">

                    <i class="fas fa-users"></i>

                    View All Users

                </a>

            </div>

        </div>

    </div>

</body>

</html>