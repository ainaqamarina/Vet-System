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

// Check for success message from account deletion
if (isset($_GET['message']) && $_GET['message'] === 'success') {
    $success_message = "Account deleted successfully!";
}

// Predefined credentials for clinic assistant and veterinarian
$clinic_username = 'clinic';
$clinic_password = 'clinic123';

$vet_username = 'vet';
$vet_password = 'vet123';

// Handle login submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_username = trim($_POST['username']);
    $input_password = trim($_POST['password']);

    // Check for predefined users
    if ($input_username === $clinic_username && $input_password === $clinic_password) {
        $_SESSION['user_role'] = 'Clinic Assistant';
        header("Location: dashboard_clinic.php");
        exit();
    } elseif ($input_username === $vet_username && $input_password === $vet_password) {
        $_SESSION['user_role'] = 'Veterinarian';
        header("Location: dashboard_vet.php");
        exit();
    } else {
        // Check in the database for registered pet owners
        try {
            $stmt = $conn->prepare("SELECT * FROM pet_owners WHERE username = :username");
            $stmt->bindParam(':username', $input_username, PDO::PARAM_STR);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($input_password, $user['password'])) {
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_id'] = $user['id']; // Store the user ID
                $_SESSION['user_role'] = 'user';   // User role
                header("Location: dashboard_user.php");
                exit();
            } else {
                $error = "Invalid username or password.";
                echo "<script>alert('$error');</script>";
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #43766C, #638C6D);
        }

        .login-container {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            padding: 2rem;
            width: 100%;
            max-width: 400px;
        }

        .login-container h1 {
            text-align: center;
            margin-bottom: 1rem;
            color: #333;
        }

        .welcome-message {
            text-align: center;
            font-size: 1.2rem;
            color: #333;
            margin-bottom: 1rem;
        }

        .alert {
            text-align: center;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .input-group input {
            width: 100%;
            padding: 0.75rem 1rem;
            padding-left: 2.5rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            outline: none;
        }

        .input-group input:focus {
            border-color: #333;
        }

        .input-group i {
            position: absolute;
            top: 50%;
            left: 0.8rem;
            transform: translateY(-50%);
            color: #333;
        }

        .btn-login {
            width: 100%;
            padding: 0.75rem;
            background-color: #AAB396;
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-login:hover {
            background-color: #AAB396;
        }

        .text-center {
            text-align: center;
            margin-top: 1rem;
        }

        .text-center a {
            color: #333;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="welcome-message">Welcome to Paw & Claws Clinic!</div>

        <!-- Display success message -->
        <?php if (!empty($success_message)) : ?>
            <div class="alert alert-success text-center" style="color: black; margin-bottom: 1rem; font-weight: bold;">
                <?= htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <h1>Login</h1>
        <?php if (!empty($error_message)) : ?>
            <p style="color: red;"><?= htmlspecialchars($error_message); ?></p>
        <?php endif; ?>
        <form method="POST" action="">
            <!-- Username -->
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <!-- Password -->
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <!-- Submit Button -->
            <button type="submit" class="btn-login">Login</button>
        </form><br>
        <button type="button" class="btn-login" onclick="location.href='index.php';">Home</button>
        <div class="text-center">
            <p>Forgot your password? <a href="forgot_password.php">Click here</a></p>
            <p>Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </div>
</body>

</html>