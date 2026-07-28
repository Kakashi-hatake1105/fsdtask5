<?php
session_start();
require('db_config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course_id'])) {
    $userId = $_SESSION['user_id'];
    $courseId = intval($_POST['course_id']);

    // Check duplicate enrollment
    $stmt = mysqli_prepare($conn, "SELECT enrollment_id FROM edu_enrollments WHERE user_id = ? AND course_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $userId, $courseId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) == 0) {
        mysqli_stmt_close($stmt);
        
        $insStmt = mysqli_prepare($conn, "INSERT INTO edu_enrollments (user_id, course_id) VALUES (?, ?)");
        mysqli_stmt_bind_param($insStmt, "ii", $userId, $courseId);
        mysqli_stmt_execute($insStmt);
        mysqli_stmt_close($insStmt);

        // Increment course student count
        mysqli_query($conn, "UPDATE edu_courses SET student_count = student_count + 1 WHERE course_id = $courseId");
    }

    header("Location: dashboard.php");
    exit;
}
?>