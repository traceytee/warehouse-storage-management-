<?php
session_start();

// Database connection
$host = 'localhost';
$dbname = 'warehouse_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit;
}

// Handle adding a new item (with duplicate check)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_item'])) {
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];

    $check = $pdo->prepare("SELECT COUNT(*) FROM inventory WHERE name = ?");
    $check->execute([$name]);
    if ($check->fetchColumn() == 0) {
        $stmt = $pdo->prepare("INSERT INTO inventory (name, quantity) VALUES (?, ?)");
        $stmt->execute([$name, $quantity]);
    } else {
        echo "<script>alert('Item already exists in the inventory.');</script>";
    }

    header("Location: inventory.php");
    exit;
}

// Handle editing/updating item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_item'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];

    $stmt = $pdo->prepare("UPDATE inventory SET name = ?, quantity = ? WHERE id = ?");
    $stmt->execute([$name, $quantity, $id]);

    header("Location: inventory.php");
    exit;
}

// Delete item
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM inventory WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: inventory.php");
    exit;
}

// Get item for editing
$editItem = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM inventory WHERE id = ?");
    $stmt->execute([$id]);
    $editItem = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Pagination setup
$limit = 5;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

$stmt = $pdo->prepare("SELECT * FROM inventory LIMIT ? OFFSET ?");
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$items = $stmt->fetchAll();

$totalItemsStmt = $pdo->query("SELECT COUNT(*) FROM inventory");
$totalItems = $totalItemsStmt->fetchColumn();
$totalPages = ceil($totalItems / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Warehouse Inventory</title>
    <style>
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
        }

        .container {
            display: flex;
            padding: 20px;
        }

        .sidebar {
            width: 200px;
            background: #2f3542;
            color: #fff;
            padding: 20px;
        }

        .sidebar h2 {
            font-size: 24px;
            text-align: center;
            color: #00adb5;
            margin-bottom: 20px;
        }

        .sidebar a {
            color: #dcdde1;
            text-decoration: none;
            padding: 10px;
            display: block;
            margin-bottom: 10px;
            border-radius: 6px;
            transition: background 0.3s;
        }

        .sidebar a:hover {
            background: #57606f;
        }

        .main {
            flex: 1;
            padding: 20px;
        }

        h1 {
            color: #2f3542;
        }

        .inventory-table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .inventory-table th,
        .inventory-table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        .inventory-table th {
            background-color: #00adb5;
            color: #fff;
        }

        .btn-add {
            background-color: #00adb5;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .btn-add:hover {
            background-color: #2575fc;
        }

        .btn-delete {
            background-color: #e84118;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-delete:hover {
            background-color: #c23616;
        }

        .form-container {
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .form-container input {
            padding: 10px;
            margin-bottom: 10px;
            width: 100%;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .form-container button {
            background-color: #00adb5;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }

        .form-container button:hover {
            background-color: #2575fc;
        }

        .pagination {
            margin-top: 20px;
            text-align: center;
        }

        .pagination a {
            padding: 8px 12px;
            margin: 0 5px;
            background-color: #00adb5;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        .pagination a.active {
            background-color: #2575fc;
        }

        /* [Same CSS as before, unchanged] */
        /* You can reuse the same styles you provided earlier */
    </style>
</head>
<body>

<div class="container">
    <div class="sidebar">
        <h2>TEE WMS</h2>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="inventory.php">Inventory</a>
        <a href="incominggoods.php">Incoming Goods</a>
        <a href="outgoinggoods.php">Outgoing Goods</a>
        <a href="supplier.php">Suppliers</a>
        <a href="customer.php">Customers</a>
        <a href="reports.php">Reports</a>
        <a href="storage_units.php">Storage Units</a>
        <a href="systeminformation.php">System Information</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">
        <h1>Inventory Management</h1>

        <!-- Add/Edit inventory item -->
        <div class="form-container">
            <h3><?= $editItem ? "Edit Item" : "Add New Item" ?></h3>
            <form method="POST" action="inventory.php">
                <input type="hidden" name="id" value="<?= $editItem['id'] ?? '' ?>">
                <input type="text" name="name" placeholder="Item Name" value="<?= htmlspecialchars($editItem['name'] ?? '') ?>" required>
                <input type="number" name="quantity" placeholder="Quantity" value="<?= htmlspecialchars($editItem['quantity'] ?? '') ?>" required>
                <button type="submit" name="<?= $editItem ? 'update_item' : 'add_item' ?>">
                    <?= $editItem ? 'Update Item' : 'Add Item' ?>
                </button>
            </form>
            <?php if ($editItem): ?>
                <p><a href="inventory.php" style="display:block;margin-top:10px;">Cancel Editing</a></p>
            <?php endif; ?>
        </div>

        <!-- Inventory table -->
        <table class="inventory-table">
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><?= htmlspecialchars($item['quantity']) ?></td>
                        <td>
                            <a href="?edit=<?= $item['id'] ?>" class="btn-add">Edit</a>
                            <a href="?delete=<?= $item['id'] ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>" class="<?= ($i == $page) ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    </div>
</div>

</body>
</html>
