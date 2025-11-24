<?php
require_once __DIR__ . '/../Config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../functions.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'employee') {
    header('Location: ../Auth.php');
    exit();
}

$total_products = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$low_stock = $conn->query("SELECT COUNT(*) as count FROM products WHERE quantity <= reorder_level")->fetch_assoc()['count'];
$recent_transactions = get_all_transactions($conn, 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard - Clothes Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .stat-card {
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px rgba(0, 0, 0, 0.1);
        }
        .action-btn {
            transition: all 0.3s ease;
        }
        .action-btn:hover {
            transform: scale(1.02);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body class="bg-gray-100">
    <?php include '../includes/navbar.php'; ?>

    <div class="container mx-auto px-4 py-12">
        <!-- Header Section with Enhanced Flex -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-6">
            <div class="flex-1">
                <h1 class="text-6xl font-bold text-gray-800 mb-2">Dashboard</h1>
                <p class="text-lg text-gray-600">Welcome back, <span class="font-semibold text-indigo-600"><?php echo sanitize($_SESSION['username']); ?></span></p>
            </div>
            <div class="flex flex-col items-end text-gray-600">
                <p class="text-sm font-semibold text-gray-500">TODAY'S DATE</p>
                <p class="text-2xl font-bold text-gray-700"><?php echo date('M d, Y'); ?></p>
            </div>
        </div>

        <!-- Statistics Cards with Enhanced Flex Layout -->
        <div class="flex flex-wrap gap-6 mb-12">
            <div class="stat-card flex-1 min-w-80 bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-xl shadow-lg border border-blue-200">
                <div class="flex items-center justify-between h-full">
                    <div>
                        <h3 class="text-gray-600 text-sm font-semibold uppercase tracking-wide mb-3">Total Products</h3>
                        <p class="text-5xl font-bold text-blue-600"><?php echo $total_products; ?></p>
                        <p class="text-xs text-gray-500 mt-3">Active inventory items</p>
                    </div>
                    <div class="text-7xl text-blue-300">📦</div>
                </div>
            </div>
            <div class="stat-card flex-1 min-w-80 bg-gradient-to-br from-red-50 to-red-100 p-8 rounded-xl shadow-lg border border-red-200">
                <div class="flex items-center justify-between h-full">
                    <div>
                        <h3 class="text-gray-600 text-sm font-semibold uppercase tracking-wide mb-3">Low Stock Items</h3>
                        <p class="text-5xl font-bold text-red-600"><?php echo $low_stock; ?></p>
                        <p class="text-xs text-gray-500 mt-3">Need attention</p>
                    </div>
                    <div class="text-7xl text-red-300">⚠️</div>
                </div>
            </div>
            <div class="stat-card flex-1 min-w-80 bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-xl shadow-lg border border-green-200">
                <div class="flex items-center justify-between h-full">
                    <div>
                        <h3 class="text-gray-600 text-sm font-semibold uppercase tracking-wide mb-3">Your Status</h3>
                        <p class="text-3xl font-bold text-green-600"><?php echo sanitize($_SESSION['username']); ?></p>
                        <p class="text-xs text-green-700 font-semibold mt-3">✓ Active Employee</p>
                    </div>
                    <div class="text-7xl text-green-300">👤</div>
                </div>
            </div>
        </div>

        <!-- Action Buttons with Enhanced Flex Layout -->
        <div class="flex flex-wrap gap-6 mb-12">
            <a href="stock_in.php" class="action-btn flex-1 min-w-80 bg-gradient-to-br from-green-500 to-green-600 text-white p-8 rounded-xl shadow-lg hover:shadow-2xl border border-green-700">
                <div class="flex flex-col items-center justify-center text-center">
                    <span class="text-6xl mb-4">📦</span>
                    <span class="font-bold text-2xl">Stock In</span>
                    <p class="text-sm text-green-100 mt-2">Add new stock to inventory</p>
                </div>
            </a>
            <a href="stock_out.php" class="action-btn flex-1 min-w-80 bg-gradient-to-br from-red-500 to-red-600 text-white p-8 rounded-xl shadow-lg hover:shadow-2xl border border-red-700">
                <div class="flex flex-col items-center justify-center text-center">
                    <span class="text-6xl mb-4">📤</span>
                    <span class="font-bold text-2xl">Stock Out</span>
                    <p class="text-sm text-red-100 mt-2">Remove stock from inventory</p>
                </div>
            </a>
            <a href="products.php" class="action-btn flex-1 min-w-80 bg-gradient-to-br from-blue-500 to-blue-600 text-white p-8 rounded-xl shadow-lg hover:shadow-2xl border border-blue-700">
                <div class="flex flex-col items-center justify-center text-center">
                    <span class="text-6xl mb-4">🔍</span>
                    <span class="font-bold text-2xl">View Products</span>
                    <p class="text-sm text-blue-100 mt-2">Browse all products</p>
                </div>
            </a>
        </div>

        <!-- Recent Transactions Section -->
        <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300 border border-gray-200">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">Recent Transactions</h2>
                    <p class="text-sm text-gray-500 mt-1">Last 5 inventory movements</p>
                </div>
                <a href="Reports.php" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-semibold text-base bg-blue-50 px-6 py-2 rounded-lg hover:bg-blue-100 transition-all">View All <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-100 to-gray-50 border-b-2 border-gray-300">
                        <tr>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base">Product</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base">Type</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base">Quantity</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_transactions as $t): ?>
                        <tr class="border-b hover:bg-gray-50 transition-colors duration-200">
                            <td class="px-6 py-4 font-semibold text-gray-800 text-sm"><?php echo sanitize($t['product_name']); ?></td>
                            <td class="px-6 py-4"><span class="px-4 py-2 rounded-full text-white text-xs font-bold <?php echo $t['transaction_type'] === 'in' ? 'bg-green-500' : 'bg-red-500'; ?>"><?php echo strtoupper($t['transaction_type']); ?></span></td>
                            <td class="px-6 py-4 font-bold text-gray-700 text-base"><?php echo $t['quantity']; ?></td>
                            <td class="px-6 py-4 text-gray-600 text-sm"><?php echo format_datetime($t['created_at']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
