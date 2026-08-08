<?php
// Check if session is already started before starting it
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

// Database connection
$conn = new mysqli("localhost", "root", "", "tea_crop_diagnosis");

if ($conn->connect_error) {
    $_SESSION['error'] = "Database connection failed";
    header("Location: ../frontend/dashboard.php");
    exit;
}
// CHECK IF FARMER RECORD EXISTS
$check_farmer = $conn->prepare("SELECT farmer_id FROM farmer WHERE user_id = ?");
$check_farmer->bind_param("i", $user_id);
$check_farmer->execute();
$farmer_result = $check_farmer->get_result();

if ($farmer_result->num_rows === 0) {
    $get_user = $conn->prepare("SELECT fullname, phone FROM register WHERE id = ?");
    $get_user->bind_param("i", $user_id);
    $get_user->execute();
    $user_result = $get_user->get_result();
    $user_data = $user_result->fetch_assoc();
    $get_user->close();
    
    $insert_farmer = $conn->prepare("INSERT INTO farmer (user_id, full_name, phone, location) VALUES (?, ?, ?, '')");
    $insert_farmer->bind_param("iss", $user_id, $user_data['fullname'], $user_data['phone']);
    $insert_farmer->execute();
    $insert_farmer->close();
}
$check_farmer->close();

$get_farmer = $conn->prepare("SELECT farmer_id FROM farmer WHERE user_id = ?");
$get_farmer->bind_param("i", $user_id);
$get_farmer->execute();
$farmer_result = $get_farmer->get_result();
$farmer_row = $farmer_result->fetch_assoc();
$farmer_id = $farmer_row['farmer_id'];
$get_farmer->close();
// HANDLE FILE UPLOAD
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {

    $target_dir = "../uploads/";
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $allowed_types = ["jpg", "jpeg", "png", "gif"];
    if (!in_array($imageFileType, $allowed_types)) {
        $_SESSION['error'] = "Only JPG, JPEG, PNG & GIF files are allowed";
        header("Location: ../frontend/dashboard.php");
        exit;
    }

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {

        $_SESSION['uploaded'] = true;

        // Insert into tealeafimage
        $stmt = $conn->prepare("INSERT INTO tealeafimage (farmer_id, image_path) VALUES (?, ?)");
        $stmt->bind_param("is", $farmer_id, $target_file);
        $stmt->execute();
        $image_id = $conn->insert_id;
        $stmt->close();

        // Run Python prediction
        $python_script = "../predict.py";
        $python_path = "C:\\Users\\wathe\\anaconda3\\python.exe";
        
        $command = escapeshellcmd("$python_path $python_script " . realpath($target_file) . " 2>&1");
        $output = shell_exec($command);
        
        $result = explode("|", trim($output));
        //get class name and confidence separately

        if (count($result) === 2) {
            $predicted_class_name = trim($result[0]);
            $confidence = (float)$result[1];
            
            // REJECT UNKNOWN OR LOW CONFIDENCE PREDICTIONs
            if ($predicted_class_name === "Unknown" || $confidence < 60.00) {
                $_SESSION['error'] = "Unable to identify this image. Please upload a clear tea leaf image.";
                unset($_SESSION['uploaded']);
                $conn->close();
                header("Location: ../frontend/dashboard.php");
                exit;
            }
            
            // Check if disease exists in database
            $check_disease = $conn->prepare("SELECT disease_id FROM disease WHERE disease_name = ?");
            $check_disease->bind_param("s", $predicted_class_name);
            $check_disease->execute();
            $disease_result = $check_disease->get_result();
            
            if ($disease_result->num_rows === 0) {
                // Disease doesn't exist - insert it
                $insert_disease = $conn->prepare("INSERT INTO disease (disease_name, description) VALUES (?, 'Detected by AI')");
                $insert_disease->bind_param("s", $predicted_class_name);
                $insert_disease->execute();
                $disease_id = $conn->insert_id;
                $insert_disease->close();
            } else {
                $disease_row = $disease_result->fetch_assoc();
                $disease_id = $disease_row['disease_id'];
            }
            $check_disease->close();

            // Insert into diagnosis
            $stmt = $conn->prepare("INSERT INTO diagnosis (image_id, disease_id, confidence_score) VALUES (?, ?, ?)");
            $stmt->bind_param("iid", $image_id, $disease_id, $confidence);
            $stmt->execute();
            $stmt->close();

            // Get treatment
            $stmt = $conn->prepare("SELECT treatment_description FROM treatment WHERE disease_id = ?");
            $stmt->bind_param("i", $disease_id);
            $stmt->execute();
            $treatment_result = $stmt->get_result();
            
            if ($treatment_result->num_rows === 0) {
                $default_treatment = "No specific treatment available. Please consult an agricultural expert.";
                $insert_treatment = $conn->prepare("INSERT INTO treatment (disease_id, treatment_description) VALUES (?, ?)");
                $insert_treatment->bind_param("is", $disease_id, $default_treatment);
                $insert_treatment->execute();
                $insert_treatment->close();
                $treatment = $default_treatment;
            } else {
                $treatment_row = $treatment_result->fetch_assoc();
                $treatment = $treatment_row['treatment_description'];
            }
            $stmt->close();

            $_SESSION['result'] = [
                'disease' => $predicted_class_name,
                'confidence' => $confidence,
                'treatment' => $treatment
            ];

        } else {
            $_SESSION['error'] = "AI prediction failed. Output: " . $output;
        }

        $conn->close();

    } else {
        $_SESSION['error'] = "Failed to upload image";
    }

} else {
    $_SESSION['error'] = "No image uploaded";
}

header("Location: ../frontend/dashboard.php");
exit;
?>