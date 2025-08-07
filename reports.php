<?php
// Enable error reporting for development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include TCPDF library (in same directory)
require_once('tcpdf/tcpdf.php');

// DB connection setup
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
    $incomingGoods = $pdo->query("SELECT * FROM incoming_goods ORDER BY created_at DESC")->fetchAll();
    $outgoingGoods = $pdo->query("SELECT * FROM outgoing_goods ORDER BY created_at DESC")->fetchAll();
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// PDF Generation
if (isset($_GET['download']) && $_GET['download'] === 'pdf') {
    $pdf = new TCPDF();
    $pdf->AddPage();

    // Title
    $pdf->SetFont('Helvetica', 'B', 16);
    $pdf->Cell(0, 10, 'Warehouse Goods Report', 0, 1, 'C');

    // --- Incoming Goods ---
    $pdf->SetFont('Helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Incoming Goods', 0, 1, 'L');

    $pdf->SetFont('Helvetica', '', 10);
    $pdf->Cell(15, 8, 'ID', 1);
    $pdf->Cell(45, 8, 'Item Name', 1);
    $pdf->Cell(25, 8, 'Quantity', 1);
    $pdf->Cell(45, 8, 'Supplier', 1);
    $pdf->Cell(60, 8, 'Created At', 1, 1);

    foreach ($incomingGoods as $item) {
        $pdf->Cell(15, 8, $item['id'], 1);
        $pdf->Cell(45, 8, $item['goods_name'], 1);
        $pdf->Cell(25, 8, $item['quantity'], 1);
        $pdf->Cell(45, 8, $item['supplier_name'], 1);
        $pdf->Cell(60, 8, $item['created_at'], 1, 1);
    }

    $pdf->Ln(10);

    // --- Outgoing Goods ---
    $pdf->SetFont('Helvetica', 'B', 12);
    $pdf->Cell(0, 10, 'Outgoing Goods', 0, 1, 'L');

    $pdf->SetFont('Helvetica', '', 10);
    $pdf->Cell(15, 8, 'ID', 1);
    $pdf->Cell(45, 8, 'Item Name', 1);
    $pdf->Cell(25, 8, 'Quantity', 1);
    $pdf->Cell(45, 8, 'Customer', 1);
    $pdf->Cell(60, 8, 'Created At', 1, 1);

    foreach ($outgoingGoods as $item) {
        $pdf->Cell(15, 8, $item['id'], 1);
        $pdf->Cell(45, 8, $item['item_name'], 1);
        $pdf->Cell(25, 8, $item['quantity'], 1);
        $pdf->Cell(45, 8, $item['customer'], 1);
        $pdf->Cell(60, 8, $item['created_at'], 1, 1);
    }

    $pdf->Output('warehouse_report.pdf', 'D');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Warehouse Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f8f9fa;
        }
        h2 {
            color: #333;
        }
        .btn-download {
            background-color: #007BFF;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
            display: inline-block;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 30px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        th {
            background: #f1f1f1;
        }
    </style>
</head>
<body>

    <h2> Warehouse Goods Report</h2>
    <a class="btn-download" href="reports.php?download=pdf">Download PDF Report</a>

    <h3>Incoming Goods</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Item Name</th>
            <th>Quantity</th>
            <th>Supplier</th>
            <th>Created At</th>
        </tr>
        <?php foreach ($incomingGoods as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['id']) ?></td>
            <td><?= htmlspecialchars($item['goods_name']) ?></td>
            <td><?= htmlspecialchars($item['quantity']) ?></td>
            <td><?= htmlspecialchars($item['supplier_name']) ?></td>
            <td><?= htmlspecialchars($item['created_at']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h3>Outgoing Goods</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Item Name</th>
            <th>Quantity</th>
            <th>Customer</th>
            <th>Created At</th>
        </tr>
        <?php foreach ($outgoingGoods as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['id']) ?></td>
            <td><?= htmlspecialchars($item['item_name']) ?></td>
            <td><?= htmlspecialchars($item['quantity']) ?></td>
            <td><?= htmlspecialchars($item['customer']) ?></td>
            <td><?= htmlspecialchars($item['created_at']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>
