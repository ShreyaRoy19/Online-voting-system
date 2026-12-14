<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

/*
    candidates table already contains:
    id, name, party, votes
*/

$result = mysqli_query($conn, "
    SELECT id, name, party, votes
    FROM candidates
    ORDER BY votes DESC, name ASC
");

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Election Results - Online Voting System</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .results-header {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            padding: 30px;
            border-radius: 18px 18px 0 0;
            margin-bottom: 0;
        }

        .results-header h1 {
            margin: 0;
            font-size: 32px;
        }

        .results-header p {
            margin: 8px 0 0;
            opacity: 0.9;
        }

        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0;
            overflow: hidden;
        }

        .results-table th {
            background: #2563eb;
            color: white;
            padding: 16px;
            text-align: left;
        }

        .results-table td {
            padding: 16px;
            border-bottom: 1px solid #e5e7eb;
        }

        .results-table tr:hover {
            background: #f8fafc;
        }

        .rank {
            font-weight: bold;
            font-size: 18px;
        }

        .vote-count {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 7px 14px;
            border-radius: 20px;
            font-weight: bold;
        }

        .winner {
            background: #fef3c7;
        }

        .winner-badge {
            background: #f59e0b;
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            margin-left: 8px;
        }

        .back-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 22px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .back-btn:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <div class="results-header">
            <h1>📊 Election Results</h1>
            <p>Current voting results</p>
        </div>

        <table class="results-table">

            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Candidate</th>
                    <th>Party</th>
                    <th>Total Votes</th>
                </tr>
            </thead>

            <tbody>

            <?php

            $rank = 1;

            if (mysqli_num_rows($result) > 0):

                while ($row = mysqli_fetch_assoc($result)):

                    $isWinner = ($rank == 1 && $row['votes'] > 0);
            ?>

                <tr class="<?php echo $isWinner ? 'winner' : ''; ?>">

                    <td class="rank">
                        <?php
                        if ($rank == 1 && $row['votes'] > 0) {
                            echo "🏆";
                        } else {
                            echo $rank;
                        }
                        ?>
                    </td>

                    <td>
                        <strong>
                            <?php echo htmlspecialchars($row['name']); ?>
                        </strong>

                        <?php if ($isWinner): ?>
                            <span class="winner-badge">WINNER</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['party']); ?>
                    </td>

                    <td>
                        <span class="vote-count">
                            <?php echo (int)$row['votes']; ?>
                        </span>
                    </td>

                </tr>

            <?php
                    $rank++;
                endwhile;

            else:
            ?>

                <tr>
                    <td colspan="4" style="text-align:center;">
                        No candidates available.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

        <a href="dashboard.php" class="back-btn">
            ← Back to Dashboard
        </a>

    </div>

</div>

</body>
</html>
