<?php
session_start();
require('db_config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillForge | Next-Gen E-Learning Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/task5_style.css?v=1.0">
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="index.php"><i class="bi bi-cpu-fill text-info me-2"></i>SkillForge</a>
            <div class="d-flex align-items-center gap-2">
                <a href="index.php" class="btn btn-outline-light btn-sm px-3 active">Home</a>
                <a href="<?php echo isset($_SESSION['user_id']) ? 'dashboard.php' : 'login.php'; ?>" class="btn btn-outline-light btn-sm px-3">Dashboard</a>
                
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'Admin'): ?>
                    <a href="analytics.php" class="btn btn-outline-info btn-sm px-3"><i class="bi bi-bar-chart-line-fill me-1"></i> Analytics</a>
                    <a href="messages.php" class="btn btn-outline-warning btn-sm px-3"><i class="bi bi-envelope-fill me-1"></i> Messages</a>
                <?php endif; ?>

                <a href="contact.php" class="btn btn-outline-light btn-sm px-3">Contact Us</a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="logout.php" class="btn btn-info btn-sm px-3 text-white fw-bold"><i class="bi bi-power me-1"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-cyan btn-sm px-3">Login / Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <section class="hero-slate py-5 text-center text-md-start">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <span class="badge bg-info text-dark fw-bold px-3 py-2 mb-3 rounded-pill"><i class="bi bi-rocket-takeoff-fill me-1"></i> Task 5 Capstone Project</span>
                    <h1 class="display-3 fw-bold mb-3">Forge Your Tech Skills with <span class="text-gradient-cyan">SkillForge</span></h1>
                    <p class="lead text-white-50 mb-4 fs-5">Industry-grade courses taught by top mentors. Master Web Development, Data Science, AI, and UI/UX Design.</p>
                    <div class="d-flex gap-3 justify-content-center justify-content-md-start">
                        <a href="#courses" class="btn btn-cyan px-4 py-2.5 fs-5">Explore Courses</a>
                        <a href="register.php" class="btn btn-outline-light px-4 py-2.5 fs-5">Get Started with OTP</a>
                    </div>
                </div>
                <div class="col-lg-5 text-center mt-5 mt-lg-0">
                    <i class="bi bi-laptop display-1 text-info opacity-75"></i>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5" id="courses">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <h2 class="fw-bold mb-1">Featured Academies</h2>
                <p class="text-muted small mb-0">Real-time search and genre filter</p>
            </div>
            
            <div class="d-flex gap-2 col-md-6">
                <input type="text" id="courseSearch" class="form-control" placeholder="Search course title or instructor...">
                <select id="categoryFilter" class="form-select" style="max-width: 200px;">
                    <option value="ALL">All Categories</option>
                    <?php
                    $catRes = mysqli_query($conn, "SELECT category_name FROM edu_categories");
                    while($cat = mysqli_fetch_assoc($catRes)) {
                        echo "<option value='".htmlspecialchars($cat['category_name'])."'>".htmlspecialchars($cat['category_name'])."</option>";
                    }
                    ?>
                </select>
            </div>
        </div>

        <div class="row g-4" id="courseGrid">
            <?php
            $query = "SELECT c.course_id, c.title, c.instructor_name, c.price, c.student_count, cat.category_name 
                      FROM edu_courses c 
                      INNER JOIN edu_categories cat ON c.category_id = cat.category_id 
                      ORDER BY c.course_id DESC";
            $res = mysqli_query($conn, $query);

            if ($res && mysqli_num_rows($res) > 0) {
                while ($row = mysqli_fetch_assoc($res)) {
                    echo "<div class='col-md-6 col-lg-3 course-card' data-category='" . htmlspecialchars($row['category_name']) . "'>";
                    echo "<div class='card card-slate h-100 p-3 d-flex flex-column justify-content-between'>";
                    echo "<div>";
                    echo "<span class='badge bg-light text-dark border mb-2'>" . htmlspecialchars($row['category_name']) . "</span>";
                    echo "<h5 class='fw-bold text-dark mb-2 course-title'>" . htmlspecialchars($row['title']) . "</h5>";
                    echo "<p class='small text-muted mb-2'><i class='bi bi-person-fill text-info me-1'></i>" . htmlspecialchars($row['instructor_name']) . "</p>";
                    echo "</div>";
                    echo "<div class='pt-3 border-top d-flex justify-content-between align-items-center mt-3'>";
                    echo "<span class='fw-bold fs-5 text-success'>$" . number_format($row['price'], 2) . "</span>";
                    
                    if (isset($_SESSION['user_id'])) {
                        echo "<form action='enroll_process.php' method='POST' class='d-inline'>";
                        echo "<input type='hidden' name='course_id' value='" . $row['course_id'] . "'>";
                        echo "<button type='submit' class='btn btn-sm btn-cyan'><i class='bi bi-journal-check me-1'></i> Enroll</button>";
                        echo "</form>";
                    } else {
                        echo "<a href='login.php' class='btn btn-sm btn-outline-secondary'>Login to Enroll</a>";
                    }

                    echo "</div>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<p class='text-muted text-center py-5'>No active courses found.</p>";
            }
            ?>
        </div>
    </div>

    <?php include('footer.php'); ?>

    <script>
        // Real-time search and category filtering
        const courseSearch = document.getElementById('courseSearch');
        const categoryFilter = document.getElementById('categoryFilter');
        const courseCards = document.querySelectorAll('.course-card');

        function filterCourses() {
            const query = courseSearch.value.toLowerCase().trim();
            const selectedCat = categoryFilter.value;

            courseCards.forEach(card => {
                const text = card.innerText.toLowerCase();
                const category = card.getAttribute('data-category');

                const matchesSearch = text.includes(query);
                const matchesCategory = (selectedCat === 'ALL' || category === selectedCat);

                card.style.display = (matchesSearch && matchesCategory) ? "" : "none";
            });
        }

        courseSearch.addEventListener('input', filterCourses);
        categoryFilter.addEventListener('change', filterCourses);
    </script>

</body>
</html>