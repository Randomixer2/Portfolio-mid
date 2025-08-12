<?php
session_start();
include('config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $project_title = $_POST['project_title'];
    $project_description = $_POST['project_description'];

    $stmt = $conn->prepare("INSERT INTO portfolios (user_id, project_title, project_description) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $project_title, $project_description);

    if ($stmt->execute()) {
        header("Location: home.php?success=Portfolio created successfully");
        exit();
    } else {
        $error_message = "Error: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Portfolio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        :root {
            --main: #0066cc;
            --bg-light: #f9f9fb;
            --shadow: rgba(0, 0, 0, 0.1);
            --border: #e0e0e0;
            --text: #333;
        }

        * {
            box-sizing: border-box;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background: url('background.jpg') center center / cover no-repeat fixed;
            backdrop-filter: blur(4px);
            color: var(--text);
        }

        body:hover {
            background-position: center top;
            transition: background-position 0.4s ease;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 18px 40px;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 22px;
            font-weight: 600;
            color: var(--main);
        }

        .nav a {
            margin-left: 25px;
            text-decoration: none;
            color: var(--text);
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav a:hover {
            color: var(--main);
        }

        .create-portfolio-page {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 70px);
            padding: 40px 20px;
            background-color: rgba(255, 255, 255, 0.4);
        }

        .form-container {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 8px 24px var(--shadow);
            width: 100%;
            max-width: 520px;
        }

        .form-container h2 {
            margin-bottom: 25px;
            text-align: center;
            color: var(--main);
        }

        .portfolio-form input,
        .portfolio-form textarea {
            width: 100%;
            padding: 14px 16px;
            margin-bottom: 20px;
            border-radius: 12px;
            border: 1px solid var(--border);
            font-size: 15px;
            background: white;
            transition: border 0.3s ease;
        }

        .portfolio-form input:focus,
        .portfolio-form textarea:focus {
            outline: none;
            border-color: var(--main);
        }

        .portfolio-form textarea {
            min-height: 120px;
            resize: vertical;
        }

        .submit-btn {
            width: 100%;
            padding: 14px 20px;
            border: none;
            background-color: var(--main);
            color: white;
            font-size: 16px;
            font-weight: 500;
            border-radius: 12px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .submit-btn:hover {
            background-color: #0050aa;
        }

        .error {
            color: red;
            margin-bottom: 15px;
            text-align: center;
        }

        .success {
            color: green;
            margin-bottom: 15px;
            text-align: center;
        }

        @media (max-width: 600px) {
            .navbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .nav {
                margin-top: 10px;
            }

            .nav a {
                margin-left: 0;
                margin-right: 15px;
            }
        }
        .tool-buttons {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
}

.tool-btn {
    padding: 10px 16px;
    border: none;
    border-radius: 10px;
    background-color: #e6f0ff;
    color: #004080;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 14px;
}

.tool-btn:hover {
    background-color: #cce0ff;
}

.back-btn {
    background-color: #f0f0f0;
    color: #444;
}
.back-btn:hover {
    background-color: #ddd;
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

    <section class="create-portfolio-page">
        <div class="form-container">
            <h2>Create New Portfolio</h2>
            <div class="tool-buttons">
    <button onclick="history.back()" class="tool-btn back-btn" title="Go Back">
        ← Back
    </button>
    <button onclick="previewPortfolio()" class="tool-btn" title="Preview your inputs">
        🔍 Preview
    </button>
    <button onclick="clearForm()" class="tool-btn" title="Clear form">
        🧹 Clear
    </button>
    <button onclick="showTips()" class="tool-btn" title="Portfolio Tips">
        💡 Tips
    </button>
</div>

            <?php if (isset($error_message)): ?>
                <p class="error"><?= htmlspecialchars($error_message) ?></p>
            <?php endif; ?>

            <form method="POST" action="create_portfolio.php" class="portfolio-form">
                <input type="text" name="project_title" placeholder="Enter Project Title" required>
                <textarea name="project_description" placeholder="Describe your project..." required></textarea>
                <button type="submit" class="submit-btn">Create Portfolio</button>
            </form>
        </div>
    </section>

</body>
</html>
