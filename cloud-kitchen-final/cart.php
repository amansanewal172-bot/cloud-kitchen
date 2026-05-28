<?php
session_start();
include('config.php');

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if (isset($_GET['add'])) {
    $id = intval($_GET['add']);
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    header("Location: index.php");
    exit();
}
if (isset($_GET['inc'])) {
    $id = intval($_GET['inc']);
    $_SESSION['cart'][$id]++;
}
if (isset($_GET['dec'])) {
    $id = intval($_GET['dec']);
    $_SESSION['cart'][$id]--;
    if ($_SESSION['cart'][$id] <= 0) unset($_SESSION['cart'][$id]);
}
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][intval($_GET['remove'])]);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cart - Cloud Kitchen</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .cart-wrap { max-width: 600px; margin: 40px auto; padding: 0 20px; }
        .cart-item { background: white; border-radius: 14px; padding: 18px 22px; margin-bottom: 16px; box-shadow: 0 3px 12px rgba(0,0,0,0.07); display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        .cart-item h3 { margin: 0 0 4px; font-size: 15px; }
        .cart-item .price { color: #e63946; font-weight: 600; font-size: 14px; }
        .qty-ctrl { display: flex; align-items: center; gap: 12px; }
        .qty-ctrl a { text-decoration: none; font-size: 20px; }
        .qty-ctrl span { font-weight: 700; font-size: 16px; min-width: 20px; text-align: center; }
        .remove-link { color: #e63946; text-decoration: none; font-size: 13px; }
        .cart-summary { background: white; border-radius: 14px; padding: 22px; box-shadow: 0 3px 12px rgba(0,0,0,0.07); }
        .cart-summary .total-line { display: flex; justify-content: space-between; font-size: 18px; font-weight: 700; color: #e63946; margin-bottom: 16px; }
        .empty-state { text-align: center; padding: 60px 20px; color: #999; }
    </style>
</head>
<body>
<?php include('navbar.php'); ?>

<div class="cart-wrap">
    <h2>🛒 Your Cart</h2>

    <?php
    $total = 0;
    if (empty($_SESSION['cart'])):
    ?>
        <div class="empty-state">
            <div style="font-size:60px;">🛒</div>
            <h3>Your cart is empty</h3>
            <a href="index.php"><button style="width:auto;padding:12px 28px;margin-top:10px;">Browse Menu</button></a>
        </div>
    <?php else: ?>

    <?php foreach ($_SESSION['cart'] as $id => $qty):
        $id   = intval($id);
        $stmt = mysqli_prepare($conn, "SELECT * FROM foods WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $res  = mysqli_stmt_get_result($stmt);
        $row  = mysqli_fetch_assoc($res);
        if (!$row) continue;
        $sub  = $row['price'] * $qty;
        $total += $sub;
    ?>
    <div class="cart-item">
        <div>
            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
            <div class="price">₹<?php echo $row['price']; ?> each &nbsp;·&nbsp; Subtotal: ₹<?php echo $sub; ?></div>
        </div>
        <div style="display:flex;flex-direction:column;align-items:flex-end;gap:8px;">
            <div class="qty-ctrl">
                <a href="cart.php?dec=<?php echo $id; ?>">➖</a>
                <span><?php echo $qty; ?></span>
                <a href="cart.php?inc=<?php echo $id; ?>">➕</a>
            </div>
            <a class="remove-link" href="cart.php?remove=<?php echo $id; ?>">❌ Remove</a>
        </div>
    </div>
    <?php endforeach; ?>

    <div class="cart-summary">
        <div class="total-line"><span>Total</span><span>₹<?php echo $total; ?></span></div>
        <a href="checkout.php"><button>🛵 Proceed to Checkout</button></a>
    </div>

    <?php endif; ?>
</div>
</body>
</html>
