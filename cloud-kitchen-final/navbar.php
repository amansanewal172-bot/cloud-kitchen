<?php if (!isset($_SESSION)) session_start(); ?>
<style>
nav {
    background: #e63946;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 30px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}
nav .brand { color: white; font-size: 20px; font-weight: 700; text-decoration: none; }
nav .nav-links a {
    color: white;
    text-decoration: none;
    margin-left: 20px;
    font-size: 14px;
    font-weight: 500;
    opacity: 0.9;
}
nav .nav-links a:hover { opacity: 1; text-decoration: underline; }
.cart-badge {
    background: white;
    color: #e63946;
    border-radius: 50%;
    padding: 1px 6px;
    font-size: 11px;
    font-weight: 700;
    margin-left: 3px;
}
</style>
<nav>
    <a class="brand" href="index.php">🍔 Cloud Kitchen</a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <?php
        $cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
        ?>
        <a href="cart.php">🛒 Cart <span class="cart-badge"><?php echo $cartCount; ?></span></a>

        <?php if (isset($_SESSION['user'])): ?>
            <a href="my-orders.php">My Orders</a>
            <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?>)</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>
