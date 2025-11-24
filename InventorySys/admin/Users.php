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

$users = get_all_users($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - Clothes Management System</title>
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
    </style>
</head>
<body class="bg-gray-50">
    <?php include '../includes/navbar.php'; ?>

    <div class="container mx-auto px-4 py-12">
        <!-- Header with Flex -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12 gap-6">
            <div class="flex-1">
                <h1 class="text-5xl font-bold text-gray-800 mb-2 flex items-center gap-3">
                    <i class="fas fa-users text-blue-600"></i> Users Management
                </h1>
                <p class="text-gray-600 text-lg">Manage all user accounts and permissions</p>
            </div>
            <a href="user_edit.php" class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold transition shadow-lg hover:shadow-xl">
                <i class="fas fa-user-plus"></i> Add User
            </a>
        </div>

        <!-- Users Table Section -->
        <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300 border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-100 to-gray-50 border-b-2 border-gray-300">
                        <tr>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-user text-blue-600 mr-2"></i>Username</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-envelope text-blue-600 mr-2"></i>Email</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-shield-alt text-blue-600 mr-2"></i>Role</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-circle text-blue-600 mr-2"></i>Status</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-cog text-blue-600 mr-2"></i>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($users as $user): ?>
                        <tr class="hover:bg-blue-50 transition-colors duration-200">
                            <td class="px-6 py-4 font-semibold text-gray-800"><?php echo sanitize($user['username']); ?></td>
                            <td class="px-6 py-4 text-gray-600"><?php echo sanitize($user['email']); ?></td>
                            <td class="px-6 py-4">
                                <span class="px-4 py-2 rounded-full text-white text-xs font-bold <?php echo $user['role'] === 'admin' ? 'bg-red-500' : 'bg-blue-500'; ?>">
                                    <i class="fas <?php echo $user['role'] === 'admin' ? 'fa-crown' : 'fa-briefcase'; ?> mr-1"></i>
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-4 py-2 rounded-full text-white text-xs font-bold <?php echo $user['is_active'] ? 'bg-green-500' : 'bg-gray-500'; ?>">
                                    <i class="fas <?php echo $user['is_active'] ? 'fa-check-circle' : 'fa-times-circle'; ?> mr-1"></i>
                                    <?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-3">
                                    <a href="user_edit.php?id=<?php echo $user['id']; ?>" class="action-btn inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 font-semibold px-3 py-2 rounded-lg bg-blue-50 hover:bg-blue-100 transition">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="user_toggle.php?id=<?php echo $user['id']; ?>" class="action-btn inline-flex items-center gap-1 <?php echo $user['is_active'] ? 'text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100' : 'text-green-600 hover:text-green-800 bg-green-50 hover:bg-green-100'; ?> font-semibold px-3 py-2 rounded-lg transition">
                                        <i class="fas <?php echo $user['is_active'] ? 'fa-ban' : 'fa-check'; ?>"></i> <?php echo $user['is_active'] ? 'Disable' : 'Enable'; ?>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-between items-center">
                <p class="text-sm text-gray-600"><i class="fas fa-info-circle text-blue-600 mr-2"></i>Total Users: <span class="font-bold text-gray-800"><?php echo count($users); ?></span></p>
            </div>
        </div>
    </div>
</body>
</html>
