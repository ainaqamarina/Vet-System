<?php
session_start();
include('db_connection.php'); // Replace with your database connection file

$user_id = $_SESSION['user_id']; // Assuming the user is logged in

$sql = "SELECT * FROM chats WHERE user_id = ? ORDER BY timestamp DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$chats = $stmt->fetchAll();

// Send the chat messages as JSON
echo json_encode($chats);
