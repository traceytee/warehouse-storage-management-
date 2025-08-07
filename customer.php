<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$mysqli = new mysqli("localhost", "root", "", "warehouse_db");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Add customer
$successMessage = '';
if (isset($_POST['add_customers'])) {
    $stmt = $mysqli->prepare("INSERT INTO customers (name, contact, email, address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $_POST['name'], $_POST['contact'], $_POST['email'], $_POST['address']);
    if ($stmt->execute()) {
        $successMessage = "Customer added successfully!";
    }
}

// Update customer
if (isset($_POST['update_customers'])) {
    $stmt = $mysqli->prepare("UPDATE customers SET name=?, contact=?, email=?, address=? WHERE id=?");
    $stmt->bind_param("ssssi", $_POST['name'], $_POST['contact'], $_POST['email'], $_POST['address'], $_POST['id']);
    $stmt->execute();
    header("Location: customers.php");
    exit;
}

// Delete customer
if (isset($_GET['delete'])) {
    $stmt = $mysqli->prepare("DELETE FROM customers WHERE id=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    header("Location: customers.php");
    exit;
}

// Pagination setup
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Count total customers
$resultTotal = $mysqli->query("SELECT COUNT(*) AS total FROM customers");
$totalCustomers = $resultTotal->fetch_assoc()['total'];
$totalPages = ceil($totalCustomers / $limit);

// Fetch paginated customers
$stmt = $mysqli->prepare("SELECT * FROM customers ORDER BY id DESC LIMIT ?, ?");
$stmt->bind_param("ii", $start, $limit);
$stmt->execute();
$customers = $stmt->get_result();

// Edit mode
$editCustomer = null;
if (isset($_GET['edit'])) {
    $stmt = $mysqli->prepare("SELECT * FROM customers WHERE id=?");
    $stmt->bind_param("i", $_GET['edit']);
    $stmt->execute();
    $result = $stmt->get_result();
    $editCustomer = $result->fetch_assoc();
}

$activePage = basename($_SERVER['PHP_SELF'], ".php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customers - Warehouse System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
        }
        .sidebar {
            width: 220px;
            background: #2f3542;
            color: white;
            height: 100vh;
            padding: 20px;
            position: fixed;
            overflow-y: auto;
        }
        .sidebar h2 {
            color: #00adb5;
            text-align: center;
            margin-bottom: 30px;
        }
        .sidebar a {
            display: block;
            padding: 12px;
            color: #dcdde1;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 10px;
        }
        .sidebar a.active,
        .sidebar a:hover {
            background: #00adb5;
        }
        .main {
            margin-left: 220px;
            padding: 30px;
            flex: 1;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        form {
            margin-bottom: 20px;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
        }
        input[type="text"], input[type="email"] {
            width: calc(25% - 12px);
            margin-right: 10px;
            padding: 8px;
        }
        textarea {
            width: calc(25% - 12px);
            padding: 8px;
            height: 40px;
            vertical-align: middle;
        }
        button {
            padding: 8px 12px;
            background: #00adb5;
            border: none;
            color: white;
            border-radius: 6px;
        }
        button:hover {
            background: #007a7e;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #00adb5;
            color: white;
        }
        .actions a {
            margin-right: 10px;
            color: #3498db;
            text-decoration: none;
        }
        .actions a.delete {
            color: #e74c3c;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>TEE WMS</h2>
        <a href="admin_dashboard.php" class="<?= $activePage == 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-home"></i> Dashboard</a>
        <a href="inventory.php" class="<?= $activePage == 'inventory' ? 'active' : ''; ?>"><i class="fas fa-boxes"></i> Inventory</a>
        <a href="incomingorders.php" class="<?= $activePage == 'incomingorders' ? 'active' : ''; ?>"><i class="fas fa-truck-loading"></i> Incoming Orders</a>
        <a href="outgoinggoods.php" class="<?= $activePage == 'outgoinggoods' ? 'active' : ''; ?>"><i class="fas fa-box-open"></i> Outgoing Goods</a>
        <a href="supplier.php" class="<?= $activePage == 'supplier' ? 'active' : ''; ?>"><i class="fas fa-user-tag"></i> Suppliers</a>
        <a href="customers.php" class="active"><i class="fas fa-user"></i> Customers</a>
        <a href="reports.php" class="<?= $activePage == 'reports' ? 'active' : ''; ?>"><i class="fas fa-chart-line"></i> Reports</a>
        <a href="storage_units.php" class="<?= $activePage == 'storage_units' ? 'active' : ''; ?>">
            <i class="fas fa-warehouse"></i> Storage Units 
        </a>
                <a href="systeminformation.php" class="<?= $activePage == 'systeminformation' ? 'active' : ''; ?>"><i class="fas fa-cogs"></i> System Information</a>

        <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main">
        <h1>Customer List</h1>

        <?php if (!empty($successMessage)): ?>
            <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <?= $successMessage; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="id" value="<?= $editCustomer['id'] ?? ''; ?>">
            <input type="text" name="name" placeholder="Customer's Name" required value="<?= $editCustomer['name'] ?? ''; ?>">
            <input type="text" name="contact" placeholder="Contact" required value="<?= $editCustomer['contact'] ?? ''; ?>">
            <input type="email" name="email" placeholder="Email" required value="<?= $editCustomer['email'] ?? ''; ?>">
            <textarea name="address" placeholder="Address" required><?= $editCustomer['address'] ?? ''; ?></textarea>
            <button type="submit" name="<?= $editCustomer ? 'update_customers' : 'add_customers'; ?>">
                <?= $editCustomer ? 'Update Customer' : 'Add Customer'; ?>
            </button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $customers->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']); ?></td>
                        <td><?= htmlspecialchars($row['contact']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td><?= htmlspecialchars($row['address']); ?></td>
                        <td class="actions">
                            <a href="?edit=<?= $row['id']; ?>">Edit</a>
                            <a href="?delete=<?= $row['id']; ?>" class="delete" onclick="return confirm('Are you sure?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Pagination Controls -->
        <div style="margin-top: 20px; text-align: center;">
            <?php if ($totalPages > 1): ?>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?= $i; ?>" style="
                        margin: 0 5px;
                        padding: 6px 12px;
                        background: <?= $i == $page ? '#00adb5' : '#eee'; ?>;
                        color: <?= $i == $page ? '#fff' : '#333'; ?>;
                        border-radius: 4px;
                        text-decoration: none;
                        font-weight: <?= $i == $page ? 'bold' : 'normal'; ?>;
                    ">
                        <?= $i; ?>
                    </a>
                <?php endfor; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
