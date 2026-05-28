<?php
session_start();
include('config.php');

$error = '';

if (isset($_POST['login'])) {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($res)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user']      = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            header("Location: index.php");
            exit();
        }
    }
    $error = "Invalid email or password.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Cloud Kitchen</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .auth-box {
            max-width: 420px;
            margin: 80px auto;
            background: white;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        }
        .auth-box h2 { text-align: center; margin-bottom: 24px; color: #333; }
        .auth-box input {
            display: block;
            width: 100%;
            box-sizing: border-box;
            margin: 10px 0;
            padding: 12px 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }
        .auth-box button { margin-top: 16px; font-size: 15px; padding: 12px; }
        .auth-box .link { text-align: center; margin-top: 16px; font-size: 14px; }
        .auth-box .link a { color: #e63946; text-decoration: none; font-weight: 600; }
        .error-msg { background: #fde8e8; color: #c0392b; padding: 10px 14px; border-radius: 8px; margin-bottom: 12px; font-size: 14px; }
    </style>
</head>
<body>
<?php include('navbar.php'); ?>

<div class="auth-box">
    <h2>🍔 Welcome Back</h2>

    <?php if ($error): ?>
        <div class="error-msg">⚠️ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="email"    name="email"    placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password"      required>
        <button name="login">Login</button>
    </form>

    <div class="link">Don't have an account? <a href="register.php">Register here</a></div>
</div>

</body>
</html>
