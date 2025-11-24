<nav class="bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-lg">
    <div class="container mx-auto px-4 py-4">
        <div class="flex justify-between items-center">
            <!-- Logo Section -->
            <div class="flex items-center gap-2">
                <i class="fas fa-clothes text-2xl"></i>
                <div class="text-2xl font-bold">
                    <a href="<?php echo BASE_URL . ($_SESSION['role'] === 'admin' ? 'admin' : 'employee') . '/dashboard.php'; ?>" class="hover:text-blue-100 transition">
                        <span style="color: #ffddd2; font-family:sans-serif;">Clothes</span> Management System 
                    </a>
                </div>
            </div>

            <!-- Navigation Menu with Enhanced Flex -->
            <div class="flex items-center gap-1">
                <ul class="flex items-center gap-2">
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li><a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="flex items-center gap-2 hover:bg-blue-800 px-4 py-2 rounded-lg transition duration-300 text-base font-semibold"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                        <li><a href="<?php echo BASE_URL; ?>admin/users.php" class="flex items-center gap-2 hover:bg-blue-800 px-4 py-2 rounded-lg transition duration-300 text-base font-semibold"><i class="fas fa-users"></i> Users</a></li>
                        <li><a href="<?php echo BASE_URL; ?>admin/products.php" class="flex items-center gap-2 hover:bg-blue-800 px-4 py-2 rounded-lg transition duration-300 text-base font-semibold"><i class="fas fa-cube"></i> Products</a></li>
                        <li><a href="<?php echo BASE_URL; ?>admin/transactions.php" class="flex items-center gap-2 hover:bg-blue-800 px-4 py-2 rounded-lg transition duration-300 text-base font-semibold"><i class="fas fa-exchange-alt"></i> Transactions</a></li>
                        <li><a href="<?php echo BASE_URL; ?>admin/logs.php" class="flex items-center gap-2 hover:bg-blue-800 px-4 py-2 rounded-lg transition duration-300 text-base font-semibold"><i class="fas fa-history"></i> Logs</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo BASE_URL; ?>employee/dashboard.php" class="flex items-center gap-2 hover:bg-blue-800 px-4 py-2 rounded-lg transition duration-300 text-base font-semibold"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                        <li><a href="<?php echo BASE_URL; ?>employee/products.php" class="flex items-center gap-2 hover:bg-blue-800 px-4 py-2 rounded-lg transition duration-300 text-base font-semibold"><i class="fas fa-list"></i> Products</a></li>
                        <li><a href="<?php echo BASE_URL; ?>employee/stock_in.php" class="flex items-center gap-2 hover:bg-blue-800 px-4 py-2 rounded-lg transition duration-300 text-base font-semibold"><i class="fas fa-arrow-down"></i> Stock In</a></li>
                        <li><a href="<?php echo BASE_URL; ?>employee/stock_out.php" class="flex items-center gap-2 hover:bg-blue-800 px-4 py-2 rounded-lg transition duration-300 text-base font-semibold"><i class="fas fa-arrow-up"></i> Stock Out</a></li>
                        <li><a href="<?php echo BASE_URL; ?>employee/reports.php" class="flex items-center gap-2 hover:bg-blue-800 px-4 py-2 rounded-lg transition duration-300 text-base font-semibold"><i class="fas fa-chart-bar"></i> Reports</a></li>
                        <li><a href="<?php echo BASE_URL; ?>employee/profile.php" class="flex items-center gap-2 hover:bg-blue-800 px-4 py-2 rounded-lg transition duration-300 text-base font-semibold"><i class="fas fa-user-circle"></i> Profile</a></li>
                    <?php endif; ?>
                </ul>

                <!-- User Section with Flex -->
                <div class="flex items-center gap-2 ml-4 pl-4 border-l border-blue-500">
                    <i class="fas fa-user text-lg"></i>
                    <span class="font-semibold text-base"><?php echo sanitize($_SESSION['username']); ?></span>
                    <a href="<?php echo BASE_URL; ?>logout.php" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg transition duration-300 font-semibold ml-2 flex items-center gap-2">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>
