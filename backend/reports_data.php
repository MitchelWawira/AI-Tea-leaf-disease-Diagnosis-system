<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../frontend/login.html");
    exit;
}

$conn = new mysqli("localhost", "root", "", "tea_crop_diagnosis");

if ($conn->connect_error) {
    die("Database connection failed");
}

// Get disease distribution
$disease_query = "
    SELECT 
        dis.disease_name,
        COUNT(d.diagnosis_id) as count
    FROM diagnosis d
    JOIN disease dis ON d.disease_id = dis.disease_id
    GROUP BY dis.disease_name
    ORDER BY count DESC
";
$disease_result = $conn->query($disease_query);

$disease_labels = [];
$disease_counts = [];

while ($row = $disease_result->fetch_assoc()) {
    $disease_labels[] = $row['disease_name'];
    $disease_counts[] = $row['count'];
}

// Get total records
$total_query = "SELECT COUNT(*) as total FROM diagnosis";
$total_result = $conn->query($total_query);
$total_records = $total_result->fetch_assoc()['total'] ?? 0;

// Get total farmers
$farmer_query = "
    SELECT COUNT(DISTINCT user_id) as total 
    FROM diagnosis d 
    JOIN tealeafimage ti ON d.image_id = ti.image_id 
    JOIN farmer f ON ti.farmer_id = f.farmer_id
";
$farmer_result = $conn->query($farmer_query);
$total_farmers = $farmer_result->fetch_assoc()['total'] ?? 0;

// Get average confidence
$conf_query = "SELECT AVG(confidence_score) as avg_conf FROM diagnosis";
$conf_result = $conn->query($conf_query);
$avg_confidence = $conf_result->fetch_assoc()['avg_conf'] ?? 0;
$avg_confidence_percent = number_format($avg_confidence, 2);

// Get recent diagnoses
$recent_query = "
    SELECT 
        r.fullname,
        dis.disease_name,
        d.confidence_score,
        d.diagnosis_date
    FROM diagnosis d
    JOIN tealeafimage ti ON d.image_id = ti.image_id
    JOIN farmer f ON ti.farmer_id = f.farmer_id
    JOIN register r ON f.user_id = r.id
    JOIN disease dis ON d.disease_id = dis.disease_id
    ORDER BY d.diagnosis_date DESC
    LIMIT 10
";
$recent_result = $conn->query($recent_query);

$conn->close();
?>