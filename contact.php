<?php require_once 'db.php'; ?>
<?php require_once 'navbar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - Carbon Emission Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 800px; margin: 50px auto; padding: 20px;">
        <h1 style="color: #27ae60;">Contact Us</h1>
        <p>Have questions or suggestions? We'd love to hear from you!</p>
        
        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = htmlspecialchars($_POST['name']);
            $email = htmlspecialchars($_POST['email']);
            $message = htmlspecialchars($_POST['message']);
            
            // In production, send email here
            echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;'>Thank you $name! We'll get back to you soon.</div>";
        }
        ?>
        
        <form method="POST" style="display: flex; flex-direction: column; gap: 15px;">
            <input type="text" name="name" placeholder="Your Name" required style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            <input type="email" name="email" placeholder="Your Email" required style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            <textarea name="message" rows="5" placeholder="Your Message" required style="padding: 10px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
            <button type="submit" style="background: #27ae60; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer;">Send Message</button>
        </form>
        
        <div style="margin-top: 40px;">
            <h3>Other Ways to Reach Us</h3>
            <p>📧 Email: support@carbonemissiontracker.com</p>
            <p>📞 Phone: +1 (555) 123-4567</p>
            <p>📍 Address: 123 Green Street, Eco City, 12345</p>
        </div>
    </div>
    
    <?php require_once 'footer.php'; ?>
</body>
</html>