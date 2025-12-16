<?php
session_start();

// Redirect if not logged in or not a Clinic Assistant
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Clinic Assistant') {
    header("Location: login.php");
    exit();
}

// Database connection
$host = 'localhost';
$dbname = 'vet_system';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Fetch summary counts with default values
try {
    $stmt_inventory = $conn->prepare("SELECT COUNT(*) AS total_inventory FROM medical_inventory");
    $stmt_inventory->execute();
    $result_inventory = $stmt_inventory->fetch(PDO::FETCH_ASSOC);
    $total_inventory = $result_inventory['total_inventory'] ?? 0;

    $stmt_payments = $conn->prepare("SELECT COUNT(*) AS pending_payments FROM payments");
    $stmt_payments->execute();
    $result_payments = $stmt_payments->fetch(PDO::FETCH_ASSOC);
    $pending_payments = $result_payments['pending_payments'] ?? 0;
} catch (PDOException $e) {
    $error_message = "Error fetching dashboard data: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Assistant Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

     
    <style>
        body {
            background: linear-gradient(135deg, #43766C, #638C6D);
            color: #333;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            height: 100vh;
            background-color: #B17457;
            color: #fff;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .sidebar h2 {
            color: #fff;
            font-weight: bold;
            margin-bottom: 30px;
            text-align: center;
        }

        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .sidebar a i {
            margin-right: 10px;
        }

        .sidebar a:hover {
            background-color: #CBA35C;
        }

        .content {
            margin-left: 270px;
            padding: 20px;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .card-header {
            background-color: #638C6D;
            color: #fff;
            font-weight: bold;
        }

        .btn-primary {
            background-color: #B17457;
            border: none;
        }

        .btn-primary:hover {
            background-color: #CBA35C;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
    <h2>Clinic Dashboard</h2>
    <a href="manage_medical_inventory.php"><i class="fas fa-pills"></i> Medical Inventory</a>
    <a href="generate_payments.php"><i class="fas fa-dollar-sign"></i> Generate Payments</a>
    <a href="manage_clinic_schedule.php"><i class="fas fa-clock"></i> Clinic Schedule</a>
    <a href="view_medical_records.php"><i class="fas fa-notes-medical"></i> Medical Records</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>


    <!-- Main Content -->
    <div class="content">
        <h1 class="text-center mb-4">Clinic Assistant Dashboard</h1>

        <div class="container">
            <div class="row mb-4">
                <!-- Medical Inventory -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">Medical Inventory</div>
                        <div class="card-body">
                            <h3><?= htmlspecialchars((string)$total_inventory); ?></h3>
                            <p>Items in Inventory</p>
                            <a href="manage_medical_inventory.php" class="btn btn-primary">Manage Inventory</a>
                        </div>
                    </div>
                </div>

                <!-- Generate Payments -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">Generate Payments</div>
                        <div class="card-body">
                            <h3><?= htmlspecialchars((string)$pending_payments); ?></h3>
                            <p>Pending Payments</p>
                            <a href="generate_payments.php" class="btn btn-primary">Manage Payments</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <!-- Manage Schedule -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">Manage Clinic Schedule</div>
                        <div class="card-body">
                            <p>Manage schedules for Nurse Balqis and Nurse Ilya.</p>
                            <a href="manage_clinic_schedule.php" class="btn btn-primary">Manage Schedule</a>
                        </div>
                    </div>
                </div>

                <!-- View Medical Records -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">View Medical Records</div>
                        <div class="card-body">
                            <p>Access medical records created by veterinarians.</p>
                            <a href="view_medical_records.php" class="btn btn-primary">View Records</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>


