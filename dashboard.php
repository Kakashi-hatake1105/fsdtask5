<?php
session_start();
require('db_config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$username = $_SESSION['username'];
$userRole = $_SESSION['role'];

// Toast Flag
$showToast = false;
if (isset($_SESSION['show_welcome_toast'])) {
    $showToast = true;
    unset($_SESSION['show_welcome_toast']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SkillForge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/task5_style.css?v=1.0">
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="index.php"><i class="bi bi-cpu-fill text-info me-2"></i>SkillForge</a>
            <div class="d-flex align-items-center gap-2">
                <a href="index.php" class="btn btn-outline-light btn-sm px-3">Home</a>
                <a href="dashboard.php" class="btn btn-outline-light btn-sm px-3 active">Dashboard</a>
                
                <?php if ($userRole === 'Admin'): ?>
                    <a href="analytics.php" class="btn btn-outline-info btn-sm px-3"><i class="bi bi-bar-chart-line-fill me-1"></i> Analytics</a>
                    <a href="messages.php" class="btn btn-outline-warning btn-sm px-3"><i class="bi bi-envelope-fill me-1"></i> Messages</a>
                <?php endif; ?>

                <a href="contact.php" class="btn btn-outline-light btn-sm px-3">Contact Us</a>
                <a href="logout.php" class="btn btn-info btn-sm px-3 text-white fw-bold"><i class="bi bi-power me-1"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">User Workspace</h2>
                <p class="text-muted small mb-0">Role: <span class="badge bg-info text-dark"><?php echo htmlspecialchars($userRole); ?></span> • Account: <strong><?php echo htmlspecialchars($username); ?></strong></p>
            </div>

            <?php if ($userRole === 'Admin' || $userRole === 'Instructor'): ?>
                <a href="add_course.php" class="btn btn-cyan"><i class="bi bi-plus-circle me-1"></i> Publish New Course</a>
            <?php endif; ?>
        </div>

        <?php if ($userRole === 'Student'): ?>
            <h4 class="fw-bold mb-3"><i class="bi bi-journal-bookmark-fill text-info me-2"></i>My Enrolled Academies</h4>
            <div class="row g-4">
                <?php
                $eQuery = "SELECT c.title, c.instructor_name, cat.category_name, e.enrolled_at 
                          FROM edu_enrollments e 
                          INNER JOIN edu_courses c ON e.course_id = c.course_id 
                          INNER JOIN edu_categories cat ON c.category_id = cat.category_id 
                          WHERE e.user_id = ? ORDER BY e.enrollment_id DESC";
                $stmt = mysqli_prepare($conn, $eQuery);
                mysqli_stmt_bind_param($stmt, "i", $userId);
                mysqli_stmt_execute($stmt);
                $eRes = mysqli_stmt_get_result($stmt);

                if (mysqli_num_rows($eRes) > 0) {
                    while ($eRow = mysqli_fetch_assoc($eRes)) {
                        echo "<div class='col-md-4'>";
                        echo "<div class='card card-slate p-3'>";
                        echo "<span class='badge bg-info text-dark w-auto me-auto mb-2'>" . htmlspecialchars($eRow['category_name']) . "</span>";
                        echo "<h5 class='fw-bold mb-1'>" . htmlspecialchars($eRow['title']) . "</h5>";
                        echo "<p class='small text-muted mb-2'>Instructor: " . htmlspecialchars($eRow['instructor_name']) . "</p>";
                        echo "<small class='text-muted'>Enrolled: " . date('M d, Y', strtotime($eRow['enrolled_at'])) . "</small>";
                        echo "</div>";
                        echo "</div>";
                    }
                } else {
                    echo "<p class='text-muted py-4'>You have not enrolled in any courses yet. <a href='index.php#courses' class='fw-bold text-info'>Browse Catalog</a></p>";
                }
                mysqli_stmt_close($stmt);
                ?>
            </div>
        <?php else: ?>
            <div class="card card-slate p-4 text-center">
                <i class="bi bi-speedometer2 display-4 text-info mb-2"></i>
                <h4 class="fw-bold">Management Terminal Active</h4>
                <p class="text-muted">Use the navigation bar options to publish courses or inspect analytics dashboards.</p>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($showToast): ?>
        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
            <div class="toast show bg-dark text-white p-2 rounded shadow">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill text-info me-2 fs-5"></i>
                    <div>Welcome, <strong><?php echo htmlspecialchars($username); ?></strong>! Logged in as <?php echo htmlspecialchars($userRole); ?>.</div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php include('footer.php'); ?>
</body>
</html>