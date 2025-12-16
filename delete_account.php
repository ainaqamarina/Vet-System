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

// Handle account deletion
$user_id = $_SESSION['user_id'];

try {
    // Fetch user photo path
    $stmt = $conn->prepare("SELECT photo FROM pet_owners WHERE id = :id");
    $stmt->bindParam(':id', $user_id);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Delete photo if it exists
    if (!empty($user['photo']) && file_exists($user['photo'])) {
        unlink($user['photo']); // Delete photo from server
    }

    // Delete user data
    $deleteStmt = $conn->prepare("DELETE FROM pet_owners WHERE id = :id");
    $deleteStmt->bindParam(':id', $user_id);
    $deleteStmt->execute();

    // Destroy session
    session_destroy();

    // Redirect with success message
    header("Location: login.php?message=success");
    exit();
} catch (PDOException $e) {
    die("Error deleting account: " . $e->getMessage());
}
?>
