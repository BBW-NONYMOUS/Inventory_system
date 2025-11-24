<?php
require_once __DIR__ . '/../Init.php';
check_employee();

$report_type = $_GET['report'] ?? 'overview';
$date_from = $_GET['date_from'] ?? date('Y-m-01');
$date_to = $_GET['date_to'] ?? date('Y-m-d');

// Get overview statistics
$total_products = $conn->query("SELECT COUNT(*) as count FROM products WHERE is_active = 1")->fetch_assoc()['count'];
$low_stock_count = $conn->query("SELECT COUNT(*) as count FROM products WHERE quantity <= reorder_level AND is_active = 1")->fetch_assoc()['count'];
$total_transactions = $conn->query("SELECT COUNT(*) as count FROM transactions WHERE DATE(created_at) BETWEEN '$date_from' AND '$date_to'")->fetch_assoc()['count'];

// Stock In Transactions
$stock_in = $conn->query("SELECT COUNT(*) as count, SUM(quantity) as total_qty FROM transactions WHERE transaction_type = 'in' AND DATE(created_at) BETWEEN '$date_from' AND '$date_to'")->fetch_assoc();

// Stock Out Transactions
$stock_out = $conn->query("SELECT COUNT(*) as count, SUM(quantity) as total_qty FROM transactions WHERE transaction_type = 'out' AND DATE(created_at) BETWEEN '$date_from' AND '$date_to'")->fetch_assoc();

// Top Products (Most Stock In)
$top_stock_in = $conn->query("
    SELECT p.product_name, p.sku, COUNT(t.id) as transactions, SUM(t.quantity) as total_quantity
    FROM transactions t
    JOIN products p ON t.product_id = p.id
    WHERE t.transaction_type = 'in' AND DATE(t.created_at) BETWEEN '$date_from' AND '$date_to'
    GROUP BY t.product_id
    ORDER BY total_quantity DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Top Products (Most Stock Out)
$top_stock_out = $conn->query("
    SELECT p.product_name, p.sku, COUNT(t.id) as transactions, SUM(t.quantity) as total_quantity
    FROM transactions t
    JOIN products p ON t.product_id = p.id
    WHERE t.transaction_type = 'out' AND DATE(t.created_at) BETWEEN '$date_from' AND '$date_to'
    GROUP BY t.product_id
    ORDER BY total_quantity DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Low Stock Products
$low_stock_products = $conn->query("
    SELECT id, product_name, sku, quantity, reorder_level, unit_price
    FROM products
    WHERE quantity <= reorder_level AND is_active = 1
    ORDER BY quantity ASC
")->fetch_all(MYSQLI_ASSOC);

// Daily Transaction Summary
$daily_transactions = $conn->query("
    SELECT DATE(created_at) as transaction_date,
           SUM(CASE WHEN transaction_type = 'in' THEN quantity ELSE 0 END) as stock_in,
           SUM(CASE WHEN transaction_type = 'out' THEN quantity ELSE 0 END) as stock_out,
           COUNT(*) as total_transactions
    FROM transactions
    WHERE DATE(created_at) BETWEEN '$date_from' AND '$date_to'
    GROUP BY DATE(created_at)
    ORDER BY transaction_date DESC
")->fetch_all(MYSQLI_ASSOC);

// Category Summary
$category_summary = $conn->query("
    SELECT category, COUNT(*) as total_products, SUM(quantity) as total_quantity, AVG(unit_price) as avg_price
    FROM products
    WHERE is_active = 1
    GROUP BY category
    ORDER BY total_quantity DESC
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Clothes Management System</title>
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
        .action-button {
            transition: all 0.3s ease;
        }
        .action-button:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }
        table tbody tr {
            transition: all 0.2s ease;
        }
        .table-section {
            transition: all 0.3s ease;
        }
        .table-section:hover {
            box-shadow: 0 20px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <?php include '../includes/navbar.php'; ?>

    <div class="container mx-auto px-4 py-12">
        <!-- Header with Flex -->
        <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center">
            <div>
                <h1 class="text-5xl font-bold text-gray-800 mb-2 flex items-center gap-3">
                    <i class="fas fa-chart-line text-indigo-600"></i> Reports & Analytics
                </h1>
                <p class="text-gray-600 text-lg">View comprehensive inventory reports and statistics</p>
            </div>
            <div class="mt-4 md:mt-0 flex gap-3">
                <button onclick="window.print()" class="action-button inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-semibold transition">
                    <i class="fas fa-print"></i> Print
                </button>
                <a href="dashboard.php" class="action-button inline-flex items-center gap-2 bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 font-semibold transition">
                    <i class="fas fa-arrow-left"></i> Dashboard
                </a>
            </div>
        </div>

        <!-- Date Range Filter with Flex -->
        <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100 mb-8">
            <form method="GET" class="flex flex-col gap-6">
                <div class="flex flex-col md:flex-row gap-6 items-end">
                    <div class="flex-1">
                        <label class="block text-gray-700 font-semibold mb-3"><i class="fas fa-calendar text-indigo-600"></i> From Date</label>
                        <input type="date" name="date_from" value="<?php echo $date_from; ?>" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                    </div>
                    <div class="flex-1">
                        <label class="block text-gray-700 font-semibold mb-3"><i class="fas fa-calendar text-indigo-600"></i> To Date</label>
                        <input type="date" name="date_to" value="<?php echo $date_to; ?>" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                    </div>
                    <button type="submit" class="action-button bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 font-semibold transition whitespace-nowrap">
                        <i class="fas fa-filter"></i> Apply Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Key Statistics Cards with Enhanced Flex -->
        <div class="flex flex-wrap gap-6 mb-8">
            <div class="stat-card flex-1 min-w-64 bg-white p-6 rounded-xl shadow-lg border-l-4 border-blue-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold mb-1">Total Products</p>
                        <p class="text-3xl font-bold text-blue-600"><?php echo $total_products; ?></p>
                    </div>
                    <i class="fas fa-cube text-4xl text-blue-100"></i>
                </div>
            </div>

            <div class="stat-card flex-1 min-w-64 bg-white p-6 rounded-xl shadow-lg border-l-4 border-red-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold mb-1">Low Stock Items</p>
                        <p class="text-3xl font-bold text-red-600"><?php echo $low_stock_count; ?></p>
                    </div>
                    <i class="fas fa-exclamation-triangle text-4xl text-red-100"></i>
                </div>
            </div>

            <div class="stat-card flex-1 min-w-64 bg-white p-6 rounded-xl shadow-lg border-l-4 border-green-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold mb-1">Stock In</p>
                        <p class="text-3xl font-bold text-green-600"><?php echo $stock_in['count'] ?? 0; ?></p>
                        <p class="text-xs text-gray-500 mt-1"><?php echo $stock_in['total_qty'] ?? 0; ?> units</p>
                    </div>
                    <i class="fas fa-arrow-down text-4xl text-green-100"></i>
                </div>
            </div>

            <div class="stat-card flex-1 min-w-64 bg-white p-6 rounded-xl shadow-lg border-l-4 border-orange-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold mb-1">Stock Out</p>
                        <p class="text-3xl font-bold text-orange-600"><?php echo $stock_out['count'] ?? 0; ?></p>
                        <p class="text-xs text-gray-500 mt-1"><?php echo $stock_out['total_qty'] ?? 0; ?> units</p>
                    </div>
                    <i class="fas fa-arrow-up text-4xl text-orange-100"></i>
                </div>
            </div>

            <div class="stat-card flex-1 min-w-64 bg-white p-6 rounded-xl shadow-lg border-l-4 border-purple-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-semibold mb-1">Total Transactions</p>
                        <p class="text-3xl font-bold text-purple-600"><?php echo $total_transactions; ?></p>
                    </div>
                    <i class="fas fa-exchange-alt text-4xl text-purple-100"></i>
                </div>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8 mb-8">
            <!-- Top Stock In Products -->
            <div class="table-section flex-1 bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
                <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-arrow-down text-green-600"></i> Top Stock In Products
                </h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-green-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-semibold text-gray-700">Product</th>
                                <th class="px-4 py-2 text-left font-semibold text-gray-700">Qty</th>
                                <th class="px-4 py-2 text-left font-semibold text-gray-700">Trans.</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <?php foreach ($top_stock_in as $item): ?>
                            <tr class="hover:bg-green-50">
                                <td class="px-4 py-2">
                                    <p class="font-semibold text-gray-800"><?php echo sanitize($item['product_name']); ?></p>
                                    <p class="text-xs text-gray-500"><?php echo sanitize($item['sku']); ?></p>
                                </td>
                                <td class="px-4 py-2 font-bold text-green-600"><?php echo $item['total_quantity']; ?></td>
                                <td class="px-4 py-2 text-gray-600"><?php echo $item['transactions']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Top Stock Out Products -->
            <div class="table-section flex-1 bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
                <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-arrow-up text-orange-600"></i> Top Stock Out Products
                </h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-orange-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-semibold text-gray-700">Product</th>
                                <th class="px-4 py-2 text-left font-semibold text-gray-700">Qty</th>
                                <th class="px-4 py-2 text-left font-semibold text-gray-700">Trans.</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <?php foreach ($top_stock_out as $item): ?>
                            <tr class="hover:bg-orange-50">
                                <td class="px-4 py-2">
                                    <p class="font-semibold text-gray-800"><?php echo sanitize($item['product_name']); ?></p>
                                    <p class="text-xs text-gray-500"><?php echo sanitize($item['sku']); ?></p>
                                </td>
                                <td class="px-4 py-2 font-bold text-orange-600"><?php echo $item['total_quantity']; ?></td>
                                <td class="px-4 py-2 text-gray-600"><?php echo $item['transactions']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Category Summary -->
        <div class="table-section bg-white p-6 rounded-2xl shadow-lg border border-gray-100 mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-folder-open text-amber-600"></i> Category Summary
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-amber-50">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-gray-700">Category</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-700">Total Products</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-700">Total Quantity</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-700">Avg Price</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($category_summary as $cat): ?>
                        <tr class="hover:bg-amber-50 transition">
                            <td class="px-6 py-3 font-semibold text-gray-800">
                                <span class="inline-flex items-center gap-2">
                                    <i class="fas fa-tag text-amber-500"></i>
                                    <?php echo sanitize($cat['category'] ?? 'Uncategorized'); ?>
                                </span>
                            </td>
                            <td class="px-6 py-3 text-gray-700"><?php echo $cat['total_products']; ?></td>
                            <td class="px-6 py-3 font-bold text-blue-600"><?php echo $cat['total_quantity']; ?></td>
                            <td class="px-6 py-3 text-gray-700"><?php echo format_currency($cat['avg_price']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Low Stock Alert -->
        <div class="table-section bg-white p-6 rounded-2xl shadow-lg border border-gray-100 mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-bell text-red-600"></i> Low Stock Alert
            </h2>
            <?php if (!empty($low_stock_products)): ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-red-50">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-gray-700">Product</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-700">SKU</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-700">Current Stock</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-700">Reorder Level</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-700">Unit Price</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-700">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($low_stock_products as $prod): ?>
                        <tr class="hover:bg-red-50 transition">
                            <td class="px-6 py-3 font-semibold text-gray-800"><?php echo sanitize($prod['product_name']); ?></td>
                            <td class="px-6 py-3 font-mono text-blue-600"><?php echo sanitize($prod['sku']); ?></td>
                            <td class="px-6 py-3">
                                <span class="font-bold text-red-600"><?php echo $prod['quantity']; ?></span>
                            </td>
                            <td class="px-6 py-3 text-gray-700"><?php echo $prod['reorder_level']; ?></td>
                            <td class="px-6 py-3 text-gray-700"><?php echo format_currency($prod['unit_price']); ?></td>
                            <td class="px-6 py-3">
                                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-white text-xs font-semibold bg-red-500">
                                    <i class="fas fa-exclamation-circle"></i> Critical
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="bg-green-50 border border-green-300 rounded-lg p-4 text-center">
                <i class="fas fa-check-circle text-green-600 text-3xl mb-2"></i>
                <p class="text-green-800 font-semibold">All products are in stock! No items below reorder level.</p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Daily Transaction Summary -->
        <div class="table-section bg-white p-6 rounded-2xl shadow-lg border border-gray-100 mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-calendar-alt text-indigo-600"></i> Daily Transaction Summary
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-indigo-50">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-gray-700">Date</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-700">Stock In</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-700">Stock Out</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-700">Net Change</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-700">Total Trans.</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($daily_transactions as $day): ?>
                        <?php $net_change = ($day['stock_in'] ?? 0) - ($day['stock_out'] ?? 0); ?>
                        <tr class="hover:bg-indigo-50 transition">
                            <td class="px-6 py-3 font-semibold text-gray-800">
                                <span class="inline-flex items-center gap-2">
                                    <i class="fas fa-calendar text-indigo-600"></i>
                                    <?php echo format_date($day['transaction_date']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-3">
                                <span class="inline-flex items-center gap-2 px-2 py-1 bg-green-100 text-green-700 rounded font-semibold">
                                    <i class="fas fa-arrow-down"></i> <?php echo $day['stock_in'] ?? 0; ?>
                                </span>
                            </td>
                            <td class="px-6 py-3">
                                <span class="inline-flex items-center gap-2 px-2 py-1 bg-orange-100 text-orange-700 rounded font-semibold">
                                    <i class="fas fa-arrow-up"></i> <?php echo $day['stock_out'] ?? 0; ?>
                                </span>
                            </td>
                            <td class="px-6 py-3">
                                <span class="font-bold <?php echo $net_change >= 0 ? 'text-green-600' : 'text-red-600'; ?>">
                                    <?php echo $net_change >= 0 ? '+' : ''; ?><?php echo $net_change; ?>
                                </span>
                            </td>
                            <td class="px-6 py-3 text-gray-700"><?php echo $day['total_transactions']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>
</html>
