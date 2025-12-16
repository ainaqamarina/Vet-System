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

// Handle medical record submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointment_id = $_POST['appointment_id'];
    $diagnosis = !empty($_POST['diagnosis']) ? htmlspecialchars($_POST['diagnosis']) : '';
    $treatment = !empty($_POST['treatment']) ? htmlspecialchars($_POST['treatment']) : '';
    $medication = !empty($_POST['medication']) ? htmlspecialchars($_POST['medication']) : '';
    $price = !empty($_POST['price']) ? (float)$_POST['price'] : null;

    try {
        // Fetch the pet name for the selected appointment
        $stmt_pet = $conn->prepare("SELECT pet_name FROM book_appointments WHERE appointment_id = :appointment_id");
        $stmt_pet->bindParam(':appointment_id', $appointment_id);
        $stmt_pet->execute();
        $result = $stmt_pet->fetch(PDO::FETCH_ASSOC);
        $pet_name = $result['pet_name'] ?? null;

        if ($pet_name) {
            // Check if record exists
            $stmt_check = $conn->prepare("SELECT * FROM medical_records WHERE appointment_id = :appointment_id");
            $stmt_check->bindParam(':appointment_id', $appointment_id);
            $stmt_check->execute();

            if ($stmt_check->rowCount() > 0) {
                // Update record
                $stmt = $conn->prepare("UPDATE medical_records 
                                        SET diagnosis = :diagnosis, treatment = :treatment, medication = :medication, price = :price
                                        WHERE appointment_id = :appointment_id");
            } else {
                // Insert new record
                $stmt = $conn->prepare("INSERT INTO medical_records (appointment_id, pet_name, diagnosis, treatment, medication, price) 
                                        VALUES (:appointment_id, :pet_name, :diagnosis, :treatment, :medication, :price)");
                $stmt->bindParam(':pet_name', $pet_name);
            }

            $stmt->bindParam(':appointment_id', $appointment_id);
            $stmt->bindParam(':diagnosis', $diagnosis);
            $stmt->bindParam(':treatment', $treatment);
            $stmt->bindParam(':medication', $medication);
            $stmt->bindParam(':price', $price);
            $stmt->execute();

            $success_message = "Medical record saved successfully!";
        } else {
            $error_message = "Invalid appointment selected.";
        }
    } catch (PDOException $e) {
        $error_message = "Error saving record: " . $e->getMessage();
    }
}

// Fetch all accepted appointments
try {
    $stmt = $conn->prepare("SELECT * FROM book_appointments WHERE status = 'Accepted'");
    $stmt->execute();
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching appointments: " . $e->getMessage());
}

// Fetch all medications from medical_inventory
try {
    $stmt_med = $conn->prepare("SELECT item_name FROM medical_inventory ORDER BY item_name");
    $stmt_med->execute();
    $medications = $stmt_med->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching medications: " . $e->getMessage());
}

// Fetch all medical records
try {
    $stmt_records = $conn->prepare("SELECT mr.*, ba.pet_name, ba.appointment_date 
                                    FROM medical_records mr
                                    JOIN book_appointments ba ON mr.appointment_id = ba.appointment_id");
    $stmt_records->execute();
    $medical_records = $stmt_records->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching medical records: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Medical Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #43766C, #638C6D);
            color: #333;
            font-family: 'Poppins', sans-serif;
        }

        .container {
            background: #fff;
            margin-top: 30px;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        h1, h2 {
            color: #B17457;
            font-weight: bold;
        }

        .table thead {
            background-color: #B17457;
            color: white;
        }

        .btn-primary {
            background-color: #B17457;
            border: none;
        }

        .btn-primary:hover {
            background-color: #CBA35C;
        }

        .btn-secondary {
            background-color: #638C6D;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #50745B;
        }

        .alert {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center mb-4">Manage Medical Records</h1>

        <!-- Success/Error Messages -->
        <?php if (!empty($success_message)) : ?>
            <div class="alert alert-success"><?= htmlspecialchars($success_message); ?></div>
        <?php elseif (!empty($error_message)) : ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <!-- Add or Update Medical Record -->
        <h2>Add/Update Medical Record</h2>
        <form method="POST" class="mt-3">
            <div class="mb-3">
                <label for="appointment_id" class="form-label">Select Appointment</label>
                <select name="appointment_id" id="appointment_id" class="form-select" required>
                    <option value="" disabled selected>Choose an Appointment</option>
                    <?php foreach ($appointments as $appointment) : ?>
                        <option value="<?= htmlspecialchars($appointment['appointment_id']); ?>">
                            <?= htmlspecialchars($appointment['pet_name'] . " - " . $appointment['appointment_date']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="diagnosis" class="form-label">Diagnosis</label>
                <textarea name="diagnosis" id="diagnosis" class="form-control" rows="2" required></textarea>
            </div>
            <div class="mb-3">
                <label for="treatment" class="form-label">Treatment</label>
                <select name="treatment" id="treatment" class="form-select" required>
                    <option value="" disabled selected>Choose a Treatment</option>
                    <option value="General Check-ups">General Check-ups</option>
                    <option value="Vaccinations">Vaccinations</option>
                    <option value="Spaying and Neutering">Spaying and Neutering</option>
                    <option value="Dental Care">Dental Care</option>
                    <option value="Emergency Care">Emergency Care</option>
                    <option value="Pet Grooming">Pet Grooming</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="medication" class="form-label">Medication</label>
                <select name="medication" id="medication" class="form-select" required>
                    <option value="" disabled selected>Choose Medication</option>
                    <?php foreach ($medications as $med) : ?>
                        <option value="<?= htmlspecialchars($med['item_name']); ?>">
                            <?= htmlspecialchars($med['item_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Price (RM)</label>
                <input type="number" step="0.01" class="form-control" id="price" name="price" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Save Record</button>
        </form>

        <!-- Medical Records Table -->
        <h2 class="mt-5">Existing Medical Records</h2>
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Pet Name</th>
                    <th>Appointment Date</th>
                    <th>Diagnosis</th>
                    <th>Treatment</th>
                    <th>Medication</th>
                    <th>Price</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($medical_records)) : ?>
                    <?php foreach ($medical_records as $record) : ?>
                        <tr>
                            <td><?= htmlspecialchars($record['pet_name']); ?></td>
                            <td><?= htmlspecialchars($record['appointment_date']); ?></td>
                            <td><?= htmlspecialchars($record['diagnosis']); ?></td>
                            <td><?= htmlspecialchars($record['treatment']); ?></td>
                            <td><?= htmlspecialchars($record['medication']); ?></td>
                            <td>
                                <?= $record['price'] !== null ? "RM " . number_format($record['price'], 2) : "N/A"; ?>
                            </td>
                            <td><?= htmlspecialchars($record['created_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="7" class="text-center">No medical records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="text-center mt-3">
            <a href="dashboard_vet.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
