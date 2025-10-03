<?php
class User
{
    private $db;
    private $table = "users";

    public function __construct()
    {
        $this->db = new mysqli("localhost", "root", "", "users_db");

        if ($this->db->connect_error) {
            die("Connection failed: " . $this->db->connect_error);
        }
    }
//تسجيل مستخدم جديد
    public function register($first_name, $last_name, $email, $password, $gender, $address, $mobile, $alternative_mobile, $file)
    {    // تشفير الباسوورد
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // رفع الصورة
        $profile_image = null;
        if ($file && isset($file['profile_image']) && $file['profile_image']['error'] == 0) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($file['profile_image']['type'], $allowedTypes) && $file['profile_image']['size'] <= 2 * 1024 * 1024) { // 2MB
                $targetDir = "uploads/";
                // التأكد من وجود مجلد uploads
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }
                $profile_image = $targetDir . uniqid() . '_' . basename($file['profile_image']['name']);
                move_uploaded_file($file['profile_image']['tmp_name'], $profile_image);
            }
        }



        // استعلام SQL
        $stmt = "INSERT INTO {$this->table} 
            (first_name, last_name, email, password, gender, address, mobile, alternative_mobile, profile_image) 
            VALUES ('$first_name', '$last_name', '$email', '$hashedPassword', '$gender', '$address', '$mobile', '$alternative_mobile', '$profile_image')";

        if ($this->db->query($stmt) === TRUE) {
            return true;
        } else {
            return "Error: " . $this->db->error;
        }
    }




//تسجيل دخول
    public function login($email, $password)
    {
        $email = $email;

        $stmt = "SELECT * FROM {$this->table} WHERE email = '$email'";
        $result = $this->db->query($stmt);

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['profile_image'] = $user['profile_image'];

                return true;
            } else {
                return "Invalid password!";
            }
        } else {
            return "Email not found!";
        }
    }



//عرض مستخدم وحد
    public function getUser($id)
    {
        $stmt = "SELECT * FROM {$this->table} WHERE id = $id";
        $result = $this->db->query($stmt);
        return $result->fetch_assoc();
    }

    public function updateUser($id, $data, $files)
    {
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "$key = '$value'";
        }

        if (!empty($files['profile_image']['name'])) {
            $targetDir = "uploads/";
            $targetFile = $targetDir . basename($files["profile_image"]["name"]);
            move_uploaded_file($files["profile_image"]["tmp_name"], $targetFile);
            $set[] = "profile_image = '$targetFile'";
        }

        $stmt = "UPDATE {$this->table} SET " . implode(", ", $set) . " WHERE id = $id";

        if ($this->db->query($stmt) === TRUE) {
            return true;
        } else {
            return "Error updating record: " . $this->db->error;
        }
    }


    //تسجيل خروج
    public function logout()
    {
        session_destroy();
        header("Location: login.php");
        exit();
    }


    
    // عرض جميع المستخدمين (للمسؤول فقط)
    public function getAllUsers()
    {
        $query = "SELECT * FROM users";
        $result = $this->db->query($query);
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        return $users;
    }



    //حذف مستخدم
    public function deleteUser($id)
    {
        $id = (int) $id;
        $query = "DELETE FROM users WHERE id=$id";
        if ($this->db->query($query)) {
            return true;
        } else {
            return "Error: " . $this->db->error;
        }
    }
}
