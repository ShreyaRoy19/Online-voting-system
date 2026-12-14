<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM users WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile - Online Voting System</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <div class="card">

        <h1>👤 My Profile</h1>

        <p class="subtitle">
            Your account information
        </p>

        <?php if ($user): ?>

            <div class="profile-info">

                <p>
                    <strong>User ID:</strong>
                    <?php echo htmlspecialchars($user['id']); ?>
                </p>

                <p>
                    <strong>Name:</strong>
                    <?php echo htmlspecialchars($user['name']); ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($user['email']); ?>
                </p>

            </div>

        <?php else: ?>

            <p>User information not found.</p>

        <?php endif; ?>

        <br>

        <a href="dashboard.php" class="btn">
            ← Back to Dashboard
        </a>

    </div>

</div>

</body>
</html>