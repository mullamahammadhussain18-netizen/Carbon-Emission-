<?php require_once 'db.php'; ?>
<?php require_once 'navbar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - Carbon Emission Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 800px; margin: 50px auto; padding: 20px;">
        <h1 style="color: #27ae60;">About Us</h1>
        <p>We are dedicated to helping individuals and businesses understand and reduce their carbon emissions. Our platform provides easy-to-use tools to track emissions from electricity, gas, transportation, and flights.</p>
        
        <h2>Our Mission</h2>
        <p>To empower everyone to take action against climate change by making carbon tracking simple and accessible.</p>
        
        <h2>Why Carbon Tracking?</h2>
        <p>Carbon dioxide (CO2) is the primary greenhouse gas emitted through human activities. By tracking your carbon footprint, you can identify areas for improvement and reduce your environmental impact.</p>
        
        <h2>How It Works</h2>
        <ul>
            <li>Register an account</li>
            <li>Log your daily activities (electricity use, car miles, flights, etc.)</li>
            <li>View your carbon emissions dashboard</li>
            <li>Get recommendations to reduce your footprint</li>
        </ul>
    </div>
    
    <?php require_once 'footer.php'; ?>
</body>
</html>