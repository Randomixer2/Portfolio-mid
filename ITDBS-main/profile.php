<?php
session_start();
require 'config.php'; // Database connection file

// Directory for uploaded images
$upload_dir = 'uploads/';
$success = $error = null;
$user = null;

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $location = trim($_POST['location']);
    $gender = trim($_POST['gender']);
    $interest = trim($_POST['interest']);

    $profile_picture_name = null;

    // Profile picture upload handling
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['profile_picture']['tmp_name'];
        $file_name = basename($_FILES['profile_picture']['name']);
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($file_ext, $allowed_ext)) {
            $new_file_name = uniqid('profile_', true) . '.' . $file_ext;
            $file_path = $upload_dir . $new_file_name;

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            if (move_uploaded_file($file_tmp, $file_path)) {
                $profile_picture_name = $new_file_name;
            } else {
                $error = "Failed to upload the profile picture.";
            }
        } else {
            $error = "Invalid file type. Only JPG, JPEG, PNG, and GIF files are allowed.";
        }
    }

    // Update database
    if (!$error) {
        if ($profile_picture_name) {
            $stmt = $conn->prepare("
                UPDATE users 
                SET full_name = ?, phone = ?, location = ?, gender = ?, interest = ?, profile_picture = ? 
                WHERE id = ?
            ");
            $stmt->bind_param('ssssssi', $full_name, $phone, $location, $gender, $interest, $profile_picture_name, $_SESSION['user_id']);
        } else {
            $stmt = $conn->prepare("
                UPDATE users 
                SET full_name = ?, phone = ?, location = ?, gender = ?, interests = ? 
                WHERE id = ?
            ");
            $stmt->bind_param('sssssi', $full_name, $phone, $location, $gender, $interest, $_SESSION['user_id']);
        }

        $stmt->execute();

        if ($stmt->affected_rows >= 0) {
            $_SESSION['full_name'] = $full_name;
            if ($profile_picture_name) {
                $_SESSION['profile_picture'] = $profile_picture_name;
            }
            $success = "Profile saved successfully.";
        } else {
            $error = "An error occurred while saving.";
        }
        $stmt->close();
    }
}

// Fetch user data
$stmt = $conn->prepare("SELECT full_name, phone, location, gender, interests, profile_picture FROM users WHERE id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
}
$stmt->close();

$profile_picture = isset($user['profile_picture']) ? $upload_dir . $user['profile_picture'] : 'default.png';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create/Edit Profile</title>
    <style>
        body {
            background: url('background.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: #fff;
        }
        .container {
            max-width: 500px;
            margin: 50px auto;
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 10px;
            color: #333;
        }
        h1 {
            text-align: center;
            color: #3b5998;
        }
        .profile-picture-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .profile-picture-container img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #3b5998;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        label {
            font-weight: bold;
            color: #3b5998;
        }
        input[type="text"],
        input[type="file"],
        select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #3b5998;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #2e477a;
        }
        .success { text-align: center; color: green; font-weight: bold; }
        .error { text-align: center; color: red; font-weight: bold; }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #3b5998;
            font-weight: bold;
        }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Create / Edit Profile</h1>
        <?php if ($success): ?><p class="success"><?= htmlspecialchars($success) ?></p><?php endif; ?>
        <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>

        <div class="profile-picture-container">
            <img src="<?= htmlspecialchars($profile_picture) ?>" alt="Profile Picture">
        </div>

        <form method="POST" enctype="multipart/form-data">
            <label for="full_name">Full Name:</label>
            <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" required>

            <label for="phone">Phone Number:</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">

            <label for="location">Location:</label>
            <input type="text" name="location" value="<?= htmlspecialchars($user['location'] ?? '') ?>">

            <label for="gender">Gender:</label>
            <select name="gender">
                <option value="">Select</option>
                <option value="Male" <?= (isset($user['gender']) && $user['gender'] === 'Male') ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= (isset($user['gender']) && $user['gender'] === 'Female') ? 'selected' : '' ?>>Female</option>
                <option value="Other" <?= (isset($user['gender']) && $user['gender'] === 'Other') ? 'selected' : '' ?>>Other</option>
            </select>

            <label for="interest">What do you want to create? (Music, Art, etc.):</label>
            <input type="text" name="interest" value="<?= htmlspecialchars($user['interest'] ?? '') ?>">

            <label for="profile_picture">Profile Picture:</label>
            <input type="file" name="profile_picture" accept="image/*">

            <button type="submit">Save Changes</button>
        </form>

        <a href="dashboard.php" class="back-link">Back to Dashboard</a>
    </div>
</body>
</html>
