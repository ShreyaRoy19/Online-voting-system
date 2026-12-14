<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$name = $_SESSION['name'] ?? 'User';
$email = $_SESSION['email'] ?? '';
$role = $_SESSION['role'] ?? 'voter';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Online Voting System</title>

    <link rel="stylesheet" href="style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .navbar {
            background: linear-gradient(135deg, #1d4ed8, #4f46e5);
            color: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        .logo {
            font-size: 23px;
            font-weight: 700;
        }

        .logout {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,0.18);
            padding: 9px 18px;
            border-radius: 8px;
        }

        .logout:hover {
            background: rgba(255,255,255,0.30);
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .welcome {
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(15,23,42,0.08);
            margin-bottom: 25px;
        }

        .welcome h1 {
            margin: 0 0 10px;
            color: #172554;
            font-size: 32px;
        }

        .welcome p {
            margin: 8px 0;
            color: #64748b;
            font-size: 16px;
        }

        .role {
            display: inline-block;
            margin-top: 12px;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 6px 13px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 13px;
        }

        .section-title {
            margin: 30px 0 18px;
            color: #172554;
            font-size: 24px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 6px 22px rgba(15,23,42,0.07);
            text-decoration: none;
            color: #1e293b;
            transition: 0.25s;
            border: 1px solid #e2e8f0;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(15,23,42,0.13);
        }

        .icon {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .card h3 {
            margin: 5px 0 8px;
            color: #1e3a8a;
        }

        .card p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            padding: 30px;
            margin-top: 40px;
        }

        @media (max-width: 750px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .navbar {
                padding: 15px 5%;
            }

            .welcome h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <div class="logo">🗳️ Online Voting System</div>

        <a href="logout.php" class="logout">Logout</a>
    </div>

    <div class="container">

        <div class="welcome">
            <h1>Welcome, <?php echo htmlspecialchars($name); ?>! 👋</h1>

            <p>
                <strong>Email:</strong>
                <?php echo htmlspecialchars($email); ?>
            </p>

            <span class="role">
                <?php echo strtoupper(htmlspecialchars($role)); ?>
            </span>
        </div>

        <h2 class="section-title">Dashboard</h2>

        <div class="cards">

            <a href="profile.php" class="card">
    <div class="icon">👤</div>
    <h3>My Profile</h3>
    <p>View your personal account information.</p>
</a>
            

            <a href="candidates.php" class="card">
                <div class="icon">👥</div>
                <h3>Candidates</h3>
                <p>View all available candidates.</p>
            </a>

            <a href="results.php" class="card">
                <div class="icon">📊</div>
                <h3>View Results</h3>
                <p>Check the current voting results.</p>
            </a>

            <?php if ($role === 'admin'): ?>

                <a href="add_candidate.php" class="card">
                    <div class="icon">➕</div>
                    <h3>Add Candidate</h3>
                    <p>Add a new candidate to the election.</p>
                </a>

            <?php endif; ?>

        </div>

    </div>

    <div class="footer">
        © 2026 Online Voting System | Secure & Reliable Voting
    </div>

</body>
</html>