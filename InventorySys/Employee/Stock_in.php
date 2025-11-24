<?php
require_once __DIR__ . '/../Init.php';
check_employee();

$products = get_all_products($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $reference_number = sanitize($_POST['reference_number']);
    $notes = sanitize($_POST['notes']);

    if ($product_id <= 0 || $quantity <= 0) {
        redirect('stock_in.php', 'Invalid product or quantity!', 'error');
    }

    $product = get_product($product_id, $conn);
    if (!$product) {
        redirect('stock_in.php', 'Product not found!', 'error');
    }

    $stmt = $conn->prepare("INSERT INTO transactions (product_id, transaction_type, quantity, reference_number, notes, user_id) VALUES (?, ?, ?, ?, ?, ?)");
    $type = 'in';
    $stmt->bind_param("isisis", $product_id, $type, $quantity, $reference_number, $notes, $_SESSION['user_id']);

    if ($stmt->execute()) {
        $update_stmt = $conn->prepare("UPDATE products SET quantity = quantity + ? WHERE id = ?");
        $update_stmt->bind_param("ii", $quantity, $product_id);
        $update_stmt->execute();
        redirect('stock_in.php', 'Stock added successfully!', 'success');
    } else {
        redirect('stock_in.php', 'Error: ' . $stmt->error, 'error');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock In - Clothes Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <?php include '../includes/navbar.php'; ?>

    <div class="min-h-screen flex flex-col lg:flex-row gap-8 container mx-auto px-4 py-12">
        <div class="flex-1 lg:flex-0 lg:w-1/3">
            <div class="sticky top-20">
                <div class="mb-8">
                    <h1 class="text-5xl font-bold text-gray-800 mb-2 flex items-center gap-3">
                        <i class="fas fa-arrow-down text-green-600"></i> Stock In
                    </h1>
                    <p class="text-gray-600 text-lg mb-6">Record incoming inventory</p>
                    <div class="bg-green-100 border-l-4 border-green-600 p-6 rounded-lg">
                        <h3 class="text-green-900 font-bold mb-3 flex items-center gap-2"><i class="fas fa-lightbulb"></i> Quick Tips</h3>
                        <ul class="text-green-800 text-sm space-y-2">
                            <li><i class="fas fa-check-circle"></i> Select a product from the dropdown</li>
                            <li><i class="fas fa-check-circle"></i> Enter the quantity being added</li>
                            <li><i class="fas fa-check-circle"></i> Add a reference number for tracking</li>
                            <li><i class="fas fa-check-circle"></i> Include notes if needed</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex-1 lg:flex-0 lg:w-2/3">

        <?php echo get_session_message(); ?>

        <form method="POST" class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100 space-y-6">
            <div class="bg-green-50 border-l-4 border-green-600 p-4 rounded">
                <p class="text-green-800 text-sm"><i class="fas fa-info-circle"></i> Fill in all required fields to add stock</p>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-3 text-lg"><i class="fas fa-box"></i> Select Product</label>
                <select name="product_id" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition bg-white">
                    <option value="">-- Choose a product --</option>
                    <?php foreach ($products as $product): ?>
                    <option value="<?php echo isset($product['id_item']) ? $product['id_item'] : $product['id']; ?>"><?php echo sanitize((isset($product['sku']) ? $product['sku'] . ' - ' : '') . $product['product_name'] . ' (Current: ' . $product['quantity'] . ')'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-3 text-lg"><i class="fas fa-warehouse"></i> Quantity</label>
                <input type="number" name="quantity" min="1" required
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                       placeholder="Enter quantity">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-3 text-lg"><i class="fas fa-file-alt"></i> Reference Number</label>
                <input type="text" name="reference_number" placeholder="e.g., PO#12345, Batch#001, Invoice#XYZ"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-3 text-lg"><i class="fas fa-sticky-note"></i> Notes</label>
                <textarea name="notes" rows="4" placeholder="Optional notes about this stock entry..."
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition resize-none"></textarea>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white py-3 rounded-lg hover:from-green-700 hover:to-green-800 font-semibold text-lg transition transform hover:scale-105 flex items-center justify-center gap-2">
                <i class="fas fa-plus-circle"></i> Add Stock
            </button>
        </form>
        </div>
    </div>

    <div class="container mx-auto px-4 py-8 text-center">
        <a href="dashboard.php" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 hover:underline font-semibold transition text-lg">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</body>
</html>
