<?php
include("config.php");

$name = $email = $message = $success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = htmlspecialchars(trim($_POST["name"]));
    $email   = htmlspecialchars(trim($_POST["email"]));
    $message = htmlspecialchars(trim($_POST["message"]));

    require "vendor/autoload.php";

    if (!empty($name) && !empty($email) && !empty($message) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $to = "vistalcarlosfidel@gmail.com"; // Change this to your email
        $subject = "Contact Form Message";
        $body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
        $headers = "From: $email";

        if (mail($to, $subject, $body, $headers)) {
            $success = "Message sent successfully!";
            $name = $email = $message = "";
        } else {
            $error = "Failed to send message.";
        }
    } else {
        $error = "Please fill in all fields correctly.";
    }
}
?>

<?php include('header.php'); ?>

<main class="contact-container">
    <section class="contact-box">
        <h2>Contact Us</h2>
        <p>If you have any questions, feedback, or suggestions, feel free to send us a message. We'll get back to you as soon as possible!</p>

        <?php if ($success) echo "<p class='success'>$success</p>"; ?>
        <?php if ($error) echo "<p class='error'>$error</p>"; ?>

        <form method="post" action="contact.php">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="<?= htmlspecialchars($name) ?>" required>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?= htmlspecialchars($email) ?>" required>

            <label for="message">Message</label>
            <textarea name="message" id="message" rows="5" required><?= htmlspecialchars($message) ?></textarea>

            <button type="submit" class="btn-primary">Send Message</button>
        </form>
    </section>
</main>
<Style>
    .contact-container {
    background: url('background.jpg') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
    padding: 60px 20px;
    font-family: 'Segoe UI', sans-serif;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

.contact-box {
    background-color: rgba(0, 0, 0, 0.85);
    color: #fff;
    padding: 40px 50px;
    border-radius: 15px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.4);
    max-width: 600px;
    width: 100%;
}

.contact-box h2 {
    font-size: 2.5em;
    margin-bottom: 10px;
    color: #00f0ff;
    text-shadow: 0 0 10px #00f0ff;
    text-align: center;
}

.contact-box p {
    font-size: 1.1em;
    margin-bottom: 30px;
    text-align: center;
}

form label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
}

form input[type="text"],
form input[type="email"],
form textarea {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border: none;
    border-radius: 8px;
    background-color: rgba(255, 255, 255, 0.1);
    color: #fff;
    font-size: 1em;
    resize: vertical;
    transition: background-color 0.2s ease;
}

form input:focus,
form textarea:focus {
    outline: none;
    background-color: rgba(255, 255, 255, 0.2);
}

.success {
    color: #00ff99;
    text-align: center;
    margin-bottom: 20px;
}

.error {
    color: #ff5555;
    text-align: center;
    margin-bottom: 20px;
}

.btn-primary {
    display: inline-block;
    background-color: #02a9a9ff;
    color: #000;
    padding: 12px 24px;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s ease;
    width: 100%;
}

.btn-primary:hover {
    background-color: #0688b8ff;
}
</style>

<?php include('footer.php'); ?>
