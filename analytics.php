<?php
session_start();
require('db_config.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit;
}

// Fetch aggregations for Chart.js
$catLabels = [];
$catCounts = [];

$chartQuery = "SELECT cat.category_name, COUNT(c.course_id) as course_count 
              FROM edu_categories cat 
              LEFT JOIN edu_courses c ON cat.category_id = c.category_id 
              GROUP BY cat.category_id";
$cRes = mysqli_query($conn, $chartQuery);

while ($cRow = mysqli_fetch_assoc($cRes)) {
    $catLabels[] = $cRow['category_name'];
    $catCounts[] = $cRow['course_count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics Dashboard | SkillForge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/task5_style.css?v=1.0">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="index.php"><i class="bi bi-cpu-fill text-info me-2"></i>SkillForge</a>
            <div class="d-flex align-items-center gap-2">
                <a href="index.php" class="btn btn-outline-light btn-sm px-3">Home</a>
                <a href="dashboard.php" class="btn btn-outline-light btn-sm px-3">Dashboard</a>
                <a href="analytics.php" class="btn btn-outline-info btn-sm px-3 active"><i class="bi bi-bar-chart-line-fill me-1"></i> Analytics</a>
                <a href="messages.php" class="btn btn-outline-warning btn-sm px-3"><i class="bi bi-envelope-fill me-1"></i> Messages</a>
                <a href="contact.php" class="btn btn-outline-light btn-sm px-3">Contact Us</a>
                <a href="logout.php" class="btn btn-info btn-sm px-3 text-white fw-bold"><i class="bi bi-power me-1"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h2 class="fw-bold mb-4"><i class="bi bi-graph-up-arrow text-info me-2"></i>System Analytics & Visualizations</h2>

        <div class="row g-4 mb-5">
            <div class="col-md-7">
                <div class="chart-card shadow-sm">
                    <h5 class="fw-bold mb-3">Courses Per Category</h5>
                    <canvas id="categoryBarChart"></canvas>
                </div>
            </div>

            <div class="col-md-5">
                <div class="chart-card shadow-sm">
                    <h5 class="fw-bold mb-3">Category Shares</h5>
                    <canvas id="categoryDoughnutChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <?php include('footer.php'); ?>

    <script>
        const labels = <?php echo json_encode($catLabels); ?>;
        const counts = <?php echo json_encode($catCounts); ?>;

        // 1. BAR CHART
        new Chart(document.getElementById('categoryBarChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Active Courses',
                    data: counts,
                    backgroundColor: 'rgba(6, 182, 212, 0.7)',
                    borderColor: '#06b6d4',
                    borderWidth: 2,
                    borderRadius: 6
                }]
            },
            options: { responsive: true }
        });

        // 2. DOUGHNUT CHART
        new Chart(document.getElementById('categoryDoughnutChart'), {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: counts,
                    backgroundColor: ['#06b6d4', '#6366f1', '#f59e0b', '#10b981']
                }]
            },
            options: { responsive: true }
        });
    </script>
</body>
</html>