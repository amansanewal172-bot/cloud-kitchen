<?php
session_start();
include('config.php');

$error = '';
$success = '';

if (isset($_POST['register'])) {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        // Check if email already exists
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = "Email already registered. Please login.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt2 = mysqli_prepare($conn, "INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt2, "sss", $name, $email, $hashed);
            if (mysqli_stmt_execute($stmt2)) {
                $success = "Account created! You can now login.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Cloud Kitchen</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .auth-box {
            max-width: 420px;
            margin: 60px auto;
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
        .success-msg { background: #d4edda; color: #155724; padding: 10px 14px; border-radius: 8px; margin-bottom: 12px; font-size: 14px; }
    </style>
</head>
<body>
<?php include('navbar.php'); ?>

<div class="auth-box">
    <h2>🍽️ Create Account</h2>

    <?php if ($error): ?>
        <div class="error-msg">⚠️ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="success-msg">✅ <?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text"     name="name"     placeholder="Full Name"        required>
        <input type="email"    name="email"    placeholder="Email Address"    required>
        <input type="password" name="password" placeholder="Password (min 6)" required>
        <input type="password" name="confirm"  placeholder="Confirm Password" required>
        <button name="register">Create Account</button>
    </form>

    <div class="link">Already have an account? <a href="login.php">Login here</a></div>
</div>

</body>
</html>
