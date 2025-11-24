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

$product = null;
if (isset($_GET['id'])) {
    $product = get_product(intval($_GET['id']), $conn);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sku = sanitize($_POST['sku'] ?? '');
    $product_name = sanitize($_POST['product_name']);
    $category = sanitize($_POST['category']);
    $description = sanitize($_POST['description']);
    $unit_price = floatval($_POST['unit_price']);
    $reorder_level = intval($_POST['reorder_level']);
    $error = null;

    // Validate required fields first
    if (empty($sku) || empty($product_name) || $unit_price < 0) {
        $error = 'Please fill all required fields!';
    }

    // Only proceed with database operation if no errors
    if (!$error) {
        $product_id = $product ? $product['id'] : null;

        if ($product_id) {
            // For updates - using id
            $stmt = $conn->prepare("UPDATE products SET sku=?, product_name=?, category=?, description=?, unit_price=?, reorder_level=? WHERE id=?");
            $stmt->bind_param("ssssdii", $sku, $product_name, $category, $description, $unit_price, $reorder_level, $product_id);
        } else {
            // For new products
            $stmt = $conn->prepare("INSERT INTO products (sku, product_name, category, description, unit_price, reorder_level, quantity, is_active) VALUES (?, ?, ?, ?, ?, ?, 0, 1)");
            $stmt->bind_param("ssssdi", $sku, $product_name, $category, $description, $unit_price, $reorder_level);
        }

        if ($stmt->execute()) {
            header('Location: products.php');
            exit();
        } else {
            $error = 'Database error: ' . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product ? 'Edit' : 'Add'; ?> Product - Clothes Management System</title>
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
                <i class="fas <?php echo $product ? 'fa-edit text-blue-600' : 'fa-box-open text-green-600'; ?>"></i>
                <?php echo $product ? 'Edit Product' : 'Add New Product'; ?>
            </h1>
            <p class="text-gray-600 mt-2">Manage product information and inventory details</p>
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
                <!-- Row 1: SKU & Product Name -->
                <div class="flex flex-col md:flex-row gap-6">
                    <div class="flex-1">
                        <label class="block text-gray-700 font-bold mb-3 flex items-center gap-2">
                            <i class="fas fa-barcode text-green-600"></i> SKU
                        </label>
                        <input type="text" name="sku" required value="<?php echo $product ? sanitize($product['sku']) : ''; ?>"
                               class="form-input w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                               placeholder="e.g., PROD-001">
                    </div>
                    <div class="flex-1">
                        <label class="block text-gray-700 font-bold mb-3 flex items-center gap-2">
                            <i class="fas fa-tag text-green-600"></i> Product Name
                        </label>
                        <input type="text" name="product_name" required value="<?php echo $product ? sanitize($product['product_name']) : ''; ?>"
                               class="form-input w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                               placeholder="e.g., T-Shirt">
                    </div>
                </div>

                <!-- Row 2: Category -->
                <div>
                    <label class="block text-gray-700 font-bold mb-3 flex items-center gap-2">
                        <i class="fas fa-list text-green-600"></i> Category
                    </label>
                    <input type="text" name="category" value="<?php echo $product ? sanitize($product['category']) : ''; ?>"
                           class="form-input w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                           placeholder="e.g., Casual">
                </div>

                <!-- Row 3: Unit Price -->
                <div>
                    <label class="block text-gray-700 font-bold mb-3 flex items-center gap-2">
                        <i class="fas fa-dollar-sign text-green-600"></i> Unit Price
                    </label>
                    <input type="number" name="unit_price" step="0.01" required value="<?php echo $product ? $product['unit_price'] : ''; ?>"
                           class="form-input w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                           placeholder="0.00">
                </div>

                <!-- Row 3: Reorder Level -->
                <div>
                    <label class="block text-gray-700 font-bold mb-3 flex items-center gap-2">
                        <i class="fas fa-bell text-green-600"></i> Reorder Level
                    </label>
                    <input type="number" name="reorder_level" required value="<?php echo $product ? $product['reorder_level'] : '10'; ?>"
                           class="form-input w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                           placeholder="10">
                    <p class="text-xs text-gray-500 mt-2"><i class="fas fa-info-circle mr-1"></i>Alert when stock falls below this level</p>
                </div>

                <!-- Row 4: Description -->
                <div>
                    <label class="block text-gray-700 font-bold mb-3 flex items-center gap-2">
                        <i class="fas fa-file-alt text-green-600"></i> Description
                    </label>
                    <textarea name="description" rows="4"
                              class="form-input w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                              placeholder="Enter product description..."><?php echo $product ? sanitize($product['description']) : ''; ?></textarea>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col md:flex-row gap-4 pt-6">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-green-600 to-green-700 text-white py-3 rounded-lg hover:from-green-700 hover:to-green-800 font-bold transition shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                        <i class="fas <?php echo $product ? 'fa-sync' : 'fa-check'; ?>"></i>
                        <?php echo $product ? 'Update Product' : 'Create Product'; ?>
                    </button>
                    <a href="products.php" class="flex-1 bg-gray-500 text-white py-3 rounded-lg hover:bg-gray-600 font-bold transition flex items-center justify-center gap-2">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
