<?php
require_once 'User.php';
session_start();
// التحقق من تسجيل الدخول وأن المستخدم مسؤول
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$user = new User();
$users = $user->getAllUsers();
$msg = '';

// حذف مستخدم
if (isset($_GET['delete'])) {
    $result = $user->deleteUser($_GET['delete']);
    
    if ($result === true) {
        $msg = "User deleted successfully!";
        $users = $user->getAllUsers(); // تحديث قائمة المستخدمين
    } else {
        $msg = $result;
    }
}

// تسجيل الخروج
if (isset($_GET['logout'])) {
    $user->logout();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="CONTENT-TYPE" content="text/html; charset=UTF-8">
    <link rel="stylesheet" href="styles/style.css"/>
    <title>Admin Panel - User Management System</title>
</head>
<body>
    <div class="header">
        <h2>Admin Panel - Welcome, <?= $_SESSION['user_name'] ?></h2>
        <a href="?logout=true">Logout</a>
    </div>
    
    <div class="container">
        <?php if (!empty($msg)): ?>
            <p class="<?= strpos($msg, 'Error') === false ? 'success-message' : 'error-message' ?>"><?= $msg ?></p>
        <?php endif; ?>
        
        <h2>All Users</h2>
        
        <table class="users-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Mobile</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td>
                        <?php if ($u['profile_image']): ?>
                            <img src="<?= $u['profile_image'] ?>" alt="Profile Image" width="50">
                        <?php else: ?>
                            No Image
                        <?php endif; ?>
                    </td>
                    <td><?= $u['first_name'] . ' ' . $u['last_name'] ?></td>
                    <td><?= $u['email'] ?></td>
                    <td><?= $u['gender'] ?></td>
                    <td><?= $u['mobile'] ?></td>
                    <td><?= $u['role'] ?></td>
                    <td>
                        <a href="edit_user.php?id=<?= $u['id'] ?>">Edit</a>
                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                            <a href="?delete=<?= $u['id'] ?>" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                        <?php else: ?>
                            <span class="disabled">Delete</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>