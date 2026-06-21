**create_inventory.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12 xl:px-24">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-12">
        <h2 class="text-lg font-bold mb-4">Create Inventory</h2>
        <form id="inventory-form" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="product_name" class="block text-sm font-medium text-gray-700">Product Name</label>
                    <input type="text" id="product_name" name="product_name" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="product_code" class="block text-sm font-medium text-gray-700">Product Code</label>
                    <input type="text" id="product_code" name="product_code" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
            <div>
                <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity</label>
                <input type="number" id="quantity" name="quantity" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="unit_price" class="block text-sm font-medium text-gray-700">Unit Price</label>
                <input type="number" id="unit_price" name="unit_price" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea id="description" name="description" class="block w-full px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"></textarea>
            </div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">Create Inventory</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#inventory-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/inventory.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_inventory.php';
                    } else {
                        alert('Error creating inventory');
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


**inventory.php (backend)**

<?php
// Include database connection
include 'db.php';

// Check if form data is submitted
if (isset($_POST['product_name']) && isset($_POST['product_code']) && isset($_POST['quantity']) && isset($_POST['unit_price']) && isset($_POST['description'])) {
    // Prepare SQL query
    $query = "INSERT INTO inventory (product_name, product_code, quantity, unit_price, description) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssss", $_POST['product_name'], $_POST['product_code'], $_POST['quantity'], $_POST['unit_price'], $_POST['description']);
    // Execute query
    $stmt->execute();
    // Check if query is successful
    if ($stmt->affected_rows > 0) {
        echo 'success';
    } else {
        echo 'Error creating inventory';
    }
    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>