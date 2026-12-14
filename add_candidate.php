<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $party = trim($_POST["party"]);

    if ($name === "" || $party === "") {
        $message = "Please fill in all fields.";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO candidates (name, party, votes) VALUES (?, ?, 0)"
        );

        $stmt->bind_param("ss", $name, $party);

        if ($stmt->execute()) {
            $message = "Candidate added successfully!";
        } else {
            $message = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Candidate - Online Voting System</title>
</head>

<body>

<h1>Online Voting System</h1>

<h2>Add Candidate</h2>

<?php if ($message !== ""): ?>
    <p><strong><?php echo htmlspecialchars($message); ?></strong></p>
<?php endif; ?>

<form method="POST">

    <label>Candidate Name:</label><br>
    <input type="text" name="name" required>
    <br><br>

    <label>Party Name:</label><br>
    <input type="text" name="party" required>
    <br><br>

    <button type="submit">Add Candidate</button>

</form>

<br>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>