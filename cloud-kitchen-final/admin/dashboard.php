<?php
session_start();
include('../config.php');

// Simple admin guard — in production use a proper admin session
// For now: protect with a hardcoded check or extend users table with a role column
// if (!isset($_SESSION['admin'])) { header("Location: ../login.php"); exit(); }

// Update order status
if (isset($_POST['update_status'])) {
    $order_id  = intval($_POST['order_id']);
    $status    = $_POST['status'];
    $allowed   = ['Pending', 'Preparing', 'Out for Delivery', 'Delivered'];
    if (in_array($status, $allowed)) {
        $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $order_id);
        mysqli_stmt_execute($stmt);
    }
    header("Location: dashboard.php");
    exit();
}

// Stats
$total_orders   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders"))[0];
$total_revenue  = mysqli_fetch_row(mysqli_query($conn, "SELECT SUM(total) FROM orders"))[0] ?? 0;
$total_users    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users"))[0] ?? 0;
$pending_orders = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders WHERE status='Pending'"))[0];

// All orders
$orders_res = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_date DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Cloud Kitchen</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f5f5f5; }
        .admin-wrap { max-width: 1000px; margin: 0 auto; padding: 30px 20px; }
        h2 { color: #333; }
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 30px; }
        .stat-card { background: white; border-radius: 12px; padding: 20px; text-align: center; box-shadow: 0 3px 12px rgba(0,0,0,0.07); }
        .stat-card .num  { font-size: 32px; font-weight: 700; color: #e63946; }
        .stat-card .lbl  { font-size: 13px; color: #888; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 3px 12px rgba(0,0,0,0.07); }
        th { background: #e63946; color: white; padding: 12px 14px; text-align: left; font-size: 13px; }
        td { padding: 12px 14px; border-bottom: 1px solid #f0f0f0; font-size: 13px; color: #444; }
        tr:last-child td { border-bottom: none; }
        select { padding: 6px 10px; border-radius: 6px; border: 1px solid #ddd; font-size: 13px; }
        .update-btn { background: #e63946; color: white; border: none; padding: 6px 14px; border-radius: 6px; cursor: pointer; font-size: 13px; }
        .update-btn:hover { background: #d62828; }
        .status-pill { border-radius: 20px; padding: 3px 12px; font-size: 12px; font-weight: 600; display: inline-block; }
        @media(max-width:700px){ .stats { grid-template-columns: 1fr 1fr; } }
    </style>
</head>
<body>
<nav style="background:#e63946;padding:14px 30px;display:flex;justify-content:space-between;align-items:center;">
    <span style="color:white;font-size:18px;font-weight:700;">🍔 Cloud Kitchen — Admin</span>
    <a href="../index.php" style="color:white;font-size:13px;">← Back to Site</a>
</nav>

<div class="admin-wrap">
    <h2>📊 Dashboard</h2>

    <div class="stats">
        <div class="stat-card"><div class="num"><?php echo $total_orders; ?></div><div class="lbl">Total Orders</div></div>
        <div class="stat-card"><div class="num">₹<?php echo number_format($total_revenue); ?></div><div class="lbl">Total Revenue</div></div>
        <div class="stat-card"><div class="num"><?php echo $total_users; ?></div><div class="lbl">Registered Users</div></div>
        <div class="stat-card"><div class="num"><?php echo $pending_orders; ?></div><div class="lbl">Pending Orders</div></div>
    </div>

    <h3>📋 All Orders</h3>
    <table>
        <tr>
            <th>#ID</th>
            <th>Item</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Customer</th>
            <th>Phone</th>
            <th>Date</th>
            <th>Status</th>
            <th>Update</th>
        </tr>
        <?php while ($o = mysqli_fetch_assoc($orders_res)):
            $colors = [
                'Pending'          => ['#fff3cd','#856404'],
                'Preparing'        => ['#cce5ff','#004085'],
                'Out for Delivery' => ['#d4edda','#155724'],
                'Delivered'        => ['#c3e6cb','#155724'],
            ];
            [$bg, $tc] = $colors[$o['status']] ?? ['#eee','#333'];
        ?>
        <tr>
            <td>#<?php echo $o['id']; ?></td>
            <td><?php echo htmlspecialchars($o['food_name']); ?></td>
            <td><?php echo $o['quantity']; ?></td>
            <td>₹<?php echo $o['total']; ?></td>
            <td><?php echo htmlspecialchars($o['customer_name']); ?></td>
            <td><?php echo htmlspecialchars($o['phone']); ?></td>
            <td><?php echo date('d M, h:i A', strtotime($o['order_date'])); ?></td>
            <td>
                <span class="status-pill" style="background:<?php echo $bg; ?>;color:<?php echo $tc; ?>">
                    <?php echo $o['status']; ?>
                </span>
            </td>
            <td>
                <form method="POST" style="display:flex;gap:6px;align-items:center;">
                    <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                    <select name="status">
                        <?php foreach (['Pending','Preparing','Out for Delivery','Delivered'] as $s): ?>
                        <option value="<?php echo $s; ?>" <?php echo $o['status'] === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="update-btn" name="update_status">Save</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h3 style="margin-top:36px;">➕ Add New Food</h3>
    <?php include('add-food.php'); ?>
</div>
</body>
</html>
