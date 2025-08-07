<?php
require_once 'db.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $goods_name     = trim($_POST['goods']);
    $supplier_name  = trim($_POST['supplier']);
    $quantity       = (int) $_POST['quantity'];
    $date_received  = $_POST['date_received'];

    if (!empty($goods_name) && !empty($supplier_name) && $quantity > 0 && !empty($date_received)) {
        // Check for duplicate entry
        $check_query = "SELECT id FROM incoming_goods WHERE goods_name = ? AND supplier_name = ? AND date_received = ?";
        $check_stmt = $pdo->prepare($check_query);
        $check_stmt->execute([$goods_name, $supplier_name, $date_received]);

        if ($check_stmt->rowCount() === 0) {
            $insert_query = "INSERT INTO incoming_goods (goods_name, supplier_name, quantity, date_received) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($insert_query);
            if ($stmt->execute([$goods_name, $supplier_name, $quantity, $date_received])) {
                $message = "<p style='color: green; text-align:center;'>Record added successfully!</p>";
            } else {
                $message = "<p style='color: red; text-align:center;'>Insert error!</p>";
            }
        } else {
            $message = "<p style='color: red; text-align:center;'>Duplicate entry detected!</p>";
        }
    }
}

// Pagination setup
$items_per_page = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $items_per_page;

// Get total number of items
$total_stmt = $pdo->query("SELECT COUNT(*) AS total FROM incoming_goods");
$total_row = $total_stmt->fetch(PDO::FETCH_ASSOC);
$total_items = $total_row['total'];
$total_pages = ceil($total_items / $items_per_page);

// Get paginated data
$query = "SELECT * FROM incoming_goods ORDER BY date_received DESC LIMIT :limit OFFSET :offset";
$records_stmt = $pdo->prepare($query);
$records_stmt->bindValue(':limit', $items_per_page, PDO::PARAM_INT);
$records_stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$records_stmt->execute();
$records = $records_stmt->fetchAll(PDO::FETCH_ASSOC);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Incoming Goods</title>

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            overflow-x: hidden;
        }

        .header {
            background: linear-gradient(90deg, #00adb5, #00adb5);
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 8px rgba(17, 109, 158, 0.2);
            border-bottom: 4px solid #0056b3;
        }

        .sidebar {
            height: 100vh;
            width: 250px;
            background-color: #2c3e50;
            color: white;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .sidebar h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #00adb5;

        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px;
            margin-bottom: 5px;
            border-radius: 4px;
            transition: background 0.3s;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: #00adb5;
        }

        .sidebar a i {
            margin-right: 10px;
        }

        .sidebar a.logout {
            margin-top: 20px;
            background-color: #b00020;
        }

        .main-content {
            margin-left: 250px;
            padding: 40px;
            width: calc(100% - 250px);
            background-color: #f9f9f9;
            min-height: 100vh;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .form-container {
            background: #fff;
            padding: 20px;
            max-width: 600px;
            margin: auto auto 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(51, 106, 135, 0.1);
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input[type="text"], input[type="number"], input[type="date"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .btn {
            margin-top: 20px;
            padding: 10px;
            background-color: #00adb5;
            color: white;
            border: none;
            border-radius: 5px;
            width: 100%;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #007b80;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(48, 115, 137, 0.1);
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #00adb5;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .pagination {
            text-align: center;
            margin-top: 20px;
        }

        .pagination a {
            margin: 0 5px;
            text-decoration: none;
            color: #00adb5;
            font-weight: bold;
        }

        .pagination a.active {
            color: white;
            background-color: #00adb5;
            padding: 5px 10px;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>TEE WMS</h2>
    <a href="admin_dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="inventory.php"><i class="fas fa-boxes"></i> Inventory</a>
    <a href="incominggoods.php" class="active"><i class="fas fa-box"></i> Incoming Goods</a>
    <a href="outgoinggoods.php"><i class="fas fa-box-open"></i> Outgoing Goods</a>
    <a href="supplier.php"><i class="fas fa-user-tag"></i> Suppliers</a>
    <a href="customer.php"><i class="fas fa-users"></i> Customers</a>
    <a href="reports.php"><i class="fas fa-chart-line"></i> Reports</a>
    <a href="storage_units.php"><i class="fas fa-warehouse"></i> Storage Units</a>
        <a href="systeminformation.php"><i class="fas fa-cogs"></i> System Info</a>

    <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main-content">
    <h2>Incoming Goods Entry</h2>

    <?php if (isset($message)) echo $message; ?>

    <div class="form-container">
        <form method="POST">
            <label for="goods">Goods Name:</label>
            <input type="text" name="goods" id="goods" required>

            <label for="supplier">Supplier Name:</label>
            <input type="text" name="supplier" id="supplier" required>

            <label for="quantity">Quantity:</label>
            <input type="number" name="quantity" id="quantity" min="1" required>

            <label for="date_received">Date Received:</label>
            <input type="date" name="date_received" id="date_received" required>

            <button type="submit" class="btn">Submit</button>
        </form>
    </div>

    <h2>Incoming Goods Table</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Goods Name</th>
                <th>Supplier Name</th>
                <th>Quantity</th>
                <th>Date Received</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($records as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['goods_name']) ?></td>
                    <td><?= htmlspecialchars($row['supplier_name']) ?></td>
                    <td><?= htmlspecialchars($row['quantity']) ?></td>
                    <td><?= htmlspecialchars($row['date_received']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="pagination">
        <?php if ($total_pages > 1): ?>
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
