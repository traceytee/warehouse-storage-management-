<?php
// Database connection
$host = 'localhost';
$db = 'warehouse_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);

    // Insert new outgoing goods record (with duplicate prevention)
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
        $item_name = $_POST['item_name'];
        $quantity = $_POST['quantity'];
        $customer = $_POST['customer'];
        $date = $_POST['date'];

        // Check for duplicates
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM outgoing_goods WHERE item_name = ? AND customer = ? AND date = ?");
        $stmt->execute([$item_name, $customer, $date]);
        if ($stmt->fetchColumn() == 0) {
            $stmt = $pdo->prepare("INSERT INTO outgoing_goods (item_name, quantity, customer, date) VALUES (?, ?, ?, ?)");
            $stmt->execute([$item_name, $quantity, $customer, $date]);
        } else {
            echo "<script>alert('Duplicate entry detected.')</script>";
        }
    }

    // Update record
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
        $id = $_POST['id'];
        $item_name = $_POST['item_name'];
        $quantity = $_POST['quantity'];
        $customer = $_POST['customer'];
        $date = $_POST['date'];

        $stmt = $pdo->prepare("UPDATE outgoing_goods SET item_name = ?, quantity = ?, customer = ?, date = ? WHERE id = ?");
        $stmt->execute([$item_name, $quantity, $customer, $date, $id]);
    }

    // Delete record
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $stmt = $pdo->prepare("DELETE FROM outgoing_goods WHERE id = ?");
        $stmt->execute([$id]);
    }

    // Pagination setup
    $limit = 5;
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $offset = ($page - 1) * $limit;

    $stmt = $pdo->prepare("SELECT * FROM outgoing_goods ORDER BY date DESC LIMIT ? OFFSET ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->bindValue(2, $offset, PDO::PARAM_INT);
    $stmt->execute();
    $outgoingGoods = $stmt->fetchAll();

    $totalStmt = $pdo->query("SELECT COUNT(*) FROM outgoing_goods");
    $totalRows = $totalStmt->fetchColumn();
    $totalPages = ceil($totalRows / $limit);

} catch (\PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Outgoing Goods</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
   <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f4f4f4;
        margin: 0;
        padding: 0;
        display: flex;
    }

    /* Sidebar Styles */
    .sidebar {
        width: 250px;
        background: #2c3e50;
        color: white;
        height: 100vh;
        padding: 20px 0;
        position: fixed;
        top: 0;
        left: 0;
        overflow-y: auto;
        box-sizing: border-box;
    }

    .sidebar h2 {
        text-align: center;
        margin-bottom: 30px;
        color: #00adb5;
        font-size: 24px;
    }

    .sidebar a {
        display: block;
        color: white;
        padding: 12px 20px;
        text-decoration: none;
        border-radius: 4px;
        margin: 5px 15px;
        transition: background 0.3s, transform 0.2s;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: #00adb5;
        transform: translateX(5px);
    }

    .sidebar a i {
        margin-right: 10px;
    }

    .sidebar a.logout {
        margin-top: 20px;
        color: #ff4b5c;
    }

    /* Main container */
    .container {
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        max-width: 1000px;
        margin: 20px auto;
        box-shadow: 0 0 12px rgba(0,0,0,0.1);
        margin-left: 270px;
        flex-grow: 1;
        min-height: 100vh;
        box-sizing: border-box;
    }

    h1, h2 {
        color: #333;
    }

    form input, form select {
        padding: 10px;
        margin: 10px 5px 10px 0;
        border: 1px solid #ccc;
        border-radius: 4px;
        outline: none;
        transition: border 0.2s;
    }

    form input:focus, form select:focus {
        border-color: #00adb5;
    }

    form button {
        background-color: #00adb5;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 4px;
        cursor: pointer;
        transition: background 0.3s;
    }

    form button:hover {
        background-color: #008b94;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: center;
    }

    th {
        background-color: #00adb5;
        color: white;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .btn-edit,
    .btn-delete {
        display: inline-block;
        padding: 6px 12px;
        margin-right: 5px;
        border-radius: 4px;
        text-decoration: none;
        color: white;
        font-size: 14px;
    }

    .btn-edit {
        background-color: #3498db;
    }

    .btn-edit:hover {
        background-color: #2980b9;
    }

    .btn-delete {
        background-color: #e74c3c;
    }

    .btn-delete:hover {
        background-color: #c0392b;
    }

    .pagination {
        margin-top: 20px;
        text-align: center;
    }

    .pagination a {
        color: #333;
        padding: 8px 16px;
        text-decoration: none;
        margin: 0 5px;
        border: 1px solid #ccc;
        border-radius: 4px;
        transition: background 0.2s;
    }

    .pagination a:hover {
        background-color: #ddd;
    }

    .pagination a.active {
        background-color: #00adb5;
        color: white;
        border-color: #00adb5;
    }

    @media screen and (max-width: 768px) {
        .sidebar {
            width: 100%;
            height: auto;
            position: relative;
        }

        .container {
            margin-left: 0;
            padding: 20px;
        }

        form input {
            width: 100%;
            margin-bottom: 10px;
        }
    }
</style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>TEE WMS</h2>
        <a href="admin_dashboard.php" class="<?php echo $activePage == 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-home"></i> Dashboard</a>
        <a href="inventory.php" class="<?php echo $activePage == 'inventory' ? 'active' : ''; ?>"><i class="fas fa-boxes"></i> Inventory</a>
        <a href="incominggoods.php" class="<?php echo $activePage == 'incominggoods' ? 'active' : ''; ?>"><i class="fas fa-box"></i> Incoming Goods</a>
        <a href="outgoinggoods.php" class="<?php echo $activePage == 'outgoinggoods' ? 'active' : ''; ?>"><i class="fas fa-box-open"></i> Outgoing Goods</a>
        <a href="supplier.php" class="<?php echo $activePage == 'supplier' ? 'active' : ''; ?>"><i class="fas fa-user-tag"></i> Suppliers</a>
        <a href="customer.php" class="<?php echo $activePage == 'customer' ? 'active' : ''; ?>"><i class="fas fa-users"></i> Customers</a>
        <a href="reports.php" class="<?php echo $activePage == 'reports' ? 'active' : ''; ?>"><i class="fas fa-chart-line"></i> Reports</a>
        <a href="storage_units.php" class="<?php echo $activePage == 'storage_units' ? 'active' : ''; ?>"><i class="fas fa-warehouse"></i> Storage Units</a>
                <a href="systeminformation.php" class="<?php echo $activePage == 'systeminformation' ? 'active' : ''; ?>"><i class="fas fa-cogs"></i> System Information</a>

        <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>


<div class="container">
    <h1>Manage Outgoing Goods</h1>

    <form method="POST">
        <input type="text" name="item_name" placeholder="Item Name" required>
        <input type="number" name="quantity" placeholder="Quantity" required>
        <input type="text" name="customer" placeholder="Customer" required>
        <input type="date" name="date" required>
        <button type="submit" name="submit">Add Outgoing Goods</button>
    </form>

    <?php if (isset($_GET['edit'])): 
        $id = $_GET['edit'];
        $stmtEdit = $pdo->prepare("SELECT * FROM outgoing_goods WHERE id = ?");
        $stmtEdit->execute([$id]);
        $editItem = $stmtEdit->fetch();
    ?>
    <h2>Edit Outgoing Goods</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $editItem['id'] ?>">
        <input type="text" name="item_name" value="<?= htmlspecialchars($editItem['item_name']) ?>" required>
        <input type="number" name="quantity" value="<?= htmlspecialchars($editItem['quantity']) ?>" required>
        <input type="text" name="customer" value="<?= htmlspecialchars($editItem['customer']) ?>" required>
        <input type="date" name="date" value="<?= htmlspecialchars($editItem['date']) ?>" required>
        <button type="submit" name="update">Update Outgoing Goods</button>
    </form>
    <?php endif; ?>

    <h2>Outgoing Goods Records</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Item Name</th>
            <th>Quantity</th>
            <th>Customer</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($outgoingGoods as $item): ?>
        <tr>
            <td><?= $item['id'] ?></td>
            <td><?= htmlspecialchars($item['item_name']) ?></td>
            <td><?= $item['quantity'] ?></td>
            <td><?= htmlspecialchars($item['customer']) ?></td>
            <td><?= $item['date'] ?></td>
            <td>
                <a class="btn-edit" href="?edit=<?= $item['id'] ?>">Edit</a>
                <a class="btn-delete" href="?delete=<?= $item['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?= $i ?>" class="<?= ($i == $page) ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
</div>

</body>
</html>