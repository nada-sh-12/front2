<?php
require_once 'User.php';
session_start();

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user = new User();
$currentUser = $user->getUser($_SESSION['user_id']);
$msg = '';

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

    $result = $user->updateUser($_SESSION['user_id'], $data, $_FILES);

    if ($result === true) {
        $msg = "Profile updated successfully!";
        $currentUser = $user->getUser($_SESSION['user_id']); // إعادة تحميل البيانات بعد التحديث

        // تحديث بيانات الجلسة بعد التحديث
        $_SESSION['user_name'] = $currentUser['first_name'] . ' ' . $currentUser['last_name'];
        if (!empty($currentUser['profile_image'])) {
            $_SESSION['profile_image'] = $currentUser['profile_image'];
        }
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
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - User Management System</title>
    <link rel="stylesheet" href="styles/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #c9d6ff;
            margin: 0;
            padding: 20px;
        }

        .header {
            background: #fff;
            color: #000;
            padding: 15px;
            text-align: center;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .header a {
            color: #7494ec;
            float: right;
            text-decoration: none;
        }

        .container {
            display: flex;
            gap: 20px;
        }

        .profile-left {
            width: 30%;
            text-align: center;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .profile-left img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
            border: 3px solid #ddd;
        }

        .profile-right {
            width: 70%;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button {
            background: #7494ec;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 15px;
        }

        .success-message {
            color: green;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .error-message {
            color: red;
            margin-bottom: 15px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h2>
        <a href="?logout=true">Logout</a>
    </div>

    <div class="container">
        <!-- القسم الأيسر للصورة -->
        <div class="profile-left">
            <h3>Profile Picture</h3>
            <img src="<?= !empty($currentUser['profile_image']) && file_exists($currentUser['profile_image']) ? htmlspecialchars($currentUser['profile_image']) : 'images/default-avatar.png' ?>" alt="Profile Image">
            <form id="profileForm" action="" method="post" enctype="multipart/form-data">
                <input type="file" name="profile_image" accept=".jpg,.jpeg,.png,.gif">
        </div>

        <!-- القسم الأيمن للمعلومات -->
        <div class="profile-right">
            <h3>Your Information</h3>
            <?php if (!empty($msg)): ?>
                <p class="<?= strpos($msg, 'Error') === false ? 'success-message' : 'error-message' ?>"><?= $msg ?></p>
            <?php endif; ?>

            <div class="form-group">
                <label>First Name:</label>
                <input type="text" name="first_name" value="<?= htmlspecialchars($currentUser['first_name']) ?>" required>
            </div>

            <div class="form-group">
                <label>Last Name:</label>
                <input type="text" name="last_name" value="<?= htmlspecialchars($currentUser['last_name']) ?>" required>
            </div>

            <div class="form-group">
                <label>Email:</label>
                <input type="email" value="<?= htmlspecialchars($currentUser['email']) ?>" disabled>
            </div>

            <div class="form-group">
                <label>Gender:</label>
                <select name="gender" required>
                    <option value="Male" <?= $currentUser['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= $currentUser['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
            </div>

            <div class="form-group">
                <label>Address:</label>
                <textarea name="address" required><?= htmlspecialchars($currentUser['address']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Mobile:</label>
                <input type="text" name="mobile" value="<?= htmlspecialchars($currentUser['mobile']) ?>" required>
            </div>

            <div class="form-group">
                <label>Alternative Mobile:</label>
                <input type="text" name="alternative_mobile" value="<?= htmlspecialchars($currentUser['alternative_mobile']) ?>">
            </div>

            <button type="submit" name="update">Update Profile</button>
            </form>
        </div>
    </div>

</body>

</html>