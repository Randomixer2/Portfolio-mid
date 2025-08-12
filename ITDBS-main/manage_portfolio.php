<?php
session_start();
include('config.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$user_query = $conn->prepare("SELECT full_name, profile_picture FROM users WHERE id = ?");
$user_query->bind_param('i', $user_id);
$user_query->execute();
$user_data = $user_query->get_result()->fetch_assoc();
$user_query->close();

$portfolio_query = $conn->prepare("SELECT * FROM portfolios WHERE user_id = ?");
$portfolio_query->bind_param('i', $user_id);
$portfolio_query->execute();
$portfolios = $portfolio_query->get_result();
$portfolio_query->close();

$profile_picture = !empty($user_data['profile_picture']) ? 'uploads/' . htmlspecialchars($user_data['profile_picture']) : 'default.png';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_portfolio'])) {
    $project_title = trim($_POST['project_title']);
    $project_description = trim($_POST['project_description']);

    $insert_query = $conn->prepare("INSERT INTO portfolios (user_id, project_title, project_description) VALUES (?, ?, ?)");
    $insert_query->bind_param('iss', $user_id, $project_title, $project_description);
    if ($insert_query->execute()) {
        header('Location: manage_portfolio.php');
        exit();
    } else {
        $error_message = "Error adding portfolio. Please try again.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_portfolio'])) {
    $portfolio_id = $_POST['portfolio_id'];
    $project_title = trim($_POST['project_title']);
    $project_description = trim($_POST['project_description']);

    $update_query = $conn->prepare("UPDATE portfolios SET project_title = ?, project_description = ? WHERE id = ? AND user_id = ?");
    $update_query->bind_param('ssii', $project_title, $project_description, $portfolio_id, $user_id);
    if ($update_query->execute()) {
        header('Location: manage_portfolio.php');
        exit();
    } else {
        $error_message = "Error updating portfolio.";
    }
}

if (isset($_GET['delete'])) {
    $portfolio_id = $_GET['delete'];
    $delete_query = $conn->prepare("DELETE FROM portfolios WHERE id = ? AND user_id = ?");
    $delete_query->bind_param('ii', $portfolio_id, $user_id);
    $delete_query->execute();
    header('Location: manage_portfolio.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Portfolio</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f0f2f5;
        }

        .container {
            display: flex;
        }

        aside {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            padding: 30px 20px;
            min-height: 100vh;
        }

        aside h3 {
            margin-bottom: 20px;
            font-size: 20px;
        }

        aside ul {
            list-style: none;
            padding: 0;
        }

        aside ul li {
            margin: 12px 0;
        }

        aside ul li a {
            color: #ecf0f1;
            text-decoration: none;
        }

        aside ul li a:hover {
            color: #1abc9c;
        }

        main {
            flex: 1;
            padding: 40px;
        }

        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .profile-header img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 20px;
        }

        .form-popup,
        .edit-popup {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .form-popup input,
        .form-popup textarea,
        .edit-popup input,
        .edit-popup textarea {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .form-popup button,
        .edit-popup button {
            margin-top: 15px;
            background-color: #3498db;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
        }

        .form-popup button:hover,
        .edit-popup button:hover {
            background-color: #2980b9;
        }

        .portfolio-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .portfolio-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            position: relative;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
        }

        .portfolio-card:hover {
            transform: translateY(-4px);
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
            right: 10px;
            top: 35px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            border-radius: 6px;
            z-index: 99;
        }

        .dropdown-content a {
            display: block;
            padding: 10px 15px;
            text-decoration: none;
            color: #333;
        }

        .dropdown-content a:hover {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
<div class="container">
    <aside>
        <h3>Navigation</h3>
        <ul>
            <li><a href="home.php">🏠 Dashboard</a></li>
            <li><a href="manage_portfolio.php">📁 My Portfolios</a></li>
            <li><a href="create_portfolio.php">➕ Add Portfolio</a></li>
            <li><a href="logout.php">🚪 Logout</a></li>
        </ul>
    </aside>

    <main>
        <div class="profile-header">
            <img src="<?= $profile_picture ?>" alt="Profile Picture">
            <div>
                <h2>Welcome, <?= htmlspecialchars($user_data['full_name']) ?></h2>
                <p>UI/UX Student Portfolio System</p>
            </div>
        </div>

        <div class="form-popup">
            <h3>Add Portfolio</h3>
            <?php if (isset($error_message)): ?>
                <p style="color:red"><?= htmlspecialchars($error_message) ?></p>
            <?php endif; ?>
            <form method="POST">
                <input type="text" name="project_title" placeholder="Project Title" required>
                <textarea name="project_description" placeholder="Project Description" rows="4" required></textarea>
                <button type="submit" name="add_portfolio">Add Portfolio</button>
            </form>
        </div>

        <h3>Your Portfolios</h3>
        <div class="portfolio-list">
            <?php while ($portfolio = $portfolios->fetch_assoc()): ?>
                <div class="portfolio-card">
                    <button class="dots-button" onclick="toggleDropdown(this)">⋮</button>
                    <div class="dropdown-content">
                        <a href="manage_portfolio.php?edit=<?= $portfolio['id'] ?>">✏️ Edit</a>
                        <a href="manage_portfolio.php?delete=<?= $portfolio['id'] ?>" onclick="return confirm('Are you sure?')">🗑 Delete</a>
                        <a href="download_portfolio.php?id=<?= $portfolio['id'] ?>">📥 Download</a>
                    </div>
                    <h4><?= htmlspecialchars($portfolio['project_title']) ?></h4>
                    <p><?= nl2br(htmlspecialchars($portfolio['project_description'])) ?></p>
                </div>
            <?php endwhile; ?>
        </div>

        <?php if (isset($_GET['edit'])):
            $edit_id = $_GET['edit'];
            $stmt = $conn->prepare("SELECT * FROM portfolios WHERE id = ? AND user_id = ?");
            $stmt->bind_param('ii', $edit_id, $user_id);
            $stmt->execute();
            $edit_data = $stmt->get_result()->fetch_assoc();
            $stmt->close();
        ?>
            <div class="edit-popup">
                <h3>Edit Portfolio</h3>
                <form method="POST">
                    <input type="hidden" name="portfolio_id" value="<?= $edit_data['id'] ?>">
                    <input type="text" name="project_title" value="<?= htmlspecialchars($edit_data['project_title']) ?>" required>
                    <textarea name="project_description" rows="4" required><?= htmlspecialchars($edit_data['project_description']) ?></textarea>
                    <button type="submit" name="edit_portfolio">Update Portfolio</button>
                </form>
            </div>
        <?php endif; ?>
    </main>
</div>

<script>
function toggleDropdown(button) {
    const dropdown = button.nextElementSibling;
    document.querySelectorAll('.dropdown-content').forEach(menu => {
        if (menu !== dropdown) menu.style.display = 'none';
    });
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
}

document.addEventListener('click', function(event) {
    if (!event.target.closest('.portfolio-card')) {
        document.querySelectorAll('.dropdown-content').forEach(menu => menu.style.display = 'none');
    }
});
</script>
</body>
</html>
