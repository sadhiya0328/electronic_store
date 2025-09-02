<?php include "config/db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Electronics Catalog</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900">
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <div class="text-2xl font-bold text-indigo-600">
                <a href="./index.php">ElectroShop</a>
            </div>
            <nav>
                <ul class="flex space-x-6 text-sm font-medium">
                    <li><a href="./index.php" class="text-gray-700 hover:text-indigo-600">Home</a></li>
                    <li><a href="./electronics.php" class="text-gray-700 hover:text-indigo-600">All Products</a></li>
                    <li><a href="./mobiles.php" class="text-gray-700 hover:text-indigo-600">Mobiles</a></li>
                    <li><a href="./refrigerators.php" class="text-gray-700 hover:text-indigo-600">Refrigerators</a></li>
                    <li><a href="./washingmachine.php" class="text-gray-700 hover:text-indigo-600">Washing Machines</a></li>
                    <li>
                        <a href="add.php" class="bg-indigo-600 text-white px-3 py-1 rounded hover:bg-indigo-700 transition">
                            + Add Product
                        </a>
                    </li>
                </ul>
            </nav>
        </div>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6 text-center">All Products</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php
        $stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
        $products = $stmt->fetchAll();


        if ($products) {
            foreach ($products as $product) {
                ?>
                <div class="bg-white rounded-2xl shadow-md overflow-hidden transition hover:scale-[1.03] hover:shadow-lg">
                    <img src="<?php echo htmlspecialchars($product['description']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h2 class="text-lg font-semibold"><?php echo htmlspecialchars($product['name']); ?></h2>
                        <p class="text-gray-600">Category: <?php echo htmlspecialchars($product['category']); ?></p>
                        <p class="text-blue-600 font-bold mt-2">$<?php echo number_format($product['price'], 2); ?></p>
                        <p class="text-gray-600">In stock: <?php echo htmlspecialchars($product['image']); ?></p>
                        <!-- <p class="text-gray-600-italic"><?php echo htmlspecialchars($product['description']); ?></p> -->
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p class='text-center col-span-full text-gray-500'>No products found.</p>";
        }
        ?>
    </div>
</div>








<?php include 'includes/footer.php'; ?>
       