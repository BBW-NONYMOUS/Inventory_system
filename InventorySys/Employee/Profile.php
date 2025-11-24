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

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'employee') {
    header('Location: ../Auth.php');
    exit();
}

$user = get_user($_SESSION['user_id'], $conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($email)) {
        $error = 'All fields required!';
    } elseif (!is_valid_email($email)) {
        $error = 'Invalid email!';
    } else {
        if (!empty($password)) {
            $hashed = hash_password($password);
            $stmt = $conn->prepare("UPDATE users SET username=?, email=?, password=? WHERE id=?");
            $stmt->bind_param("sssi", $username, $email, $hashed, $_SESSION['user_id']);
        } else {
            $stmt = $conn->prepare("UPDATE users SET username=?, email=? WHERE id=?");
            $stmt->bind_param("ssi", $username, $email, $_SESSION['user_id']);
        }

        if ($stmt->execute()) {
            $_SESSION['username'] = $username;
            $success = 'Profile updated!';
            $user = get_user($_SESSION['user_id'], $conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Clothes Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <?php include '../includes/navbar.php'; ?>

    <div class="min-h-screen flex flex-col container mx-auto px-4 py-12">
        <div class="mb-8">
            <h1 class="text-5xl font-bold text-gray-800 mb-2 flex items-center gap-3">
                <i class="fas fa-user-circle text-purple-600"></i> My Profile
            </h1>
            <p class="text-gray-600 text-lg">Manage your account information</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="bg-red-50 border-l-4 border-red-600 text-red-700 px-6 py-4 rounded-lg mb-6 flex items-start gap-3">
                <i class="fas fa-exclamation-circle text-red-600 mt-1"></i>
                <div><?php echo htmlspecialchars($error); ?></div>
            </div>
        <?php endif; ?>
        <?php if (isset($success)): ?>
            <div class="bg-green-50 border-l-4 border-green-600 text-green-700 px-6 py-4 rounded-lg mb-6 flex items-start gap-3">
                <i class="fas fa-check-circle text-green-600 mt-1"></i>
                <div><?php echo htmlspecialchars($success); ?></div>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
                <div class="text-center">
                    <div class="text-5xl text-purple-600 mb-3">
                        <i class="fas fa-user"></i>
                    </div>
                    <h3 class="text-gray-600 text-sm font-semibold mb-1">Username</h3>
                    <p class="text-2xl font-bold text-gray-800"><?php echo sanitize($user['username']); ?></p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
                <div class="text-center">
                    <div class="text-5xl text-blue-600 mb-3">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3 class="text-gray-600 text-sm font-semibold mb-1">Email</h3>
                    <p class="text-sm font-semibold text-gray-800 break-words"><?php echo sanitize($user['email']); ?></p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
                <div class="text-center">
                    <div class="text-5xl text-green-600 mb-3">
                        <i class="fas fa-badge"></i>
                    </div>
                    <h3 class="text-gray-600 text-sm font-semibold mb-1">Role</h3>
                    <p class="text-2xl font-bold text-gray-800 capitalize"><?php echo sanitize($user['role']); ?></p>
                </div>
            </div>
        </div>

        <form method="POST" class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100 space-y-6 flex-1">
            <div class="bg-purple-50 border-l-4 border-purple-600 p-4 rounded">
                <p class="text-purple-800 text-sm"><i class="fas fa-info-circle"></i> Update your profile information below</p>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-3 text-lg"><i class="fas fa-user"></i> Username</label>
                <input type="text" name="username" value="<?php echo sanitize($user['username']); ?>" required
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition"
                       placeholder="Enter your username">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-3 text-lg"><i class="fas fa-envelope"></i> Email Address</label>
                <input type="email" name="email" value="<?php echo sanitize($user['email']); ?>" required
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition"
                       placeholder="Enter your email">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-3 text-lg"><i class="fas fa-lock"></i> New Password</label>
                <input type="password" name="password"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition"
                       placeholder="Leave empty to keep current password">
                <p class="text-gray-500 text-sm mt-2"><i class="fas fa-lightbulb"></i> Password is optional - leave empty to keep your current password</p>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-purple-700 text-white py-3 rounded-lg hover:from-purple-700 hover:to-purple-800 font-semibold text-lg transition transform hover:scale-105 flex items-center justify-center gap-2">
                <i class="fas fa-save"></i> Update Profile
            </button>
        </form>

    </div>

    <div class="container mx-auto px-4 py-8 text-center">
        <a href="dashboard.php" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 hover:underline font-semibold transition text-lg">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</body>
</html>
