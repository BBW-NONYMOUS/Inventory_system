<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Clothes Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .form-input {
            transition: all 0.3s ease;
        }
        .form-input:focus {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.2);
        }
        .submit-btn {
            transition: all 0.3s ease;
        }
        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(59, 130, 246, 0.4);
        }
        .alert-box {
            animation: slideDown 0.3s ease;
        }
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-600 via-blue-500 to-purple-600 flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-2xl">
        <!-- Login Card -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden backdrop-blur-md bg-opacity-95">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-8 text-white text-center">
                <div class="flex items-center justify-center gap-3 mb-3">
                    <i class="fas fa-boxes text-4xl"></i>
                </div>
                <h1 class="text-4xl font-bold">Inventory</h1>
                <p class="text-blue-100 text-sm mt-2">Management System</p>
            </div>

            <!-- Form Container -->
            <div class="p-12">
                <?php
                if (isset($_SESSION['error'])) {
                    echo '<div class="alert-box bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-4 rounded-lg mb-6 flex items-start gap-3">
                            <i class="fas fa-exclamation-circle text-red-500 mt-0.5 flex-shrink-0"></i>
                            <span>' . htmlspecialchars($_SESSION['error']) . '</span>
                          </div>';
                    unset($_SESSION['error']);
                }
                if (isset($_SESSION['success'])) {
                    echo '<div class="alert-box bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-4 rounded-lg mb-6 flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 mt-0.5 flex-shrink-0"></i>
                            <span>' . htmlspecialchars($_SESSION['success']) . '</span>
                          </div>';
                    unset($_SESSION['success']);
                }
                ?>

                <form action="auth_process.php" method="POST" class="space-y-5">
                    <!-- Username Input -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-3 flex items-center gap-2">
                            <i class="fas fa-user text-blue-600"></i>
                            Username
                        </label>
                        <div class="relative">
                            <input type="text" name="username" placeholder="Enter your username" required autofocus
                                   class="form-input w-full px-5 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 text-gray-800 placeholder-gray-400 transition">
                            <i class="fas fa-user absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-3 flex items-center gap-2">
                            <i class="fas fa-lock text-blue-600"></i>
                            Password
                        </label>
                        <div class="relative">
                            <input type="password" name="password" placeholder="Enter your password" required
                                   class="form-input w-full px-5 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 text-gray-800 placeholder-gray-400 transition"
                                   id="password">
                            <button type="button" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition" onclick="togglePassword()">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Role Selection -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-3 flex items-center gap-2">
                            <i class="fas fa-shield-alt text-blue-600"></i>
                            Login As
                        </label>
                        <div class="flex gap-4">
                            <!-- Employee Option -->
                            <label class="flex-1 relative">
                                <input type="radio" name="login_role" value="employee" checked
                                       class="sr-only peer" onchange="updateRoleSelection(this)">
                                <div class="peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 bg-blue-50 border-2 border-blue-200 rounded-lg p-4 text-center cursor-pointer transition hover:border-blue-400">
                                    <i class="fas fa-briefcase text-2xl mb-2 block"></i>
                                    <span class="font-semibold text-sm">Employee</span>
                                </div>
                            </label>
                            
                            <!-- Admin Option -->
                            <label class="flex-1 relative">
                                <input type="radio" name="login_role" value="admin"
                                       class="sr-only peer" onchange="updateRoleSelection(this)">
                                <div class="peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 bg-blue-50 border-2 border-blue-200 rounded-lg p-4 text-center cursor-pointer transition hover:border-blue-400">
                                    <i class="fas fa-crown text-2xl mb-2 block"></i>
                                    <span class="font-semibold text-sm">Administrator</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="submit-btn w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold py-3 rounded-lg hover:shadow-lg transition flex items-center justify-center gap-2 mt-6">
                        <i class="fas fa-sign-in-alt"></i>
                        Login
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative my-8">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">New to Inventory System?</span>
                    </div>
                </div>

                <!-- Sign Up Link -->
                <div class="bg-blue-50 rounded-lg p-4 text-center border-2 border-blue-100">
                    <p class="text-gray-700">
                        Create a new account to get started
                    </p>
                    <a href="signup.php" class="inline-flex items-center justify-center gap-2 bg-blue-600 text-white font-semibold py-2 px-6 rounded-lg hover:bg-blue-700 transition mt-3 w-full">
                        <i class="fas fa-user-plus"></i>
                        Sign Up Now
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer Text -->
        <div class="text-center mt-8 text-white text-sm">
            <p>Secure login to your inventory management account</p>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        function updateRoleSelection(element) {
            // This function can be used to update UI or store role preference
            console.log('Selected role:', element.value);
        }
    </script>
</body>
</html>
