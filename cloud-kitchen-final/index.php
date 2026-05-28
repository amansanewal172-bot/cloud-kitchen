<?php
session_start();
include('config.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cloud Kitchen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include('navbar.php'); ?>

<?php if (isset($_SESSION['success'])): ?>
    <p class="success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></p>
<?php endif; ?>

<h1 class="title">🍔 Our Menu</h1>

<div class="container">
<?php
$sql    = "SELECT * FROM foods";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)):
?>
<div class="card">
    <img src="images/<?php echo htmlspecialchars($row['image']); ?>" class="food-img" alt="<?php echo htmlspecialchars($row['title']); ?>">
    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
    <p class="price">₹<?php echo $row['price']; ?></p>
    <a href="cart.php?add=<?php echo $row['id']; ?>">
        <button>🛒 Add to Cart</button>
    </a>
</div>
<?php endwhile; ?>
</div>

</body>
</html>
