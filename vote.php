<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = "";

$user_id = $_SESSION['user_id'];

// Check if user already voted
$stmt = $conn->prepare("SELECT has_voted FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();

$stmt->close();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if ($user['has_voted'] == 1) {
        $message = "You have already voted!";
    } else {

        $candidate_id = intval($_POST["candidate_id"]);

        // Start transaction
        $conn->begin_transaction();

        try {

            // Increase candidate vote
            $stmt = $conn->prepare(
                "UPDATE candidates SET votes = votes + 1 WHERE id = ?"
            );

            $stmt->bind_param("i", $candidate_id);
            $stmt->execute();

            if ($stmt->affected_rows === 0) {
                throw new Exception("Candidate not found.");
            }

            $stmt->close();

            // Mark user as voted
            $stmt = $conn->prepare(
                "UPDATE users SET has_voted = 1 WHERE id = ?"
            );

            $stmt->bind_param("i", $user_id);
            $stmt->execute();

            $stmt->close();

            // Commit transaction
            $conn->commit();

            $message = "Your vote has been submitted successfully!";

            // Update local status
            $user['has_voted'] = 1;

        } catch (Exception $e) {

            $conn->rollback();

            $message = "Voting failed: " . $e->getMessage();
        }
    }
}

$candidates = $conn->query(
    "SELECT * FROM candidates ORDER BY id ASC"
);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Vote - Online Voting System</title>
</head>

<body>

<h1>Online Voting System</h1>

<h2>Cast Your Vote</h2>

<?php if ($message !== ""): ?>

    <p>
        <strong>
            <?php echo htmlspecialchars($message); ?>
        </strong>
    </p>

<?php endif; ?>


<?php if ($user['has_voted'] == 1): ?>

    <p>You have already voted. You cannot vote again.</p>

<?php else: ?>

    <form method="POST">

        <?php while ($candidate = $candidates->fetch_assoc()): ?>

            <div>

                <input
                    type="radio"
                    name="candidate_id"
                    value="<?php echo $candidate['id']; ?>"
                    required
                >

                <strong>
                    <?php echo htmlspecialchars($candidate['name']); ?>
                </strong>

                -
                <?php echo htmlspecialchars($candidate['party']); ?>

            </div>

            <br>

        <?php endwhile; ?>

        <button type="submit">Submit Vote</button>

    </form>

<?php endif; ?>


<br>

<a href="dashboard.php">Back to Dashboard</a>

</body>

</html>