<?php
require_once __DIR__ . '/../Init.php';
check_employee();

$products = get_all_products($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Clothes Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .product-table tr {
            transition: all 0.3s ease;
        }
        .product-table tbody tr:hover {
            transform: translateX(4px);
        }
        .header-section {
            transition: all 0.3s ease;
        }
        .status-badge {
            transition: all 0.3s ease;
        }
        .status-badge:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <?php include '../includes/navbar.php'; ?>

    <div class="container mx-auto px-4 py-12 min-h-screen flex flex-col">
        <!-- Header with Back Button -->
        <div class="mb-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="flex-1">
                <h1 class="text-6xl font-bold text-gray-800 mb-2 flex items-center gap-3">
                    <i class="fas fa-list text-blue-600"></i> Product Inventory
                </h1>
                <p class="text-gray-600 text-lg">View all products and their stock levels</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-7xl text-blue-600 opacity-20">
                    <i class="fas fa-boxes"></i>
                </div>
                <a href="dashboard.php" class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold transition text-base shadow-lg hover:shadow-xl">
                    <i class="fas fa-arrow-left"></i> Dashboard
                </a>
            </div>
        </div>

        <div class="flex-1 bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden flex flex-col">
            <div class="overflow-x-auto flex-1">
                <table class="product-table w-full">
                    <thead class="bg-gradient-to-r from-blue-600 to-blue-700 text-white sticky top-0">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-bold"><i class="fas fa-cube mr-2"></i>Product Name</th>
                            <th class="px-6 py-4 text-left text-sm font-bold"><i class="fas fa-tag mr-2"></i>Category</th>
                            <th class="px-6 py-4 text-left text-sm font-bold"><i class="fas fa-warehouse mr-2"></i>Quantity</th>
                            <th class="px-6 py-4 text-left text-sm font-bold"><i class="fas fa-dollar-sign mr-2"></i>Price</th>
                            <th class="px-6 py-4 text-left text-sm font-bold"><i class="fas fa-signal mr-2"></i>Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($products as $product): ?>
                        <tr class="hover:bg-blue-50 transition duration-200">
                            <td class="px-6 py-4 font-semibold text-gray-800"><?php echo sanitize($product['product_name']); ?></td>
                            <td class="px-6 py-4 text-gray-600">
                                <span class="inline-flex items-center gap-2 px-3 py-1 bg-amber-50 rounded-full">
                                    <i class="fas fa-folder-open text-amber-500"></i>
                                    <span class="text-sm"><?php echo sanitize($product['category'] ?? '-'); ?></span>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-lg font-bold <?php echo $product['quantity'] <= $product['reorder_level'] ? 'text-red-600' : 'text-green-600'; ?>">
                                    <?php echo $product['quantity']; ?>
                                </span>
                                <p class="text-xs text-gray-500">Min: <?php echo $product['reorder_level']; ?></p>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-700 text-base"><?php echo format_currency($product['unit_price']); ?></td>
                            <td class="px-6 py-4">
                                <?php if ($product['quantity'] <= $product['reorder_level']): ?>
                                    <span class="status-badge inline-flex items-center gap-2 px-4 py-2 rounded-full text-white text-xs font-bold bg-gradient-to-r from-red-500 to-red-600 shadow-md">
                                        <i class="fas fa-exclamation-triangle"></i> Low Stock
                                    </span>
                                <?php else: ?>
                                    <span class="status-badge inline-flex items-center gap-2 px-4 py-2 rounded-full text-white text-xs font-bold bg-gradient-to-r from-green-500 to-green-600 shadow-md">
                                        <i class="fas fa-check-circle"></i> In Stock
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-5 border-t border-gray-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <p class="text-sm text-gray-600"><i class="fas fa-info-circle text-blue-600 mr-2"></i> Total Products: <span class="font-bold text-gray-800 text-base"><?php echo count($products); ?></span></p>
                </div>
                <div class="flex items-center gap-2 text-xs text-gray-500">
                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded">✓ In Stock</span>
                    <span class="px-2 py-1 bg-red-100 text-red-700 rounded">⚠ Low Stock</span>
                </div>
            </div>
        </div>

    </div>
</body>
</html>
