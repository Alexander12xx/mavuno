<?php

// Start session first

if (session_status() == PHP_SESSION_NONE) {

    session_start();

}

// Enable error reporting

error_reporting(E_ALL);

ini_set('display_errors', 1);

// Include db.php only once

if (!isset($db_included)) {

    include 'db.php';

    $db_included = true;

}

$trackingResult = null;

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $trackingCode = $_POST['tracking_code'] ?? '';

    

    if (!empty($trackingCode)) {

        if ($conn) {

            $query = "SELECT * FROM orders WHERE tracking_code = ?";

            $stmt = $conn->prepare($query);

            $stmt->bind_param("s", $trackingCode);

            $stmt->execute();

            $result = $stmt->get_result();

            $trackingResult = $result->fetch_assoc();

            $stmt->close();

            

            if (!$trackingResult) {

                $error = "No order found with tracking code: " . htmlspecialchars($trackingCode);

            }

        } else {

            $error = "Database connection error.";

        }

    } else {

        $error = "Please enter a tracking code.";

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Track Order - Mavuno Organic Farm</title>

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

            max-width: 800px;

            margin: 0 auto;

            padding: 20px;

            min-height: 100vh;

            display: flex;

            flex-direction: column;

            justify-content: center;

        }

        .tracking-card {

            background: white;

            border-radius: 15px;

            box-shadow: 0 10px 30px rgba(0,0,0,0.1);

            padding: 40px;

        }

        .tracking-header {

            text-align: center;

            margin-bottom: 30px;

        }

        .tracking-header h1 {

            color: #2e7d32;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 15px;

            font-size: 2.5rem;

        }

        .tracking-form {

            margin-bottom: 30px;

        }

        .form-group {

            margin-bottom: 20px;

        }

        .form-group label {

            display: block;

            margin-bottom: 8px;

            font-weight: 600;

            color: #555;

        }

        .form-group input {

            width: 100%;

            padding: 15px;

            border: 2px solid #e0e0e0;

            border-radius: 10px;

            font-size: 16px;

            transition: all 0.3s ease;

        }

        .form-group input:focus {

            border-color: #4caf50;

            outline: none;

            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);

        }

        .btn {

            width: 100%;

            padding: 15px;

            background: linear-gradient(135deg, #4caf50, #2e7d32);

            color: white;

            border: none;

            border-radius: 10px;

            font-size: 16px;

            font-weight: 600;

            cursor: pointer;

            transition: all 0.3s ease;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 10px;

        }

        .btn:hover {

            transform: translateY(-2px);

            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);

        }

        .error {

            background: #ffebee;

            color: #c62828;

            padding: 15px;

            border-radius: 8px;

            margin-bottom: 20px;

            text-align: center;

        }

        .result {

            background: #e8f5e9;

            border-radius: 10px;

            padding: 25px;

            margin-top: 20px;

        }

        .result h3 {

            color: #2e7d32;

            margin-bottom: 15px;

            display: flex;

            align-items: center;

            gap: 10px;

        }

        .order-details {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 15px;

        }

        .detail-item {

            margin-bottom: 10px;

        }

        .detail-label {

            font-weight: 600;

            color: #555;

        }

        .detail-value {

            color: #333;

        }

        .status {

            padding: 8px 16px;

            border-radius: 20px;

            font-size: 0.9rem;

            font-weight: 600;

            display: inline-block;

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

        .back-link {

            text-align: center;

            margin-top: 20px;

        }

        .back-link a {

            color: #4caf50;

            text-decoration: none;

            font-weight: 600;

            display: inline-flex;

            align-items: center;

            gap: 8px;

        }

        .back-link a:hover {

            text-decoration: underline;

        }

        @media (max-width: 768px) {

            .container {

                padding: 15px;

            }

            .tracking-card {

                padding: 25px;

            }

            .tracking-header h1 {

                font-size: 2rem;

            }

            .order-details {

                grid-template-columns: 1fr;

            }

        }

    </style>

</head>

<body>

    <div class="container">

        <div class="tracking-card">

            <div class="tracking-header">

                <h1>

                    <i class="fas fa-truck"></i>

                    Track Your Order

                </h1>

                <p>Enter your tracking code to check order status</p>

            </div>

            <?php if (!empty($error)): ?>

                <div class="error">

                    <i class="fas fa-exclamation-circle"></i>

                    <?php echo $error; ?>

                </div>

            <?php endif; ?>

            <form method="POST" action="" class="tracking-form">

                <div class="form-group">

                    <label for="tracking_code">Tracking Code</label>

                    <input type="text" id="tracking_code" name="tracking_code" 

                           placeholder="Enter your tracking code (e.g., MV123456)" 

                           value="<?php echo htmlspecialchars($_POST['tracking_code'] ?? ''); ?>" required>

                </div>

                <button type="submit" class="btn">

                    <i class="fas fa-search"></i>

                    Track Order

                </button>

            </form>

            <?php if ($trackingResult): ?>

                <div class="result">

                    <h3>

                        <i class="fas fa-clipboard-check"></i>

                        Order Found

                    </h3>

                    <div class="order-details">

                        <div class="detail-item">

                            <span class="detail-label">Order ID:</span>

                            <span class="detail-value">#<?php echo htmlspecialchars($trackingResult['id']); ?></span>

                        </div>

                        <div class="detail-item">

                            <span class="detail-label">Product:</span>

                            <span class="detail-value"><?php echo htmlspecialchars($trackingResult['product_name']); ?></span>

                        </div>

                        <div class="detail-item">

                            <span class="detail-label">Quantity:</span>

                            <span class="detail-value"><?php echo htmlspecialchars($trackingResult['quantity']); ?></span>

                        </div>

                        <div class="detail-item">

                            <span class="detail-label">Unit Price:</span>

                            <span class="detail-value">KSh <?php echo number_format($trackingResult['price'], 2); ?></span>

                        </div>

                        <div class="detail-item">

                            <span class="detail-label">Total Amount:</span>

                            <span class="detail-value">KSh <?php echo number_format($trackingResult['total_amount'], 2); ?></span>

                        </div>

                        <div class="detail-item">

                            <span class="detail-label">Status:</span>

                            <span class="status status-<?php echo strtolower(str_replace(' ', '-', $trackingResult['status'])); ?>">

                                <?php echo htmlspecialchars($trackingResult['status']); ?>

                            </span>

                        </div>

                        <div class="detail-item">

                            <span class="detail-label">Delivery Address:</span>

                            <span class="detail-value"><?php echo htmlspecialchars($trackingResult['delivery_address']); ?></span>

                        </div>

                        <div class="detail-item">

                            <span class="detail-label">Order Date:</span>

                            <span class="detail-value"><?php echo date('M j, Y', strtotime($trackingResult['order_date'])); ?></span>

                        </div>

                    </div>

                </div>

            <?php endif; ?>

            <div class="back-link">

                <a href="user_dashboard.php">

                    <i class="fas fa-arrow-left"></i>

                    Back to Dashboard

                </a>

            </div>

        </div>

    </div>

</body>

</html>