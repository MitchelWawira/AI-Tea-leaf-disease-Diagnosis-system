<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    include '../backend/upload.php';
    exit;
}

// Handle logout
if (isset($_GET['logout'])) {
    include '../backend/logout.php';
    exit;
}

// Check flags
$show_uploaded = isset($_SESSION['uploaded']) && $_SESSION['uploaded'] === true;
$show_result = isset($_SESSION['result']) && !empty($_SESSION['result']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tea AI Assistant</title>
    <link rel="stylesheet" href="../styles/styles.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #02120b;
            color: #e6f5ec;
            display: flex;
            height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #022c22;
            padding: 20px;
            border-right: 1px solid #064e3b;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar h2 {
            margin-bottom: 10px;
        }

        .sidebar p {
            font-size: 14px;
            color: #a7f3d0;
        }

        .sidebar a {
            color: #4ade80;
            text-decoration: none;
            display: block;
            padding: 10px 0;
        }

        .sidebar a:hover {
            opacity: 0.7;
        }

        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            padding: 15px 30px;
            border-bottom: 1px solid #064e3b;
        }

        .chat-container {
            flex: 1;
            overflow-y: auto;
            padding: 30px;
            max-width: 800px;
            margin: auto;
            width: 100%;
        }

        .message {
            margin: 15px 0;
            padding: 14px;
            border-radius: 12px;
            max-width: 75%;
            white-space: pre-line;
        }

        .user {
            background: #064e3b;
            margin-left: auto;
        }

        .ai {
            background: #033a2c;
        }

        .error {
            background: #4a0e0e;
            border: 1px solid #8b0000;
        }

        .input-area {
            padding: 15px;
            border-top: 1px solid #064e3b;
        }

        .input-box {
            max-width: 800px;
            margin: auto;
            display: flex;
            gap: 10px;
            background: #033a2c;
            padding: 10px;
            border-radius: 12px;
        }

        input[type="file"] {
            flex: 1;
            border: none;
            background: transparent;
            color: white;
        }

        button {
            background: #16a34a;
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #22c55e;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <div>
        <h2>Tea AI</h2>
        <p>Welcome!</p>
        <p>This system helps detect tea diseases using AI.</p>
        <hr style="border: 0.5px solid #064e3b; margin: 20px 0;">
        <a href="index.html" class="home-link">Home</a>
        <a href="profile.php">My Profile</a>
    </div>
    <div>
        <a href="?logout=1">Logout</a>
    </div>
</div>

<div class="main">

    <div class="navbar">
        AI Assistant
    </div>

    <div class="chat-container">

        <?php
        // Show "Image uploaded" message if set
        if ($show_uploaded) {
            echo '<div class="message user">Image uploaded</div>';
            unset($_SESSION['uploaded']);
        }

        // Display AI result if available
        if ($show_result) {
            $result = $_SESSION['result'];
            
            echo '<div class="message ai">';
            echo ' Disease: ' . htmlspecialchars($result['disease']) . "\n";
            echo ' Confidence: ' . number_format($result['confidence'], 2) . "%\n";
            echo ' Treatment: ' . htmlspecialchars($result['treatment']);
            echo '</div>';
            
            unset($_SESSION['result']);
        }

        // Display error if any
        if (isset($_SESSION['error'])) {
            echo '<div class="message ai error">' . htmlspecialchars($_SESSION['error']) . '</div>';
            unset($_SESSION['error']);
        }
        ?>

    </div>

    <div class="input-area">
        <form class="input-box" enctype="multipart/form-data" method="POST" action="">
            <input type="file" name="image" required>
            <button type="submit">Analyze</button>
        </form>
    </div>

</div>

</body>
</html>