<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | SkillForge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/task5_style.css?v=1.0">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include('navbar.php'); ?>
    <div class="container-fluid">
        <div class="row min-vh-100">
            <div class="col-lg-5 split-left">
                <a href="index.php" class="text-white text-decoration-none fw-bold fs-3 mb-4"><i class="bi bi-cpu-fill text-info me-2"></i>SkillForge</a>
                <h1 class="display-4 fw-bold mb-3">Welcome Back</h1>
                <p class="fs-5 mb-4 text-white-50">Access your enrolled courses, author publishing tools, or administrative analytics.</p>
            </div>

            <div class="col-lg-7 split-right">
                <div class="w-100 mx-auto" style="max-width: 420px;">
                    <h2 class="fw-bold mb-1">Account Sign In</h2>
                    <p class="text-muted small mb-4">Enter your username or email address below.</p>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger small mb-3">
                            <?php 
                            if ($_GET['error'] == 'unverified') echo "⚠️ Account unverified! Check OTP verification.";
                            if ($_GET['error'] == 'invalid') echo "❌ Mismatched username or password.";
                            if ($_GET['error'] == 'empty') echo "⚠️ Complete all input fields.";
                            ?>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['success']) && $_GET['success'] == 'verified'): ?>
                        <div class="alert alert-success small mb-3">
                            ✅ OTP Verified successfully! You may now sign in.
                        </div>
                    <?php endif; ?>

                    <form action="auth_process.php" method="POST">
                        <input type="hidden" name="action" value="login">

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Username or Email</label>
                            <input type="text" name="username_or_email" class="form-control" required placeholder="Username or email">
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="loginPass" class="form-control" style="border-right: none !important;" required placeholder="••••••••">
                                <span class="input-group-text input-group-text-eye" id="toggleLoginPass">
                                    <i class="bi bi-eye-fill"></i>
                                </span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-cyan w-100 py-2.5 fs-5">Sign In to Portal</button>
                        
                        <div class="text-center mt-4">
                            <span class="text-muted small">Need an account? </span>
                            <a href="register.php" class="fw-bold text-dark text-decoration-none">Register Here</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const loginPass = document.getElementById('loginPass');
        const toggleLoginPass = document.getElementById('toggleLoginPass');
        toggleLoginPass.addEventListener('click', () => {
            if (loginPass.type === 'password') {
                loginPass.type = 'text';
                toggleLoginPass.querySelector('i').className = 'bi bi-eye-slash-fill';
            } else {
                loginPass.type = 'password';
                toggleLoginPass.querySelector('i').className = 'bi bi-eye-fill';
            }
        });
    </script>

    <?php include('footer.php'); ?>
</body>
</html>