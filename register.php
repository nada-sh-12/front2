<?php
require_once 'User.php';

$user = new User();
$msg = '';

if (isset($_POST['register'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $mobile = $_POST['mobile'];
    $alternative_mobile = $_POST['alternative_mobile'];
    

    $result = $user->register($first_name, $last_name, $email, $password, $gender, $address, $mobile, $alternative_mobile,$_FILES);

    if ($result === true) {
        $msg = "Registration successful! You can now ";
        header("Location: login.php");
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
    <title>Register - User Management System</title>
</head>
<body>
    <div class="container">
        <div class="form-box" id="register-form">
            <form action="" method="post" enctype="multipart/form-data">
                <h2>Register</h2>
                <?php if (!empty($msg)): ?>
                    <p class="error-message"><?= $msg ?></p>
                <?php endif; ?>
                
                <input type="text" name="first_name" placeholder="First Name" required>
                <input type="text" name="last_name" placeholder="Last Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
                
                <textarea name="address" placeholder="Address" required></textarea>
                <input type="text" name="mobile" placeholder="Mobile" required>
                <input type="text" name="alternative_mobile" placeholder="Alternative Mobile (Optional)">
                
                <label for="profile_image">Profile Image (JPG ,JPEG):</label>
                <input type="file" name="profile_image" accept=".jpg,.jpeg" required>
                
                <button type="submit" name="register">Register</button>
                <p>Already have an account? <a href="login.php">Login</a></p>
            </form>
        </div>
    </div>
</body>
</html>