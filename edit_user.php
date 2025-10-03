<?php
require_once 'User.php';
session_start();
// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user = new User();
$msg = '';

// الحصول على معرف المستخدم من الرابط
$editUserId = isset($_GET['id']) ? $_GET['id'] : $_SESSION['user_id'];
$userToEdit = $user->getUser($editUserId);

// التحقق من الصلاحية للتعديل
if ($_SESSION['user_role'] != 'admin' && $_SESSION['user_id'] != $editUserId) {
    header("Location: user_page.php");
    exit();
}

// تحديث بيانات المستخدم
if (isset($_POST['update'])) {
    $data = [
        'first_name' => $_POST['first_name'],
        'last_name' => $_POST['last_name'],
        'gender' => $_POST['gender'],
        'address' => $_POST['address'],
        'mobile' => $_POST['mobile'],
        'alternative_mobile' => $_POST['alternative_mobile']
    ];
    
    $result = $user->updateUser($editUserId, $data, $_FILES);
    
    if ($result === true) {
        $msg = "User updated successfully!";
        $userToEdit = $user->getUser($editUserId); // تحديث البيانات المعروضة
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
    <title>Edit User - User Management System</title>
</head>
<body>
    <div class="header">
        <h2>Edit User</h2>
        <a href="<?= $_SESSION['user_role'] == 'admin' ? 'admin_page.php' : 'user_page.php' ?>">Back</a>
    </div>
    
    <div class="container">
        <div class="profile-form">
            <h2>Edit User: <?= $userToEdit['first_name'] . ' ' . $userToEdit['last_name'] ?></h2>
            
            <?php if (!empty($msg)): ?>
                <p class="<?= strpos($msg, 'Error') === false ? 'success-message' : 'error-message' ?>"><?= $msg ?></p>
            <?php endif; ?>
            
            <form action="" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Profile Image:</label>
                    <?php if ($userToEdit['profile_image']): ?>
                        <img src="<?= $userToEdit['profile_image'] ?>" alt="Profile Image" width="100">
                    <?php endif; ?>
                    <input type="file" name="profile_image" accept=".jpg,.jpeg">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name:</label>
                        <input type="text" name="first_name" value="<?= $userToEdit['first_name'] ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Last Name:</label>
                        <input type="text" name="last_name" value="<?= $userToEdit['last_name'] ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" value="<?= $userToEdit['email'] ?>" disabled>
                    <small>Email cannot be changed</small>
                </div>
                
                <div class="form-group">
                    <label>Gender:</label>
                    <select name="gender" required>
                        <option value="Male" <?= $userToEdit['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= $userToEdit['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Address:</label>
                    <textarea name="address" required><?= $userToEdit['address'] ?></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Mobile:</label>
                        <input type="text" name="mobile" value="<?= $userToEdit['mobile'] ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Alternative Mobile:</label>
                        <input type="text" name="alternative_mobile" value="<?= $userToEdit['alternative_mobile'] ?>">
                    </div>
                </div>
                
                <button type="submit" name="update">Update User</button>
            </form>
        </div>
    </div>
</body>
</html>