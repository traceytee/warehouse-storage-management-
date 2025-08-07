<?php
// Database connection
$host = 'localhost';
$dbname = 'warehouse_db';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Add User POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_user'])) {
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $role = $_POST['role'];
    $stmt = $conn->prepare("INSERT INTO users (full_name, username, role) VALUES (?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("sss", $full_name, $username, $role);
    $stmt->execute();
    $stmt->close();

    // Redirect to prevent form re-submission
    header("Location: users.php");
    exit();
}

// Handle Search
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$sql = "SELECT * FROM users WHERE full_name LIKE '%$search%' ORDER BY id ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Data User</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
      body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
        }
        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: #333;
            color: white;
            height: 100vh;
            padding: 20px 0;
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto; /* Makes sidebar scrollable */
            box-sizing: border-box;
        }
        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #00adb5;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 8px;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background: #555;
        }
        .sidebar a i {
            margin-right: 10px;
        }
        .sidebar a.logout {
            margin-top: 20px;
            color: red;
        }

        /* Main content container - shifted right by sidebar width */
        .container {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            max-width: 1000px;
            margin: 20px auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-left: 270px; /* Leave space for sidebar + some gap */
            flex-grow: 1;
            min-height: 100vh;
            box-sizing: border-box;
        }

        h2 { margin-top: 0; }
        .search-bar {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .search-bar input, .search-bar select {
            padding: 8px;
            margin-right: 10px;
        }
        .search-bar button {
            background-color: #00adb5;
            color: white;
            border: none;
            padding: 9px 15px;
            cursor: pointer;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
        }
        th {
            background-color: #f0f0f0;
        }
        .action-icons i {
            margin-right: 10px;
            cursor: pointer;
        }
        .fab-add {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color:#00adb5;
            color: white;
            border-radius: 50%;
            padding: 18px;
            font-size: 24px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
            cursor: pointer;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background: white;
            margin: 10% auto;
            padding: 20px;
            max-width: 400px;
            border-radius: 8px;
        }
        .modal-content input, .modal-content select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
        }
        .modal-content button {
            background:#00adb5;
            color: white;
            padding: 10px;
            border: none;
            width: 100%;
        }
        .total-count {
            margin-top: 10px;
            font-weight: bold;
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
        <a href="users.php" class="<?php echo $activePage == 'users' ? 'active' : ''; ?>"><i class="fas fa-user-cog"></i> Users</a>
        <a href="reports.php" class="<?php echo $activePage == 'reports' ? 'active' : ''; ?>"><i class="fas fa-chart-line"></i> Reports</a>
        <a href="systeminformation.php" class="<?php echo $activePage == 'systeminformation' ? 'active' : ''; ?>"><i class="fas fa-cogs"></i> System Information</a>
        <a href="storage_units.php" class="<?php echo $activePage == 'storage_units' ? 'active' : ''; ?>"><i class="fas fa-warehouse"></i> Storage Units</a>
        <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    </style>
</head>
<body>
    <div class="container">
        <h2>View Data User</h2>
        <form method="GET" class="search-bar">
            <label for="search">Search By:</label>
            <select disabled>
                <option>FULL NAME</option>
            </select>
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Enter name">
            <button type="submit"><i class="fas fa-search"></i></button>
            <a href="users.php" style="margin-left: auto;">
                <button type="button" onclick="window.location.href='users.php'"><i class="fas fa-sync"></i></button>
            </a>
        </form>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Full name</th>
                    <th>Username</th>
                    <th>Group</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $count = 1; ?>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $count++ ?></td>
                            <td><?= htmlspecialchars($row['full_name']) ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['role']) ?></td>
                            <td>
                                Created: <?= date('d F Y H:i', strtotime($row['created_at'])) ?><br>
                                Last modified: <?= date('d F Y H:i', strtotime($row['updated_at'])) ?>
                            </td>
                            <td class="action-icons">
                                <i class="fas fa-check text-success"></i>
                                <i class="fas fa-pen text-info"></i>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6">No users found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <p class="total-count">Total: <?= $result->num_rows ?? 0 ?></p>
    </div>

    <!-- Add User Modal -->
    <div class="modal" id="addUserModal">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="add_user" value="1">
                <h3>Add New User</h3>
                <input type="text" name="full_name" placeholder="Full Name" required>
                <input type="text" name="username" placeholder="Username" required>
                <select name="role" required>
                    <option value="">Select Role</option>
                    <option value="Administrator">Administrator</option>
                    <option value="Staff Customer">Staff Customer</option>
                    <option value="Staff Supplier">Staff Supplier</option>
                </select>
                <button type="submit">Add User</button>
            </form>
        </div>
    </div>

    <div class="fab-add" onclick="document.getElementById('addUserModal').style.display='block'">
        <i class="fas fa-plus"></i>
    </div>

    <script>
        // Close modal when clicking outside of it
        window.onclick = function(event) {
            const modal = document.getElementById('addUserModal');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
</body>
</html>
