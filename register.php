<?php
// Database connection
$host = 'localhost';
$dbname = 'vet_system'; // Your database name
$username = 'root'; // Adjust as per your DB credentials
$password = ''; // Adjust as per your DB credentials

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $username = htmlspecialchars($_POST['username']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone_number = htmlspecialchars($_POST['phone_number']);
    $address = htmlspecialchars($_POST['address']);
    $species = htmlspecialchars($_POST['species']);

    // Check if passwords match
    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!');</script>";
    } elseif (strlen($password) < 6) { // Example password rule
        echo "<script>alert('Password must be at least 6 characters long!');</script>";
    } else {
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert into database
        $query = "INSERT INTO pet_owners (username, email, password, phone_number, address, pet_species) 
        VALUES (:username, :email, :password, :phone_number, :address, :species)";
        $stmt = $conn->prepare($query);

        try {
            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':password' => $hashed_password,
                ':phone_number' => $phone_number,
                ':address' => $address,
                ':species' => $species
            ]);
            header("Location: login.php"); // Redirect to login page
            exit();
        } catch (PDOException $e) {
            echo "<script>alert('Error: " . addslashes($e->getMessage()) . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* General reset and body styling */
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
            color: #333;
        }

        /* Card container */
        .register-container {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            padding: 2rem;
            width: 100%;
            max-width: 500px;
        }

        .register-container h1 {
            text-align: center;
            margin-bottom: 1rem;
            font-size: 2rem;
            font-weight: 600;
            color: #333;
        }

        .register-container p {
            text-align: center;
            margin-bottom: 2rem;
            font-size: 1rem;
            color: #333;
        }

        /* Input field styling */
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
            transition: border-color 0.3s ease;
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

        /* Button styling */
        .btn-submit {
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

        .btn-submit:hover {
            background-color: #AAB396;
        }


        .text-center {
            text-align: center;
            margin-top: 1rem;
        }

        .text-center a {
            color: #AAB396;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="register-container">
        <h1>Register</h1>
        <p>Create your account to manage your veterinary needs</p>
        <form method="POST" action="">
            <!-- Username -->
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <!-- Email -->
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email" required>
            </div>
            <!-- Password -->
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <!-- Confirm Password -->
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            </div>
            <!-- Phone Number -->
            <div class="input-group">
                <i class="fas fa-phone"></i>
                <input type="text" name="phone_number" placeholder="Phone Number" required>
            </div>
            <!-- Address -->
            <div class="input-group">
                <i class="fas fa-map-marker-alt"></i>
                <input type="text" name="address" placeholder="Address" required>
            </div>
            <!-- Species -->
            <div class="input-group">
                <i class="fas fa-paw"></i>
                <input type="text" name="species" placeholder="Species of Pet" required>
            </div>
            <!-- Submit Button -->
            <button type="submit" class="btn-submit">Register</button>
        </form><br> <button type="button" class="btn-submit" onclick="location.href='index.php';">Back</button>
        <div class="text-center">
            <p>Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>
</body>

</html>