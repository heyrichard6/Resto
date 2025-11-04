<?php
require_once 'auth.php';
require_once 'db.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $category = isset($_POST['category']) ? (int)$_POST['category'] : null;

    if ($name === '' || $price <= 0) {
        $error = 'Name and positive price are required';
    } else {
        $conn = new mysqli($servername, 'root', '', $dbname);
        if ($conn->connect_error) {
            die('Connection failed: ' . $conn->connect_error);
        }

        $conn->query("CREATE TABLE IF NOT EXISTS menuitems (
            ItemID INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            Name VARCHAR(100) NOT NULL,
            Description TEXT,
            Price DECIMAL(10,2) NOT NULL,
            CategoryID INT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        $stmt = $conn->prepare("INSERT INTO menuitems (Name, Description, Price, CategoryID) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssdi', $name, $description, $price, $category);
        if ($stmt->execute()) {
            $success = 'Menu item added successfully';
        } else {
            $error = 'Error: ' . $stmt->error;
        }
        $stmt->close();
        $conn->close();
    }
}

// load categories for select
$conn2 = new mysqli($servername, 'root', '', $dbname);
$cats = [];
if (!$conn2->connect_error) {
    $res = $conn2->query('SELECT CategoryID, Name FROM categories');
    if ($res) $cats = $res->fetch_all(MYSQLI_ASSOC);
    $conn2->close();
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Add Menu Item</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center">
    <div class="w-full max-w-md bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4">Add Menu Item</h2>
        <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="block text-sm font-medium">Name</label>
                <input name="name" class="mt-1 block w-full border rounded p-2" required>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Description</label>
                <textarea name="description" class="mt-1 block w-full border rounded p-2"></textarea>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Price</label>
                <input name="price" type="number" step="0.01" class="mt-1 block w-full border rounded p-2" required>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Category</label>
                <select name="category" class="mt-1 block w-full border rounded p-2">
                    <option value="">-- none --</option>
                    <?php foreach ($cats as $cat): ?>
                        <option value="<?php echo $cat['CategoryID']; ?>"><?php echo htmlspecialchars($cat['Name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="flex items-center justify-between">
                <button class="bg-orange-500 text-white px-4 py-2 rounded" type="submit">Add Item</button>
                <a class="text-sm text-gray-600 hover:text-orange-500" href="menuitems_list.php">View Menu</a>
            </div>
        </form>
    </div>
</body>
</html>