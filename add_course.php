<?php
session_start();
require('db_config.php');

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'Instructor')) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $instructor = trim($_POST['instructor']);
    $catId = intval($_POST['category_id']);
    $price = floatval($_POST['price']);

    if (!empty($title) && !empty($instructor) && $price >= 0) {
        $stmt = mysqli_prepare($conn, "INSERT INTO edu_courses (title, instructor_name, category_id, price, created_by) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssidi", $title, $instructor, $catId, $price, $_SESSION['user_id']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: index.php#courses");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publish Course | SkillForge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/task5_style.css?v=1.0">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include('navbar.php'); ?>
    <div class="container py-5 d-flex justify-content-center">
        <div class="card card-slate p-4 w-100 shadow-sm" style="max-width: 550px;">
            <h3 class="fw-bold mb-4">Publish New Course</h3>
            <form action="add_course.php" method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Course Title</label>
                    <input type="text" name="title" class="form-control" required placeholder="e.g. Master React & Redux Toolkit">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Instructor Name</label>
                    <input type="text" name="instructor" class="form-control" required placeholder="e.g. Sathvika Dev" value="<?php echo htmlspecialchars($_SESSION['username']); ?>">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Category</label>
                        <select name="category_id" class="form-select">
                            <option value="1">Web Development</option>
                            <option value="2">Data Science & AI</option>
                            <option value="3">Mobile App Dev</option>
                            <option value="4">UI/UX Design</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Course Price ($)</label>
                        <input type="number" step="0.01" name="price" class="form-control" required placeholder="49.99">
                    </div>
                </div>
                <button type="submit" class="btn btn-cyan w-100 py-2 fs-5">Publish to Catalog</button>
                <div class="text-center mt-3">
                    <a href="dashboard.php" class="text-dark small text-decoration-none">← Return to Dashboard</a>
                </div>
            </form>
        </div>
    </div>

    <?php include('footer.php'); ?>
</body>
</html>