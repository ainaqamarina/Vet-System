<?php
session_start();

// Redirect if not logged in as Clinic Assistant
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

// Add a new schedule
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_schedule'])) {
    $assistant_name = $_POST['assistant_name'];
    $schedule_date = $_POST['schedule_date'];
    $time_in = $_POST['time_in'];
    $time_out = $_POST['time_out'];
    $description = $_POST['description'];

    if (!empty($assistant_name) && !empty($schedule_date) && !empty($time_in) && !empty($time_out) && !empty($description)) {
        try {
            $stmt = $conn->prepare("INSERT INTO clinic_schedule (assistant_name, schedule_date, time_in, time_out, description) 
                                    VALUES (:assistant_name, :schedule_date, :time_in, :time_out, :description)");
            $stmt->bindParam(':assistant_name', $assistant_name);
            $stmt->bindParam(':schedule_date', $schedule_date);
            $stmt->bindParam(':time_in', $time_in);
            $stmt->bindParam(':time_out', $time_out);
            $stmt->bindParam(':description', $description);
            $stmt->execute();
            $success_message = "Schedule added successfully!";
        } catch (PDOException $e) {
            $error_message = "Error adding schedule: " . $e->getMessage();
        }
    } else {
        $error_message = "All fields are required!";
    }
}

// Delete a schedule
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    try {
        $stmt = $conn->prepare("DELETE FROM clinic_schedule WHERE schedule_id = :schedule_id");
        $stmt->bindParam(':schedule_id', $delete_id);
        $stmt->execute();
        $success_message = "Schedule deleted successfully!";
    } catch (PDOException $e) {
        $error_message = "Error deleting schedule: " . $e->getMessage();
    }
}

// Fetch all schedules
try {
    $stmt = $conn->prepare("SELECT * FROM clinic_schedule ORDER BY schedule_date ASC, time_in ASC");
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
    <title>Manage Clinic Schedule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #43766C , #638C6D);
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        .container {
            background-color: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            margin-top: 30px;
        }

        h1 {
            text-align: center;
            color: #B17457;
            margin-bottom: 20px;
        }

        .btn {
            background-color: #B17457;
        }

        .btn:hover {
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
    <div class="container">
        <h1>Manage Clinic Schedule</h1>

        <!-- Success or Error Messages -->
        <?php if (!empty($success_message)) : ?>
            <div class="alert alert-success text-center"><?= htmlspecialchars($success_message); ?></div>
        <?php elseif (!empty($error_message)) : ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <!-- Add New Schedule Form -->
        <form method="POST" action="">
            <div class="row mb-3">
                <div class="col-md-3">
                    <label for="assistant_name" class="form-label">Assistant Name</label>
                    <select name="assistant_name" id="assistant_name" class="form-select" required>
                        <option value="" disabled selected>Choose Assistant</option>
                        <option value="Nurse Balqis">Nurse Balqis</option>
                        <option value="Nurse Ilya">Nurse Ilya</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="schedule_date" class="form-label">Date</label>
                    <input type="date" name="schedule_date" id="schedule_date" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label for="time_in" class="form-label">Time In</label>
                    <input type="time" name="time_in" id="time_in" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label for="time_out" class="form-label">Time Out</label>
                    <input type="time" name="time_out" id="time_out" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label for="description" class="form-label">Description</label>
                    <input type="text" name="description" id="description" class="form-control" placeholder="E.g., Morning Shift" required>
                </div>
            </div>
            <button type="submit" name="add_schedule" class="btn btn-primary w-100">Add Schedule</button>
        </form>

        <!-- Schedule Table -->
        <h3 class="mt-4">Clinic Schedule</h3>
        <table class="table table-striped table-hover mt-3">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Assistant Name</th>
                    <th>Date</th>
                    <th>Time In</th>
                    <th>Time Out</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($schedules as $index => $schedule) : ?>
                    <tr>
                        <td><?= $index + 1; ?></td>
                        <td><?= htmlspecialchars($schedule['assistant_name']); ?></td>
                        <td><?= htmlspecialchars($schedule['schedule_date']); ?></td>
                        <td><?= htmlspecialchars($schedule['time_in']); ?></td>
                        <td><?= htmlspecialchars($schedule['time_out']); ?></td>
                        <td><?= htmlspecialchars($schedule['description']); ?></td>
                        <td>
                            <a href="?delete_id=<?= $schedule['schedule_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($schedules)) : ?>
                    <tr>
                        <td colspan="7" class="text-center">No schedules found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="text-center mt-4">
            <a href="dashboard_clinic.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>