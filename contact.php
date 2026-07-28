<?php
session_start();
require('db_config.php');

$msgSent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['sender_name']);
    $email = trim($_POST['sender_email']);
    $purpose = trim($_POST['purpose']);
    $message = trim($_POST['message_text']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO bookstore_messages (sender_name, sender_email, purpose, message_text) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $purpose, $message);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $msgSent = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us | SkillForge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/task5_style.css?v=1.0">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include('navbar.php'); ?>
    <div class="container py-5 my-auto" style="max-width: 600px;">
        <div class="card card-slate p-4">
            <h3 class="fw-bold mb-3">Contact Support</h3>
            <?php if ($msgSent): ?>
                <div class="alert alert-success">✅ Message sent successfully!</div>
            <?php endif; ?>
            <form action="contact.php" method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Name</label>
                    <input type="text" name="sender_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Email</label>
                    <input type="email" name="sender_email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Purpose</label>
                    <input type="text" name="purpose" class="form-control" required placeholder="Course Inquiry">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Message</label>
                    <textarea name="message_text" class="form-control" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-cyan w-100">Submit Message</button>
            </form>
        </div>
    </div>
    <?php include('footer.php'); ?>
</body>
</html>