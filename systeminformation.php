<?php
// Get basic system info
$server_name = $_SERVER['SERVER_NAME'];
$php_version = phpversion();
$os = php_uname();
$server_software = $_SERVER['SERVER_SOFTWARE'];
$disk_free_space = disk_free_space("/");
$disk_total_space = disk_total_space("/");
$memory_limit = ini_get('memory_limit');
$upload_max_filesize = ini_get('upload_max_filesize');

// Custom info
$website_name = "TEE Warehouse Management System";
$date_created = "2025-05-01"; // <-- Change to your actual website creation date

// Convert disk space to human-readable format
function formatBytes($bytes, $precision = 2) {
    $units = array('B', 'KB', 'MB', 'GB', 'TB');
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $bytes /= pow(1024, $pow);
    return round($bytes, $precision) . ' ' . $units[$pow];
}

$disk_free_space = formatBytes($disk_free_space);
$disk_total_space = formatBytes($disk_total_space);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Information</title>

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            background-color: #f4f7f6;
        }

        /* Sidebar styling */
        .sidebar {
            height: 100vh;
            width: 250px;
            background-color: #2c3e50;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            padding: 20px;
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

        .sidebar a i {
            margin-right: 10px;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: #00adb5;
        }

        .sidebar a.logout {
            margin-top: 20px;
            background-color: #b00020;
        }

        /* Main content styling */
        .main-content {
            margin-left: 250px;
            padding: 40px;
            width: calc(100% - 250px);
        }

        .container {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            padding: 30px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .info-table th, .info-table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .info-table th {
            background-color: #00adb5;
            color: #fff;
        }

        .info-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .info-table td {
            font-size: 14px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: #555;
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

<!-- Main content -->
<div class="main-content">
    <div class="container">
        <h1>System Information</h1>

        <table class="info-table">
            <tr>
                <th>Website Name</th>
                <td><?= htmlspecialchars($website_name) ?></td>
            </tr>
            <tr>
                <th>Date Created</th>
                <td><?= htmlspecialchars($date_created) ?></td>
            </tr>
            <tr>
                <th>Server Name</th>
                <td><?= $server_name ?></td>
            </tr>
            <tr>
                <th>PHP Version</th>
                <td><?= $php_version ?></td>
            </tr>
            <tr>
                <th>Operating System</th>
                <td><?= $os ?></td>
            </tr>
            <tr>
                <th>Server Software</th>
                <td><?= $server_software ?></td>
            </tr>
            <tr>
                <th>Disk Space Available</th>
                <td><?= $disk_free_space ?> / <?= $disk_total_space ?></td>
            </tr>
            <tr>
                <th>Memory Limit</th>
                <td><?= $memory_limit ?></td>
            </tr>
            <tr>
                <th>Max Upload File Size</th>
                <td><?= $upload_max_filesize ?></td>
            </tr>
        </table>

        <div class="footer">
            <p>Powered by <strong>TEE TRACEY</strong> | <?= date('Y') ?></p>
        </div>
    </div>
</div>

</body>
</html>
