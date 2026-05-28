<?php
session_start();
include('config.php');

if (!isset($_SESSION['last_order_ids']) || empty($_SESSION['last_order_ids'])) {
    header("Location: index.php");
    exit();
}

$order_ids = $_SESSION['last_order_ids'];
unset($_SESSION['last_order_ids']);

// Fetch placed orders
$ids_placeholder = implode(',', array_fill(0, count($order_ids), '?'));
$types = str_repeat('i', count($order_ids));

$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE id IN ($ids_placeholder) ORDER BY id ASC");
mysqli_stmt_bind_param($stmt, $types, ...$order_ids);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$orders     = [];
$grand_total = 0;
$customer   = '';
$address    = '';

while ($row = mysqli_fetch_assoc($result)) {
    $orders[]    = $row;
    $grand_total += $row['total'];
    $customer    = $row['customer_name'];
    $address     = $row['address'];
}
$first_id = $orders[0]['id'] ?? '—';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Placed! - Cloud Kitchen</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .success-wrap { max-width: 580px; margin: 60px auto; padding: 0 20px; text-align: center; }
        .tick-circle {
            width: 90px; height: 90px; border-radius: 50%;
            background: #28a745; display: flex; align-items: center;
            justify-content: center; margin: 0 auto 24px;
            font-size: 42px; animation: pop 0.4s ease;
        }
        @keyframes pop { from { transform: scale(0.5); opacity:0; } to { transform: scale(1); opacity:1; } }
        .success-wrap h2 { color: #28a745; margin-bottom: 6px; }
        .success-wrap p  { color: #666; margin: 6px 0; }
        .order-box { background: white; border-radius: 16px; padding: 28px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); margin-top: 30px; text-align: left; }
        .order-box h3 { margin-top: 0; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; }
        .item-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f5f5f5; font-size: 14px; }
        .total-row { display: flex; justify-content: space-between; padding-top: 12px; font-weight: 700; font-size: 16px; color: #e63946; }
        .status-badge {
            display: inline-block; background: #fff3cd; color: #856404;
            border-radius: 20px; padding: 5px 16px; font-size: 13px; font-weight: 600; margin-top: 10px;
        }
        .btn-group { display: flex; gap: 12px; justify-content: center; margin-top: 28px; flex-wrap: wrap; }
        .btn-outline {
            border: 2px solid #e63946; color: #e63946; background: white;
            padding: 10px 24px; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 600;
        }
        .btn-outline:hover { background: #e63946; color: white; }
    </style>
</head>
<body>
<?php include('navbar.php'); ?>

<div class="success-wrap">
    <div class="tick-circle">✓</div>
    <h2>Order Placed Successfully!</h2>
    <p>Thank you, <strong><?php echo htmlspecialchars($customer); ?></strong>! Your food is being prepared. 🍳</p>
    <span class="status-badge">🕐 Status: Pending</span>

    <div class="order-box">
        <h3>📋 Order #<?php echo $first_id; ?> Summary</h3>

        <?php foreach ($orders as $o): ?>
        <div class="item-row">
            <span><?php echo htmlspecialchars($o['food_name']); ?> × <?php echo $o['quantity']; ?></span>
            <span>₹<?php echo $o['total']; ?></span>
        </div>
        <?php endforeach; ?>

        <div class="total-row">
            <span>Grand Total</span>
            <span>₹<?php echo $grand_total; ?></span>
        </div>

        <p style="margin-top:16px; font-size:14px; color:#555;">
            📍 Delivering to: <strong><?php echo htmlspecialchars($address); ?></strong>
        </p>
    </div>

    <div class="btn-group">
        <a href="my-orders.php"><button>📦 Track My Orders</button></a>
        <a href="index.php"><button class="btn-outline">🏠 Back to Menu</button></a>
    </div>
</div>
</body>
</html>
