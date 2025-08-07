<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // Enables strict error reporting

// Database connection
$mysqli = new mysqli("localhost", "root", "", "warehouse_db");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Pagination setup
$limit = 5;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// Search functionality
$searchQuery = isset($_GET['search']) ? "%" . $_GET['search'] . "%" : "%";

// Create Supplier
if (isset($_POST['add_supplier'])) {
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $location = $_POST['location'];

    // Check if supplier already exists
    $check_stmt = $mysqli->prepare("SELECT COUNT(*) FROM suppliers WHERE name = ?");
    if ($check_stmt) {
        $check_stmt->bind_param("s", $name);
        $check_stmt->execute();
        $check_stmt->bind_result($count);
        $check_stmt->fetch();
        $check_stmt->close();

        if ($count == 0) {
            $stmt = $mysqli->prepare("INSERT INTO suppliers (name, contact, email, location) VALUES (?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("ssss", $name, $contact, $email, $location);
                $stmt->execute();
                $stmt->close();
                header("Location: supplier.php");
                exit;
            } else {
                die("Insert prepare failed: (" . $mysqli->errno . ") " . $mysqli->error);
            }
        } else {
            echo "<script>alert('Supplier already exists!');</script>";
        }
    } else {
        die("Check prepare failed: (" . $mysqli->errno . ") " . $mysqli->error);
    }
}

// Delete Supplier
if (isset($_GET['delete'])) {
    $stmt = $mysqli->prepare("DELETE FROM suppliers WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $_GET['delete']);
        $stmt->execute();
        $stmt->close();
        header("Location: supplier.php");
        exit;
    } else {
        die("Delete prepare failed: (" . $mysqli->errno . ") " . $mysqli->error);
    }
}

// Update Supplier
if (isset($_POST['update_supplier'])) {
    $stmt = $mysqli->prepare("UPDATE suppliers SET name=?, contact=?, email=?, location=? WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("ssssi", $_POST['name'], $_POST['contact'], $_POST['email'], $_POST['location'], $_POST['id']);
        $stmt->execute();
        $stmt->close();
        header("Location: supplier.php");
        exit;
    } else {
        die("Update prepare failed: (" . $mysqli->errno . ") " . $mysqli->error);
    }
}

// Load suppliers with pagination and search
$stmt = $mysqli->prepare("SELECT * FROM suppliers WHERE name LIKE ? LIMIT ? OFFSET ?");
if ($stmt) {
    $stmt->bind_param("sii", $searchQuery, $limit, $offset);
    $stmt->execute();
    $suppliers = $stmt->get_result();
} else {
    die("Select suppliers prepare failed: (" . $mysqli->errno . ") " . $mysqli->error);
}

// Get total suppliers for pagination
$total_stmt = $mysqli->prepare("SELECT COUNT(*) FROM suppliers WHERE name LIKE ?");
if ($total_stmt) {
    $total_stmt->bind_param("s", $searchQuery);
    $total_stmt->execute();
    $total_stmt->bind_result($totalSuppliers);
    $total_stmt->fetch();
    $total_stmt->close();
    $totalPages = ceil($totalSuppliers / $limit);
} else {
    die("Count suppliers prepare failed: (" . $mysqli->errno . ") " . $mysqli->error);
}

// Edit mode
$editSupplier = null;
if (isset($_GET['edit'])) {
    $stmt = $mysqli->prepare("SELECT * FROM suppliers WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $_GET['edit']);
        $stmt->execute();
        $result = $stmt->get_result();
        $editSupplier = $result->fetch_assoc();
        $stmt->close();
    } else {
        die("Edit supplier prepare failed: (" . $mysqli->errno . ") " . $mysqli->error);
    }
}

$activePage = basename($_SERVER['PHP_SELF'], ".php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Suppliers - Warehouse System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            display: flex;
        }

        .sidebar {
            width: 220px;
            background: #2f3542;
            color: #fff;
            min-height: 100vh;
            padding: 20px 15px;
            position: fixed;
        }
.sidebar {
    width: 220px;
    background: #2f3542;
    color: #fff;
    min-height: 100vh;
    padding: 20px 15px;
    position: fixed;
    overflow-y: auto; /* Enable vertical scrolling */
    height: 100vh; /* Ensure the sidebar takes the full height */
}

        .sidebar h2 {
            font-size: 22px;
            margin-bottom: 30px;
            text-align: center;
            color: #00adb5;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            color: #dcdde1;
            text-decoration: none;
            padding: 12px 10px;
            border-radius: 6px;
            transition: background 0.2s;
            margin-bottom: 10px;
        }

        .sidebar a:hover {
            background: #57606f;
        }

        .sidebar a.active {
            background: #00adb5;
        }

        .sidebar a i {
            margin-right: 10px;
        }

        .main {
            margin-left: 220px;
            padding: 30px;
            flex: 1;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 28px;
            color: #2f3542;
        }

        .logout {
            background: #e84118;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #00adb5;
            color: white;
        }

        form {
            margin-bottom: 30px;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        input[type="text"], input[type="email"] {
            width: calc(25% - 10px);
            margin-right: 10px;
            padding: 10px;
            margin-bottom: 10px;
        }

        button {
            padding: 10px 15px;
            background: #00adb5;
            border: none;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #007a7e;
        }

        .action-links a {
            margin-right: 10px;
            color: #2980b9;
            text-decoration: none;
        }

        .action-links a.delete {
            color: #e74c3c;
        }

        .pagination {
            margin-top: 20px;
            text-align: center;
        }

        .pagination a {
            margin: 0 5px;
            padding: 10px;
            background-color: #00adb5;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .pagination a.active {
            background-color: #007a7e;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>TEE WMS</h2>
        <a href="admin_dashboard.php" class="<?= $activePage == 'dashboard' ? 'active' : '' ?>"><i class="fas fa-home"></i> Dashboard</a>
        <a href="inventory.php" class="<?= $activePage == 'inventory' ? 'active' : '' ?>"><i class="fas fa-boxes"></i> Inventory</a>
        <a href="incomingorders.php" class="<?= $activePage == 'incomingorders' ? 'active' : '' ?>"><i class="fas fa-truck-loading"></i> Incoming Orders</a>
        <a href="supplier.php" class="active" style="margin-left: 20px;"><i class="fas fa-user-tag"></i> Suppliers</a>
        <a href="customer.php" class="<?php echo $activePage == 'customer' ? 'active' : ''; ?>"><i class="fas fa-users"></i> Customers</a>
        <a href="reports.php" class="<?php echo $activePage == 'reports' ? 'active' : ''; ?>"><i class="fas fa-chart-line"></i> Reports</a>
        <a href="storage_units.php" class="<?php echo $activePage == 'storage_units' ? 'active' : ''; ?>">
            <i class="fas fa-warehouse"></i> Storage Units 
                   <a href="systeminformation.php" class="<?php echo $activePage == 'systeminformation' ? 'active' : ''; ?>"><i class="fas fa-cogs"></i> System Information</a>

        </a>
        <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main">
        <div class="header">
            <h1>Supplier List</h1>
            <form method="GET" action="supplier.php" style="display: flex; justify-content: flex-end; align-items: center;">
                <input type="text" name="search" placeholder="Search Supplier" value="<?= htmlspecialchars($searchQuery) ?>" style="padding: 8px; margin-right: 10px;">
                <button type="submit" style="padding: 8px 16px; background: #00adb5; color: white; border: none; border-radius: 6px;">Search</button>
            </form>
        </div>

        <form method="POST">
            <input type="hidden" name="id" value="<?= $editSupplier['id'] ?? '' ?>">
            <input type="text" name="name" placeholder="Supplier Name" required value="<?= $editSupplier['name'] ?? '' ?>">
            <input type="text" name="contact" placeholder="Contact" required value="<?= $editSupplier['contact'] ?? '' ?>">
            <input type="email" name="email" placeholder="Email" required value="<?= $editSupplier['email'] ?? '' ?>">
            <input type="text" name="location" placeholder="Location" required value="<?= $editSupplier['location'] ?? '' ?>">
            <button type="submit" name="<?= $editSupplier ? 'update_supplier' : 'add_supplier' ?>">
                <?= $editSupplier ? 'Update Supplier' : 'Add Supplier' ?>
            </button>
        </form>

        <h2>Registered Suppliers</h2>
        <table>
            <thead>
                <tr>
                    <th>Supplier Name</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Location</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $suppliers->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['contact']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['location']) ?></td>
                        <td class="action-links">
                            <a href="?edit=<?= $row['id'] ?>">Edit</a>
                            <a href="?delete=<?= $row['id'] ?>" class="delete" onclick="return confirm('Delete this supplier?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>&search=<?= htmlspecialchars($searchQuery) ?>" class="<?= ($i == $page) ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    </div>
</body>
</html>
