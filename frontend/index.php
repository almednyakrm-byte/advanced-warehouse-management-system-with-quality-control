**index.php**

<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة مخازن متقدم مع مراقبة جودة المنتجات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #1a1d23;
            font-family: Arial, sans-serif;
        }
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-indigo-800">
        <h1 class="text-3xl text-white">نظام إدارة مخازن متقدم مع مراقبة جودة المنتجات</h1>
        <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="logout()">تسجيل خروج</button>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 md:w-1/3 lg:w-1/4 xl:w-1/5 p-4">
            <h2 class="text-2xl text-white">مرحباً، <?php echo $_SESSION['username']; ?></h2>
        </div>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 md:w-1/3 lg:w-1/4 xl:w-1/5 p-4">
            <h2 class="text-2xl text-white">إحصائيات النظام</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <div class="bg-indigo-800 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    <h3 class="text-lg">عدد المنتجات</h3>
                    <p id="product-count" class="text-lg"></p>
                </div>
                <div class="bg-indigo-800 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    <h3 class="text-lg">عدد الموردين</h3>
                    <p id="supplier-count" class="text-lg"></p>
                </div>
                <div class="bg-indigo-800 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    <h3 class="text-lg">حجم المخزن</h3>
                    <p id="inventory-size" class="text-lg"></p>
                </div>
            </div>
        </div>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 md:w-1/3 lg:w-1/4 xl:w-1/5 p-4">
            <h2 class="text-2xl text-white">روابط سريعة</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <a href="products.php" class="bg-indigo-800 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    <h3 class="text-lg">إدارة المنتجات</h3>
                </a>
                <a href="suppliers.php" class="bg-indigo-800 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    <h3 class="text-lg">إدارة الموردين</h3>
                </a>
                <a href="inventory.php" class="bg-indigo-800 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                    <h3 class="text-lg">إدارة المخزن</h3>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios@0.21.1/dist/axios.min.js"></script>
    <script>
        function logout() {
            axios.post('logout.php')
                .then(response => {
                    window.location.href = 'login.php';
                })
                .catch(error => {
                    console.error(error);
                });
        }

        axios.get('stats.php')
            .then(response => {
                document.getElementById('product-count').innerHTML = response.data.product_count;
                document.getElementById('supplier-count').innerHTML = response.data.supplier_count;
                document.getElementById('inventory-size').innerHTML = response.data.inventory_size;
            })
            .catch(error => {
                console.error(error);
            });
    </script>
</body>
</html>


**stats.php** (backend file to fetch stats)

<?php
require_once 'db.php';

$product_count = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
$supplier_count = $db->query("SELECT COUNT(*) FROM suppliers")->fetchColumn();
$inventory_size = $db->query("SELECT SUM(quantity) FROM inventory")->fetchColumn();

echo json_encode([
    'product_count' => $product_count,
    'supplier_count' => $supplier_count,
    'inventory_size' => $inventory_size,
]);


**db.php** (database connection file)

<?php
$dsn = 'mysql:host=localhost;dbname=inventory_system';
$username = 'your_username';
$password = 'your_password';

try {
    $db = new PDO($dsn, $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}


Note: Replace `your_username` and `your_password` with your actual database credentials.