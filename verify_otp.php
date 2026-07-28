<?php
session_start();
if (!isset($_SESSION['otp_user_id'])) {
    header("Location: register.php");
    exit;
}
$simulatedOtp = $_SESSION['simulated_otp'] ?? '123456';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP | SkillForge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/task5_style.css?v=1.0">
</head>
<body class="bg-dark text-white min-vh-100 d-flex align-items-center justify-content-center">

    <div class="card card-slate bg-slate p-4 shadow-lg text-center" style="max-width: 420px; width: 100%;">
        <i class="bi bi-shield-lock-fill display-3 text-info mb-2"></i>
        <h3 class="fw-bold">Security Verification</h3>
        <p class="text-muted small mb-3">Enter the 6-digit OTP code sent to your email.</p>

        <div class="alert alert-info border-0 text-start small mb-4">
            <i class="bi bi-info-circle-fill me-1"></i> <strong>SIMULATED EMAIL OTP CODE:</strong>
            <span class="fs-5 fw-bold text-dark bg-warning px-2 py-1 rounded d-block text-center mt-1"><?php echo htmlspecialchars($simulatedOtp); ?></span>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger small mb-3">
                ❌ Invalid OTP code entered. Please try again.
            </div>
        <?php endif; ?>

        <form action="auth_process.php" method="POST">
            <input type="hidden" name="action" value="verify_otp">
            
            <div class="mb-4">
                <input type="text" name="otp_input" class="form-control form-control-lg text-center fw-bold fs-3" required maxlength="6" placeholder="000000" autofocus>
            </div>

            <button type="submit" class="btn btn-cyan w-100 py-2.5 fs-5">Verify & Activate Account</button>
        </form>
    </div>

</body>
</html>