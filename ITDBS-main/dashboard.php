<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $conn->prepare("SELECT full_name, email, location, profile_picture FROM users WHERE id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

$portfolio_stmt = $conn->prepare("SELECT * FROM portfolios WHERE user_id = ?");
$portfolio_stmt->bind_param('i', $_SESSION['user_id']);
$portfolio_stmt->execute();
$portfolios_result = $portfolio_stmt->get_result();
$portfolio_stmt->close();

$profile_picture = isset($user['profile_picture']) && !empty($user['profile_picture'])
    ? 'uploads/' . htmlspecialchars($user['profile_picture'])
    : 'default.png';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Student Portfolio</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            color: #333;
            background: url('background.jpg') no-repeat center center fixed;
            background-size: cover;
            transition: background-position 0.5s ease;
        }

        body:hover {
            background-position: center top;
        }

        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #ddd;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #0066cc;
        }

        .nav a {
            margin-left: 20px;
            text-decoration: none;
            color: #333;
            font-weight: 500;
        }

        .nav a:hover {
            color: #0066cc;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        }

        .profile-overview {
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 30px;
        }

        .profile-overview img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #0066cc;
        }

        .profile-details h2 {
            margin: 0 0 10px;
        }

        .profile-details p {
            margin: 5px 0;
            font-size: 15px;
        }

        .profile-details button {
            margin-top: 10px;
            padding: 8px 16px;
            background-color: #0066cc;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .tools {
            margin: 30px 0;
        }

        .tools button {
            margin-right: 15px;
            padding: 10px 16px;
            border: none;
            background-color: #0099cc;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        .tools button:hover {
            background-color: #0077aa;
        }

        .portfolio-list {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .portfolio-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
            padding: 20px;
            width: calc(33.333% - 20px);
            position: relative;
        }

        .portfolio-card h4 {
            margin-bottom: 10px;
            color: #0066cc;
        }

        .portfolio-card p {
            font-size: 14px;
            color: #555;
        }

        .portfolio-btns {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }

        .portfolio-btns a button {
            padding: 6px 10px;
            font-size: 13px;
            background-color: #0066cc;
            color: white;
            border: none;
            border-radius: 5px;
        }

        .portfolio-btns a button:hover {
            background-color: #004c8a;
        }

        .dots-button {
            position: absolute;
            top: 10px;
            right: 10px;
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            top: 35px;
            right: 10px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .dropdown-content a {
            display: block;
            padding: 10px 15px;
            color: #333;
            text-decoration: none;
        }

        .dropdown-content a:hover {
            background-color: #f0f0f0;
        }

        .footer {
            text-align: center;
            padding: 15px;
            background-color: rgba(255, 255, 255, 0.9);
            color: #666;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">Student Portfolio</div>
        <div class="nav">
            <a href="home.php">Home</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="profile-overview">
            <img src="<?= $profile_picture ?>" alt="Profile Picture">
            <div class="profile-details">
                <h2><?= htmlspecialchars($user['full_name']) ?></h2>
                <p>Email: <?= htmlspecialchars($user['email']) ?></p>
                <p>Location: <?= htmlspecialchars($user['location']) ?></p>
                <button onclick="location.href='profile.php'">Edit Profile</button>
            </div>
        </div>

        <div class="tools">
            <button onclick="location.href='create_portfolio.php'">➕ Create Portfolio</button>
            <button onclick="location.href='manage_portfolio.php'">🗂 Manage Portfolio</button>
            <button onclick="location.href='settings.php'">⚙️ Settings</button>
        </div>

        <h3 style="color:#0066cc; margin-bottom: 15px;">Your Portfolios</h3>
        <div class="portfolio-list">
            <?php if ($portfolios_result->num_rows > 0): ?>
                <?php while ($portfolio = $portfolios_result->fetch_assoc()): ?>
                    <div class="portfolio-card">
                        <button class="dots-button">⋮</button>
                        <div class="dropdown-content">
                            <a href="edit_portfolio.php?id=<?= $portfolio['id']; ?>">✏️ Edit</a>
                            <a href="delete_portfolio.php?id=<?= $portfolio['id']; ?>" onclick="return confirm('Are you sure you want to delete this?')">🗑️ Delete</a>
                            <a href="download_portfolio.php?id=<?= $portfolio['id']; ?>">⬇️ Download</a>
                        </div>
                        <h4><?= htmlspecialchars($portfolio['project_title']) ?></h4>
                        <p><?= nl2br(htmlspecialchars($portfolio['project_description'])) ?></p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>You haven’t created any portfolios yet. <a href="create_portfolio.php" style="color:#0066cc;">Start now!</a></p>
            <?php endif; ?>
        </div>
    </div>

   
<div class="footer">
        &copy; 2025 Student Portfolio System. All rights reserved.
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.dots-button').forEach(button => {
                button.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const dropdown = this.nextElementSibling;
                    document.querySelectorAll('.dropdown-content').forEach(menu => {
                        if (menu !== dropdown) menu.style.display = 'none';
                    });
                    dropdown.style.display = (dropdown.style.display === 'block') ? 'none' : 'block';
                });
            });
            

            document.addEventListener('click', () => {
                document.querySelectorAll('.dropdown-content').forEach(menu => {
                    menu.style.display = 'none';
                });
            });
        });
       
    </script>
</body>
</html>
