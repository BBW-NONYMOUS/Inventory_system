<?php
require_once __DIR__ . '/Config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = sanitize($_POST['role'] ?? 'employee');

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'All fields are required!';
    } elseif (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters!';
    } elseif (!is_valid_email($email)) {
        $error = 'Invalid email address!';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters!';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match!';
    } elseif (!in_array($role, ['admin', 'employee'])) {
        $error = 'Invalid role selected!';
    } else {
        // Database connection
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            $error = 'Database connection failed. Please ensure the database "inventory_system" is created. Error: ' . $conn->connect_error;
        } else {
            $conn->set_charset("utf8mb4");

            // Check if username already exists
            $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
            $check_stmt->bind_param("s", $username);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();

            if ($check_result->num_rows > 0) {
                $error = 'Username already exists!';
            } else {
                // Check if email already exists
                $email_stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
                $email_stmt->bind_param("s", $email);
                $email_stmt->execute();
                $email_result = $email_stmt->get_result();

                if ($email_result->num_rows > 0) {
                    $error = 'Email already registered!';
                } else {
                    // Hash password and insert new user
                    $hashed_password = hash_password($password);

                    $insert_stmt = $conn->prepare("INSERT INTO users (username, email, password, role, is_active) VALUES (?, ?, ?, ?, 1)");
                    if (!$insert_stmt) {
                        $error = 'Database error: ' . $conn->error;
                    } else {
                        $insert_stmt->bind_param("ssss", $username, $email, $hashed_password, $role);
                        if ($insert_stmt->execute()) {
                            $_SESSION['success'] = 'Account created successfully! Please login.';
                            header('Location: Auth.php');
                            exit();
                        } else {
                            $error = 'Error creating account: ' . $insert_stmt->error;
                        }
                        $insert_stmt->close();
                    }
                    $email_stmt->close();
                }
                $check_stmt->close();
            }
            $conn->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Clothes Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .form-input {
            transition: all 0.3s ease;
        }
        .form-input:focus {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(34, 197, 94, 0.2);
        }
        .submit-btn {
            transition: all 0.3s ease;
        }
        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(34, 197, 94, 0.4);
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
<body class="bg-gradient-to-br from-green-600 via-green-500 to-emerald-600 flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-2xl">
        <!-- Sign Up Card -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden backdrop-blur-md bg-opacity-95">
            <!-- Header -->
            <div class="bg-gradient-to-r from-green-600 to-green-700 p-8 text-white text-center">
                <div class="flex items-center justify-center gap-3 mb-3">
                    <i class="fas fa-user-plus text-4xl"></i>
                </div>
                <h1 class="text-4xl font-bold">Create Account</h1>
                <p class="text-green-100 text-sm mt-2">Join Inventory System</p>
            </div>

            <!-- Form Container -->
            <div class="p-12">
                <?php if ($error): ?>
                    <div class="alert-box bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-4 rounded-lg mb-6 flex items-start gap-3">
                        <i class="fas fa-exclamation-circle text-red-500 mt-0.5 flex-shrink-0"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert-box bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-4 rounded-lg mb-6 flex items-start gap-3">
                        <i class="fas fa-check-circle text-green-500 mt-0.5 flex-shrink-0"></i>
                        <span><?php echo htmlspecialchars($success); ?></span>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-5">
                    <!-- Row 1: Username and Email in Flex -->
                    <div class="flex flex-col md:flex-row gap-5">
                        <!-- Username Input -->
                        <div class="flex-1">
                            <label class="block text-gray-700 font-semibold mb-3 flex items-center gap-2">
                                <i class="fas fa-user text-green-600"></i>
                                Username
                            </label>
                            <input type="text" name="username" placeholder="Choose username (min 3 chars)" required
                                   class="form-input w-full px-5 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200 text-gray-800 placeholder-gray-400 transition"
                                   value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                        </div>

                        <!-- Email Input -->
                        <div class="flex-1">
                            <label class="block text-gray-700 font-semibold mb-3 flex items-center gap-2">
                                <i class="fas fa-envelope text-green-600"></i>
                                Email Address
                            </label>
                            <input type="email" name="email" placeholder="Enter your email" required
                                   class="form-input w-full px-5 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200 text-gray-800 placeholder-gray-400 transition"
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                    </div>

                    <!-- Row 2: Password Fields in Flex -->
                    <div class="flex flex-col md:flex-row gap-5">
                        <!-- Password Input -->
                        <div class="flex-1">
                            <label class="block text-gray-700 font-semibold mb-3 flex items-center gap-2">
                                <i class="fas fa-lock text-green-600"></i>
                                Password
                            </label>
                            <div class="relative">
                                <input type="password" name="password" placeholder="Min 6 characters" required
                                       class="form-input w-full px-5 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200 text-gray-800 placeholder-gray-400 transition"
                                       id="password">
                                <button type="button" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition" onclick="togglePassword('password', 'toggleIcon1')">
                                    <i class="fas fa-eye" id="toggleIcon1"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Confirm Password Input -->
                        <div class="flex-1">
                            <label class="block text-gray-700 font-semibold mb-3 flex items-center gap-2">
                                <i class="fas fa-lock text-green-600"></i>
                                Confirm Password
                            </label>
                            <div class="relative">
                                <input type="password" name="confirm_password" placeholder="Confirm your password" required
                                       class="form-input w-full px-5 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200 text-gray-800 placeholder-gray-400 transition"
                                       id="confirm_password">
                                <button type="button" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition" onclick="togglePassword('confirm_password', 'toggleIcon2')">
                                    <i class="fas fa-eye" id="toggleIcon2"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Role Selection -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-3 flex items-center gap-2">
                            <i class="fas fa-shield-alt text-green-600"></i>
                            User Role
                        </label>
                        <select name="role" required class="form-input w-full px-5 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200 text-gray-800 bg-white transition">
                            <option value="employee" selected>🧑‍💼 Employee</option>
                            <option value="admin">👨‍💼 Administrator</option>
                        </select>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="submit-btn w-full bg-gradient-to-r from-green-600 to-green-700 text-white font-bold py-3 rounded-lg hover:shadow-lg transition flex items-center justify-center gap-2 mt-6">
                        <i class="fas fa-user-plus"></i>
                        Create Account
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative my-8">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">Already registered?</span>
                    </div>
                </div>

                <!-- Login Link -->
                <div class="bg-green-50 rounded-lg p-4 text-center border-2 border-green-100">
                    <p class="text-gray-700">
                        Have an existing account?
                    </p>
                    <a href="Auth.php" class="inline-flex items-center justify-center gap-2 bg-green-600 text-white font-semibold py-2 px-6 rounded-lg hover:bg-green-700 transition mt-3 w-full">
                        <i class="fas fa-sign-in-alt"></i>
                        Login Now
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer Text -->
        <div class="text-center mt-8 text-white text-sm">
            <p>Secure registration for inventory management</p>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = document.getElementById(iconId);
            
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
    </script>
</body>
</html>
