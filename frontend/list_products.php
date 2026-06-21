**list_products.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow-md p-4">
        <nav class="flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">Home</a>
            <div class="flex items-center">
                <span class="text-lg font-bold"><?= $_SESSION['username'] ?></span>
                <button class="ml-4 bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="document.location='logout.php'">Logout</button>
            </div>
        </nav>
    </header>
    <main class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Products</h1>
        <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="document.location='create_products.php'">Add New Item</button>
        <div class="flex justify-between items-center mb-4">
            <input type="search" class="w-full p-2 pl-10 text-sm text-gray-700 bg-gray-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="Search products" id="search-input">
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="searchProducts()">Search</button>
        </div>
        <table class="w-full border-collapse border border-gray-400">
            <thead>
                <tr>
                    <th class="border border-gray-400 p-2">ID</th>
                    <th class="border border-gray-400 p-2">Name</th>
                    <th class="border border-gray-400 p-2">Price</th>
                    <th class="border border-gray-400 p-2">Actions</th>
                </tr>
            </thead>
            <tbody id="products-table">
                <!-- Products will be loaded here -->
            </tbody>
        </table>
    </main>

    <script>
        // Fetch products on page load
        fetch('../backend/products.php')
            .then(response => response.json())
            .then(data => {
                const productsTable = document.getElementById('products-table');
                data.forEach(product => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="border border-gray-400 p-2">${product.id}</td>
                        <td class="border border-gray-400 p-2">${product.name}</td>
                        <td class="border border-gray-400 p-2">${product.price}</td>
                        <td class="border border-gray-400 p-2">
                            <a href="edit_products.php?id=${product.id}" class="text-blue-500 hover:text-blue-700">Edit</a>
                            <button class="ml-2 bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteProduct(${product.id})">Delete</button>
                        </td>
                    `;
                    productsTable.appendChild(row);
                });
            })
            .catch(error => console.error(error));

        // Search products
        function searchProducts() {
            const searchInput = document.getElementById('search-input');
            const searchQuery = searchInput.value.trim();
            if (searchQuery === '') return;
            fetch('../backend/products.php?search=' + searchQuery)
                .then(response => response.json())
                .then(data => {
                    const productsTable = document.getElementById('products-table');
                    productsTable.innerHTML = '';
                    data.forEach(product => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="border border-gray-400 p-2">${product.id}</td>
                            <td class="border border-gray-400 p-2">${product.name}</td>
                            <td class="border border-gray-400 p-2">${product.price}</td>
                            <td class="border border-gray-400 p-2">
                                <a href="edit_products.php?id=${product.id}" class="text-blue-500 hover:text-blue-700">Edit</a>
                                <button class="ml-2 bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteProduct(${product.id})">Delete</button>
                            </td>
                        `;
                        productsTable.appendChild(row);
                    });
                })
                .catch(error => console.error(error));
        }

        // Delete product
        function deleteProduct(id) {
            if (confirm('Are you sure you want to delete this product?')) {
                fetch('../backend/products.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Product deleted successfully!');
                        window.location.reload();
                    } else {
                        alert('Error deleting product!');
                    }
                })
                .catch(error => console.error(error));
            }
        }
    </script>
</body>
</html>

**products.php (backend)**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Search query
if (isset($_GET['search'])) {
    $searchQuery = $_GET['search'];
    $query = "SELECT * FROM products WHERE name LIKE '%$searchQuery%'";
} else {
    $query = "SELECT * FROM products";
}

// Fetch products
$result = $conn->query($query);
$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Output products
header('Content-Type: application/json');
echo json_encode($data);

// Delete product
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM products WHERE id = '$id'";
    $conn->query($query);
    echo json_encode(array('success' => true));
}

$conn->close();
?>