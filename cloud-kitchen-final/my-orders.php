<?php
session_start();
include('config.php');

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user'];
$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$orders = [];
while ($row = mysqli_fetch_assoc($result)) {
    $orders[] = $row;
}

function statusColor($status) {
    return match($status) {
        'Pending'          => ['#fff3cd', '#856404'],
        'Preparing'        => ['#cce5ff', '#004085'],
        'Out for Delivery' => ['#d4edda', '#155724'],
        'Delivered'        => ['#28a745', '#ffffff'],
        default            => ['#f8f9fa', '#333'],
    };
}

function statusIcon($status) {
    return match($status) {
        'Pending'          => '🕐',
        'Preparing'        => '👨‍🍳',
        'Out for Delivery' => '🛵',
        'Delivered'        => '✅',
        default            => '📦',
    };
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Orders - Cloud Kitchen</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .orders-wrap { max-width: 720px; margin: 40px auto; padding: 0 20px; }
        .order-card { background: white; border-radius: 14px; padding: 22px 26px; margin-bottom: 20px; box-shadow: 0 4px 16px rgba(0,0,0,0.07); }
        .order-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 10px; }
        .order-id { font-weight: 700; color: #333; font-size: 15px; }
        .order-date { font-size: 13px; color: #999; }
        .status-pill {
            border-radius: 20px; padding: 5px 14px; font-size: 13px; font-weight: 600;
        }
        .order-items { border-top: 1px solid #f0f0f0; padding-top: 12px; }
        .item-line { display: flex; justify-content: space-between; font-size: 14px; padding: 5px 0; color: #444; }
        .order-footer { border-top: 1px solid #f0f0f0; margin-top: 12px; padding-top: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; }
        .order-total { font-weight: 700; color: #e63946; font-size: 15px; }
        .delivery-addr { font-size: 13px; color: #777; }
        .empty-state { text-align: center; padding: 60px 20px; color: #999; }
        .empty-state .icon { font-size: 60px; margin-bottom: 16px; }

        /* Progress tracker */
        .tracker { display: flex; align-items: center; margin: 16px 0 6px; }
        .tracker-step { display: flex; flex-direction: column; align-items: center; flex: 1; position: relative; }
        .tracker-step .dot {
            width: 28px; height: 28px; border-radius: 50%; border: 3px solid #ddd;
            background: white; display: flex; align-items: center; justify-content: center;
            font-size: 13px; z-index: 1; position: relative;
        }
        .tracker-step .dot.done  { border-color: #28a745; background: #28a745; color: white; }
        .tracker-step .dot.active{ border-color: #e63946; background: #e63946; color: white; }
        .tracker-step .label { font-size: 10px; margin-top: 4px; color: #999; text-align: center; }
        .tracker-step .label.done   { color: #28a745; font-weight: 600; }
        .tracker-step .label.active { color: #e63946; font-weight: 600; }
        .tracker-line {
            flex: 1; height: 3px; background: #ddd; margin-top: -18px; z-index: 0;
        }
        .tracker-line.done { background: #28a745; }
    </style>
</head>
<body>
<?php include('navbar.php'); ?>

<div class="orders-wrap">
    <h2>📦 My Orders</h2>

    <?php if (empty($orders)): ?>
        <div class="empty-state">
            <div class="icon">🍽️</div>
            <h3>No orders yet</h3>
            <p>Looks like you haven't ordered anything yet!</p>
            <a href="index.php"><button style="width:auto;padding:12px 28px;margin-top:10px;">Browse Menu</button></a>
        </div>
    <?php else: ?>

    <?php
    // Group orders by order_date proximity (same checkout = same group)
    // We'll show each row individually with status
    foreach ($orders as $o):
        [$bgc, $tc] = statusColor($o['status']);
        $icon        = statusIcon($o['status']);

        $steps  = ['Pending', 'Preparing', 'Out for Delivery', 'Delivered'];
        $curIdx = array_search($o['status'], $steps);
        if ($curIdx === false) $curIdx = 0;
    ?>
    <div class="order-card">
        <div class="order-header">
            <div>
                <div class="order-id">Order #<?php echo $o['id']; ?></div>
                <div class="order-date"><?php echo date('d M Y, h:i A', strtotime($o['order_date'])); ?></div>
            </div>
            <span class="status-pill" style="background:<?php echo $bgc; ?>;color:<?php echo $tc; ?>">
                <?php echo $icon . ' ' . htmlspecialchars($o['status']); ?>
            </span>
        </div>

        <!-- Progress Tracker -->
        <div class="tracker">
        <?php foreach ($steps as $si => $step):
            $cls = $si < $curIdx ? 'done' : ($si === $curIdx ? 'active' : '');
        ?>
            <?php if ($si > 0): ?>
            <div class="tracker-line <?php echo $si <= $curIdx ? 'done' : ''; ?>"></div>
            <?php endif; ?>
            <div class="tracker-step">
                <div class="dot <?php echo $cls; ?>">
                    <?php echo $si < $curIdx ? '✓' : ($si === $curIdx ? '●' : '○'); ?>
                </div>
                <div class="label <?php echo $cls; ?>"><?php echo $step; ?></div>
            </div>
        <?php endforeach; ?>
        </div>

        <div class="order-items">
            <div class="item-line">
                <span><?php echo htmlspecialchars($o['food_name']); ?> × <?php echo $o['quantity']; ?></span>
                <span>₹<?php echo $o['total']; ?></span>
            </div>
        </div>

        <div class="order-footer">
            <div class="delivery-addr">📍 <?php echo htmlspecialchars($o['address']); ?></div>
            <div class="order-total">₹<?php echo $o['total']; ?></div>
        </div>
    </div>
    <?php endforeach; ?>

    <?php endif; ?>
</div>
</body>
</html>
