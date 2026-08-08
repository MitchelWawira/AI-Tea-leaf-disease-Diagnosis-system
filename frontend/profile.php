<?php
// Start session to access user data
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

// Database connection
$conn = new mysqli("localhost", "root", "", "tea_crop_diagnosis");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Check if farmer record exists, if not create one
$stmt = $conn->prepare("SELECT full_name, phone, location FROM farmer WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Get user data from register table
    $get_user = $conn->prepare("SELECT fullname, phone FROM register WHERE id = ?");
    $get_user->bind_param("i", $user_id);
    $get_user->execute();
    $user_result = $get_user->get_result();
    $user_data = $user_result->fetch_assoc();
    $get_user->close();
    
    // Create farmer record
    $insert = $conn->prepare("INSERT INTO farmer (user_id, full_name, phone, location) VALUES (?, ?, ?, '')");
    $insert->bind_param("iss", $user_id, $user_data['fullname'], $user_data['phone']);
    $insert->execute();
    $insert->close();
    
    // Fetch again
    $stmt = $conn->prepare("SELECT full_name, phone, location FROM farmer WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
}

$farmer = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="../styles/styles.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #02120b;
            color: #e6f5ec;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .profile-container {
            background: #063d2c;
            padding: 40px;
            border-radius: 12px;
            width: 400px;
            max-width: 90%;
            box-shadow: 0 0 25px rgba(0, 255, 155, 0.15);
        }
        .profile-container h2 {
            color: #4ade80;
            text-align: center;
            margin-bottom: 25px;
        }
        .profile-container label {
            display: block;
            margin: 15px 0 5px;
            color: #a7f3d0;
            font-size: 14px;
        }
        .profile-container input {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 6px;
            background: #0b5d3b;
            color: white;
            box-sizing: border-box;
        }
        .profile-container input:focus {
            outline: 2px solid #4ade80;
        }
        .profile-container .btn {
            width: 100%;
            padding: 10px;
            margin-top: 20px;
            background: #16a34a;
            border: none;
            border-radius: 6px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .profile-container .btn:hover {
            background: #22c55e;
        }
        .profile-container .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #4ade80;
            text-decoration: none;
            font-size: 14px;
        }
        .profile-container .back-link:hover {
            opacity: 0.7;
        }
        .message {
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
            font-size: 14px;
        }
        .message-success {
            background: #064e3b;
            color: #4ade80;
            border: 1px solid #4ade80;
        }
        .message-error {
            background: #4a0e0e;
            color: #ef4444;
            border: 1px solid #ef4444;
        }
    </style>
</head>
<body>

<div class="profile-container">
    <h2>My Profile</h2>

    <!-- Display success or error messages -->
    <?php if (isset($_GET['success'])): ?>
        <div class="message message-success">Profile updated successfully!</div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <div class="message message-error"><?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <!-- Profile Update Form -->
    <form action="../backend/update_profile.php" method="POST">
        <label>Full Name</label>
        <input type="text" name="full_name" value="<?php echo htmlspecialchars($farmer['full_name'] ?? ''); ?>" required>

        <label>Phone Number</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($farmer['phone'] ?? ''); ?>" required>

        <label>Location (Optional)</label>
        <input type="text" name="location" value="<?php echo htmlspecialchars($farmer['location'] ?? ''); ?>" placeholder="e.g., Kericho, Kenya">

        <button type="submit" class="btn">Update Profile</button>
    </form>

    <a href="dashboard.php" class="back-link">Back to Dashboard</a>
</div>

</body>
</html>