<?php include "config/db.php"; ?>
<?php include 'includes/header.php'; ?>


<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6 text-center">All Products</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php
        $sql = "SELECT * FROM users WHERE 1";
        $params = [];

        if (!empty($_GET['product_name'])) {
            $sql .= " AND name LIKE :name";
            $params[':name'] = "%" . $_GET['product_name'] . "%";
        }

        if (!empty($_GET['category'])) {
            $sql .= " AND category = :category";
            $params[':category'] = $_GET['category'];
        }

        if (!empty($_GET['min_price'])) {
            $sql .= " AND price >= :min_price";
            $params[':min_price'] = $_GET['min_price'];
        }

        if (!empty($_GET['max_price'])) {
            $sql .= " AND price <= :max_price";
            $params[':max_price'] = $_GET['max_price'];
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll();

    

        if ($products) {
            foreach ($products as $product) {
                ?>
                <div class="bg-white rounded-2xl shadow-md overflow-hidden transition hover:scale-[1.03] hover:shadow-lg">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>"
                        alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h2 class="text-lg font-semibold"><?php echo htmlspecialchars($product['name']); ?></h2>
                        <p class="text-gray-600">Category: <?php echo htmlspecialchars($product['category']); ?></p>
                        <p class="text-blue-600 font-bold mt-2">$<?php echo number_format($product['price'], 2); ?></p>
                        <p class="text-gray-600">In stock: <?php echo htmlspecialchars($product['stock']); ?></p>
                        <p class="text-gray-600-italic"><?php echo htmlspecialchars($product['description']); ?></p>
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