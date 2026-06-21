**create_products.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-8">
        <h2 class="text-lg font-bold mb-4">Create New Product</h2>
        <form id="create-product-form">
            <div class="mb-4">
                <label for="name" class="block text-sm font-bold mb-2">Product Name:</label>
                <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-300 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Enter product name">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-bold mb-2">Product Description:</label>
                <textarea id="description" name="description" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-300 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Enter product description"></textarea>
            </div>
            <div class="mb-4">
                <label for="price" class="block text-sm font-bold mb-2">Product Price:</label>
                <input type="number" id="price" name="price" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-300 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Enter product price">
            </div>
            <div class="mb-4">
                <label for="category" class="block text-sm font-bold mb-2">Product Category:</label>
                <select id="category" name="category" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-300 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select category</option>
                    <option value="Electronics">Electronics</option>
                    <option value="Fashion">Fashion</option>
                    <option value="Home Goods">Home Goods</option>
                </select>
            </div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Create Product</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-product-form').submit(function(event) {
            event.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/products.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_products.php';
                    } else {
                        alert('Error creating product');
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**products.php (backend)**

<?php
// Include database connection
include 'db.php';

// Check if form data is submitted
if (isset($_POST['name']) && isset($_POST['description']) && isset($_POST['price']) && isset($_POST['category'])) {
    // Prepare SQL query
    $sql = "INSERT INTO products (name, description, price, category) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssds", $_POST['name'], $_POST['description'], $_POST['price'], $_POST['category']);
    $stmt->execute();
    $stmt->close();
    echo 'success';
} else {
    echo 'error';
}
?>


Note: This code assumes you have a `db.php` file that establishes a connection to your database and a `header.php` and `footer.php` file that includes the HTML header and footer respectively. You will need to modify the code to fit your specific database schema and application structure.