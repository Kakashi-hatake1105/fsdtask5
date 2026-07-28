<?php
session_start();
require('db_config.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['delete_id'])) {
    $delStmt = mysqli_prepare($conn, "DELETE FROM bookstore_messages WHERE id = ?");
    mysqli_stmt_bind_param($delStmt, "i", $_GET['delete_id']);
    mysqli_stmt_execute($delStmt);
    mysqli_stmt_close($delStmt);
    header("Location: messages.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Messages | SkillForge Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/task5_style.css?v=1.0">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include('navbar.php'); ?>
    <div class="container py-5">
        <h3 class="fw-bold mb-4">Received Contact Messages</h3>
        <div class="card card-slate p-0 overflow-hidden">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr><th>Sender</th><th>Email</th><th>Purpose</th><th>Message</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM bookstore_messages ORDER BY id DESC");
                    while ($r = mysqli_fetch_assoc($res)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($r['sender_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($r['sender_email']) . "</td>";
                        echo "<td>" . htmlspecialchars($r['purpose']) . "</td>";
                        echo "<td>" . htmlspecialchars($r['message_text']) . "</td>";
                        echo "<td><a href='messages.php?delete_id=" . $r['id'] . "' class='btn btn-sm btn-danger'>Delete</a></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php include('footer.php'); ?>
</body>
</html>