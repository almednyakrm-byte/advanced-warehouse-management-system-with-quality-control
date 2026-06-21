**list_suppliers.php**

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
    <title>Suppliers</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-gray-800 text-white p-4">
        <nav class="container mx-auto flex justify-between">
            <a href="index.php" class="text-lg font-bold">Home</a>
            <div class="flex items-center">
                <span class="mr-2">Welcome, <?php echo $_SESSION['username']; ?></span>
                <a href="logout.php" class="text-red-500 hover:text-red-700">Logout</a>
            </div>
        </nav>
    </header>
    <main class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Suppliers</h1>
        <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_suppliers.php'">Add New Item</button>
        <div class="flex items-center mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-600" placeholder="Search...">
            <button class="bg-gray-200 hover:bg-gray-300 text-gray-600 font-bold py-2 px-4 rounded" onclick="searchSuppliers()">Search</button>
        </div>
        <table class="w-full table-auto">
            <thead>
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="suppliers-list">
                <?php
                // Fetch suppliers list from backend
                $suppliers = json_decode(file_get_contents('../backend/suppliers.php'), true);
                foreach ($suppliers as $supplier) {
                    ?>
                    <tr>
                        <td class="px-4 py-2"><?php echo $supplier['id']; ?></td>
                        <td class="px-4 py-2"><?php echo $supplier['name']; ?></td>
                        <td class="px-4 py-2">
                            <a href="edit_suppliers.php?id=<?php echo $supplier['id']; ?>" class="text-blue-500 hover:text-blue-700">Edit</a>
                            <button class="text-red-500 hover:text-red-700" onclick="deleteSupplier(<?php echo $supplier['id']; ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </main>
    <script>
        // Search suppliers
        function searchSuppliers() {
            const searchInput = document.getElementById('search');
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/suppliers.php?search=' + searchQuery)
                    .then(response => response.json())
                    .then(data => {
                        const suppliersList = document.getElementById('suppliers-list');
                        suppliersList.innerHTML = '';
                        data.forEach(supplier => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="px-4 py-2">${supplier.id}</td>
                                <td class="px-4 py-2">${supplier.name}</td>
                                <td class="px-4 py-2">
                                    <a href="edit_suppliers.php?id=${supplier.id}" class="text-blue-500 hover:text-blue-700">Edit</a>
                                    <button class="text-red-500 hover:text-red-700" onclick="deleteSupplier(${supplier.id})">Delete</button>
                                </td>
                            `;
                            suppliersList.appendChild(row);
                        });
                    });
            } else {
                fetch('../backend/suppliers.php')
                    .then(response => response.json())
                    .then(data => {
                        const suppliersList = document.getElementById('suppliers-list');
                        suppliersList.innerHTML = '';
                        data.forEach(supplier => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td class="px-4 py-2">${supplier.id}</td>
                                <td class="px-4 py-2">${supplier.name}</td>
                                <td class="px-4 py-2">
                                    <a href="edit_suppliers.php?id=${supplier.id}" class="text-blue-500 hover:text-blue-700">Edit</a>
                                    <button class="text-red-500 hover:text-red-700" onclick="deleteSupplier(${supplier.id})">Delete</button>
                                </td>
                            `;
                            suppliersList.appendChild(row);
                        });
                    });
            }
        }

        // Delete supplier
        function deleteSupplier(id) {
            if (confirm('Are you sure you want to delete this supplier?')) {
                fetch('../backend/suppliers.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Supplier deleted successfully!');
                        location.reload();
                    } else {
                        alert('Error deleting supplier!');
                    }
                })
                .catch(error => console.error(error));
            }
        }
    </script>
</body>
</html>

**suppliers.php (backend)**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Search query
$searchQuery = $_GET['search'] ?? '';

// Fetch suppliers list
$query = "SELECT * FROM suppliers";
if ($searchQuery) {
    $query .= " WHERE name LIKE '%$searchQuery%'";
}
$result = $conn->query($query);
$suppliers = array();
while ($row = $result->fetch_assoc()) {
    $suppliers[] = $row;
}

// Output suppliers list in JSON format
header('Content-Type: application/json');
echo json_encode($suppliers);
?>