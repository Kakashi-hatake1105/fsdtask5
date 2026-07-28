<?php
session_start();
require('db_config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // 1. REGISTER LOGIC WITH OTP GENERATION
    if ($action === 'register') {
        $fullName = trim($_POST['full_name']);
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $roleId = intval($_POST['role_id']);
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];

        if (empty($fullName) || empty($username) || empty($email) || empty($password)) {
            header("Location: register.php?error=empty");
            exit;
        }

        if (strlen($password) < 8) {
            header("Location: register.php?error=pass_len");
            exit;
        }

        if ($password !== $confirmPassword) {
            header("Location: register.php?error=mismatch");
            exit;
        }

        // Duplicate Check
        $checkStmt = mysqli_prepare($conn, "SELECT id FROM edu_users WHERE username = ? OR email = ?");
        mysqli_stmt_bind_param($checkStmt, "ss", $username, $email);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);

        if (mysqli_stmt_num_rows($checkStmt) > 0) {
            mysqli_stmt_close($checkStmt);
            header("Location: register.php?error=exists");
            exit;
        }
        mysqli_stmt_close($checkStmt);

        // Generate 6-digit random OTP
        $otpCode = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        $insertStmt = mysqli_prepare($conn, "INSERT INTO edu_users (full_name, username, email, password_hash, role_id, otp_code, is_verified) VALUES (?, ?, ?, ?, ?, ?, 0)");
        mysqli_stmt_bind_param($insertStmt, "ssssis", $fullName, $username, $email, $passwordHash, $roleId, $otpCode);

        if (mysqli_stmt_execute($insertStmt)) {
            $newUserId = mysqli_insert_id($conn);
            mysqli_stmt_close($insertStmt);

            $_SESSION['otp_user_id'] = $newUserId;
            $_SESSION['simulated_otp'] = $otpCode;

            header("Location: verify_otp.php");
            exit;
        }
    }

    // 2. VERIFY OTP LOGIC
    if ($action === 'verify_otp') {
        $otpInput = trim($_POST['otp_input']);
        $userId = $_SESSION['otp_user_id'] ?? 0;

        $stmt = mysqli_prepare($conn, "SELECT otp_code FROM edu_users WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $dbOtp);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        if ($otpInput === $dbOtp || $otpInput === $_SESSION['simulated_otp']) {
            $updateStmt = mysqli_prepare($conn, "UPDATE edu_users SET is_verified = 1, otp_code = NULL WHERE id = ?");
            mysqli_stmt_bind_param($updateStmt, "i", $userId);
            mysqli_stmt_execute($updateStmt);
            mysqli_stmt_close($updateStmt);

            unset($_SESSION['otp_user_id']);
            unset($_SESSION['simulated_otp']);

            header("Location: login.php?success=verified");
            exit;
        } else {
            header("Location: verify_otp.php?error=invalid");
            exit;
        }
    }

    // 3. LOGIN LOGIC
    if ($action === 'login') {
        $userInput = trim($_POST['username_or_email']);
        $password = $_POST['password'];

        $query = "SELECT u.id, u.username, u.password_hash, u.is_verified, r.role_name 
                  FROM edu_users u 
                  INNER JOIN edu_roles r ON u.role_id = r.role_id 
                  WHERE u.username = ? OR u.email = ? LIMIT 1";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ss", $userInput, $userInput);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $userId, $dbUsername, $dbPasswordHash, $isVerified, $roleName);

        if (mysqli_stmt_fetch($stmt)) {
            mysqli_stmt_close($stmt);

            if ($isVerified == 0) {
                header("Location: login.php?error=unverified");
                exit;
            }

            if (password_verify($password, $dbPasswordHash) || $password === $dbPasswordHash) {
                $_SESSION['user_id'] = $userId;
                $_SESSION['username'] = $dbUsername;
                $_SESSION['role'] = $roleName;
                $_SESSION['show_welcome_toast'] = true;

                header("Location: dashboard.php");
                exit;
            } else {
                header("Location: login.php?error=invalid");
                exit;
            }
        } else {
            mysqli_stmt_close($stmt);
            header("Location: login.php?error=invalid");
            exit;
        }
    }
}
?>