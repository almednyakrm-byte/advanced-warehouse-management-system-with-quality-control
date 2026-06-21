**edit_inventory.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Fetch existing record details
$data = json_decode(file_get_contents('../backend/inventory.php?id=' . $id), true);

// Check if record exists
if (empty($data)) {
    echo 'Record not found!';
    exit;
}

// Set page title and mod slug
$page_title = 'Edit Inventory';
$mod_slug = 'inventory';

// Include header and navigation
include 'header.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-8">
        <h2 class="text-lg font-bold mb-4"><?= $page_title ?></h2>
        <form id="edit-form" class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" value="<?= $data['name'] ?>">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea id="description" name="description" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"><?= $data['description'] ?></textarea>
            </div>
            <div>
                <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity</label>
                <input type="number" id="quantity" name="quantity" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" value="<?= $data['quantity'] ?>">
            </div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update</button>
        </form>
    </div>
</div>

<script>
    // Fetch existing record details via GET
    fetch('../backend/inventory.php?id=<?= $id ?>')
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description;
            document.getElementById('quantity').value = data.quantity;
        })
        .catch(error => console.error(error));
</script>

<script>
    // Handle form submission
    document.getElementById('edit-form').addEventListener('submit', function(event) {
        event.preventDefault();
        // Send AJAX PUT request
        fetch('../backend/inventory.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id: <?= $id ?>,
                name: document.getElementById('name').value,
                description: document.getElementById('description').value,
                quantity: document.getElementById('quantity').value
            })
        })
        .then(response => response.json())
        .then(data => {
            // Redirect to list page
            window.location.href = 'list_<?= $mod_slug ?>.php';
        })
        .catch(error => console.error(error));
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**header.php**

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body>
    <nav class="bg-gray-800 text-white p-4">
        <ul class="flex justify-between items-center">
            <li><a href="index.php">Home</a></li>
            <li><a href="list_<?= $mod_slug ?>.php">List</a></li>
            <li><a href="create_<?= $mod_slug ?>.php">Create</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
        <?= $content ?>
    </div>
</body>
</html>


**footer.php**

<footer class="bg-gray-800 text-white p-4">
    <p>&copy; <?= date('Y') ?> <?= $page_title ?></p>
</footer>


**inventory.php (backend)**

<?php
// Connect to database
$conn = new PDO('mysql:host=localhost;dbname=database', 'username', 'password');

// Get id from URL
$id = $_GET['id'];

// Fetch existing record details
$stmt = $conn->prepare('SELECT * FROM inventory WHERE id = :id');
$stmt->bindParam(':id', $id);
$stmt->execute();
$data = $stmt->fetch();

// Output JSON data
header('Content-Type: application/json');
echo json_encode($data);
?>


Note: Replace `database`, `username`, and `password` with your actual database credentials. Also, make sure to update the `inventory.php` file to match your database schema.