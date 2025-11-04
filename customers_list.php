<?php
require_once 'auth.php';
require_once 'db.php';

$conn = new mysqli($servername, 'root', '', $dbname);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = (int)$_POST['id'];
    $stmt = $conn->prepare('DELETE FROM Customers WHERE CustomerID = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}

$result = $conn->query('SELECT * FROM Customers');
$customers = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$conn->close();
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Customers List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 p-6">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Customers</h1>
            <div class="space-x-2">
                <a href="customers_add.php" class="bg-green-500 text-white px-3 py-2 rounded">Add Customer</a>
                <a href="index.php" class="bg-gray-200 px-3 py-2 rounded">Dashboard</a>
            </div>
        </div>

        <div class="bg-white rounded shadow overflow-auto">
            <table class="w-full table-auto">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">ID</th>
                        <th class="p-3 text-left">Name</th>
                        <th class="p-3 text-left">Contact</th>
                        <th class="p-3 text-left">Email</th>
                        <th class="p-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($customers)): ?>
                        <tr><td class="p-3" colspan="5">No customers yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($customers as $c): ?>
                        <tr class="border-t">
                            <td class="p-3"><?php echo $c['CustomerID']; ?></td>
                            <td class="p-3"><?php echo htmlspecialchars($c['Name']); ?></td>
                            <td class="p-3"><?php echo htmlspecialchars($c['Contact']); ?></td>
                            <td class="p-3"><?php echo htmlspecialchars($c['Email']); ?></td>
                            <td class="p-3">
                                <a href="customers_edit.php?id=<?php echo $c['CustomerID']; ?>" class="text-yellow-600 mr-3">Edit</a>
                                <form method="post" class="inline" onsubmit="return confirm('Delete this customer?');">
                                    <input type="hidden" name="id" value="<?php echo $c['CustomerID']; ?>">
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