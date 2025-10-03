<?php
session_start();
require_once 'User.php';

$user = new User();
$msg = '';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $result = $user->login($email, $password);
    
    if ($result === true) {
        if ($_SESSION['user_role'] == 'admin') {
            header("Location: admin_page.php");
        } else {
            header("Location: user_page.php");
        }
        exit();
    } else {
        $msg = $result;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="CONTENT-TYPE" content="text/html; charset=UTF-8">
    <link rel="stylesheet" href="styles/style.css"/>
    <title>Login - User Management System</title>
</head>
<body>
    <div class="container">
        <div class="form-box active" id="login-form">
            <form action="" method="post">
                <h2>Login</h2>
                <?php if (!empty($msg)): ?>
                    <p class="error-message"><?= $msg ?></p>
                <?php endif; ?>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
                <p>Don't have an account? <a href="register.php">Register</a></p>
            </form>
        </div>
    </div>
</body>
</html>