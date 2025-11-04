<?php
require_once 'auth.php';
require_once 'db.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    $name = trim($_POST['name']);
    $role = trim($_POST['role']);
    $contact = trim($_POST['contact']);

    if ($name === '') {
        $error = 'Name is required';
    } else {
        $conn = new mysqli($servername, 'root', '', $dbname);
        if ($conn->connect_error) {
            die('Connection failed: ' . $conn->connect_error);
        }

    }
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Add Employee</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center">
    <div class="w-full max-w-md bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4">Add Employee</h2>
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
                <label class="block text-sm font-medium">Role</label>
                <input name="role" class="mt-1 block w-full border rounded p-2">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Contact</label>
                <input name="contact" class="mt-1 block w-full border rounded p-2">
            </div>
            <div class="flex items-center justify-between">
                <button class="bg-orange-500 text-white px-4 py-2 rounded" type="submit">Add Employee</button>
                <a class="text-sm text-gray-600 hover:text-orange-500" href="employees_list.php">View Employees</a>
            </div>
        </form>
    </div>
</body>
</html>