<?php 
// DB connection
$conn = new mysqli("localhost", "root", "", "warehouse_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Handle form submission for new or edited storage units
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $location = $_POST['location'];
    $capacity = $_POST['capacity'];

    if (isset($_POST['edit_id']) && !empty($_POST['edit_id'])) {
        $editId = intval($_POST['edit_id']);
        $stmt = $conn->prepare("UPDATE storageunits SET name = ?, location = ?, capacity = ? WHERE id = ?");
        $stmt->bind_param("ssii", $name, $location, $capacity, $editId);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO storageunits (name, location, capacity) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $name, $location, $capacity);
        $stmt->execute();
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Handle deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM storageunits WHERE id = $id");
    header("Location: storage_units.php");
    exit();
}

// Pagination setup
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$totalResult = $conn->query("SELECT COUNT(*) AS total FROM storageunits");
$totalRow = $totalResult->fetch_assoc();
$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $limit);

$result = $conn->query("SELECT * FROM storageunits ORDER BY id DESC LIMIT $limit OFFSET $offset");
if (!$result) die("Query failed: " . $conn->error);

$editMode = false;
$editId = '';
$name = '';
$location = '';
$capacity = '';

if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $editMode = true;
    $editResult = $conn->query("SELECT * FROM storageunits WHERE id = $editId");
    $editData = $editResult->fetch_assoc();
    $name = $editData['name'];
    $location = $editData['location'];
    $capacity = $editData['capacity'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Storage Units</title>

    <!-- ✅ Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding-left: 220px; /* Reserve space for sidebar */
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 220px;
            background-color: #222831;
            color: white;
            overflow-y: auto;
            padding-top: 20px;
        }

       .sidebar h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #00adb5;

        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #00adb5;
        }

        .sidebar a i {
            margin-right: 10px;
        }

        .btn {
            padding: 10px 15px;
            background-color: #00adb5;
            color: white;
            border: none;
            border-radius: 5px;
            margin-bottom: 15px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #019ca3;
        }

        .form-container {
            display: none;
            background: #fff;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        label {
            display: block;
            margin-top: 10px;
        }

        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #dee2e6;
        }

        th {
            background: #00adb5;
            color: white;
        }

        tr:hover {
            background: #f1f1f1;
        }

        .content {
            padding: 20px;
        }
    </style>
</head>
<body>

<!-- ✅ Sidebar -->
<div class="sidebar">
    <h2>TEE WMS</h2>
    <a href="admin_dashboard.php" class="<?= $activePage == 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-home"></i> Dashboard</a>
    <a href="inventory.php" class="<?= $activePage == 'inventory' ? 'active' : ''; ?>"><i class="fas fa-boxes"></i> Inventory</a>
    <a href="incominggoods.php" class="<?= $activePage == 'incominggoods' ? 'active' : ''; ?>"><i class="fas fa-box"></i> Incoming Goods</a>
    <a href="outgoinggoods.php" class="<?= $activePage == 'outgoinggoods' ? 'active' : ''; ?>"><i class="fas fa-box-open"></i> Outgoing Goods</a>
    <a href="supplier.php" class="<?= $activePage == 'supplier' ? 'active' : ''; ?>"><i class="fas fa-user-tag"></i> Suppliers</a>
    <a href="customer.php" class="<?= $activePage == 'customer' ? 'active' : ''; ?>"><i class="fas fa-users"></i> Customers</a>
    <a href="reports.php" class="<?= $activePage == 'reports' ? 'active' : ''; ?>"><i class="fas fa-chart-line"></i> Reports</a>
    <a href="storage_units.php" class="<?= $activePage == 'storage_units' ? 'active' : ''; ?>"><i class="fas fa-warehouse"></i> Storage Units</a>
        <a href="systeminformation.php" class="<?= $activePage == 'systeminformation' ? 'active' : ''; ?>"><i class="fas fa-cogs"></i> System Info</a>

    <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- ✅ Main content -->
<div class="content">
    <h2>Storage Units</h2>

    <button class="btn" onclick="toggleForm()">Add Storage Unit</button>

    <div class="form-container" id="formContainer" style="<?= $editMode ? 'display:block;' : 'display:none;' ?>">
        <form method="POST">
            <input type="hidden" name="edit_id" value="<?= htmlspecialchars($editMode ? $editId : '') ?>">

            <label for="name">Storage Unit Name:</label>
            <input type="text" name="name" id="name" value="<?= htmlspecialchars($name) ?>" required>

            <label for="location">Location:</label>
            <input type="text" name="location" id="location" value="<?= htmlspecialchars($location) ?>" required>

            <label for="capacity">Capacity:</label>
            <input type="number" name="capacity" id="capacity" value="<?= htmlspecialchars($capacity) ?>" required>

            <button type="submit" class="btn" style="margin-top: 15px;"><?= $editMode ? 'Update' : 'Submit' ?></button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Storage Unit</th>
                <th>Location</th>
                <th>Capacity</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['location']) ?></td>
                <td><?= $row['capacity'] ?></td>
                <td>
                    <a href="?edit=<?= $row['id'] ?>" class="btn" style="background-color:#ffc107;">Edit</a>
                    <a href="?delete=<?= $row['id'] ?>" class="btn" style="background-color:#dc3545;" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <?php if ($totalPages > 1): ?>
        <div style="margin-top: 20px; text-align: center;">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>" style="margin: 0 5px; padding: 5px 10px; text-decoration: none; background: <?= $i == $page ? '#00adb5' : '#ccc' ?>; color: white; border-radius: 5px;">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>

<script>
    function toggleForm() {
        const form = document.getElementById("formContainer");
        form.style.display = (form.style.display === "none" || form.style.display === "") ? "block" : "none";
    }
</script>

</body>
</html>
