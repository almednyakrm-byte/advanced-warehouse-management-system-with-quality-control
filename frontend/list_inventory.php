**list_inventory.php**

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
    <title>Inventory Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-gray-800 text-white py-4">
        <nav class="container mx-auto flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">Inventory Management</a>
            <div class="flex items-center">
                <p class="mr-4"><?= $_SESSION['username'] ?></p>
                <a href="logout.php" class="text-red-500 hover:text-red-700">Logout</a>
            </div>
        </nav>
    </header>
    <main class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Inventory List</h1>
        <div class="flex justify-between items-center mb-4">
            <a href="create_inventory.php" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Add New Item</a>
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Search...">
        </div>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr>
                    <th class="border border-gray-300 px-4 py-2">ID</th>
                    <th class="border border-gray-300 px-4 py-2">Name</th>
                    <th class="border border-gray-300 px-4 py-2">Quantity</th>
                    <th class="border border-gray-300 px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="inventory-list">
                <?php
                // Fetch inventory list from backend
                $url = '../backend/inventory.php';
                $response = fetch($url);
                $data = json_decode($response, true);
                foreach ($data as $item) {
                    ?>
                    <tr>
                        <td class="border border-gray-300 px-4 py-2"><?= $item['id'] ?></td>
                        <td class="border border-gray-300 px-4 py-2"><?= $item['name'] ?></td>
                        <td class="border border-gray-300 px-4 py-2"><?= $item['quantity'] ?></td>
                        <td class="border border-gray-300 px-4 py-2">
                            <a href="edit_inventory.php?id=<?= $item['id'] ?>" class="text-blue-500 hover:text-blue-700">Edit</a>
                            <button class="text-red-500 hover:text-red-700" onclick="deleteItem(<?= $item['id'] ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </main>

    <script>
        // Search bar filtering
        const searchInput = document.getElementById('search');
        const inventoryList = document.getElementById('inventory-list');
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const inventoryItems = inventoryList.children;
            for (let i = 0; i < inventoryItems.length; i++) {
                const item = inventoryItems[i];
                const itemName = item.children[1].textContent.toLowerCase();
                if (itemName.includes(searchValue)) {
                    item.style.display = 'table-row';
                } else {
                    item.style.display = 'none';
                }
            }
        });

        // Delete item via AJAX
        function deleteItem(id) {
            const url = '../backend/inventory.php';
            const method = 'DELETE';
            const headers = {
                'Content-Type': 'application/json'
            };
            const data = JSON.stringify({ id: id });
            fetch(url, { method, headers, body: data })
                .then(response => response.json())
                .then(data => console.log(data))
                .catch(error => console.error(error));
        }
    </script>

    <script>
        // Fetch inventory list from backend
        function fetch(url) {
            return fetch(url)
                .then(response => response.json())
                .catch(error => console.error(error));
        }
    </script>
</body>
</html>

Note: This code assumes you have a backend PHP file `inventory.php` that handles GET and DELETE requests for inventory data. You'll need to create this file and implement the necessary logic to interact with your database.