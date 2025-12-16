<?php
include('db_connection.php'); // Include your database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the user message from the POST request
    $user_message = $_POST['user_message'];

    // Insert the message into the 'chats' table (status is set as 'pending' by default)
    $sql = "INSERT INTO chats (user_message, status) VALUES (:user_message, 'pending')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['user_message' => $user_message]);

    // Respond back with a success message
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
