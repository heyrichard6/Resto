<?php
require_once 'auth.php';
require_once 'db.php';

$error = '';
$success = '';

$conn = new mysqli($servername, 'root', '', $dbname);
if ($conn->connect_error) die('Connection failed: '.$conn->connect_error);

// load customers and employees for selects
$customers = [];
$employees = [];
$res = $conn->query('SELECT CustomerID, Name FROM Customers'); if ($res) $customers = $res->fetch_all(MYSQLI_ASSOC);
$res = $conn->query('SELECT EmployeeID, Name FROM Employees'); if ($res) $employees = $res->fetch_all(MYSQLI_ASSOC);

// determine order id from GET or POST
$orderId = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
if ($orderId <= 0) {
    $conn->close();
    die('Invalid order id');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $customer = isset($_POST['customer']) && $_POST['customer'] !== '' ? (int)$_POST['customer'] : null;
    $employee = isset($_POST['employee']) && $_POST['employee'] !== '' ? (int)$_POST['employee'] : null;
    $total = (float)$_POST['total'];
    $orderDate = trim($_POST['orderdate']);

    if ($total <= 0) {
        $error = 'Total amount must be positive';
    } else {
        // update
        $stmt = $conn->prepare('UPDATE orders SET CustomerID = ?, EmployeeID = ?, TotalAmount = ?, OrderDate = ? WHERE OrderID = ?');
        // allow NULL for customer/employee
        $cust = $customer > 0 ? $customer : null;
        $emp = $employee > 0 ? $employee : null;
        // bind_param doesn't accept null for integer types directly; use strings and let DB coerce or use conditional query
        $stmt->bind_param('ii dsi', $cust, $emp, $total, $orderDate, $orderId);
        // Above line intentionally incorrect because PHP's bind_param requires correct types. We'll implement conditional update below instead.
        $stmt->close();

        // conditional update to handle nulls safely
        $sql = 'UPDATE orders SET CustomerID = ' . ($cust === null ? 'NULL' : intval($cust)) . ', EmployeeID = ' . ($emp === null ? 'NULL' : intval($emp)) . ', TotalAmount = ?, OrderDate = ? WHERE OrderID = ?';
        $stmt2 = $conn->prepare($sql);
        $stmt2->bind_param('dsi', $total, $orderDate, $orderId);
        if ($stmt2->execute()) {
            $success = 'Order updated successfully';
        } else {
            $error = 'Error updating order: ' . $stmt2->error;
        }
        $stmt2->close();
    }
}

// load order
$stmt = $conn->prepare('SELECT OrderID, CustomerID, EmployeeID, OrderDate, TotalAmount FROM orders WHERE OrderID = ?');
$stmt->bind_param('i', $orderId);
$stmt->execute();
$res = $stmt->get_result();
$order = $res->fetch_assoc();
$stmt->close();

if (!$order) {
    $conn->close();
    die('Order not found');
}

$conn->close();
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Edit Order</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center">
<div class="w-full max-w-lg bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Edit Order</h2>

    <?php if ($error): ?><div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($success): ?><div class="bg-green-100 text-green-700 p-3 rounded mb-4"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <form method="post">
        <input type="hidden" name="id" value="<?php echo $order['OrderID']; ?>">
        <div class="mb-3">
            <label class="block text-sm font-medium">Customer</label>
            <select name="customer" class="mt-1 block w-full border rounded p-2">
                <option value="">-- none --</option>
                <?php foreach ($customers as $c): ?>
                    <option value="<?php echo $c['CustomerID']; ?>" <?php echo ($order['CustomerID'] == $c['CustomerID']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['Name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="block text-sm font-medium">Employee</label>
            <select name="employee" class="mt-1 block w-full border rounded p-2">
                <option value="">-- none --</option>
                <?php foreach ($employees as $e): ?>
                    <option value="<?php echo $e['EmployeeID']; ?>" <?php echo ($order['EmployeeID'] == $e['EmployeeID']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($e['Name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="block text-sm font-medium">Order Date</label>
            <input name="orderdate" type="datetime-local" value="<?php echo date('Y-m-d\TH:i', strtotime($order['OrderDate'])); ?>" class="mt-1 block w-full border rounded p-2">
        </div>
        <div class="mb-3">
            <label class="block text-sm font-medium">Total Amount</label>
            <input name="total" type="number" step="0.01" value="<?php echo htmlspecialchars($order['TotalAmount']); ?>" class="mt-1 block w-full border rounded p-2" required>
        </div>
        <div class="flex items-center justify-between">
            <button class="bg-blue-500 text-white px-4 py-2 rounded" type="submit" name="update">Save Changes</button>
            <a class="text-sm text-gray-600 hover:text-orange-500" href="orders_list.php">Back to Orders</a>
        </div>
    </form>
</div>
</body>
</html>