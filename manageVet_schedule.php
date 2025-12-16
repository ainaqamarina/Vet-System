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

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? '';
    $schedule_id = $_POST['schedule_id'] ?? null;

    // Handle Add or Update actions
    if ($action == "add" || $action == "update") {
        $vet_name = htmlspecialchars($_POST['vet_name'] ?? '');
        $schedule_date = $_POST['schedule_date'] ?? '';
        $time_in = $_POST['time_in'] ?? '';
        $time_out = $_POST['time_out'] ?? '';
        $description = htmlspecialchars($_POST['description'] ?? '');

        try {
            if ($action == "add") {
                $stmt = $conn->prepare("INSERT INTO vet_schedule (vet_name, schedule_date, time_in, time_out, description) 
                                        VALUES (:vet_name, :schedule_date, :time_in, :time_out, :description)");
                $stmt->execute([
                    ':vet_name' => $vet_name,
                    ':schedule_date' => $schedule_date,
                    ':time_in' => $time_in,
                    ':time_out' => $time_out,
                    ':description' => $description
                ]);
                $success_message = "Schedule added successfully!";
            } elseif ($action == "update" && $schedule_id) {
                $stmt = $conn->prepare("UPDATE vet_schedule 
                                        SET vet_name = :vet_name, schedule_date = :schedule_date, 
                                            time_in = :time_in, time_out = :time_out, description = :description 
                                        WHERE schedule_id = :schedule_id");
                $stmt->execute([
                    ':vet_name' => $vet_name,
                    ':schedule_date' => $schedule_date,
                    ':time_in' => $time_in,
                    ':time_out' => $time_out,
                    ':description' => $description,
                    ':schedule_id' => $schedule_id
                ]);
                $success_message = "Schedule updated successfully!";
            }
        } catch (PDOException $e) {
            $error_message = "Error: " . $e->getMessage();
        }
    }
    // Handle Delete action
    elseif ($action == "delete" && $schedule_id) {
        try {
            $stmt = $conn->prepare("DELETE FROM vet_schedule WHERE schedule_id = :schedule_id");
            $stmt->execute([':schedule_id' => $schedule_id]);
            $success_message = "Schedule deleted successfully!";
        } catch (PDOException $e) {
            $error_message = "Error deleting schedule: " . $e->getMessage();
        }
    }
}

// Fetch all schedules
try {
    $stmt = $conn->prepare("SELECT * FROM vet_schedule ORDER BY schedule_date, time_in");
    $stmt->execute();
    $schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching schedules: " . $e->getMessage());
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Vet Schedule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #43766C , #638C6D);
            color: #333;
            font-family: 'Poppins', sans-serif;
        }

        .container {
            background: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            margin-top: 30px;
        }

        h1 {
            color: #B17457;
            font-weight: bold;
        }

        .table thead {
            background-color: #B17457;
            color: white;
        }

        .btn-primary {
            background-color: #B17457 ;
            border: none;
        }

        .btn-primary:hover {
            background-color: #CBA35C;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }
        
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center mb-4">Manage Vet Schedule</h1>

        <!-- Success/Error Messages -->
        <?php if (!empty($success_message)) : ?>
            <div class="alert alert-success"><?= htmlspecialchars($success_message); ?></div>
        <?php elseif (!empty($error_message)) : ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <!-- Add Schedule Form -->
        <form method="POST" class="mb-4">
            <input type="hidden" name="action" value="add">
            <div class="mb-3">
                <label for="vet_name" class="form-label">Vet Name</label>
                <select name="vet_name" id="vet_name" class="form-select" required>
                    <option value="" disabled selected>Choose Vet</option>
                    <option value="Dr. Aina">Dr. Aina</option>
                    <option value="Dr. Mai">Dr. Mai</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="schedule_date" class="form-label">Date</label>
                <input type="date" name="schedule_date" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="time_in" class="form-label">Time In</label>
                <input type="time" name="time_in" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="time_out" class="form-label">Time Out</label>
                <input type="time" name="time_out" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <input type="text" name="description" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Add Schedule</button>
        </form>

        <!-- Schedule Table -->
        <h2>Existing Schedules</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Vet Name</th>
                    <th>Date</th>
                    <th>Time In</th>
                    <th>Time Out</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($schedules as $schedule) : ?>
                    <tr>
                        <td><?= htmlspecialchars($schedule['vet_name']); ?></td>
                        <td><?= htmlspecialchars($schedule['schedule_date']); ?></td>
                        <td><?= htmlspecialchars($schedule['time_in']); ?></td>
                        <td><?= htmlspecialchars($schedule['time_out']); ?></td>
                        <td><?= htmlspecialchars($schedule['description']); ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="schedule_id" value="<?= $schedule['schedule_id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Back to Dashboard -->
        <div class="text-center mt-3">
            <a href="dashboard_vet.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
