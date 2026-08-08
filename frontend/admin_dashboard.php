<?php
// Start session to access user data
session_start();

// Check if user is logged in AND has admin role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit;
}

// Database connection
$conn = new mysqli("localhost", "root", "", "tea_crop_diagnosis");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Handle Delete Request
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $diagnosis_id = intval($_GET['delete']);
    
    // Get image path before deleting
    $img_query = "SELECT image_path FROM diagnosis d JOIN tealeafimage ti ON d.image_id = ti.image_id WHERE d.diagnosis_id = $diagnosis_id";
    $img_result = $conn->query($img_query);
    if ($img_result && $img_result->num_rows > 0) {
        $img_row = $img_result->fetch_assoc();
        $image_path = $img_row['image_path'];
        // Delete image file if exists
        if (!empty($image_path) && file_exists("../" . $image_path)) {
            unlink("../" . $image_path);
        }
    }
    
    // Delete diagnosis record
    $delete_query = "DELETE FROM diagnosis WHERE diagnosis_id = $diagnosis_id";
    if ($conn->query($delete_query)) {
        $_SESSION['admin_message'] = "Record deleted successfully!";
    } else {
        $_SESSION['admin_error'] = "Failed to delete record: " . $conn->error;
    }
    
    header("Location: admin_dashboard.php");
    exit;
}

// Fetch all diagnosis records with farmer details
$query = "
    SELECT 
        d.diagnosis_id,
        r.id as user_id,
        r.fullname,
        r.email,
        r.phone,
        f.location,
        ti.image_path,
        dis.disease_name,
        d.confidence_score,
        t.treatment_description,
        d.diagnosis_date
    FROM diagnosis d
    JOIN tealeafimage ti ON d.image_id = ti.image_id
    JOIN farmer f ON ti.farmer_id = f.farmer_id
    JOIN register r ON f.user_id = r.id
    JOIN disease dis ON d.disease_id = dis.disease_id
    LEFT JOIN treatment t ON dis.disease_id = t.disease_id
    ORDER BY d.diagnosis_date DESC
";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../styles/styles.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #02120b;
            color: #e6f5ec;
            padding: 30px;
        }

        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .admin-header h1 {
            color: #4ade80;
            font-size: 28px;
        }

        .admin-header .logout-btn {
            color: #4ade80;
            text-decoration: none;
            padding: 8px 20px;
            border: 1px solid #4ade80;
            border-radius: 6px;
            transition: 0.3s;
            font-size: 14px;
        }

        .admin-header .logout-btn:hover {
            background: #4ade80;
            color: #02120b;
        }

        .subtitle {
            color: #a7f3d0;
            font-size: 16px;
            margin-bottom: 25px;
            opacity: 0.8;
        }

        .message {
            padding: 12px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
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

        .table-wrapper {
            background: #063d2c;
            border-radius: 12px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 0 25px rgba(0, 255, 155, 0.08);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .table-header .record-count {
            color: #a7f3d0;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            min-width: 900px;
        }

        thead th {
            background: #0b5d3b;
            color: #4ade80;
            padding: 12px 12px;
            text-align: left;
            font-weight: 600;
            white-space: nowrap;
            position: sticky;
            top: 0;
        }

        tbody td {
            padding: 10px 12px;
            border-bottom: 1px solid #0b5d3b;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #0b5d3b;
        }

        .confidence-high {
            color: #4ade80;
            font-weight: bold;
        }

        .confidence-medium {
            color: #fbbf24;
            font-weight: bold;
        }

        .confidence-low {
            color: #ef4444;
            font-weight: bold;
        }

        .image-preview {
            max-width: 55px;
            max-height: 55px;
            border-radius: 6px;
            cursor: pointer;
            object-fit: cover;
            border: 1px solid #0b5d3b;
            transition: 0.2s;
        }

        .image-preview:hover {
            opacity: 0.8;
            transform: scale(1.05);
        }

        .no-image {
            color: #6b7280;
            font-size: 12px;
        }

        .btn-delete {
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            transition: 0.3s;
        }

        .btn-delete:hover {
            background: #b91c1c;
            transform: scale(1.05);
        }

        .no-records {
            text-align: center;
            padding: 50px 20px;
            opacity: 0.7;
        }

        .no-records p {
            font-size: 16px;
        }

        .no-records .hint {
            font-size: 13px;
            opacity: 0.6;
            margin-top: 8px;
        }

        .admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #063d2c;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            border: 1px solid #0b5d3b;
        }

        .stat-card .number {
            font-size: 32px;
            color: #4ade80;
            font-weight: bold;
        }

        .stat-card .label {
            color: #a7f3d0;
            font-size: 14px;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .admin-header h1 {
                font-size: 22px;
            }

            table {
                font-size: 12px;
                min-width: 700px;
            }

            thead th,
            tbody td {
                padding: 8px 8px;
            }

            .image-preview {
                max-width: 40px;
                max-height: 40px;
            }

            .btn-delete {
                font-size: 11px;
                padding: 4px 10px;
            }

            .admin-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
    <script>
        function confirmDelete(id, name) {
            return confirm("Are you sure you want to delete the record for " + name + "? This action cannot be undone.");
        }
    </script>
</head>
<body>

<div class="admin-container">

    <!-- Header -->
    <div class="admin-header">
        <h1>Admin Dashboard</h1>
        <div style="display: flex; gap: 12px; align-items: center;">
        <a href="reports.php" style="color: #4ade80; text-decoration: none; padding: 8px 20px; border: 1px solid #4ade80; border-radius: 6px; transition: 0.3s;">Reports</a>
        <a href="../backend/logout.php" class="logout-btn">Logout</a>
    </div>
</div>

    <p class="subtitle">Tea Leaf Disease Detection Records</p>

    <!-- Statistics -->
    <?php 
    $total_records = 0;
    $unique_farmers = 0;
    $disease_counts = [];

    if ($result && $result->num_rows > 0) {
        $total_records = $result->num_rows;
        $farmers = [];
        $result->data_seek(0);
        while ($row = $result->fetch_assoc()) {
            if (!in_array($row['user_id'], $farmers)) {
                $farmers[] = $row['user_id'];
            }
            $disease = $row['disease_name'];
            if (isset($disease_counts[$disease])) {
                $disease_counts[$disease]++;
            } else {
                $disease_counts[$disease] = 1;
            }
        }
        $unique_farmers = count($farmers);
        $result->data_seek(0);
    }
    ?>

    <div class="admin-stats">
        <div class="stat-card">
            <div class="number"><?php echo $total_records; ?></div>
            <div class="label">Total Records</div>
        </div>
        <div class="stat-card">
            <div class="number"><?php echo $unique_farmers; ?></div>
            <div class="label">Unique Farmers</div>
        </div>
        <div class="stat-card">
            <div class="number"><?php echo count($disease_counts); ?></div>
            <div class="label">Diseases Detected</div>
        </div>
    </div>

    <!-- Messages -->
    <?php if (isset($_SESSION['admin_message'])): ?>
        <div class="message message-success">
            <?php echo htmlspecialchars($_SESSION['admin_message']); ?>
        </div>
        <?php unset($_SESSION['admin_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['admin_error'])): ?>
        <div class="message message-error">
            <?php echo htmlspecialchars($_SESSION['admin_error']); ?>
        </div>
        <?php unset($_SESSION['admin_error']); ?>
    <?php endif; ?>

    <!-- Table -->
    <div class="table-wrapper">

        <div class="table-header">
            <span class="record-count">
                <?php 
                if ($result && $result->num_rows > 0) {
                    echo "Total Records: " . $result->num_rows;
                } else {
                    echo "No records found";
                }
                ?>
            </span>
        </div>

        <?php if ($result && $result->num_rows > 0): ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Farmer Name</th>
                    <th>Email</th>
                    <th>Location</th>
                    <th>Tea Leaf Image</th>
                    <th>Disease Detected</th>
                    <th>Confidence</th>
                    <th>Treatment</th>
                    <th>Diagnosis Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): 
                    $confidence = $row['confidence_score'];
                    
                    if ($confidence >= 80) {
                        $confidence_class = 'confidence-high';
                    } elseif ($confidence >= 60) {
                        $confidence_class = 'confidence-medium';
                    } else {
                        $confidence_class = 'confidence-low';
                    }
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['diagnosis_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['location'] ?: '—'); ?></td>
                    <td>
                        <?php if (!empty($row['image_path'])): ?>
                            <img src="<?php echo htmlspecialchars($row['image_path']); ?>" 
                                 alt="Tea Leaf" 
                                 class="image-preview"
                                 onclick="window.open(this.src, '_blank')"
                                 title="Click to enlarge">
                        <?php else: ?>
                            <span class="no-image">No image</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['disease_name']); ?></td>
                    <td class="<?php echo $confidence_class; ?>">
                        <?php echo number_format($confidence, 0); ?>%
                    </td>
                    <td><?php echo htmlspecialchars($row['treatment_description'] ?? 'No treatment available'); ?></td>
                    <td><?php echo date('Y-m-d H:i:s', strtotime($row['diagnosis_date'])); ?></td>
                    <td>
                        <a href="?delete=<?php echo $row['diagnosis_id']; ?>" 
                           class="btn-delete" 
                           onclick="return confirmDelete(<?php echo $row['diagnosis_id']; ?>, '<?php echo addslashes($row['fullname']); ?>')">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <?php else: ?>

        <div class="no-records">
            <p>No disease detection records found.</p>
            <p class="hint">Records will appear here when users upload images for diagnosis.</p>
        </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>