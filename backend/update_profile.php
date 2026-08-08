<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $location = $_POST['location'] ?? '';

    // Validate input
    if (empty($full_name) || empty($phone)) {
        header("Location: ../frontend/profile.php?error=" . urlencode("Name and phone are required"));
        exit;
    }
    // Database connection
    $conn = new mysqli("localhost", "root", "", "tea_crop_diagnosis");

    if ($conn->connect_error) {
        header("Location: ../frontend/profile.php?error=" . urlencode("Database connection failed"));
        exit;
    }

    // Update farmer profile
    $stmt = $conn->prepare("UPDATE farmer SET full_name = ?, phone = ?, location = ? WHERE user_id = ?");
    $stmt->bind_param("sssi", $full_name, $phone, $location, $user_id);

    if ($stmt->execute()) {
        header("Location: ../frontend/profile.php?success=1");
    } else {
        header("Location: ../frontend/profile.php?error=" . urlencode("Failed to update profile"));
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../frontend/profile.php");
}
exit;
?>