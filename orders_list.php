<?php
require_once 'auth.php';
require_once 'db.php';

$conn = new mysqli($servername,'root','',$dbname);
if ($conn->connect_error) die('Connection failed: '.$conn->connect_error);

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['delete'])){
    $id = (int)$_POST['id'];
    $stmt = $conn->prepare('DELETE FROM orders WHERE OrderID = ?');
    $stmt->bind_param('i',$id);
    $stmt->execute();
    $stmt->close();
}

$result = $conn->query("SELECT o.*, c.Name as CustomerName, e.Name as EmployeeName, t.Number as TableNumber, 
                                GROUP_CONCAT(CONCAT(mi.Name, ' (x', od.Quantity, ')') SEPARATOR ', ') as Items
                                FROM orders o
                                LEFT JOIN customers c ON o.CustomerID=c.CustomerID
                                LEFT JOIN employees e ON o.EmployeeID=e.EmployeeID
                                LEFT JOIN tables t ON o.TableID=t.TableID
                                LEFT JOIN orderdetails od ON od.OrderID = o.OrderID
                                LEFT JOIN menuitems mi ON od.ItemID = mi.ItemID
                                GROUP BY o.OrderID");
$rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$conn->close();
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Orders</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 p-6">
<div class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Orders</h1>
        <div class="space-x-2">
            <a href="orders_add.php" class="bg-green-500 text-white px-3 py-2 rounded">Create Order</a>
            <a href="index.php" class="bg-gray-200 px-3 py-2 rounded">Dashboard</a>
        </div>
    </div>

    <div class="bg-white rounded shadow overflow-auto">
        <table class="w-full table-auto">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Table</th>
                    <th class="p-3 text-left">Items</th>
                    <th class="p-3 text-left">Customer</th>
                    <th class="p-3 text-left">Employee</th>
                    <th class="p-3 text-left">OrderDate</th>
                    <th class="p-3 text-left">Total</th>
                    <th class="p-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)): ?>
                    <tr><td class="p-3" colspan="8">No orders yet.</td></tr>
                <?php else: ?>
                    <?php foreach($rows as $r): ?>
                    <tr class="border-t">
                        <td class="p-3"><?php echo $r['OrderID']; ?></td>
                        <td class="p-3">Table <?php echo $r['TableNumber'] ? htmlspecialchars($r['TableNumber']) : 'N/A'; ?></td>
                        <td class="p-3 text-sm text-gray-700"><?php echo $r['Items'] ? htmlspecialchars($r['Items']) : '—'; ?></td>
                        <td class="p-3"><?php echo htmlspecialchars($r['CustomerName'] ?: 'N/A'); ?></td>
                        <td class="p-3"><?php echo htmlspecialchars($r['EmployeeName'] ?: 'N/A'); ?></td>
                        <td class="p-3"><?php echo $r['OrderDate']; ?></td>
                        <td class="p-3">₱<?php echo number_format($r['TotalAmount'], 2); ?></td>
                        <td class="p-3">
                            <a href="orders_edit.php?id=<?php echo $r['OrderID']; ?>" class="text-yellow-600 mr-3">Edit</a>
                            <form method="post" class="inline" onsubmit="return confirm('Delete this order?');">
                                <input type="hidden" name="id" value="<?php echo $r['OrderID']; ?>">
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