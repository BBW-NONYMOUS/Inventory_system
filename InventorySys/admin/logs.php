<?php
require_once __DIR__ . '/../init.php';
check_admin();

// Get audit logs with proper error handling
$logs = [];
$logs_query = $conn->prepare("SELECT l.id, l.user_id, l.action, l.table_name, l.record_id, l.old_values, l.new_values, l.created_at, u.username 
                              FROM audit_logs l 
                              LEFT JOIN users u ON l.user_id = u.id 
                              ORDER BY l.created_at DESC 
                              LIMIT 100");
if ($logs_query) {
    $logs_query->execute();
    $result = $logs_query->get_result();
    $logs = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Logs - Clothes Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .log-row {
            animation: slideIn 0.3s ease forwards;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-10px); }
            to { opacity: 1; transform: translateX(0); }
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
                    <i class="fas fa-history text-orange-600"></i> Audit Logs
                </h1>
                <p class="text-gray-600 text-lg">Complete system activity and action history</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600">
                    <i class="fas fa-list text-orange-600 mr-2"></i>
                    Total Records: 
                    <span class="font-bold text-2xl text-orange-600"><?php echo count($logs); ?></span>
                </p>
            </div>
        </div>

        <!-- Audit Logs Table Section -->
        <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300 border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-gray-100 to-gray-50 border-b-2 border-gray-300">
                        <tr>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-user-circle text-orange-600 mr-2"></i>User</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-tasks text-orange-600 mr-2"></i>Action</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-table text-orange-600 mr-2"></i>Table</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-key text-orange-600 mr-2"></i>Record ID</th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 text-base"><i class="fas fa-calendar text-orange-600 mr-2"></i>Date & Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <i class="fas fa-inbox text-gray-400 text-4xl"></i>
                                    <p class="text-gray-600 font-semibold">No audit logs found</p>
                                    <p class="text-xs text-gray-500">System activity will appear here</p>
                                </div>
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($logs as $log): 
                            $action = isset($log['action']) ? strtoupper(sanitize($log['action'])) : 'UNKNOWN';
                            $table = isset($log['table_name']) ? sanitize($log['table_name']) : 'N/A';
                            $record_id = isset($log['record_id']) ? intval($log['record_id']) : 0;
                            $username = isset($log['username']) ? sanitize($log['username']) : 'System';
                            $timestamp = isset($log['created_at']) ? $log['created_at'] : date('Y-m-d H:i:s');
                        ?>
                        <tr class="log-row hover:bg-orange-50 transition-colors duration-200">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-user-shield text-orange-600"></i>
                                    <span class="font-semibold text-gray-800"><?php echo $username; ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-4 py-2 rounded-full text-white text-xs font-bold flex items-center gap-1 w-fit <?php 
                                    if (strpos($action, 'CREATE') !== false || strpos($action, 'INSERT') !== false) {
                                        echo 'bg-green-500';
                                    } elseif (strpos($action, 'UPDATE') !== false) {
                                        echo 'bg-blue-500';
                                    } elseif (strpos($action, 'DELETE') !== false) {
                                        echo 'bg-red-500';
                                    } else {
                                        echo 'bg-gray-500';
                                    }
                                ?>">
                                    <i class="fas <?php 
                                        if (strpos($action, 'CREATE') !== false || strpos($action, 'INSERT') !== false) {
                                            echo 'fa-plus-circle';
                                        } elseif (strpos($action, 'UPDATE') !== false) {
                                            echo 'fa-edit';
                                        } elseif (strpos($action, 'DELETE') !== false) {
                                            echo 'fa-trash';
                                        } else {
                                            echo 'fa-info-circle';
                                        }
                                    ?>"></i>
                                    <?php echo $action; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full bg-purple-100 text-purple-700 text-xs font-semibold">
                                    <?php echo $table; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 font-mono text-gray-600"><?php echo $record_id > 0 ? $record_id : '—'; ?></td>
                            <td class="px-6 py-4 text-gray-600 text-sm">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-clock text-orange-600"></i>
                                    <?php echo format_datetime($timestamp); ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                <p class="text-sm text-gray-600">
                    <i class="fas fa-info-circle text-orange-600 mr-2"></i>
                    <?php if (count($logs) > 0): ?>
                        Showing <span class="font-bold text-orange-600"><?php echo count($logs); ?></span> recent system activities
                    <?php else: ?>
                        No audit logs available - system activity will be recorded here
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
