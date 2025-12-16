<?php
include('db_connection.php');

// Check if admin is logged in (You can create session variables for this)
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php"); // Redirect to admin login page
    exit();
}

// Fetch all pending chats
$sql = "SELECT * FROM chats WHERE status = 'pending' ORDER BY timestamp DESC";
$stmt = $pdo->query($sql);
$chats = $stmt->fetchAll();

// Handle admin reply
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['chat_id'])) {
    $chat_id = $_POST['chat_id'];
    $admin_reply = $_POST['admin_reply'];

    // Update the chat message with the admin's reply and change the status
    $sql = "UPDATE chats SET admin_reply = ?, status = 'replied' WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$admin_reply, $chat_id]);

    // Refresh the page to show the updated status
    header("Location: liveChat.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Live Chat</title>
</head>

<body>
    <h1>Admin Live Chat</h1>
    <table border="1">
        <thead>
            <tr>
                <th>User Message</th>
                <th>Admin Reply</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($chats as $chat): ?>
                <tr>
                    <td><?php echo htmlspecialchars($chat['user_message']); ?></td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="chat_id" value="<?php echo $chat['id']; ?>">
                            <textarea name="admin_reply" required></textarea>
                            <button type="submit">Reply</button>
                        </form>
                    </td>
                    <td>
                        <strong>Status:</strong> <?php echo $chat['status']; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>