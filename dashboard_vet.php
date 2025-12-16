<?php
session_start();

// Redirect if not logged in or not a veterinarian
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Veterinarian') {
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

// Fetch today's schedules
try {
    $today = date('Y-m-d');
    $stmt_schedule = $conn->prepare("SELECT * FROM vet_schedule WHERE schedule_date = :today ORDER BY time_in");
    $stmt_schedule->bindParam(':today', $today);
    $stmt_schedule->execute();
    $schedules = $stmt_schedule->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = "Error fetching schedules: " . $e->getMessage();
}

// Fetch total appointments
try {
    $stmt_appointments = $conn->prepare("SELECT COUNT(*) AS total FROM book_appointments WHERE status = 'Accepted'");
    $stmt_appointments->execute();
    $total_appointments = $stmt_appointments->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
} catch (PDOException $e) {
    $error_message = "Error fetching appointments: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vet Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" integrity="sha512-5A8nwdMOWrSz20fDsjczgUidUBR8liPYU+WymTZP1lmY9G6Oc7HlZv156XqnsgNUzTyMefFTcsFH/tnJE/+xBg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            background: linear-gradient(135deg, #43766C , #638C6D);
            font-family: 'Poppins', sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .dashboard-header {
            color: #fff;
            text-align: center;
            padding: 30px 0;
        }

        .card {
            margin-top: 25px;
            border: none;
            border-radius: 10px;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            height: 200px;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        .card-header {
            background-color: #FADA7A;
            color: #000;
            font-weight: bold;
        }

        .btn-primary {
            background-color: #B17457;
            border: none;
        }

        .btn-primary:hover {
            background-color: #CBA35C;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        footer {
            background-color: #333;
            color: white;
            padding: 20px 0;
            text-align: center;
            width: 100%;
            flex-shrink: 0;
        }

        .sidebar {
            height: 100%;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #fff;
            padding-top: 20px;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            transition: margin-left 0.3s ease;
        }

        .container {
            margin-left: 270px;
            padding: 20px;
            flex: 1;
            transition: margin-left 0.3s ease;
        }

        .sidebar a {
            padding: 10px 15px;
            text-decoration: none;
            font-size: 18px;
            color: #333;
            display: block;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background-color: #CEE6F3;
            color: #B17457;
        }

        .sidebar.closed {
            margin-left: -250px;
        }

        .container.sidebar-closed {
            margin-left: 20px;
        }

        .toggle-btn {
            position: absolute;
            top: 20px;
            left: 260px;
            font-size: 20px;
            cursor: pointer;
            color: white;
            z-index: 1000;
        }

        @media (max-width: 768px) {
        .container {
            margin-left: 20px;
        }

        .sidebar {
            width: 200px;
        }

        .toggle-btn {
            left: 210px;
        }

        .container.sidebar-closed {
            margin-left: 0;
        }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <h2 class="text-center">DASHBOARD</h2>
        <a href="#"><i class="fa fa-home"></i> Home</a>
        <a href="VetManageApp.php"><i class="fa fa-calendar"></i> Appointments</a>
        <a href="medicalVet.php"><i class="fa fa-medkit"></i> Medical Records</a>
        <a href="manageVet_schedule.php"><i class="fa fa-clock-o"></i> Schedule</a>
        <a href="logout.php"><i class="fa fa-sign-out"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="container" id="content">
        <span class="toggle-btn" onclick="toggleSidebar()">&#9776;</span>
        <div class="dashboard-header" >
            <h1>Welcome, Veterinarian</h1>
            <p>Your daily overview and management tools</p>
        </div>

        <div class="row">
            <!-- Total Appointments Card -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">Total Accepted Appointments</div>
                    <div class="card-body">
                        <h2><?= htmlspecialchars($total_appointments); ?></h2>
                        <p>Accepted Appointments</p>
                        <a href="VetManageApp.php" class="btn btn-primary">Manage Appointments</a>
                    </div>
                </div>
            </div>

            <!-- Today's Schedule Card -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">Today's Schedule</div>
                    <div class="card-body">
                        <?php if (!empty($schedules)) : ?>
                            <ul class="list-unstyled">
                                <?php foreach ($schedules as $schedule) : ?>
                                    <li>
                                        <strong><?= htmlspecialchars($schedule['vet_name']); ?>:</strong>
                                        <?= htmlspecialchars($schedule['time_in'] . " - " . $schedule['time_out']); ?>
                                        - <?= htmlspecialchars($schedule['description']); ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else : ?>
                            <p>No schedule for today.</p>
                        <?php endif; ?>
                        <a href="manageVet_schedule.php" class="btn btn-primary">Manage Schedule</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Paw Claw Clinic | All Rights Reserved</p>
    </footer>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content');

            sidebar.classList.toggle('closed');
            content.classList.toggle('sidebar-closed');
        }
    </script>
</body>
</html>
