<?php
session_start();

// If user is already logged in, redirect to appropriate dashboard
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    $dashboard = $_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'employee/dashboard.php';
    header('Location: ' . $dashboard);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clothes Management System - Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .feature-card {
            transition: all 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
        }
        .cta-button {
            transition: all 0.3s ease;
        }
        .cta-button:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <i class="fas fa-clothes text-3xl text-blue-600"></i>
                    <div class="text-2xl font-bold text-gray-800">
                        Clothes Management System
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <a href="Signup.php" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-semibold transition">Sign Up</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient text-white py-20">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-12">
                <!-- Left Content -->
                <div class="flex-1">
                    <h1 class="text-6xl font-bold mb-6 leading-tight">
                        Smart Clothes Management
                    </h1>
                    <p class="text-xl text-blue-100 mb-8 leading-relaxed">
                        Streamline your clothing inventory operations with our comprehensive management system. Track garment stock levels, manage transactions, and generate detailed reports with ease.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="Auth.php" class="cta-button inline-flex items-center justify-center gap-2 bg-white text-blue-600 px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100">
                            <i class="fas fa-sign-in-alt"></i> Login Now
                        </a>
                    </div>
                </div>

                <!-- Right Illustration -->
                <div class="flex-1 text-center">
                    <div class="text-9xl mb-6">
                        <i class="fas fa-tshirt text-blue-100"></i>
                    </div>
                    <p class="text-blue-100 text-lg font-semibold">Manage your clothing inventory efficiently</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-5xl font-bold text-gray-800 mb-4">Powerful Features</h2>
                <p class="text-xl text-gray-600">Everything you need to manage your inventory efficiently</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="feature-card bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-xl border border-blue-200">
                    <div class="text-5xl text-blue-600 mb-4">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Real-time Analytics</h3>
                    <p class="text-gray-700">Track inventory metrics and generate comprehensive reports with real-time data updates.</p>
                </div>

                <!-- Feature 2 -->
                <div class="feature-card bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-xl border border-green-200">
                    <div class="text-5xl text-green-600 mb-4">
                        <i class="fas fa-shirt"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Stock Management</h3>
                    <p class="text-gray-700">Efficiently manage stock in and out operations with automatic reorder level alerts.</p>
                </div>

                <!-- Feature 3 -->
                <div class="feature-card bg-gradient-to-br from-purple-50 to-purple-100 p-8 rounded-xl border border-purple-200">
                    <div class="text-5xl text-purple-600 mb-4">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">User Management</h3>
                    <p class="text-gray-700">Control access with role-based permissions for Admin and Employee users.</p>
                </div>

                <!-- Feature 4 -->
                <div class="feature-card bg-gradient-to-br from-yellow-50 to-yellow-100 p-8 rounded-xl border border-yellow-200">
                    <div class="text-5xl text-yellow-600 mb-4">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Transaction History</h3>
                    <p class="text-gray-700">Maintain detailed logs of all inventory transactions for audit and compliance.</p>
                </div>

                <!-- Feature 5 -->
                <div class="feature-card bg-gradient-to-br from-red-50 to-red-100 p-8 rounded-xl border border-red-200">
                    <div class="text-5xl text-red-600 mb-4">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Smart Alerts</h3>
                    <p class="text-gray-700">Automatic notifications for low stock items and critical inventory events.</p>
                </div>

                <!-- Feature 6 -->
                <div class="feature-card bg-gradient-to-br from-indigo-50 to-indigo-100 p-8 rounded-xl border border-indigo-200">
                    <div class="text-5xl text-indigo-600 mb-4">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Secure & Reliable</h3>
                    <p class="text-gray-700">Enterprise-grade security with role-based access control and audit trails.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="py-20 bg-gray-100">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div>
                    <h2 class="text-4xl font-bold text-gray-800 mb-6">Why Choose Our System?</h2>
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-10 w-10 rounded-md bg-blue-600 text-white">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-800">Easy to Use</h3>
                                <p class="text-gray-600">Intuitive interface designed for both admins and employees</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-10 w-10 rounded-md bg-blue-600 text-white">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-800">Fast & Reliable</h3>
                                <p class="text-gray-600">Real-time updates with 99.9% system uptime</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-10 w-10 rounded-md bg-blue-600 text-white">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-800">24/7 Support</h3>
                                <p class="text-gray-600">Dedicated support team ready to help you anytime</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-10 w-10 rounded-md bg-blue-600 text-white">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-800">Scalable Solution</h3>
                                <p class="text-gray-600">Grows with your business needs</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Image -->
                <div class="text-center">
                    <div class="bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl p-12 text-white">
                        <i class="fas fa-cog text-9xl mb-6"></i>
                        <h3 class="text-2xl font-bold">Optimized for Performance</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-blue-600 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-5xl font-bold mb-6">Ready to Get Started?</h2>
            <p class="text-xl text-blue-100 mb-10 max-w-3xl mx-auto">
                Join thousands of clothing businesses that trust our management system. Sign up today and start managing your clothes inventory efficiently.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="Signup.php" class="cta-button inline-flex items-center justify-center gap-2 bg-white text-blue-600 px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100">
                    <i class="fas fa-user-plus"></i> Get Started Free
                </a>
                <a href="Auth.php" class="cta-button inline-flex items-center justify-center gap-2 bg-blue-700 text-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-blue-800 border-2 border-white">
                    <i class="fas fa-sign-in-alt"></i> Already a Member?
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-gray-300 py-12">
        <div class="container mx-auto px-4">
            <!-- Company Info Centered -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center gap-2 mb-4">
                    <i class="fas fa-tshirt text-2xl text-blue-400"></i>
                    <h3 class="text-xl font-bold text-white">Clothes Management System</h3>
                </div>
                <p class="text-sm text-gray-400">Professional clothes and apparel inventory management solution for businesses of all sizes.</p>
            </div>

            <div class="border-t border-gray-700 pt-8">
                <div class="flex flex-col md:flex-row justify-center items-center gap-4">
                    <div class="text-center">
                        <p class="text-sm">&copy; 2025 Inventory System. All rights reserved.</p>
                        <p class="text-sm text-gray-400 mt-2"><i class="fas fa-code text-blue-400"></i> Developer: <span class="text-blue-400 font-semibold">Sudo Joshua</span></p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
