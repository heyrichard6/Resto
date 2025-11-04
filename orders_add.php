<?php
require_once 'auth.php';
require_once 'db.php';

$error=''; $success='';

$conn = new mysqli($servername,'root','',$dbname);
if ($conn->connect_error) die('Connection failed: '.$conn->connect_error);

// load tables, menu items, customers and employees for select
$tables = $conn->query('SELECT TableID, Number FROM Tables')->fetch_all(MYSQLI_ASSOC);
$menuitems = $conn->query('SELECT ItemID as MenuItemID, Name, Price FROM MenuItems')->fetch_all(MYSQLI_ASSOC);
$customers = $conn->query('SELECT CustomerID, Name FROM Customers')->fetch_all(MYSQLI_ASSOC);
$employees = $conn->query('SELECT EmployeeID, Name FROM Employees')->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD']==='POST'){
    $customer = isset($_POST['customer']) ? (int)$_POST['customer'] : null;
    $employee = isset($_POST['employee']) ? (int)$_POST['employee'] : null;
    $table = isset($_POST['table']) ? (int)$_POST['table'] : null;
    $menuItems = isset($_POST['menu_items']) ? $_POST['menu_items'] : [];
    $quantities = isset($_POST['quantities']) ? $_POST['quantities'] : [];
    
    if (empty($menuItems)) {
        $error = 'Please select at least one menu item';
    } else {
        $conn->begin_transaction();
        try {
            // Calculate total amount
            $total = 0;
            foreach ($menuItems as $index => $menuItemId) {
                $quantity = (int)($quantities[$index] ?? 1);
                $menuItem = array_filter($menuitems, function($item) use ($menuItemId) {
                    return $item['MenuItemID'] == $menuItemId;
                });
                $menuItem = reset($menuItem);
                $total += $menuItem['Price'] * $quantity;
            }

            // Create order
            $stmt = $conn->prepare('INSERT INTO orders (CustomerID, EmployeeID, TableID, TotalAmount) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('iiid', $customer, $employee, $table, $total);
            
            if ($stmt->execute()) {
                $orderId = $conn->insert_id;
                
                // Insert order details
                $orderStmt = $conn->prepare('INSERT INTO orderdetails (OrderID, ItemID, Quantity, Price) VALUES (?, ?, ?, ?)');
                
                foreach ($menuItems as $index => $menuItemId) {
                    $quantity = (int)($quantities[$index] ?? 1);
                    $menuItem = array_filter($menuitems, function($item) use ($menuItemId) {
                        return $item['MenuItemID'] == $menuItemId;
                    });
                    $menuItem = reset($menuItem);
                    $unitPrice = $menuItem['Price'];
                    
                    $orderStmt->bind_param('iiid', $orderId, $menuItemId, $quantity, $unitPrice);
                    $orderStmt->execute();
                }
                
                $orderStmt->close();
                $conn->commit();
                $success = 'Order created successfully';
            } else {
                $stmt->close();
                throw new Exception($stmt->error);
            }
        } catch (Exception $e) {
            $conn->rollback();
            $error = 'Error: ' . $e->getMessage();
        }
    }
}

$conn->close();
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Add Order</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center">
<div class="w-full max-w-md bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Create Order</h2>
    <?php if ($error): ?><div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <?php if ($success): ?><div class="bg-green-100 text-green-700 p-3 rounded mb-4"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>

    <form method="post" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Table Number</label>
                <select name="table" class="mt-1 block w-full border rounded p-2" required>
                    <option value="">-- Select Table --</option>
                    <?php foreach($tables as $t): ?>
                        <option value="<?php echo $t['TableID']; ?>">Table <?php echo htmlspecialchars($t['Number']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium">Customer (Optional)</label>
                <select name="customer" class="mt-1 block w-full border rounded p-2">
                    <option value="">-- none --</option>
                    <?php foreach($customers as $c): ?>
                        <option value="<?php echo $c['CustomerID']; ?>"><?php echo htmlspecialchars($c['Name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium">Employee</label>
            <select name="employee" class="mt-1 block w-full border rounded p-2" required>
                <option value="">-- Select Employee --</option>
                <?php foreach($employees as $e): ?>
                    <option value="<?php echo $e['EmployeeID']; ?>"><?php echo htmlspecialchars($e['Name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div id="orderItems" class="space-y-4">
            <div class="border p-4 rounded">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Menu Item</label>
                        <select name="menu_items[]" class="mt-1 block w-full border rounded p-2" required>
                            <option value="">-- Select Item --</option>
                            <?php foreach($menuitems as $item): ?>
                                <option value="<?php echo $item['MenuItemID']; ?>" 
                                        data-price="<?php echo $item['Price']; ?>">
                                    <?php echo htmlspecialchars($item['Name']); ?> 
                                    (₱<?php echo number_format($item['Price'], 2); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Quantity</label>
                        <input type="number" name="quantities[]" value="1" min="1" 
                               class="mt-1 block w-full border rounded p-2" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-center">
            <button type="button" id="addItem" 
                    class="bg-green-500 text-white px-4 py-2 rounded inline-flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Another Item
            </button>
        </div>

        <div class="flex items-center justify-between pt-4 border-t">
            <button class="bg-orange-500 text-white px-6 py-2 rounded hover:bg-orange-600" type="submit">
                Create Order
            </button>
            <a class="text-sm text-gray-600 hover:text-orange-500" href="orders_list.php">View Orders</a>
        </div>
    </form>

    <script>
    document.getElementById('addItem').addEventListener('click', function() {
        const container = document.getElementById('orderItems');
        const template = container.children[0].cloneNode(true);
        
        // Clear the values in the cloned element
        template.querySelectorAll('select, input').forEach(input => {
            if (input.type === 'number') {
                input.value = '1';
            } else {
                input.selectedIndex = 0;
            }
        });
        
        container.appendChild(template);
    });
    </script>
</div>
</body>
</html>