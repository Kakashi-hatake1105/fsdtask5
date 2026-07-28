<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER['PHP_SELF']);
$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $_SESSION['role'] ?? '';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="index.php">
            <i class="bi bi-cpu-fill text-info me-2"></i>SkillForge
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarMain">
            <div class="navbar-nav ms-auto align-items-lg-center gap-2">
                <a href="index.php" class="btn btn-outline-light btn-sm px-3 <?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>">Home</a>
                
                <a href="<?php echo $isLoggedIn ? 'dashboard.php' : 'login.php'; ?>" class="btn btn-outline-light btn-sm px-3 <?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>">Dashboard</a>
                
                <?php if ($isLoggedIn && $userRole === 'Admin'): ?>
                    <a href="analytics.php" class="btn btn-outline-info btn-sm px-3 <?php echo ($currentPage == 'analytics.php') ? 'active' : ''; ?>">
                        <i class="bi bi-bar-chart-line-fill me-1"></i> Analytics
                    </a>
                    <a href="messages.php" class="btn btn-outline-warning btn-sm px-3 <?php echo ($currentPage == 'messages.php') ? 'active' : ''; ?>">
                        <i class="bi bi-envelope-fill me-1"></i> Messages
                    </a>
                <?php endif; ?>

                <a href="contact.php" class="btn btn-outline-light btn-sm px-3 <?php echo ($currentPage == 'contact.php') ? 'active' : ''; ?>">Contact Us</a>

                <?php if ($isLoggedIn): ?>
                    <a href="logout.php" class="btn btn-info btn-sm px-3 text-white fw-bold"><i class="bi bi-power me-1"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-cyan btn-sm px-3">Login / Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>