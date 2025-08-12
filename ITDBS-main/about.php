<?php include('header.php'); ?>

<main class="about-container">
    <section class="about-box">
        <h2>About Us</h2>
        <p>Welcome to the <strong>Digital Student Portfolio System</strong> — a platform tailored for students, professionals, and creators to manage, showcase, and elevate their work. Our mission is to help you tell your story in the most visual and structured way possible.</p>

        <div class="features-grid">
            <div class="feature-card">
                <h3>🎯 Organized Portfolios</h3>
                <p>Create and manage multiple portfolio projects with ease.</p>
            </div>
            <div class="feature-card">
                <h3>👤 Personal Profile</h3>
                <p>Customize your profile to represent your unique journey and skills.</p>
            </div>
            <div class="feature-card">
                <h3>🌐 Share with the World</h3>
                <p>Generate shareable links to showcase your work to peers, recruiters, or educators.</p>
            </div>
        </div>
        <style>
            .about-container {
    background: url('background.jpg') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
    padding: 60px 20px;
    font-family: 'Segoe UI', sans-serif;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

.about-box {
    background-color: rgba(0, 0, 0, 0.8);
    color: #fff;
    padding: 40px 50px;
    border-radius: 15px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
    max-width: 1000px;
    width: 100%;
    text-align: center;
}

.about-box h2 {
    font-size: 2.8em;
    margin-bottom: 20px;
    color: #00f0ff;
    text-shadow: 0 0 10px #00f0ff;
}

.about-box p {
    font-size: 1.1em;
    line-height: 1.7;
    margin-bottom: 30px;
}

.features-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    margin-top: 30px;
    gap: 20px;
}

.feature-card {
    flex: 1;
    min-width: 280px;
    background-color: rgba(255, 255, 255, 0.05);
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 0 10px #00f0ff55;
    transition: transform 0.2s ease-in-out;
}

.feature-card:hover {
    transform: translateY(-5px);
    background-color: rgba(255, 255, 255, 0.08);
}

.feature-card h3 {
    font-size: 1.4em;
    margin-bottom: 10px;
    color: #00f0ff;
}

.about-actions {
    margin-top: 40px;
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.btn-primary,
.btn-outline {
    text-decoration: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-size: 16px;
    transition: background-color 0.3s;
}

.btn-primary {
    background-color: #00f0ff;
    color: #000;
    font-weight: bold;
}

.btn-primary:hover {
    background-color: #00b8d9;
}

.btn-outline {
    border: 2px solid #00f0ff;
    color: #00f0ff;
    background-color: transparent;
}

.btn-outline:hover {
    background-color: #00f0ff;
    color: #000;
}


        <div class="about-actions">
            <a href="home.php" class="btn-primary">Go to Dashboard</a>
            <a href="contact.php" class="btn-outline">Contact Us</a>
        </div>
    </section>
</main>

<?php include('footer.php'); ?>
