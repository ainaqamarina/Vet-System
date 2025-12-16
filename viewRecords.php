<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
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

// Fetch user's past appointments
$user_id = $_SESSION['user_id'];
try {
    $appointments_stmt = $conn->prepare("SELECT * FROM book_appointments WHERE user_id = :user_id AND appointment_date < CURDATE()");
    $appointments_stmt->bindParam(':user_id', $user_id);
    $appointments_stmt->execute();
    $appointments = $appointments_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching appointments: " . $e->getMessage());
}

// Fetch user's payment history
try {
    $payments_stmt = $conn->prepare("SELECT p.*, b.pet_name, b.appointment_date FROM payments p 
                                     JOIN book_appointments b ON p.appointment_id = b.appointment_id 
                                     WHERE p.user_id = :user_id");
    $payments_stmt->bindParam(':user_id', $user_id);
    $payments_stmt->execute();
    $payments = $payments_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching payments: " . $e->getMessage());
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #43766C , #638C6D);
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        .container {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            padding: 2rem;
            margin-top: 50px;
            max-width: 800px;
        }

        h1 {
            text-align: center;
            color: #A4947;
            font-weight: 600;
        }

        .section-title {
            color: #A4947;
            font-size: 1.5rem;
            margin-top: 1.5rem;
            font-weight: 600;
        }

        table {
            margin-top: 1rem;
            width: 100%;
        }

        th, td {
            text-align: left;
            padding: 0.75rem;
            border-bottom: 1px solid #ddd;
        }

        th {
            color: #555;
        }

        .btn-secondary {
            background-color: #ddd;
            color: #333;
        }

        .btn-secondary:hover {
            background-color: #bbb;
        }

        .back-to-dashboard {
            display: flex;
            justify-content: center;
            margin-top: 1rem;
        }

        .back-to-dashboard a {
            text-decoration: none;
            color: #A4947;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>View Records</h1>

        <!-- Past Appointments -->
        <h2 class="section-title">Past Appointments</h2>
        <?php if (!empty($appointments)) : ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Pet Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Service</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appointment) : ?>
                        <tr>
                            <td><?= htmlspecialchars($appointment['pet_name']); ?></td>
                            <td><?= htmlspecialchars($appointment['appointment_date']); ?></td>
                            <td><?= htmlspecialchars($appointment['appointment_time']); ?></td>
                            <td><?= htmlspecialchars($appointment['service']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else : ?>
            <p>No past appointments found.</p>
        <?php endif; ?>

        <!-- Payment History -->
        <h2 class="section-title">Payment History</h2>
        <?php if (!empty($payments)) : ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Pet Name</th>
                        <th>Appointment Date</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Payment Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $payment) : ?>
                        <tr>
                            <td><?= htmlspecialchars($payment['pet_name']); ?></td>
                            <td><?= htmlspecialchars($payment['appointment_date']); ?></td>
                            <td>$<?= htmlspecialchars(number_format($payment['amount'], 2)); ?></td>
                            <td><?= htmlspecialchars($payment['payment_method']); ?></td>
                            <td><?= htmlspecialchars($payment['payment_date']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else : ?>
            <p>No payment history found.</p>
        <?php endif; ?>

        <!-- Back to Dashboard Button -->
        <div class="back-to-dashboard">
            <a href="dashboard_user.php" class="btn btn-secondary w-100">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>

