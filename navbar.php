<nav style="background: #2c3e50; padding: 15px; color: white;">
    <div style="display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: auto;">
        <a href="index.php" style="color: white; text-decoration: none; font-size: 24px;">🌿 Carbon Emission Tracker</a>
        <div>
            <a href="index.php" style="color: white; text-decoration: none; margin: 0 15px;">Home</a>
            <a href="about.php" style="color: white; text-decoration: none; margin: 0 15px;">About</a>
            <a href="services.php" style="color: white; text-decoration: none; margin: 0 15px;">Services</a>
            <a href="contact.php" style="color: white; text-decoration: none; margin: 0 15px;">Contact</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" style="color: white; text-decoration: none; margin: 0 15px;">Dashboard</a>
                <a href="logout.php" style="color: white; text-decoration: none; margin: 0 15px;">Logout</a>
            <?php else: ?>
                <a href="login.php" style="color: white; text-decoration: none; margin: 0 15px;">Login</a>
                <a href="register.php" style="color: white; text-decoration: none; margin: 0 15px;">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>