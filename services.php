<?php require_once 'db.php'; ?>
<?php require_once 'navbar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Services - Carbon Emission Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 1200px; margin: 50px auto; padding: 20px;">
        <h1 style="color: #27ae60; text-align: center;">Our Services</h1>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 40px;">
            <div style="background: #ecf0f1; padding: 20px; border-radius: 10px;">
                <h3>📈 Personal Carbon Calculator</h3>
                <p>Calculate your personal carbon footprint based on your lifestyle choices including home energy, transportation, and diet.</p>
            </div>
            
            <div style="background: #ecf0f1; padding: 20px; border-radius: 10px;">
                <h3>🏢 Business Emissions Tracking</h3>
                <p>Comprehensive carbon accounting for businesses of all sizes. Track Scope 1, 2, and 3 emissions.</p>
            </div>
            
            <div style="background: #ecf0f1; padding: 20px; border-radius: 10px;">
                <h3>📊 Analytics & Reports</h3>
                <p>Generate detailed reports showing your emission trends over time and compare with benchmarks.</p>
            </div>
            
            <div style="background: #ecf0f1; padding: 20px; border-radius: 10px;">
                <h3>💚 Carbon Offset Recommendations</h3>
                <p>Get suggestions for verified carbon offset projects to neutralize your unavoidable emissions.</p>
            </div>
            
            <div style="background: #ecf0f1; padding: 20px; border-radius: 10px;">
                <h3>🎯 Goal Setting</h3>
                <p>Set emission reduction targets and track your progress with personalized action plans.</p>
            </div>
            
            <div style="background: #ecf0f1; padding: 20px; border-radius: 10px;">
                <h3>🤝 Community Challenges</h3>
                <p>Join community challenges to compete in reducing emissions and share eco-friendly tips.</p>
            </div>
        </div>
    </div>
    
    <?php require_once 'footer.php'; ?>
</body>
</html>