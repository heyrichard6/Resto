<?php
require_once 'auth.php';
require_once 'db.php';

$error = '';
$success = '';

$conn = new mysqli($servername, 'root', '', $dbname);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}


$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
if ($id <= 0) {
    $conn->close();
    die('Invalid table id');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $number = (int)$_POST['number'];
    $capacity = (int)$_POST['capacity'];
    $status = trim($_POST['status']);

    if ($number <= 0 || $capacity <= 0) {
        $error = 'Number and capacity must be positive integers';
    } else {
        $stmt = $conn->prepare('UPDATE tables SET `Number` = ?, Capacity = ?, `Status` = ? WHERE TableID = ?');
        $stmt->bind_param('iisi', $number, $capacity, $status, $id);
        if ($stmt->execute()) {
            $success = 'Table updated successfully';
        } else {
            $error = 'Error updating table: ' . $stmt->error;
        }
        $stmt->close();
    }
}


$stmt = $conn->prepare('SELECT TableID, `Number`, Capacity, `Status` FROM tables WHERE TableID = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$table = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!$table) die('Table not found');
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Edit Table</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center">
<div class="w-full max-w-md bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Edit Table</h2>
    <?php if ($error): ?><div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($success): ?><div class="bg-green-100 text-green-700 p-3 rounded mb-4"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <form method="post">
        <input type="hidden" name="id" value="<?php echo $table['TableID']; ?>">
        <div class="mb-3">
            <label class="block text-sm font-medium">Number</label>
            <input name="number" type="number" value="<?php echo htmlspecialchars($table['Number']); ?>" class="mt-1 block w-full border rounded p-2" required>
        </div>
        <div class="mb-3">
            <label class="block text-sm font-medium">Capacity</label>
            <input name="capacity" type="number" value="<?php echo htmlspecialchars($table['Capacity']); ?>" class="mt-1 block w-full border rounded p-2" required>
        </div>
        <div class="mb-3">
            <label class="block text-sm font-medium">Status</label>
            <input name="status" value="<?php echo htmlspecialchars($table['Status']); ?>" class="mt-1 block w-full border rounded p-2" placeholder="Available / Occupied / Reserved">
        </div>
        <div class="flex items-center justify-between">
            <button class="bg-blue-500 text-white px-4 py-2 rounded" type="submit" name="update">Save Changes</button>
            <a class="text-sm text-gray-600 hover:text-orange-500" href="tables_list.php">Back to Tables</a>
        </div>
    </form>
</div>
</body>
</html>