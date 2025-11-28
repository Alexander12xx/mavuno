<?php

include 'db.php';

$tracking_code = $_GET['tracking_code'] ?? '';

if (empty($tracking_code)) {

    header("Location: user_dashboard.php");

    exit();

}

// Get order details

$stmt = $conn->prepare("

    SELECT o.* 

    FROM orders o 

    WHERE o.tracking_code = ?

");

$stmt->bind_param("s", $tracking_code);

$stmt->execute();

$result = $stmt->get_result();

$order = $result->fetch_assoc();

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Successful - Mavuno Organic Farm</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

    <?php include 'header.php'; ?>

    

    <div class="container mt-5">

        <div class="row justify-content-center">

            <div class="col-md-8">

                <div class="card border-success">

                    <div class="card-header bg-success text-white">

                        <h4 class="mb-0"><i class="fas fa-check-circle"></i> Order Placed Successfully!</h4>

                    </div>

                    <div class="card-body text-center">

                        <div class="mb-4">

                            <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>

                        </div>

                        

                        <h5 class="text-success">Thank you for your order!</h5>

                        <p class="lead">Your order has been received and is being processed.</p>

                        

                        <?php if ($order): ?>

                            <div class="alert alert-info text-start">

                                <h6>Order Summary:</h6>

                                <p class="mb-1"><strong>Product:</strong> <?php echo htmlspecialchars($order['product_name']); ?></p>

                                <p class="mb-1"><strong>Quantity:</strong> <?php echo $order['quantity']; ?></p>

                                <p class="mb-1"><strong>Total Price:</strong> KSh <?php echo number_format($order['total_amount'], 2); ?></p>

                                <p class="mb-1"><strong>Delivery Date:</strong> <?php echo date('F j, Y', strtotime($order['delivery_date'])); ?></p>

                            </div>

                        <?php endif; ?>

                        

                        <div class="alert alert-warning">

                            <h6><i class="fas fa-truck"></i> Your Tracking Code</h6>

                            <h4 class="text-primary"><code><?php echo $tracking_code; ?></code></h4>

                            <p class="mb-0">Use this code to track your order status.</p>

                        </div>

                        

                        <div class="d-grid gap-2 d-md-flex justify-content-md-center">

                            <a href="user_dashboard.php" class="btn btn-success me-md-2">

                                <i class="fas fa-tachometer-alt"></i> Go to Dashboard

                            </a>

                            <a href="track_order.php" class="btn btn-outline-primary">

                                <i class="fas fa-search"></i> Track Your Order

                            </a>

                        </div>

                        

                        <div class="mt-4">

                            <small class="text-muted">

                                You will receive updates about your order via email and SMS. 

                                For any questions, contact us at +254 700 000 000.

                            </small>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>