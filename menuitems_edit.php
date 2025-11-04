<?php
require_once 'auth.php';
require_once 'db.php';

$error = '';
$success = '';


$conn = new mysqli($servername, 'root', '', $dbname);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}


$cats = [];
$res = $conn->query('SELECT CategoryID, Name FROM categories');
if ($res) $cats = $res->fetch_all(MYSQLI_ASSOC);


$itemId = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
if ($itemId <= 0) {
    $conn->close();
    die('Invalid item id');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $category = isset($_POST['category']) && $_POST['category'] !== '' ? (int)$_POST['category'] : 0;

    if ($name === '' || $price <= 0) {
        $error = 'Name and positive price are required';
    } else {
        if ($category > 0) {
            $stmt = $conn->prepare('UPDATE menuitems SET Name=?, Description=?, Price=?, CategoryID=? WHERE ItemID=?');
            $stmt->bind_param('ssdis', $name, $description, $price, $category, $itemId);
        } else {
            // set CategoryID to NULL
            $stmt = $conn->prepare('UPDATE menuitems SET Name=?, Description=?, Price=?, CategoryID=NULL WHERE ItemID=?');
            $stmt->bind_param('ssdi', $name, $description, $price, $itemId);
        }
        if ($stmt->execute()) {
            $success = 'Menu item updated successfully';
        } else {
            $error = 'Error: ' . $stmt->error;
        }
        $stmt->close();
    }
}


$stmt = $conn->prepare('SELECT ItemID, Name, Description, Price, CategoryID FROM menuitems WHERE ItemID = ?');
$stmt->bind_param('i', $itemId);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();
$stmt->close();

if (!$item) {
    $conn->close();
    die('Menu item not found');
}

$conn->close();
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Edit Menu Item</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center">
<div class="w-full max-w-md bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Edit Menu Item</h2>
    <?php if ($error): ?><div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($success): ?><div class="bg-green-100 text-green-700 p-3 rounded mb-4"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <form method="post">
        <input type="hidden" name="id" value="<?php echo $item['ItemID']; ?>">
        <div class="mb-3">
            <label class="block text-sm font-medium">Name</label>
            <input name="name" value="<?php echo htmlspecialchars($item['Name']); ?>" class="mt-1 block w-full border rounded p-2" required>
        </div>
        <div class="mb-3">
            <label class="block text-sm font-medium">Description</label>
            <textarea name="description" class="mt-1 block w-full border rounded p-2"><?php echo htmlspecialchars($item['Description']); ?></textarea>
        </div>
        <div class="mb-3">
            <label class="block text-sm font-medium">Price</label>
            <input name="price" type="number" step="0.01" value="<?php echo htmlspecialchars($item['Price']); ?>" class="mt-1 block w-full border rounded p-2" required>
        </div>
        <div class="mb-3">
            <label class="block text-sm font-medium">Category</label>
            <select name="category" class="mt-1 block w-full border rounded p-2">
                <option value="">-- none --</option>
                <?php foreach ($cats as $c): ?>
                    <option value="<?php echo $c['CategoryID']; ?>" <?php echo ($item['CategoryID'] == $c['CategoryID']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['Name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="flex items-center justify-between">
            <button class="bg-blue-500 text-white px-4 py-2 rounded" type="submit" name="update">Save Changes</button>
            <a class="text-sm text-gray-600 hover:text-orange-500" href="menuitems_list.php">Back to Menu</a>
        </div>
    </form>
</div>
</body>
</html>