<?php
require_once __DIR__ . '/../init.php';
check_admin();

$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_products = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$total_stock = $conn->query("SELECT SUM(quantity) as count FROM products")->fetch_assoc()['count'] ?? 0;
$low_stock = $conn->query("SELECT COUNT(*) as count FROM products WHERE quantity <= reorder_level")->fetch_assoc()['count'];
$recent_transactions = get_all_transactions($conn, 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Clothes Management System</title>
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
    </style>
</head>
<body class="bg-gray-50">
    <?php include '../includes/navbar.php'; ?>

    <div class="container mx-auto px-4 py-12">
        <!-- Header with Flex -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-6">
            <div class="flex-1">
                <h1 class="text-5xl font-bold text-gray-800 mb-2">Admin Dashboard</h1>
                <p class="text-gray-600 text-lg">Welcome, <?php echo sanitize($_SESSION['username']); ?></p>
            </div>
            <div class="text-gray-600 text-sm">
                <p class="font-semibold text-gray-500">TODAY'S DATE</p>
                <p class="text-2xl font-bold text-gray-700"><?php echo date('M d, Y'); ?></p>
            </div>
        </div>

        <!-- Statistics Cards with Enhanced Flex -->
        <div class="flex flex-wrap gap-6 mb-12">
            <div class="stat-card flex-1 min-w-64 bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-xl shadow-lg border border-blue-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-gray-600 text-sm font-semibold uppercase tracking-wide mb-3">Total Users</h3>
                        <p class="text-5xl font-bold text-blue-600"><?php echo $total_users; ?></p>
                        <p class="text-xs text-gray-500 mt-3">Active accounts</p>
                    </div>
                    <div class="text-6xl text-blue-300">👥</div>
                </div>
            </div>

            <div class="stat-card flex-1 min-w-64 bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-xl shadow-lg border border-green-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-gray-600 text-sm font-semibold uppercase tracking-wide mb-3">Total Products</h3>
                        <p class="text-5xl font-bold text-green-600"><?php echo $total_products; ?></p>
                        <p class="text-xs text-gray-500 mt-3">In inventory</p>
                    </div>
                    <div class="text-6xl text-green-300">📦</div>
                </div>
            </div>

            <div class="stat-card flex-1 min-w-64 bg-gradient-to-br from-yellow-50 to-yellow-100 p-8 rounded-xl shadow-lg border border-yellow-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-gray-600 text-sm font-semibold uppercase tracking-wide mb-3">Total Stock</h3>
                        <p class="text-5xl font-bold text-yellow-600"><?php echo $total_stock; ?></p>
                        <p class="text-xs text-gray-500 mt-3">Units available</p>
                    </div>
                    <div class="text-6xl text-yellow-300">📊</div>
                </div>
            </div>

            <div class="stat-card flex-1 min-w-64 bg-gradient-to-br from-red-50 to-red-100 p-8 rounded-xl shadow-lg border border-red-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-gray-600 text-sm font-semibold uppercase tracking-wide mb-3">Low Stock Items</h3>
                        <p class="text-5xl font-bold text-red-600"><?php echo $low_stock; ?></p>
                        <p class="text-xs text-gray-500 mt-3">Need attention</p>
                    </div>
                    <div class="text-6xl text-red-300">⚠️</div>
                </div>
            </div>
        </div>

        <!-- Recent Transactions Section -->
        <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300 border border-gray-200">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">Recent Transactions</h2>
                    <p class="text-sm text-gray-500 mt-1">Last 5 inventory movements</p>
                </div>
                <a href="Transactions.php" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-semibold text-base bg-blue-50 px-6 py-2 rounded-lg hover:bg-blue-100 transition-all">View All <i class="fas fa-arrow-right"></i></a>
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
