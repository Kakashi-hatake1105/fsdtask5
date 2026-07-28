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
    <title>Create Account | SkillForge</title>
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
                <h1 class="display-4 fw-bold mb-3">Join SkillForge Academy</h1>
                <p class="fs-5 mb-4 text-white-50">Create an account to verify with OTP simulation and unlock role-based course features.</p>
                <div class="p-3 bg-dark rounded-3 border border-secondary">
                    <p class="small text-info fw-bold mb-1"><i class="bi bi-shield-check me-1"></i> Security Feature:</p>
                    <p class="small text-white-50 mb-0">Upon registering, a 6-digit OTP code will be simulated for instant account activation.</p>
                </div>
            </div>

            <div class="col-lg-7 split-right py-4">
                <div class="w-100 mx-auto" style="max-width: 480px;">
                    <h2 class="fw-bold mb-1">Create Account</h2>
                    <p class="text-muted small mb-4">Provide details to receive your 6-digit verification code.</p>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger small mb-3">
                            <?php 
                            if ($_GET['error'] == 'exists') echo "❌ Username or Email is already registered!";
                            if ($_GET['error'] == 'mismatch') echo "❌ Passwords do not match.";
                            if ($_GET['error'] == 'pass_len') echo "❌ Password must be at least 8 characters.";
                            if ($_GET['error'] == 'empty') echo "⚠️ Please complete all fields.";
                            ?>
                        </div>
                    <?php endif; ?>

                    <form action="auth_process.php" method="POST" id="regForm">
                        <input type="hidden" name="action" value="register">

                        <div class="mb-2">
                            <label class="form-label small fw-bold">Full Name</label>
                            <input type="text" name="full_name" class="form-control" required placeholder="Sathvika Student">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label small fw-bold">Username</label>
                                <input type="text" name="username" class="form-control" required placeholder="sathvika_dev">
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label small fw-bold">Email Address</label>
                                <input type="email" name="email" class="form-control" required placeholder="sathvika@domain.com">
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-bold">Select Role</label>
                            <select name="role_id" class="form-select" required>
                                <option value="3">Student (Enroll & Study)</option>
                                <option value="2">Instructor (Publish Courses)</option>
                                <option value="1">Admin (System Controls & Analytics)</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Password (Min 8 Chars)</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="regPass" class="form-control" minlength="8" required placeholder="••••••••">
                                    <span class="input-group-text input-group-text-eye" id="toggleRegPass">
                                        <i class="bi bi-eye-fill"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Confirm Password</label>
                                <input type="password" name="confirm_password" id="regConfirmPass" class="form-control" minlength="8" required placeholder="••••••••">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-cyan w-100 py-2.5 fs-5">Generate OTP & Register</button>
                        
                        <div class="text-center mt-3">
                            <span class="text-muted small">Already registered? </span>
                            <a href="login.php" class="fw-bold text-dark text-decoration-none">Sign In</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const regPass = document.getElementById('regPass');
        const toggleRegPass = document.getElementById('toggleRegPass');
        toggleRegPass.addEventListener('click', () => {
            if (regPass.type === 'password') {
                regPass.type = 'text';
                toggleRegPass.querySelector('i').className = 'bi bi-eye-slash-fill';
            } else {
                regPass.type = 'password';
                toggleRegPass.querySelector('i').className = 'bi bi-eye-fill';
            }
        });
    </script>

    <?php include('footer.php'); ?>
</body>
</html>