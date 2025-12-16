<?php
include('db_connection.php'); // Include your database connection

// Fetch all chats that have been replied to
$sql = "SELECT * FROM chats WHERE status = 'replied' ORDER BY timestamp DESC";
$stmt = $pdo->query($sql);
$chats = $stmt->fetchAll();

$replies = [];
foreach ($chats as $chat) {
    $replies[] = ['admin_reply' => $chat['admin_reply']];
}

echo json_encode(['replies' => $replies]);
