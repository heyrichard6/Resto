<?php
require_once 'auth.php';
require_once 'db.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    $number = (int)$_POST['number'];
    $capacity = (int)$_POST['capacity'];
    $status = trim($_POST['status']);

    if ($number <= 0 || $capacity <= 0) {
        $error = 'Number and capacity must be positive';
    } else {
        $conn = new mysqli($servername, 'root', '', $dbname);
        if ($conn->connect_error) {
            die('Connection failed: ' . $conn->connect_error);
        }

        $conn->query("CREATE TABLE IF NOT EXISTS tables (
            TableID INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            Number INT NOT NULL UNIQUE,
            Capacity INT NOT NULL,
            Status VARCHAR(20)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        $stmt = $conn->prepare("INSERT INTO tables (`Number`, Capacity, Status) VALUES (?, ?, ?)");
        $stmt->bind_param('iis', $number, $capacity, $status);
        if ($stmt->execute()) {
            $success = 'Table added successfully';
        } else {
            $error = 'Error: ' . $stmt->error;
        }
        $stmt->close();
        $conn->close();
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Add Table</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center">
    <div class="w-full max-w-md bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4">Add Table</h2>
        <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="block text-sm font-medium">Number</label>
                <input name="number" type="number" class="mt-1 block w-full border rounded p-2" required>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Capacity</label>
                <input name="capacity" type="number" class="mt-1 block w-full border rounded p-2" required>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Status</label>
                <input name="status" class="mt-1 block w-full border rounded p-2" placeholder="Available / Occupied / Reserved">
            </div>
            <div class="flex items-center justify-between">
                <button class="bg-orange-500 text-white px-4 py-2 rounded" type="submit">Add Table</button>
                <a class="text-sm text-gray-600 hover:text-orange-500" href="tables_list.php">View Tables</a>
            </div>
        </form>
    </div>
</body>
</html>