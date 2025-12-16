<?php
session_start();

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

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['reset_email'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = password_hash(trim($_POST['password']), PASSWORD_BCRYPT);

    try {
        $stmt = $conn->prepare("UPDATE pet_owners SET password = :password WHERE email = :email");
        $stmt->bindParam(':password', $new_password);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        unset($_SESSION['reset_email']);
        header("Location: login.php?message=password_reset");
        exit();
    } catch (PDOException $e) {
        $error_message = "Error updating password: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #43766C , #638C6D);
            font-family: 'Poppins', sans-serif;
        }

        .reset-password-container {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            padding: 2rem;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        h2 {
            color: #333;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        p {
            color: red;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        label {
            font-size: 1rem;
            color: #333;
            display: block;
            margin-bottom: 0.5rem;
            text-align: left;
        }

        input[type="password"] {
            width: 100%;
            padding: 0.75rem;
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            outline: none;
        }

        input[type="password"]:focus {
            border-color: #333;
        }

        button {
            width: 100%;
            padding: 0.75rem;
            background-color: #AAB396;
            color: #fff;
            font-size: 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #AAB396;
        }
    </style>
</head>
<body>
    <div class="reset-password-container">
        <h2>Reset Password</h2>
        <?php if (!empty($error_message)) : ?>
            <p><?= htmlspecialchars($error_message); ?></p>
        <?php endif; ?>
        <form method="POST" action="">
            <label for="password">New Password:</label>
            <input type="password" name="password" id="password" required>
            <button type="submit">Reset Password</button>
        </form>
    </div>
</body>
</html>
