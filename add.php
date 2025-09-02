<?php 
include 'includes/header.php';
?>

<div class="max-w-xl mx-auto mt-10 p-6 bg-white rounded-lg shadow-lg">
    <h2 class="text-2xl font-semibold text-center mb-6">Add New Product</h2>
    <form action="upload.php" method="post" enctype="multipart/form-data" class="space-y-5">
        <!-- ID -->
        

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" name="name" id="name" required
                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <!-- Category -->
        <div>
    <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
    <select name="category" id="category" required
        class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 bg-white">
        <option value="">All Categories</option>
        <option value="Mobiles">Mobiles</option>
        <option value="Washing Machines">Washing Machines</option>
        <option value="Refrigerators">Refrigerators</option>
    </select>
</div>


        <!-- Price -->
        <div>
            <label for="price" class="block text-sm font-medium text-gray-700">Price</label>
            <input type="number" name="price" id="price" required
                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <!-- Image -->
        <div>
            <label for="image" class="block text-sm font-medium text-gray-700">Image</label>
            <input type="file" name="image" id="image" accept="image/*" required
                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm file:bg-gray-100 file:border file:border-gray-300 file:rounded file:px-3 file:py-2 focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        <!-- Stock -->
       <div>
        <label for="image" class="block text-sm font-medium text-gray-700">Stock</label>
        <input type="number" name="stock" id="stock" required
            class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
       </div>
       <!--description-->
         <div>
       <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
       <input type="text" name="description" id="description" required
           class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">   
        </div>

        <!-- Submit Button -->
        <div>
            <button type="submit"
                class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 transition">
                Submit
            </button>
        </div>
    </form>
</div>

<?php 
include 'includes/footer.php';
?>