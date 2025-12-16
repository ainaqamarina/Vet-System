<?php
session_start();

// Redirect if not logged in or not a Clinic Assistant
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Clinic Assistant') {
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

// Handle Add/Update/Delete Inventory
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['add_inventory'])) {
        $item_name = htmlspecialchars($_POST['item_name']);
        $quantity = $_POST['quantity'];
        $storage_row = htmlspecialchars($_POST['storage_row']);
        $manufacturer = htmlspecialchars($_POST['manufacturer']);

        try {
            $stmt = $conn->prepare("INSERT INTO medical_inventory (item_name, quantity, storage_row, manufacturer) 
                                    VALUES (:item_name, :quantity, :storage_row, :manufacturer)");
            $stmt->execute([
                ':item_name' => $item_name,
                ':quantity' => $quantity,
                ':storage_row' => $storage_row,
                ':manufacturer' => $manufacturer
            ]);
            $success_message = "Inventory item added successfully!";
        } catch (PDOException $e) {
            $error_message = "Error adding item: " . $e->getMessage();
        }
    } elseif (isset($_POST['delete_inventory'])) {
        $inventory_id = $_POST['inventory_id'];
        try {
            $stmt = $conn->prepare("DELETE FROM medical_inventory WHERE inventory_id = :inventory_id");
            $stmt->execute([':inventory_id' => $inventory_id]);
            $success_message = "Item deleted successfully!";
        } catch (PDOException $e) {
            $error_message = "Error deleting item: " . $e->getMessage();
        }
    } elseif (isset($_POST['update_quantity'])) {
        $inventory_id = $_POST['inventory_id'];
        $quantity = $_POST['quantity'];
        try {
            $stmt = $conn->prepare("UPDATE medical_inventory SET quantity = :quantity WHERE inventory_id = :inventory_id");
            $stmt->execute([
                ':quantity' => $quantity,
                ':inventory_id' => $inventory_id
            ]);
            $success_message = "Quantity updated successfully!";
        } catch (PDOException $e) {
            $error_message = "Error updating quantity: " . $e->getMessage();
        }
    }
}

// Fetch existing inventory
try {
    $stmt = $conn->prepare("SELECT * FROM medical_inventory ORDER BY item_name");
    $stmt->execute();
    $inventory_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = "Error fetching inventory: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Medical Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #43766C, #638C6D);
            color: #333;
            font-family: 'Poppins', sans-serif;
        }
        .container {
            margin-top: 30px;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }
        h1 {
            color: #B17457;
            text-align: center;
        }
        .btn-primary {
            background-color: #B17457;
            border: none;
        }
        .btn-primary:hover {
            background-color: #CBA35C;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Manage Medical Inventory</h1>

        <!-- Success/Error Messages -->
        <?php if (isset($success_message)) : ?>
            <div class="alert alert-success"><?= htmlspecialchars($success_message); ?></div>
        <?php elseif (isset($error_message)) : ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <!-- Add Inventory Form -->
        <h2 class="mt-4">Add New Item</h2>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="item_name" class="form-label">Item Name</label>
                <input type="text" name="item_name" id="item_name" class="form-control" placeholder="Enter item name" required>
            </div>
            <div class="mb-3">
                <label for="quantity" class="form-label">Quantity</label>
                <input type="number" name="quantity" id="quantity" class="form-control" placeholder="Enter quantity" required>
            </div>
            <div class="mb-3">
                <label for="storage_row" class="form-label">Storage</label>
                <input type="text" name="storage_row" id="storage_row" class="form-control" placeholder="Enter storage row">
            </div>
            <div class="mb-3">
                <label for="manufacturer" class="form-label">Manufacturer</label>
                <input type="text" name="manufacturer" id="manufacturer" class="form-control" placeholder="Enter manufacturer name">
            </div>
            <button type="submit" name="add_inventory" class="btn btn-primary w-100">Add Item</button>
        </form>

        <!-- Inventory Table -->
        <h2 class="mt-5">Inventory Items</h2>
        <table class="table table-bordered table-hover mt-3">
            <thead class="table-primary">
                <tr>
                    <th>Item Name</th>
                    <th>Quantity</th>
                    <th>Storage</th>
                    <th>Manufacturer</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($inventory_items as $item) : ?>
                    <tr>
                        <td><?= htmlspecialchars($item['item_name']); ?></td>
                        <td>
                            <!-- Editable Quantity Form -->
                            <form method="POST" style="display: flex; align-items: center;">
                                <input type="hidden" name="inventory_id" value="<?= $item['inventory_id']; ?>">
                                <input type="number" name="quantity" value="<?= htmlspecialchars($item['quantity']); ?>" class="form-control form-control-sm" style="width: 80px; margin-right: 5px;" required>
                                <button type="submit" name="update_quantity" class="btn btn-primary btn-sm">Update</button>
                            </form>
                        </td>
                        <td><?= htmlspecialchars($item['storage_row']); ?></td>
                        <td><?= htmlspecialchars($item['manufacturer']); ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="inventory_id" value="<?= $item['inventory_id']; ?>">
                                <button type="submit" name="delete_inventory" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Back to Dashboard -->
        <div class="text-center mt-4">
            <a href="dashboard_clinic.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
