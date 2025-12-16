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

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $pet_name = htmlspecialchars($_POST['pet_name']);
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $service = htmlspecialchars($_POST['service']);

    if (!empty($pet_name) && !empty($appointment_date) && !empty($appointment_time) && !empty($service)) {
        try {
            $stmt = $conn->prepare("INSERT INTO book_appointments (user_id, pet_name, appointment_date, appointment_time, service, status) 
                                    VALUES (:user_id, :pet_name, :appointment_date, :appointment_time, :service, 'Pending')");
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':pet_name', $pet_name);
            $stmt->bindParam(':appointment_date', $appointment_date);
            $stmt->bindParam(':appointment_time', $appointment_time);
            $stmt->bindParam(':service', $service);

            $stmt->execute();
            $success_message = "Appointment booked successfully! Status: Pending";
        } catch (PDOException $e) {
            $error_message = "Error: " . $e->getMessage();
        }
    } else {
        $error_message = "All fields are required!";
    }
}

// Fetch all appointments for the logged-in user
$user_id = $_SESSION['user_id'];
try {
    $stmt = $conn->prepare("SELECT * FROM book_appointments WHERE user_id = :user_id ORDER BY created_at DESC");
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching appointments: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment</title>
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

        label {
            font-weight: 600;
            color: #555;
        }

        .btn-primary {
            background-color: #AAB396;
            border: none;
        }

        .btn-primary:hover {
            background-color: #AAB396;
        }

        .table thead {
            background-color: #AAB396;
            color: #fff;
        }

        .btn-secondary {
            background-color: #ddd;
            color: #333;
        }

        .btn-secondary:hover {
            background-color: #bbb;
        }

        .alert {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Book an Appointment</h1>

        <!-- Success or Error Messages -->
        <?php if (!empty($success_message)) : ?>
            <div class="alert alert-success text-center"><?= $success_message; ?></div>
        <?php elseif (!empty($error_message)) : ?>
            <div class="alert alert-danger text-center"><?= $error_message; ?></div>
        <?php endif; ?>

        <!-- Appointment Form -->
        <form method="POST" action="bookAppointment.php" class="mt-4">
            <div class="mb-3">
                <label for="pet_name" class="form-label">Pet Name</label>
                <input type="text" class="form-control" id="pet_name" name="pet_name" placeholder="Enter your pet's name" required>
            </div>
            <div class="mb-3">
                <label for="appointment_date" class="form-label">Appointment Date</label>
                <input type="date" class="form-control" id="appointment_date" name="appointment_date" required>
            </div>
            <div class="mb-3">
                <label for="appointment_time" class="form-label">Appointment Time</label>
                <input type="time" class="form-control" id="appointment_time" name="appointment_time" required>
            </div>
            <div class="mb-3">
                <label for="service" class="form-label">Select Service</label>
                <select class="form-select" id="service" name="service" required>
                    <option value="" disabled selected>Choose a Service</option>
                    <option value="Spaying and Neutering">Spaying and Neutering</option>
                    <option value="Dental Care">Dental Care</option>
                    <option value="Emergency Care">Emergency Care</option>
                    <option value="Pet Grooming">Pet Grooming</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Submit</button>
        </form>

        <!-- List of Appointments -->
        <h2 class="mt-5">Your Appointments</h2>
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Pet Name</th>
                    <th>Appointment Date</th>
                    <th>Appointment Time</th>
                    <th>Service</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($appointments)) : ?>
                    <?php foreach ($appointments as $appointment) : ?>
                        <tr>
                            <td><?= htmlspecialchars($appointment['pet_name']); ?></td>
                            <td><?= htmlspecialchars($appointment['appointment_date']); ?></td>
                            <td><?= htmlspecialchars($appointment['appointment_time']); ?></td>
                            <td><?= htmlspecialchars($appointment['service']); ?></td>
                            <td><?= htmlspecialchars($appointment['status']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="5" class="text-center">No appointments found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Back to Dashboard Button -->
        <div class="text-center mt-3">
            <a href="dashboard_user.php" class="btn btn-secondary w-100">Back to Dashboard</a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
        <p class="mb-0">&copy; 2024 Paw & Claw Clinic| All rights reserved.</p>
    </footer>
    
</body>
</html>
