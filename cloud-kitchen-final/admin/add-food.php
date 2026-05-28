<?php
if (!isset($conn)) include('../config.php');

$msg = '';
if (isset($_POST['add'])) {
    $title = trim($_POST['title']);
    $price = intval($_POST['price']);
    $image = $_FILES['image']['name'];

    $allowed_ext = ['jpg','jpeg','png','webp'];
    $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_ext)) {
        $msg = '<p style="color:red;">❌ Only JPG, PNG, WEBP images allowed.</p>';
    } elseif ($price <= 0) {
        $msg = '<p style="color:red;">❌ Invalid price.</p>';
    } else {
        $new_name = uniqid('food_') . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "../images/" . $new_name);

        $stmt = mysqli_prepare($conn, "INSERT INTO foods (title, price, image) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sis", $title, $price, $new_name);
        mysqli_stmt_execute($stmt);
        $msg = '<p style="color:green;">✅ Food item added!</p>';
    }
}
?>
<style>
.add-food-form { background: white; border-radius: 12px; padding: 24px; max-width: 500px; box-shadow: 0 3px 12px rgba(0,0,0,0.07); }
.add-food-form input { display:block; width:100%; box-sizing:border-box; margin:10px 0; padding:10px 12px; border:1px solid #ddd; border-radius:8px; font-size:14px; }
.add-food-form button { margin-top:8px; }
</style>

<?php echo $msg; ?>
<div class="add-food-form">
    <form method="POST" enctype="multipart/form-data">
        <input type="text"   name="title" placeholder="Food Name"  required>
        <input type="number" name="price" placeholder="Price (₹)"  required min="1">
        <input type="file"   name="image" accept="image/*" required>
        <button name="add">➕ Add Food Item</button>
    </form>
</div>
