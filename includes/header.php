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
                    <li><a href="./refrigerator.php" class="text-gray-700 hover:text-indigo-600">Refrigerators</a></li>
                    <li><a href="./washingmachine.php" class="text-gray-700 hover:text-indigo-600">Washing Machines</a>
                    </li>
                    <li>
                        <a href="./add.php"
                            class="bg-indigo-600 text-white px-3 py-1 rounded hover:bg-indigo-700 transition">
                            + Add Product
                        </a>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Filter Dashboard -->
        <form method="GET" action="./index.php">
            <div class="bg-gray-100 py-6">
                <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                    <div>
                        <label for="product_name" class="block text-sm font-medium mb-1">Product Name</label>
                        <input type="text" id="product_name" name="product_name" placeholder="e.g., iPhone"
                            class="w-full px-3 py-2 border border-gray-300 rounded">
                    </div>
                    <div>
                        <label for="category" class="block text-sm font-medium mb-1">Category</label>
                        <select id="category" name="category" class="w-full px-3 py-2 border border-gray-300 rounded">
                            <option value="">All</option>
                            <option value="Mobiles">Mobiles</option>
                            <option value="Refrigerators">Refrigerators</option>
                            <option value="Washing Machines">Washing Machines</option>
                        </select>
                    </div>
                    <div>
                        <label for="min_price" class="block text-sm font-medium mb-1">Min Price</label>
                        <input type="number" id="min_price" name="min_price" placeholder="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded">
                    </div>
                    <div>
                        <label for="max_price" class="block text-sm font-medium mb-1">Max Price</label>
                        <input type="number" id="max_price" name="max_price" placeholder="50000"
                            class="w-full px-3 py-2 border border-gray-300 rounded">
                    </div>
                    <div>
                        <button type="submit"
                            class="w-full bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
                            Apply Filters
                        </button>
                    </div>
                </div>
            </div>
        </form>

    </header>