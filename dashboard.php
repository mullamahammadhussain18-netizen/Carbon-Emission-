<?php require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';

// Handle emission submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_emission'])) {
    $electricity = $_POST['electricity'] ?? 0;
    $gas = $_POST['gas'] ?? 0;
    $car_miles = $_POST['car_miles'] ?? 0;
    $flight_hours = $_POST['flight_hours'] ?? 0;
    
    // Simple emission calculation (example factors)
    $total = ($electricity * 0.5) + ($gas * 5.3) + ($car_miles * 0.4) + ($flight_hours * 90);
    
    $stmt = $pdo->prepare("INSERT INTO emissions (user_id, electricity_kwh, natural_gas_therms, car_miles, flight_hours, total_emission) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $electricity, $gas, $car_miles, $flight_hours, $total]);
    $message = 'Emission record added successfully!';
}

// Fetch user's emissions
$stmt = $pdo->prepare("SELECT * FROM emissions WHERE user_id = ? ORDER BY record_date DESC");
$stmt->execute([$user_id]);
$emissions = $stmt->fetchAll();

// Calculate totals
$total_emission = array_sum(array_column($emissions, 'total_emission'));
?>

<?php require_once 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Carbon Emission Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 1200px; margin: 50px auto; padding: 20px;">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>! 🌿</h1>
        
        <div style="background: #27ae60; color: white; padding: 20px; border-radius: 10px; margin-bottom: 30px; text-align: center;">
            <h2>Your Total Carbon Footprint</h2>
            <p style="font-size: 48px; margin: 10px 0;"><?php echo number_format($total_emission, 2); ?> kg CO2e</p>
            <p>Total emissions from all recorded activities</p>
        </div>
        
        <?php if($message): ?>
            <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <!-- Add Emission Form -->
            <div style="background: #ecf0f1; padding: 20px; border-radius: 10px;">
                <h3>Add New Emission Record</h3>
                <form method="POST">
                    <input type="number" step="any" name="electricity" placeholder="Electricity (kWh)" style="width: 100%; padding: 8px; margin-bottom: 10px;">
                    <input type="number" step="any" name="gas" placeholder="Natural Gas (therms)" style="width: 100%; padding: 8px; margin-bottom: 10px;">
                    <input type="number" step="any" name="car_miles" placeholder="Car Miles Driven" style="width: 100%; padding: 8px; margin-bottom: 10px;">
                    <input type="number" step="any" name="flight_hours" placeholder="Flight Hours" style="width: 100%; padding: 8px; margin-bottom: 10px;">
                    <button type="submit" name="submit_emission" style="background: #27ae60; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; width: 100%;">Calculate & Save</button>
                </form>
            </div>
            
            <!-- Tips Section -->
            <div style="background: #ecf0f1; padding: 20px; border-radius: 10px;">
                <h3>💡 Reduce Your Footprint</h3>
                <ul>
                    <li>Use energy-efficient appliances</li>
                    <li>Switch to LED bulbs</li>
                    <li>Walk or bike for short trips</li>
                    <li>Reduce, reuse, recycle</li>
                    <li>Consider plant-based meals</li>
                </ul>
            </div>
        </div>
        
        <!-- Emission History -->
        <div style="margin-top: 30px;">
            <h3>Your Emission History</h3>
            <?php if(count($emissions) > 0): ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="background: #2c3e50; color: white;">
                        <tr>
                            <th style="padding: 10px;">Date</th>
                            <th style="padding: 10px;">Electricity (kWh)</th>
                            <th style="padding: 10px;">Gas (therms)</th>
                            <th style="padding: 10px;">Car Miles</th>
                            <th style="padding: 10px;">Flight Hours</th>
                            <th style="padding: 10px;">Total (kg CO2e)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($emissions as $e): ?>
                            <tr style="border-bottom: 1px solid #ddd;">
                                <td style="padding: 10px;"><?php echo $e['record_date']; ?></td>
                                <td style="padding: 10px;"><?php echo $e['electricity_kwh']; ?></td>
                                <td style="padding: 10px;"><?php echo $e['natural_gas_therms']; ?></td>
                                <td style="padding: 10px;"><?php echo $e['car_miles']; ?></td>
                                <td style="padding: 10px;"><?php echo $e['flight_hours']; ?></td>
                                <td style="padding: 10px;"><?php echo number_format($e['total_emission'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No emission records yet. Add your first record above!</p>
            <?php endif; ?>
        </div>
    </div>
    
    <?php require_once 'footer.php'; ?>
</body>
</html>