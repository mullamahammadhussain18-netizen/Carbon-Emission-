<?php require_once 'db.php'; ?>
<?php require_once 'navbar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carbon Emission Tracker - Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 1200px; margin: 50px auto; padding: 20px;">
        <h1 style="text-align: center; color: #27ae60;">Welcome to Carbon Emission Tracker</h1>
        <p style="text-align: center; font-size: 18px;">Track and reduce your carbon footprint to save our planet!</p>
        
        <div style="display: flex; justify-content: space-around; margin-top: 50px; flex-wrap: wrap;">
            <div class="card" style="background: #ecf0f1; padding: 20px; border-radius: 10px; width: 30%; text-align: center;">
                <h3>📊 Track Emissions</h3>
                <p>Monitor your daily, weekly, and monthly carbon emissions from various activities.</p>
            </div>
            <div class="card" style="background: #ecf0f1; padding: 20px; border-radius: 10px; width: 30%; text-align: center;">
                <h3>💡 Get Tips</h3>
                <p>Receive personalized tips to reduce your carbon footprint effectively.</p>
            </div>
            <div class="card" style="background: #ecf0f1; padding: 20px; border-radius: 10px; width: 30%; text-align: center;">
                <h3>🌱 Make Impact</h3>
                <p>Join our community to make a real difference in fighting climate change.</p>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 40px;">
            <a href="register.php" style="background: #27ae60; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px;">Get Started</a>
        </div>
    </div>
    
    <?php require_once 'footer.php'; ?>
</body>
</html>