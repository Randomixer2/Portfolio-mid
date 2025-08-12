<?php
session_start();
require 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// If profile is already completed, skip this page
$stmt_check = $conn->prepare("SELECT profile_completed FROM users WHERE id = ?");
$stmt_check->bind_param("i", $_SESSION['user_id']);
$stmt_check->execute();
$result_check = $stmt_check->get_result();
if ($result_check->num_rows > 0) {
    $row = $result_check->fetch_assoc();
    if ((int)$row['profile_completed'] === 1) {
        header("Location: home.php");
        exit;
    }
}

$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $location = trim($_POST['location']);
    $gender = trim($_POST['gender']);
    $interests = trim($_POST['interests']);

    // Update profile and mark as completed
    $stmt = $conn->prepare("UPDATE users SET full_name=?, phone=?, location=?, gender=?, interests=?, profile_completed=1 WHERE id=?");
    $stmt->bind_param("sssssi", $full_name, $phone, $location, $gender, $interests, $_SESSION['user_id']);
    $stmt->execute();

    $success = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Complete Your Profile</title>
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        color: white;
        background: url('your-background.jpg') no-repeat center center fixed;
        background-size: cover;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    .form-container {
        background: rgba(0, 0, 0, 0.7);
        padding: 30px;
        border-radius: 15px;
        width: 350px;
        text-align: center;
        box-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
        animation: fadeIn 1s ease;
    }
    .form-container h2 {
        margin-bottom: 20px;
    }
    input, select {
        width: 100%;
        padding: 10px;
        margin: 8px 0;
        border-radius: 8px;
        border: none;
        outline: none;
        font-size: 14px;
    }
    button {
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 8px;
        background: #4CAF50;
        color: white;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }
    button:hover {
        background: #45a049;
    }
    .success {
        animation: popUp 0.6s ease forwards;
        background: #28a745;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 15px;
    }
    @keyframes fadeIn {
        from {opacity: 0; transform: scale(0.95);}
        to {opacity: 1; transform: scale(1);}
    }
    @keyframes popUp {
        from {opacity: 0; transform: translateY(-10px);}
        to {opacity: 1; transform: translateY(0);}
    }
</style>
</head>
<body>
<div class="form-container">
    <?php if ($success): ?>
        <div class="success">✅ Profile saved successfully!</div>
        <script>
            setTimeout(function(){
                window.location.href = "home.php";
            }, 1500);
        </script>
    <?php endif; ?>
    
    <h2>Complete Your Profile</h2>
    <form method="POST">
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="text" name="phone" placeholder="Phone Number">
        <input type="text" name="location" placeholder="Location">
        <select name="gender">
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>
        <input type="text" name="interests" placeholder="What you want to create (e.g., music, art)">
        <button type="submit">Save Profile</button>
    </form>
</div>
</body>
</html>
