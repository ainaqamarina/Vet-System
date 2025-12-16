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

// Fetch all medical records
try {
    $stmt = $conn->prepare("SELECT * FROM medical_records ORDER BY created_at DESC");
    $stmt->execute();
    $medical_records = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching medical records: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Medical Records</title>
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
            font-weight: 600;
        }

        table {
            margin-top: 20px;
        }

        .btn-back {
            margin-top: 20px;
            display: block;
            text-align: center;
            background-color: #B17457;
            color: white;
            border-radius: 5px;
            padding: 10px;
            text-decoration: none;
        }

        .btn-back:hover {
            background-color: #CBA35C;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Medical Records</h1>

        <!-- Display Records -->
        <table class="table table-striped table-hover">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Pet Name</th>
                    <th>Diagnosis</th>
                    <th>Treatment</th>
                    <th>Medication</th>
                    <th>Price (RM)</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($medical_records)) : ?>
                    <?php foreach ($medical_records as $index => $record) : ?>
                        <tr>
                            <td><?= $index + 1; ?></td>
                            <td><?= htmlspecialchars($record['pet_name']); ?></td>
                            <td><?= htmlspecialchars($record['diagnosis']); ?></td>
                            <td><?= htmlspecialchars($record['treatment']); ?></td>
                            <td><?= htmlspecialchars($record['medication']); ?></td>
                            <td>
                                <?= $record['price'] !== null ? number_format($record['price'], 2) : "N/A"; ?>
                            </td>
                            <td><?= htmlspecialchars($record['created_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="7" class="text-center">No medical records available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Back to Dashboard -->
        <a href="dashboard_clinic.php" class="btn-back">Back to Dashboard</a>
    </div>
</body>
</html>
