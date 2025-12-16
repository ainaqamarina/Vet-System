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

// Fetch the user's appointments
$user_id = $_SESSION['user_id'];
try {
    $stmt = $conn->prepare("SELECT * FROM book_appointments WHERE user_id = :user_id");
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching appointments: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appointment_id = $_POST['appointment_id'];
    $payment_method = $_POST['payment_method'];
    $amount = $_POST['amount'];

    // Validate required fields
    if (!empty($appointment_id) && !empty($amount) && !empty($payment_method)) {
        try {
            // Check if the appointment is valid and belongs to the user
            $check_stmt = $conn->prepare("SELECT * FROM book_appointments WHERE appointment_id = :appointment_id AND user_id = :user_id");
            $check_stmt->bindParam(':appointment_id', $appointment_id);
            $check_stmt->bindParam(':user_id', $user_id);
            $check_stmt->execute();

            if ($check_stmt->rowCount() > 0) {
                // Insert payment
                $stmt = $conn->prepare("INSERT INTO payments (user_id, appointment_id, amount, payment_method, status) 
                                        VALUES (:user_id, :appointment_id, :amount, :payment_method, 'Pending')");
                $stmt->bindParam(':user_id', $user_id);
                $stmt->bindParam(':appointment_id', $appointment_id);
                $stmt->bindParam(':amount', $amount);
                $stmt->bindParam(':payment_method', $payment_method);
                $stmt->execute();

                $success_message = "Payment submitted successfully!";
            } else {
                $error_message = "Invalid appointment selection!";
            }
        } catch (PDOException $e) {
            $error_message = "Error processing payment: " . $e->getMessage();
        }
    } else {
        $error_message = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make Payment</title>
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
            max-width: 600px;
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
    <script>
        function setAmount() {
            const appointmentDropdown = document.getElementById("appointment_id");
            const amountField = document.getElementById("amount");

            const selectedOption = appointmentDropdown.options[appointmentDropdown.selectedIndex];
            const amount = selectedOption.getAttribute("data-amount");

            amountField.value = amount || "";
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>Make a Payment</h1>

        <!-- Success or Error Messages -->
        <?php if (!empty($success_message)) : ?>
            <div class="alert alert-success text-center"><?= htmlspecialchars($success_message); ?></div>
        <?php elseif (!empty($error_message)) : ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <!-- Payment Form -->
        <form method="POST" action="makePayment.php">
            <div class="mb-3">
                <label for="appointment_id" class="form-label">Select Appointment</label>
                <select class="form-select" id="appointment_id" name="appointment_id" onchange="setAmount()" required>
                    <option value="" disabled selected>Choose an Appointment</option>
                    <?php foreach ($appointments as $appointment) : ?>
                        <option value="<?= $appointment['appointment_id']; ?>" data-amount="50.00">
                            <?= htmlspecialchars($appointment['pet_name'] . " - " . $appointment['appointment_date'] . " " . $appointment['appointment_time']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="amount" class="form-label">Amount</label>
                <input type="number" step="0.01" class="form-control" id="amount" name="amount" placeholder="Enter amount" required>
            </div>

            <div class="mb-3">
                <label for="payment_method" class="form-label">Payment Method</label>
                <select class="form-select" id="payment_method" name="payment_method" required>
                    <option value="" disabled selected>Choose Payment Method</option>
                    <option value="Credit Card">Credit Card</option>
                    <option value="Debit Card">Debit Card</option>
                    <option value="Cash">Cash</option>
                    <option value="Online Transfer">Online Transfer</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100">Submit Payment</button>
        </form>

        <!-- Back to Dashboard Button -->
        <div class="text-center mt-3">
            <a href="dashboard_user.php" class="btn btn-secondary w-100">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>