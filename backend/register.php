<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "tea_crop_diagnosis");

if ($conn->connect_error) {
    die("Database connection failed");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullname = $_POST['fullname'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    // Validate input
    if (empty($fullname) || empty($phone) || empty($email) || empty($password) || empty($confirm)) {
        header("Location: ../frontend/register.html?error=All fields are required");
        exit;
    }

    // Check if passwords match
    if ($password !== $confirm) {
        header("Location: ../frontend/register.html?error=Passwords do not match");
        exit;
    }

    // Check if email exists
    $check = $conn->prepare("SELECT id FROM register WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        header("Location: ../frontend/register.html?error=Email already exists. Please use another email.");
        exit;
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert into register table
    $stmt = $conn->prepare("
        INSERT INTO register (fullname, phone, email, password)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param("ssss", $fullname, $phone, $email, $hashed_password);

    if ($stmt->execute()) {

        $user_id = $conn->insert_id;

        $stmt2 = $conn->prepare("
            INSERT INTO farmer (user_id, full_name, phone, location)
            VALUES (?, ?, ?, '')
        ");

        $stmt2->bind_param("iss", $user_id, $fullname, $phone);
        $stmt2->execute();

        // Success - redirect to login with success message
        header("Location: ../frontend/login.html?success=Registration successful! Please login.");
        exit;

    } else {
        header("Location: ../frontend/register.html?error=Registration failed. Try again.");
        exit;
    }

    $stmt->close();

} else {
    echo "Invalid request method";
}

$conn->close();
?>