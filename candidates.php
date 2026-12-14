<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$result = $conn->query("SELECT * FROM candidates ORDER BY id DESC");

/* Change this if your session uses another admin value */
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Candidates - Online Voting System</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .header {
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: white;
            padding: 20px 7%;
        }

        .header h1 {
            margin: 0;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        h2 {
            margin-top: 0;
            color: #1e3a8a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #2563eb;
            color: white;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        tr:hover {
            background: #f8fafc;
        }

        .delete-btn {
            background: #dc2626;
            color: white;
            text-decoration: none;
            padding: 8px 13px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
        }

        .delete-btn:hover {
            background: #b91c1c;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 8px;
            font-weight: bold;
        }

        .no-data {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        @media (max-width: 700px) {
            .container {
                margin: 20px auto;
                padding: 0 10px;
            }

            .card {
                padding: 18px;
            }

            .header {
                padding: 18px 20px;
            }

            .header h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<div class="header">
    <h1>🗳️ Online Voting System</h1>
</div>

<div class="container">

    <div class="card">

        <h2>👥 Candidate List</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Candidate Name</th>
                <th>Party</th>
                <th>Votes</th>

                <?php if ($is_admin): ?>
                    <th>Action</th>
                <?php endif; ?>

            </tr>

            <?php if ($result->num_rows > 0): ?>

                <?php while ($candidate = $result->fetch_assoc()): ?>

                    <tr>

                        <td>
                            <?php echo $candidate['id']; ?>
                        </td>

                        <td>
                            <strong>
                                <?php echo htmlspecialchars($candidate['name']); ?>
                            </strong>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($candidate['party']); ?>
                        </td>

                        <td>
                            <?php echo (int)$candidate['votes']; ?>
                        </td>

                        <?php if ($is_admin): ?>

                            <td>
                                <a
                                    href="delete_candidate.php?id=<?php echo $candidate['id']; ?>"
                                    class="delete-btn"
                                    onclick="return confirm('Are you sure you want to delete this candidate?');"
                                >
                                    🗑️ Delete
                                </a>
                            </td>

                        <?php endif; ?>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td
                        colspan="<?php echo $is_admin ? '5' : '4'; ?>"
                        class="no-data"
                    >
                        No candidates found.
                    </td>
                </tr>

            <?php endif; ?>

        </table>

        <a href="dashboard.php" class="back-btn">
            ← Back to Dashboard
        </a>

    </div>

</div>

</body>
</html>