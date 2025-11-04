<?php
require_once 'auth.php';
require_once 'db.php';

$error = '';
$success = '';

$conn = new mysqli($servername, 'root', '', $dbname);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $name = trim($_POST['name']);
    $role = trim($_POST['role']);
    $contact = trim($_POST['contact']);

    if ($name === '') {
        $error = 'Name is required';
    } else {
        $stmt = $conn->prepare('UPDATE Employees SET Name=?, Role=?, Contact=? WHERE EmployeeID=?');
        $stmt->bind_param('sssi', $name, $role, $contact, $id);
        if ($stmt->execute()) {
            $success = 'Employee updated';
        } else {
            $error = 'Error: ' . $stmt->error;
        }
        $stmt->close();
    }
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare('SELECT * FROM Employees WHERE EmployeeID = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$employee = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Employee</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center">
    <div class="w-full max-w-md bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4">Edit Employee</h2>
        <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if (!$employee): ?>
            <div class="text-red-600">Employee not found</div>
            <a href="employees_list.php" class="text-sm text-gray-600 hover:text-orange-500">Back to list</a>
        <?php else: ?>
        <form method="post">
            <input type="hidden" name="id" value="<?php echo $employee['EmployeeID']; ?>">
            <div class="mb-3">
                <label class="block text-sm font-medium">Name</label>
                <input name="name" value="<?php echo htmlspecialchars($employee['Name']); ?>" class="mt-1 block w-full border rounded p-2" required>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Role</label>
                <input name="role" value="<?php echo htmlspecialchars($employee['Role']); ?>" class="mt-1 block w-full border rounded p-2">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Contact</label>
                <input name="contact" value="<?php echo htmlspecialchars($employee['Contact']); ?>" class="mt-1 block w-full border rounded p-2">
            </div>
            <div class="flex items-center justify-between">
                <button class="bg-blue-500 text-white px-4 py-2 rounded" type="submit" name="update">Update</button>
                <a class="text-sm text-gray-600 hover:text-orange-500" href="employees_list.php">Back to List</a>
            </div>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>