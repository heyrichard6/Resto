<?php
require_once 'auth.php';
require_once 'db.php';

$conn = new mysqli($servername, 'root', '', $dbname);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';
$success = '';

if ($id > 0) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (empty($name)) {
            $error = 'Name is required';
        } else {
            $stmt = $conn->prepare('UPDATE categories SET Name = ?, Description = ? WHERE CategoryID = ?');
            $stmt->bind_param('ssi', $name, $description, $id);
            
            if ($stmt->execute()) {
                $success = 'Category updated successfully';
            } else {
                $error = 'Error updating category';
            }
            $stmt->close();
        }
    }

    $stmt = $conn->prepare('SELECT * FROM categories WHERE CategoryID = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $category = $result->fetch_assoc();
    $stmt->close();

    if (!$category) {
        die('Category not found');
    }
} else {
    die('Invalid category ID');
}

$conn->close();
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Category</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 p-6">
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Edit Category</h1>
            <a href="categories_list.php" class="bg-gray-200 px-3 py-2 rounded">Back to List</a>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 text-red-500 p-3 rounded mb-6"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="bg-green-50 text-green-500 p-3 rounded mb-6"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <div class="bg-white rounded shadow p-6">
            <form method="post">
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2" for="name">Name</label>
                    <input type="text" id="name" name="name" 
                           value="<?php echo htmlspecialchars($category['Name']); ?>"
                           class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2" for="description">Description</label>
                    <textarea id="description" name="description" rows="3"
                            class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo htmlspecialchars($category['Description']); ?></textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>