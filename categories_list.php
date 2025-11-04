<?php
require_once 'auth.php';
require_once 'db.php';

$conn = new mysqli($servername, 'root', '', $dbname);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = (int)$_POST['id'];
    $stmt = $conn->prepare('DELETE FROM categories WHERE CategoryID = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}

$result = $conn->query('SELECT * FROM categories');
$rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$conn->close();
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Categories</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 p-6">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Categories</h1>
            <div class="space-x-2">
                <a href="categories_add.php" class="bg-green-500 text-white px-3 py-2 rounded">Add Category</a>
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
                        <th class="p-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr><td class="p-3" colspan="4">No categories yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($rows as $r): ?>
                        <tr class="border-t">
                            <td class="p-3"><?php echo $r['CategoryID']; ?></td>
                            <td class="p-3"><?php echo htmlspecialchars($r['Name']); ?></td>
                            <td class="p-3"><?php echo htmlspecialchars($r['Description']); ?></td>
                            <td class="p-3">
                                <a href="categories_edit.php?id=<?php echo $r['CategoryID']; ?>" class="text-blue-600 mr-3">Edit</a>
                                <form method="post" class="inline" onsubmit="return confirm('Delete this category?');">
                                    <input type="hidden" name="id" value="<?php echo $r['CategoryID']; ?>">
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