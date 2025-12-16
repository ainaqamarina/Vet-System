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

// Fetch existing user data
$user_id = $_SESSION['user_id'];
try {
    $stmt = $conn->prepare("SELECT * FROM pet_owners WHERE id = :id");
    $stmt->bindParam(':id', $user_id);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars($_POST['username']);
    $phone_number = htmlspecialchars($_POST['phone_number']);
    $address = htmlspecialchars($_POST['address']);
    $pet_species = htmlspecialchars($_POST['pet_species']);

    // Handle photo upload
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        $fileName = basename($_FILES['profile_photo']['name']);
        $uploadFilePath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $uploadFilePath)) {
            $updatePhotoStmt = $conn->prepare("UPDATE pet_owners SET photo = :photo WHERE id = :id");
            $updatePhotoStmt->bindParam(':photo', $uploadFilePath);
            $updatePhotoStmt->bindParam(':id', $user_id);
            $updatePhotoStmt->execute();
        }
    }

    try {
        $update_stmt = $conn->prepare("UPDATE pet_owners SET username = :username, phone_number = :phone_number, 
                                      address = :address, pet_species = :pet_species WHERE id = :id");
        $update_stmt->bindParam(':username', $username);
        $update_stmt->bindParam(':phone_number', $phone_number);
        $update_stmt->bindParam(':address', $address);
        $update_stmt->bindParam(':pet_species', $pet_species);
        $update_stmt->bindParam(':id', $user_id);
        $update_stmt->execute();

        $success_message = "Profile updated successfully!";
    } catch (PDOException $e) {
        $error_message = "Error updating profile: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #43766C, #638C6D);
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        .container {
            margin-top: 30px;
            max-width: 800px;
        }

        .card {
            background-color: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        h2 {
            color: #B17457;
            font-weight: 600;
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

        .btn-danger {
            background-color: #B17457;
            border: none;
        }

        .btn-danger:hover {
            background-color: #CBA35C;
        }

        .form-check-label {
            color: #B17457;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h2 class="text-center mb-4">Account Settings</h2>

            <!-- Success or Error Messages -->
            <?php if (!empty($success_message)) : ?>
                <div class="alert alert-success"> <?= $success_message; ?> </div>
            <?php elseif (!empty($error_message)) : ?>
                <div class="alert alert-danger"> <?= $error_message; ?> </div>
            <?php endif; ?>

            <!-- Profile Update Form -->
            <form method="POST" enctype="multipart/form-data" action="updateProfile.php">
                <div class="mb-3 text-center">
                    <img id="previewImage" src="<?= htmlspecialchars($user['photo'] ?? 'default-profile.png'); ?>" alt="Profile Picture" class="rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                    <input type="file" name="profile_photo" id="photoInput" class="form-control mt-3" accept="image/*" onchange="previewPhoto(event)">
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($user['username']); ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label for="phone_number" class="form-label">Phone Number</label>
                        <input type="text" class="form-control" id="phone_number" name="phone_number" value="<?= htmlspecialchars($user['phone_number']); ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" class="form-control" id="address" name="address" value="<?= htmlspecialchars($user['address']); ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label for="pet_species" class="form-label">Pet Species</label>
                        <input type="text" class="form-control" id="pet_species" name="pet_species" value="<?= htmlspecialchars($user['pet_species']); ?>" required>
                    </div>
                </div>

                <div class="mt-4 text-center">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a href="dashboard_user.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>

            <hr class="my-5">

            <h5>Delete Account</h5>
            <div class="alert alert-warning">
                <strong>Warning:</strong> Deleting your account is permanent and cannot be undone.
            </div>
            <form action="delete_account.php" method="POST">
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="confirmDeletion" name="confirmDeletion" onclick="document.getElementById('deleteBtn').disabled = !this.checked;">
                    <label class="form-check-label" for="confirmDeletion">I confirm my account deletion</label>
                </div>
                <button id="deleteBtn" type="submit" class="btn btn-danger" disabled>Delete Account</button>
            </form>
        </div>
    </div>

    <script>
        function previewPhoto(event) {
            const reader = new FileReader();
            reader.onload = function () {
                const previewImage = document.getElementById("previewImage");
                previewImage.src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</body>
</html>
