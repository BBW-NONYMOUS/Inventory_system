<?php
require_once __DIR__ . '/../init.php';
check_admin();

$products = get_all_products($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Clothes Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .action-btn {
            transition: all 0.3s ease;
        }
        .action-btn:hover {
            transform: scale(1.05);
        }
        .stock-warning {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php include '../includes/navbar.php'; ?>

    <div class="container mx-auto px-4 py-12">
        <!-- Header with Flex -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12 gap-6">
            <div class="flex-1">
                <h1 class="text-5xl font-bold text-gray-800 mb-2 flex items-center gap-3">
                    <i class="fas fa-box text-green-600"></i> Products Management
                </h1>
                <p class="text-gray-600 text-lg">Manage inventory and product catalog</p>
            </div>
            <a href="product_add.php" class="inline-flex items-center gap-2 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-semibold transition shadow-lg hover:shadow-xl">
                <i class="fas fa-plus-circle"></i> Add Product
            </a>
        </div>

        <?php echo get_session_message(); ?>

        <!-- Products Table Section -->
        <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300 border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-100 to-gray-50 border-b-2 border-gray-300">
                        <tr>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-tag text-green-600 mr-2"></i>Product Name</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-list text-green-600 mr-2"></i>Category</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-cubes text-green-600 mr-2"></i>Quantity</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-dollar-sign text-green-600 mr-2"></i>Price</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-cog text-green-600 mr-2"></i>Actions</th>
                        </tr>   
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($products as $product): ?>
                        <tr class="hover:bg-green-50 transition-colors duration-200">
                            <td class="px-6 py-4 text-gray-700 font-medium"><?php echo sanitize($product['product_name']); ?></td>
                            <td class="px-6 py-4 text-gray-600">
                                <span class="px-3 py-1 rounded-full bg-purple-100 text-purple-700 text-xs font-semibold">
                                    <?php echo sanitize($product['category'] ?? 'Uncategorized'); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="<?php echo $product['quantity'] <= $product['reorder_level'] ? 'text-red-600 font-bold stock-warning' : 'text-green-600 font-semibold'; ?>">
                                        <?php echo $product['quantity']; ?>
                                    </span>
                                    <?php if ($product['quantity'] <= $product['reorder_level']): ?>
                                    <i class="fas fa-exclamation-triangle text-red-500 text-sm stock-warning"></i>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-800"><?php echo format_currency($product['unit_price']); ?></td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <a href="product_edit.php?id=<?php echo $product['id']; ?>" class="action-btn inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 font-semibold px-3 py-2 rounded-lg bg-blue-50 hover:bg-blue-100 transition">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <p class="text-sm text-gray-600"><i class="fas fa-info-circle text-green-600 mr-2"></i>Total Products: <span class="font-bold text-gray-800"><?php echo count($products); ?></span></p>
                <p class="text-xs text-gray-500"><i class="fas fa-exclamation-triangle text-red-500 mr-1"></i><span class="font-semibold">Low Stock</span> items are highlighted</p>
            </div>
        </div>
    </div>
</body>
</html>
