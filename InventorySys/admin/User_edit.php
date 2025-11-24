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

$user = null;
if (isset($_GET['id'])) {
    $user = get_user(intval($_GET['id']), $conn);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'] ?? '';
    $role = sanitize($_POST['role']);

    if (empty($username) || empty($email)) {
        $error = 'Username and email are required!';
    } elseif (!is_valid_email($email)) {
        $error = 'Invalid email!';
    } else {
        $user_id = $user ? $user['id'] : null;

        if ($user_id) {
            if (!empty($password)) {
                $hashed = hash_password($password);
                $stmt = $conn->prepare("UPDATE users SET username=?, email=?, password=?, role=? WHERE id=?");
                $stmt->bind_param("ssssi", $username, $email, $hashed, $role, $user_id);
            } else {
                $stmt = $conn->prepare("UPDATE users SET username=?, email=?, role=? WHERE id=?");
                $stmt->bind_param("sssi", $username, $email, $role, $user_id);
            }
        } else {
            if (empty($password)) {
                $error = 'Password required for new user!';
            } else {
                $hashed = hash_password($password);
                $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, is_active) VALUES (?, ?, ?, ?, 1)");
                $stmt->bind_param("ssss", $username, $email, $hashed, $role);
            }
        }

        if (!isset($error) && $stmt->execute()) {
            header('Location: users.php');
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $user ? 'Edit' : 'Add'; ?> User - Clothes Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .form-input {
            transition: all 0.3s ease;
        }
        .form-input:focus {
            transform: translateY(-2px);
        }
        .alert-box {
            animation: slideDown 0.3s ease;
        }
        @keyframes slideDown {
            from { transform: translateY(-10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php include '../includes/navbar.php'; ?>

    <div class="container mx-auto px-4 py-12 max-w-2xl">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-5xl font-bold text-gray-800 flex items-center gap-3">
                <i class="fas <?php echo $user ? 'fa-user-edit text-blue-600' : 'fa-user-plus text-green-600'; ?>"></i>
                <?php echo $user ? 'Edit User' : 'Add New User'; ?>
            </h1>
            <p class="text-gray-600 mt-2"><?php echo $user ? 'Update user account information' : 'Create a new user account'; ?></p>
        </div>

        <?php if (isset($error)): ?>
            <div class="alert-box bg-red-50 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-lg mb-6 flex items-start gap-3">
                <i class="fas fa-exclamation-circle text-red-600 mt-0.5"></i>
                <div>
                    <p class="font-bold">Error</p>
                    <p class="text-sm mt-1"><?php echo $error; ?></p>
                </div>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-8">
            <form method="POST" class="space-y-8">
                <!-- Row 1: Username & Email -->
                <div class="flex flex-col md:flex-row gap-6">
                    <div class="flex-1">
                        <label class="block text-gray-700 font-bold mb-3 flex items-center gap-2">
                            <i class="fas fa-user text-blue-600"></i> Username
                        </label>
                        <input type="text" name="username" required value="<?php echo $user ? sanitize($user['username']) : ''; ?>"
                               class="form-input w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="e.g., johndoe">
                    </div>
                    <div class="flex-1">
                        <label class="block text-gray-700 font-bold mb-3 flex items-center gap-2">
                            <i class="fas fa-envelope text-blue-600"></i> Email
                        </label>
                        <input type="email" name="email" required value="<?php echo $user ? sanitize($user['email']) : ''; ?>"
                               class="form-input w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="e.g., john@example.com">
                    </div>
                </div>

                <!-- Row 2: Password & Role -->
                <div class="flex flex-col md:flex-row gap-6">
                    <div class="flex-1">
                        <label class="block text-gray-700 font-bold mb-3 flex items-center gap-2">
                            <i class="fas fa-lock text-blue-600"></i> Password
                            <?php if ($user): ?>
                                <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded ml-2">Optional</span>
                            <?php endif; ?>
                        </label>
                        <input type="password" name="password" <?php echo !$user ? 'required' : ''; ?>
                               class="form-input w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="<?php echo $user ? 'Leave blank to keep current' : 'Enter password'; ?>">
                        <?php if ($user): ?>
                            <p class="text-xs text-gray-500 mt-2"><i class="fas fa-info-circle mr-1"></i>Leave blank to keep the current password</p>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1">
                        <label class="block text-gray-700 font-bold mb-3 flex items-center gap-2">
                            <i class="fas fa-shield-alt text-blue-600"></i> Role
                        </label>
                        <select name="role" required class="form-input w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="employee" <?php echo (!$user || $user['role'] === 'employee') ? 'selected' : ''; ?>>
                                <i class="fas fa-briefcase mr-2"></i>Employee
                            </option>
                            <option value="admin" <?php echo ($user && $user['role'] === 'admin') ? 'selected' : ''; ?>>
                                <i class="fas fa-crown mr-2"></i>Administrator
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col md:flex-row gap-4 pt-6 border-t-2 border-gray-200">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white py-3 rounded-lg hover:from-blue-700 hover:to-blue-800 font-bold transition shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                        <i class="fas <?php echo $user ? 'fa-sync' : 'fa-check'; ?>"></i>
                        <?php echo $user ? 'Update User' : 'Create User'; ?>
                    </button>
                    <a href="users.php" class="flex-1 bg-gray-500 text-white py-3 rounded-lg hover:bg-gray-600 font-bold transition flex items-center justify-center gap-2">
                        <i class="fas fa-arrow-left"></i> Back to Users
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
