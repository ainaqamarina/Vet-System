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

// Update appointment status
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointment_id = $_POST['appointment_id'];
    $status = $_POST['status'];

    try {
        $stmt = $conn->prepare("UPDATE book_appointments SET status = :status WHERE appointment_id = :appointment_id");
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':appointment_id', $appointment_id);
        $stmt->execute();
        $success_message = "Appointment status updated to '$status'.";
    } catch (PDOException $e) {
        $error_message = "Error updating appointment: " . $e->getMessage();
    }
}

// Fetch appointments grouped by status
try {
    $stmt_pending = $conn->prepare("SELECT * FROM book_appointments WHERE status = 'Pending'");
    $stmt_pending->execute();
    $appointments_pending = $stmt_pending->fetchAll(PDO::FETCH_ASSOC);

    $stmt_other = $conn->prepare("SELECT * FROM book_appointments WHERE status != 'Pending'");
    $stmt_other->execute();
    $appointments_other = $stmt_other->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching appointments: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #43766C , #638C6D);
            color: #333;
            font-family: 'Poppins', sans-serif;
        }

        .container {
            background: #fff;
            margin-top: 50px;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        }

        h1, h2 {
            color: #B17457;
            font-weight: bold;
        }

        .table thead {
            background-color: #B17457;
            color: white;
        }

        .btn-sm {
            margin: 2px;
        }

        .alert {
            margin-top: 10px;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center mb-4">Manage Appointments</h1>

        <!-- Success/Error Message -->
        <?php if (!empty($success_message)) : ?>
            <div class="alert alert-success text-center"><?= $success_message; ?></div>
        <?php elseif (!empty($error_message)) : ?>
            <div class="alert alert-danger text-center"><?= $error_message; ?></div>
        <?php endif; ?>

        <!-- Pending Appointments -->
        <h2>Pending Appointments</h2>
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Pet Name</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Service</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($appointments_pending)) : ?>
                    <?php foreach ($appointments_pending as $appointment) : ?>
                        <tr>
                            <td><?= htmlspecialchars($appointment['pet_name']); ?></td>
                            <td><?= htmlspecialchars($appointment['appointment_date']); ?></td>
                            <td><?= htmlspecialchars($appointment['appointment_time']); ?></td>
                            <td><?= htmlspecialchars($appointment['service']); ?></td>
                            <td>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="appointment_id" value="<?= $appointment['appointment_id']; ?>">
                                    <button type="submit" name="status" value="Accepted" class="btn btn-success btn-sm">Accept</button>
                                    <button type="submit" name="status" value="Rejected" class="btn btn-danger btn-sm">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="5" class="text-center">No pending appointments.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Other Appointments -->
        <h2 class="mt-5">Other Appointments</h2>
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Pet Name</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Service</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($appointments_other)) : ?>
                    <?php foreach ($appointments_other as $appointment) : ?>
                        <tr>
                            <td><?= htmlspecialchars($appointment['pet_name']); ?></td>
                            <td><?= htmlspecialchars($appointment['appointment_date']); ?></td>
                            <td><?= htmlspecialchars($appointment['appointment_time']); ?></td>
                            <td><?= htmlspecialchars($appointment['service']); ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    if ($appointment['status'] === 'Accepted') echo 'success';
                                    elseif ($appointment['status'] === 'Rejected') echo 'danger';
                                    else echo 'secondary'; 
                                ?>">
                                    <?= htmlspecialchars($appointment['status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="5" class="text-center">No completed or rejected appointments.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Back to Dashboard -->
        <div class="text-center mt-3">
            <a href="dashboard_vet.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
