<?php

include 'db.php';

if (!isset($_GET['order_id'])) {

    die('Order ID not specified.');

}

$order_id = $_GET['order_id'];

// Get order details with user and rider information

$stmt = $conn->prepare("

    SELECT o.*, u.fullname as customer_name, u.email as customer_email, u.phone as customer_phone,

           r.name as rider_name, r.phone as rider_phone

    FROM orders o 

    LEFT JOIN users u ON o.user_id = u.id 

    LEFT JOIN riders r ON o.rider_id = r.id 

    WHERE o.id = ?

");

$stmt->bind_param("i", $order_id);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {

    die('Order not found.');

}

$order = $result->fetch_assoc();

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Invoice - Order #<?php echo $order['id']; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        @media print {

            .no-print {

                display: none !important;

            }

            .container {

                max-width: 100% !important;

            }

        }

        .invoice-header {

            border-bottom: 2px solid #2d5a27;

            padding-bottom: 20px;

            margin-bottom: 20px;

        }

        .invoice-details {

            background: #f8f9fa;

            padding: 15px;

            border-radius: 5px;

        }

    </style>

</head>

<body>

    <div class="container mt-4">

        <div class="row mb-3 no-print">

            <div class="col-12">

                <button onclick="window.print()" class="btn btn-success">Print Invoice</button>

                <a href="admin.php" class="btn btn-secondary">Back to Admin</a>

            </div>

        </div>

        

        <div class="row">

            <div class="col-12">

                <div class="invoice-header">

                    <div class="row">

                        <div class="col-6">

                            <h2>Mavuno Organic Farm</h2>

                            <p class="mb-0">Fresh Organic Produce</p>

                            <p class="mb-0">Nairobi, Kenya</p>

                            <p class="mb-0">Email: info@mavunofarm.com</p>

                            <p class="mb-0">Phone: +254 700 000 000</p>

                        </div>

                        <div class="col-6 text-end">

                            <h3>INVOICE</h3>

                            <p class="mb-0"><strong>Invoice #:</strong> <?php echo $order['id']; ?></p>

                            <p class="mb-0"><strong>Date:</strong> <?php echo date('F j, Y', strtotime($order['order_date'])); ?></p>

                            <p class="mb-0"><strong>Tracking Code:</strong> <code><?php echo $order['tracking_code']; ?></code></p>

                        </div>

                    </div>

                </div>

                

                <div class="row mb-4">

                    <div class="col-6">

                        <h5>Bill To:</h5>

                        <p class="mb-0"><strong><?php echo htmlspecialchars($order['customer_name'] ?: $order['customer_name']); ?></strong></p>

                        <p class="mb-0"><?php echo htmlspecialchars($order['customer_email'] ?? $order['phone']); ?></p>

                        <p class="mb-0"><?php echo htmlspecialchars($order['customer_phone'] ?? $order['phone']); ?></p>

                        <p class="mb-0"><?php echo htmlspecialchars($order['location']); ?></p>

                    </div>

                    <div class="col-6">

                        <div class="invoice-details">

                            <h5>Order Details:</h5>

                            <p class="mb-1"><strong>Status:</strong> 

                                <span class="badge 

                                    <?php 

                                    switch(strtolower($order['status'])) {

                                        case 'delivered': echo 'bg-success'; break;

                                        case 'on delivery': echo 'bg-primary'; break;

                                        case 'processing': echo 'bg-warning'; break;

                                        default: echo 'bg-secondary';

                                    }

                                    ?>">

                                    <?php echo $order['status']; ?>

                                </span>

                            </p>

                            <p class="mb-1"><strong>Delivery Date:</strong> <?php echo date('F j, Y', strtotime($order['delivery_date'])); ?></p>

                            <?php if ($order['rider_name']): ?>

                                <p class="mb-1"><strong>Assigned Rider:</strong> <?php echo htmlspecialchars($order['rider_name']); ?></p>

                                <p class="mb-0"><strong>Rider Phone:</strong> <?php echo htmlspecialchars($order['rider_phone']); ?></p>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

                

                <div class="table-responsive">

                    <table class="table table-bordered">

                        <thead>

                            <tr>

                                <th>Product</th>

                                <th>Unit Price</th>

                                <th>Quantity</th>

                                <th>Total</th>

                            </tr>

                        </thead>

                        <tbody>

                            <tr>

                                <td><?php echo htmlspecialchars($order['product_name']); ?></td>

                                <td>KSh <?php echo number_format($order['price'], 2); ?></td>

                                <td><?php echo $order['quantity']; ?></td>

                                <td>KSh <?php echo number_format($order['total_amount'], 2); ?></td>

                            </tr>

                        </tbody>

                        <tfoot>

                            <tr>

                                <th colspan="3" class="text-end">Subtotal:</th>

                                <th>KSh <?php echo number_format($order['total_amount'], 2); ?></th>

                            </tr>

                            <tr>

                                <th colspan="3" class="text-end">Delivery Fee:</th>

                                <th>KSh 0.00</th>

                            </tr>

                            <tr>

                                <th colspan="3" class="text-end">Total Amount:</th>

                                <th>KSh <?php echo number_format($order['total_amount'], 2); ?></th>

                            </tr>

                        </tfoot>

                    </table>

                </div>

                

                <?php if ($order['special_instructions']): ?>

                    <div class="mt-4">

                        <h5>Special Instructions:</h5>

                        <p><?php echo htmlspecialchars($order['special_instructions']); ?></p>

                    </div>

                <?php endif; ?>

                

                <div class="mt-5 pt-4 border-top">

                    <div class="row">

                        <div class="col-6">

                            <p><strong>Customer Signature:</strong></p>

                            <p class="border-bottom" style="min-height: 30px;"></p>

                        </div>

                        <div class="col-6 text-end">

                            <p><strong>For Mavuno Organic Farm:</strong></p>

                            <p class="border-bottom" style="min-height: 30px;"></p>

                        </div>

                    </div>

                </div>

                

                <div class="mt-4 text-center text-muted">

                    <p>Thank you for choosing Mavuno Organic Farm! For any queries, contact us at +254 700 000 000</p>

                </div>

            </div>

        </div>

    </div>

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>