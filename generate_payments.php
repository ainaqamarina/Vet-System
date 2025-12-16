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

// Accept Payment
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['accept_payment'])) {
    $payment_id = $_POST['payment_id'];

    try {
        $stmt = $conn->prepare("UPDATE payments SET status = 'Accepted' WHERE payment_id = :payment_id");
        $stmt->bindParam(':payment_id', $payment_id);
        $stmt->execute();
        $success_message = "Payment accepted successfully!";
    } catch (PDOException $e) {
        $error_message = "Error accepting payment: " . $e->getMessage();
    }
}

// Fetch pending payments
try {
    $stmt = $conn->prepare("SELECT p.payment_id, p.user_id, p.appointment_id, p.amount, p.payment_method, p.payment_date, po.username 
                            FROM payments p 
                            JOIN pet_owners po ON p.user_id = po.id
                            WHERE p.status = 'Pending'");
    $stmt->execute();
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching payments: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Payments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #43766C , #638C6D);
            font-family: 'Poppins', sans-serif;
            color: #333;
        }
        .container {
            margin-top: 30px;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }
        h1 {
            color: #B17457;
            text-align: center;
        }
        .btn-primary {
            background-color: #B17457;
            border: none;
        }
        .btn-primary:hover {
            background-color: #CBA35C;
        }
        .btn-success {
            background-color: #28a745;
            border: none;
        }
        .btn-success:hover {
            background-color: #218838;
        }
        .alert {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Generate Payments</h1>

        <!-- Success/Error Messages -->
        <?php if (!empty($success_message)) : ?>
            <div class="alert alert-success text-center"><?= htmlspecialchars($success_message); ?></div>
        <?php elseif (!empty($error_message)) : ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <!-- Payments Table -->
        <table class="table table-striped table-hover mt-4">
            <thead class="table-primary">
                <tr>
                    <th>Payment ID</th>
                    <th>User</th>
                    <th>Appointment ID</th>
                    <th>Amount</th>
                    <th>Payment Method</th>
                    <th>Payment Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $payment) : ?>
                    <tr>
                        <td><?= htmlspecialchars($payment['payment_id']); ?></td>
                        <td><?= htmlspecialchars($payment['username']); ?></td>
                        <td><?= htmlspecialchars($payment['appointment_id']); ?></td>
                        <td>$<?= htmlspecialchars($payment['amount']); ?></td>
                        <td><?= htmlspecialchars($payment['payment_method']); ?></td>
                        <td><?= htmlspecialchars($payment['payment_date']); ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="payment_id" value="<?= $payment['payment_id']; ?>">
                                <button type="submit" name="accept_payment" class="btn btn-success btn-sm">Accept Payment</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($payments)) : ?>
                    <tr>
                        <td colspan="7" class="text-center">No pending payments.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Back to Dashboard -->
        <div class="text-center mt-4">
            <a href="dashboard_clinic.php" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>

