<?php
require_once 'auth.php';
require_once 'db.php';

$conn = new mysqli($servername, 'root', '', $dbname);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = (int)$_POST['id'];
    $stmt = $conn->prepare('DELETE FROM menuitems WHERE ItemID = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}

$result = $conn->query('SELECT m.*, c.Name as CategoryName FROM menuitems m LEFT JOIN categories c ON m.CategoryID = c.CategoryID');
$items = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$conn->close();
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Menu Items</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 p-6">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Menu Items</h1>
            <div class="space-x-2">
                <a href="menuitems_add.php" class="bg-green-500 text-white px-3 py-2 rounded">Add Item</a>
                <a href="index.php" class="bg-gray-200 px-3 py-2 rounded">Dashboard</a>
            </div>
        </div>

        <div class="bg-white rounded shadow overflow-auto">
            <table class="w-full table-auto">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">ID</th>
                        <th class="p-3 text-left">Name</th>
                        <th class="p-3 text-left">Description</th>
                        <th class="p-3 text-left">Price</th>
                        <th class="p-3 text-left">Category</th>
                        <th class="p-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($items)): ?>
                        <tr><td class="p-3" colspan="6">No menu items yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($items as $it): ?>
                        <tr class="border-t">
                            <td class="p-3"><?php echo $it['ItemID']; ?></td>
                            <td class="p-3"><?php echo htmlspecialchars($it['Name']); ?></td>
                            <td class="p-3"><?php echo htmlspecialchars($it['Description']); ?></td>
                            <td class="p-3"><?php echo htmlspecialchars($it['Price']); ?></td>
                            <td class="p-3"><?php echo htmlspecialchars($it['CategoryName']); ?></td>
                            <td class="p-3">
                                <a href="menuitems_edit.php?id=<?php echo $it['ItemID']; ?>" class="text-yellow-600 mr-3">Edit</a>
                                <form method="post" class="inline" onsubmit="return confirm('Delete this item?');">
                                    <input type="hidden" name="id" value="<?php echo $it['ItemID']; ?>">
                                    <button name="delete" class="text-red-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>