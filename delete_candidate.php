<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

/* Delete candidate */
if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    if ($id > 0) {

        $stmt = mysqli_prepare(
            $conn,
            "DELETE FROM candidates WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

/* Go back to candidates page */
header("Location: candidates.php");
exit;
?>