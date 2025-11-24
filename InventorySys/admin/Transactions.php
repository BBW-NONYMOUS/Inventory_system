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

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../Auth.php');
    exit();
}

$transactions = get_all_transactions($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions - Clothes Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .row-enter {
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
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
                    <i class="fas fa-exchange-alt text-purple-600"></i> Transaction History
                </h1>
                <p class="text-gray-600 text-lg">Complete inventory transaction records</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600"><i class="fas fa-database text-purple-600 mr-2"></i>Total Transactions: <span class="font-bold text-2xl text-purple-600"><?php echo count($transactions); ?></span></p>
            </div>
        </div>

        <!-- Transactions Table Section -->
        <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300 border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-100 to-gray-50 border-b-2 border-gray-300">
                        <tr>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-box text-purple-600 mr-2"></i>Product</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-arrow-right text-purple-600 mr-2"></i>Type</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-cubes text-purple-600 mr-2"></i>Quantity</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-link text-purple-600 mr-2"></i>Reference</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-user-circle text-purple-600 mr-2"></i>User</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-calendar text-purple-600 mr-2"></i>Date & Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($transactions as $t): ?>
                        <tr class="row-enter hover:bg-purple-50 transition-colors duration-200">
                            <td class="px-6 py-4 font-semibold text-gray-800"><?php echo sanitize($t['product_name']); ?></td>
                            <td class="px-6 py-4">
                                <span class="px-4 py-2 rounded-full text-white text-xs font-bold flex items-center gap-1 w-fit <?php echo $t['transaction_type'] === 'in' ? 'bg-green-500' : 'bg-red-500'; ?>">
                                    <i class="fas <?php echo $t['transaction_type'] === 'in' ? 'fa-arrow-down' : 'fa-arrow-up'; ?>"></i>
                                    <?php echo strtoupper($t['transaction_type']) === 'IN' ? 'Stock In' : 'Stock Out'; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-800"><?php echo $t['quantity']; ?></td>
                            <td class="px-6 py-4 text-gray-600">
                                <?php if ($t['reference_number']): ?>
                                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                        <?php echo sanitize($t['reference_number']); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-gray-400">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-gray-700">
                                <?php if ($t['username']): ?>
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-user-circle text-gray-500"></i>
                                        <?php echo sanitize($t['username']); ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-gray-400">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-gray-600 text-sm">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-clock text-purple-600"></i>
                                    <?php echo format_datetime($t['created_at']); ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                <p class="text-sm text-gray-600"><i class="fas fa-info-circle text-purple-600 mr-2"></i>Showing all inventory transactions in the system</p>
            </div>
        </div>
    </div>
</body>
</html>
