**edit_products.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get product ID from URL
$id = $_GET['id'];

// Fetch product details via AJAX
$js = "
    $(document).ready(function() {
        $.ajax({
            type: 'GET',
            url: '../backend/products.php?id=" . $id . "',
            dataType: 'json',
            success: function(data) {
                $('#product_name').val(data.name);
                $('#product_description').val(data.description);
                $('#product_price').val(data.price);
                $('#product_category').val(data.category);
            }
        });
    });
";

// Include JavaScript code
echo "<script>$js</script>";

?>

<!-- Edit Product Form -->
<div class="max-w-md mx-auto p-8 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold mb-4">Edit Product</h2>
    <form id="edit-product-form" method="post">
        <div class="mb-4">
            <label class="block text-sm font-bold mb-2" for="product_name">Product Name:</label>
            <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="product_name" type="text" name="name">
        </div>
        <div class="mb-4">
            <label class="block text-sm font-bold mb-2" for="product_description">Product Description:</label>
            <textarea class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="product_description" name="description"></textarea>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-bold mb-2" for="product_price">Product Price:</label>
            <input class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="product_price" type="number" name="price">
        </div>
        <div class="mb-4">
            <label class="block text-sm font-bold mb-2" for="product_category">Product Category:</label>
            <select class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="product_category" name="category">
                <option value="">Select Category</option>
                <!-- Add categories here -->
            </select>
        </div>
        <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" type="submit">Update Product</button>
    </form>
</div>

<script>
    // Submit form via AJAX
    $(document).ready(function() {
        $('#edit-product-form').submit(function(event) {
            event.preventDefault();
            $.ajax({
                type: 'PUT',
                url: '../backend/products.php',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(data) {
                    if (data.success) {
                        window.location.href = 'list_' + '<?php echo $mod_slug; ?>' + '.php';
                    } else {
                        alert('Error updating product');
                    }
                }
            });
        });
    });
</script>


**products.php (backend)**

<?php
// Check if product ID is set
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

// Get product ID
$id = $_GET['id'];

// Connect to database
$conn = mysqli_connect('localhost', 'username', 'password', 'database');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get product details
$sql = "SELECT * FROM products WHERE id = '$id'";
$result = mysqli_query($conn, $sql);

// Check if product exists
if (mysqli_num_rows($result) > 0) {
    // Get product data
    $product = mysqli_fetch_assoc($result);
    echo json_encode($product);
} else {
    echo json_encode(array('error' => 'Product not found'));
}

// Close database connection
mysqli_close($conn);
?>


**products.php (backend, PUT request)**

<?php
// Check if product ID is set
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

// Get product ID
$id = $_GET['id'];

// Connect to database
$conn = mysqli_connect('localhost', 'username', 'password', 'database');

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get product data
$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];
$category = $_POST['category'];

// Update product
$sql = "UPDATE products SET name = '$name', description = '$description', price = '$price', category = '$category' WHERE id = '$id'";
$result = mysqli_query($conn, $sql);

// Check if update was successful
if ($result) {
    echo json_encode(array('success' => true));
} else {
    echo json_encode(array('error' => 'Error updating product'));
}

// Close database connection
mysqli_close($conn);
?>