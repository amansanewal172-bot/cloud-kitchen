<?php
session_start();
include('config.php');

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$error = '';

if (isset($_POST['order'])) {
    $name    = trim($_POST['name']);
    $phone   = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (empty($name) || empty($phone) || empty($address)) {
        $error = "All fields are required.";
    } else {
        $user_id    = $_SESSION['user'];
        $order_ids  = [];

        foreach ($_SESSION['cart'] as $id => $qty) {
            $id = intval($id);
            $stmt = mysqli_prepare($conn, "SELECT * FROM foods WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($res);

            if ($row) {
                $total = $row['price'] * $qty;
                $status = 'Pending';

                $ins = mysqli_prepare($conn,
                    "INSERT INTO orders (user_id, food_name, price, quantity, total, order_date, customer_name, phone, address, status)
                     VALUES (?, ?, ?, ?, ?, NOW(), ?, ?, ?, ?)"
                );
                mysqli_stmt_bind_param($ins, "isiiissss",
                    $user_id, $row['title'], $row['price'], $qty, $total,
                    $name, $phone, $address, $status
                );
                mysqli_stmt_execute($ins);
                $order_ids[] = mysqli_insert_id($conn);
            }
        }

        $_SESSION['cart'] = [];
        $_SESSION['last_order_ids'] = $order_ids;
        header("Location: order-success.php");
        exit();
    }
}

// Pre-fill name if logged in
$user_name = '';
if (isset($_SESSION['user'])) {
    $s = mysqli_prepare($conn, "SELECT name FROM users WHERE id = ?");
    mysqli_stmt_bind_param($s, "i", $_SESSION['user']);
    mysqli_stmt_execute($s);
    $r = mysqli_stmt_get_result($s);
    if ($u = mysqli_fetch_assoc($r)) $user_name = $u['name'];
}

// Compute cart total
$grand_total = 0;
$cart_items  = [];
foreach ($_SESSION['cart'] as $id => $qty) {
    $id   = intval($id);
    $stmt = mysqli_prepare($conn, "SELECT * FROM foods WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res  = mysqli_stmt_get_result($stmt);
    $row  = mysqli_fetch_assoc($res);
    if ($row) {
        $sub          = $row['price'] * $qty;
        $grand_total += $sub;
        $cart_items[] = ['title' => $row['title'], 'qty' => $qty, 'sub' => $sub];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout - Cloud Kitchen</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .checkout-wrap { max-width: 700px; margin: 40px auto; padding: 0 20px; }
        .checkout-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .box { background: white; border-radius: 16px; padding: 28px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .box h3 { margin-top: 0; color: #333; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; }
        .box input, .box textarea {
            display: block; width: 100%; box-sizing: border-box;
            margin: 10px 0; padding: 12px 14px;
            border: 1px solid #ddd; border-radius: 8px; font-size: 14px;
        }
        .box textarea { height: 90px; resize: vertical; }
        .summary-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f5f5f5; font-size: 14px; }
        .summary-total { display: flex; justify-content: space-between; padding-top: 12px; font-weight: 700; font-size: 16px; color: #e63946; }
        .error-msg { background: #fde8e8; color: #c0392b; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; }
        @media(max-width:600px){ .checkout-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<?php include('navbar.php'); ?>

<div class="checkout-wrap">
    <h2>🧾 Checkout</h2>

    <?php if ($error): ?>
        <div class="error-msg">⚠️ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
    <div class="checkout-grid">

        <div class="box">
            <h3>Delivery Details</h3>
            <input type="text"  name="name"    placeholder="Full Name"    value="<?php echo htmlspecialchars($user_name); ?>" required>
            <input type="tel"   name="phone"   placeholder="Phone Number" required>
            <textarea           name="address" placeholder="Delivery Address" required></textarea>
            <button name="order" style="margin-top:10px;">🛵 Place Order</button>
        </div>

        <div class="box">
            <h3>Order Summary</h3>
            <?php foreach ($cart_items as $item): ?>
            <div class="summary-row">
                <span><?php echo htmlspecialchars($item['title']); ?> × <?php echo $item['qty']; ?></span>
                <span>₹<?php echo $item['sub']; ?></span>
            </div>
            <?php endforeach; ?>
            <div class="summary-total">
                <span>Total</span>
                <span>₹<?php echo $grand_total; ?></span>
            </div>
        </div>

    </div>
    </form>
</div>
</body>
</html>
