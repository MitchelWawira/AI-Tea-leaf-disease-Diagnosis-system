<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "tea_crop_diagnosis");

if ($conn->connect_error) {
    die("Database connection failed");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        header("Location: ../frontend/login.html?error=Email and password are required");
        exit;
    }

    // ADMIN LOGIN (Hardcoded)
    if ($email === 'admin@teacropai.com' && $password === 'admin123') {
        $_SESSION['user_id'] = 999;
        $_SESSION['role'] = 'admin';
        $_SESSION['username'] = 'Admin';
        header("Location: ../frontend/admin_dashboard.php");
        exit;
    }

    // NORMAL USER LOGIN (Database Check)
    $stmt = $conn->prepare("SELECT id, fullname, email, password, role FROM register WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['fullname'];

            if ($user['role'] === 'admin') {
                header("Location: ../frontend/admin_dashboard.php");
                exit;
            } else {
                header("Location: ../frontend/dashboard.php");
                exit;
            }

        } else {
            header("Location: ../frontend/login.html?error=Incorrect password");
            exit;
        }

    } else {
        header("Location: ../frontend/login.html?error=User not found");
        exit;
    }

    $stmt->close();

} else {
    echo "Invalid request";
}

$conn->close();
?>