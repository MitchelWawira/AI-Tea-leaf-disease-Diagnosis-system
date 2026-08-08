<?php
include '../backend/reports_data.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports Dashboard</title>
    <link rel="stylesheet" href="../styles/styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7fa;
            color: #1a3c34;
            padding: 30px;
        }

        .reports-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header */
        .reports-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 20px 30px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .reports-header h1 {
            font-size: 24px;
            font-weight: 600;
            color: #1a3c34;
        }

        .reports-header .back-btn {
            color: #1a3c34;
            text-decoration: none;
            padding: 8px 20px;
            border: 1px solid #d0d7de;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .reports-header .back-btn:hover {
            background: #1a3c34;
            color: white;
            border-color: #1a3c34;
        }

        /* Stats Grid */
        .reports-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .reports-stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            border-left: 4px solid #4ade80;
        }

        .reports-stat-card .number {
            font-size: 32px;
            font-weight: 700;
            color: #1a3c34;
        }

        .reports-stat-card .label {
            color: #6b7a8f;
            font-size: 14px;
            margin-top: 5px;
        }

        /* Chart Section */
        .reports-chart-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            text-align: center;
        }

        .reports-chart-section h2 {
            font-size: 18px;
            font-weight: 600;
            color: #1a3c34;
            margin-bottom: 20px;
        }

        .reports-chart-wrapper {
            max-width: 450px;
            margin: 0 auto;
        }

        .reports-chart-wrapper canvas {
            max-height: 320px;
            max-width: 320px;
            margin: 0 auto;
            display: block;
        }

        /* Table Section */
        .reports-table-wrapper {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            overflow-x: auto;
        }

        .reports-table-wrapper h2 {
            font-size: 18px;
            font-weight: 600;
            color: #1a3c34;
            margin-bottom: 15px;
        }

        .reports-table-wrapper table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .reports-table-wrapper th {
            background: #f0f4f8;
            color: #1a3c34;
            padding: 12px 14px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
        }

        .reports-table-wrapper td {
            padding: 12px 14px;
            border-bottom: 1px solid #eef2f6;
            color: #1a3c34;
        }

        .reports-table-wrapper tr:hover {
            background: #f6f9fc;
        }

        .reports-confidence-high {
            color: #16a34a;
            font-weight: 600;
        }

        .reports-confidence-medium {
            color: #d97706;
            font-weight: 600;
        }

        .reports-confidence-low {
            color: #dc2626;
            font-weight: 600;
        }

        .no-records {
            color: #6b7a8f;
            text-align: center;
            padding: 30px;
            font-size: 15px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .reports-stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .reports-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
        }

        @media (max-width: 480px) {
            .reports-stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            .reports-stat-card {
                padding: 15px;
            }

            .reports-stat-card .number {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

<div class="reports-container">

    <!-- Header -->
    <div class="reports-header">
        <h1>Reports Dashboard</h1>
        <div style="display: flex; gap: 12px; align-items: center;">
            <button onclick="downloadPDF()" style="background: #1a3c34; color: white; border: none; padding: 8px 18px; border-radius: 6px; cursor: pointer; font-size: 14px;">
                Download PDF
            </button>
            <a href="admin_dashboard.php" class="back-btn"> Back to Dashboard</a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="reports-stats-grid">
        <div class="reports-stat-card">
            <div class="number"><?php echo $total_records; ?></div>
            <div class="label">Total Diagnoses</div>
        </div>
        <div class="reports-stat-card">
            <div class="number"><?php echo $total_farmers; ?></div>
            <div class="label">Total Farmers</div>
        </div>
        <div class="reports-stat-card">
            <div class="number"><?php echo $avg_confidence_percent; ?>%</div>
            <div class="label">Average Confidence</div>
        </div>
        <div class="reports-stat-card">
            <div class="number"><?php echo count($disease_labels); ?></div>
            <div class="label">Disease Types</div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="reports-chart-section">
        <h2>Disease Distribution</h2>
        <div class="reports-chart-wrapper">
            <canvas id="diseasePieChart"></canvas>
        </div>
    </div>

    <!-- Table Section -->
    <div class="reports-table-wrapper">
        <h2>Recent Diagnoses</h2>
        <?php if ($recent_result && $recent_result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Farmer</th>
                    <th>Disease</th>
                    <th>Confidence</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $recent_result->fetch_assoc()): 
                    $confidence = $row['confidence_score'];
                    if ($confidence >= 80) {
                        $conf_class = 'reports-confidence-high';
                    } elseif ($confidence >= 60) {
                        $conf_class = 'reports-confidence-medium';
                    } else {
                        $conf_class = 'reports-confidence-low';
                    }
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($row['disease_name']); ?></td>
                    <td class="<?php echo $conf_class; ?>"><?php echo number_format($confidence, 2); ?>%</td>
                    <td><?php echo date('Y-m-d H:i', strtotime($row['diagnosis_date'])); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p class="no-records">No diagnoses found yet.</p>
        <?php endif; ?>
    </div>

</div>

<!-- Chart.js -->
<script>
const pieCtx = document.getElementById('diseasePieChart').getContext('2d');
new Chart(pieCtx, {
    type: 'pie',
    data: {
        labels: <?php echo json_encode($disease_labels); ?>,
        datasets: [{
            data: <?php echo json_encode($disease_counts); ?>,
            backgroundColor: ['#8B4513', '#808080', '#22c55e', '#dc2626'],
            borderColor: '#ffffff',
            borderWidth: 3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#1a3c34',
                    font: {
                        size: 13,
                        weight: '500'
                    },
                    padding: 18
                }
            }
        }
    }
});
</script>

<!-- PDF Download -->
<script>
function downloadPDF() {
    const element = document.querySelector('.reports-container');
    html2pdf().from(element).save('Tea_Disease_Report.pdf');
}
</script>

</body>
</html>