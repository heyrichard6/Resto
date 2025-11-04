<?php
require_once 'auth.php';


require_once 'db.php';
$conn = new mysqli($servername, 'root', '', $dbname);
$stats = [
    'customers' => 0,
    'employees' => 0,
    'categories' => 0,
    'menuitems' => 0,
    'tables' => 0,
    'orders' => 0,
];
if (!$conn->connect_error) {
    $res = $conn->query('SELECT COUNT(*) as c FROM customers'); if ($res) { $r = $res->fetch_assoc(); $stats['customers'] = (int)$r['c']; }
    $res = $conn->query('SELECT COUNT(*) as c FROM employees'); if ($res) { $r = $res->fetch_assoc(); $stats['employees'] = (int)$r['c']; }
    $res = $conn->query('SELECT COUNT(*) as c FROM categories'); if ($res) { $r = $res->fetch_assoc(); $stats['categories'] = (int)$r['c']; }
    $res = $conn->query('SELECT COUNT(*) as c FROM menuitems'); if ($res) { $r = $res->fetch_assoc(); $stats['menuitems'] = (int)$r['c']; }
    $res = $conn->query('SELECT COUNT(*) as c FROM tables'); if ($res) { $r = $res->fetch_assoc(); $stats['tables'] = (int)$r['c']; }
    $res = $conn->query('SELECT COUNT(*) as c FROM orders'); if ($res) { $r = $res->fetch_assoc(); $stats['orders'] = (int)$r['c']; }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Restaurant Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 text-gray-800">


    <header class="bg-gradient-to-r from-orange-600 to-orange-500 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="index.php" class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center text-white font-bold text-lg">R</div>
                <div>
                    <h1 class="text-xl font-semibold">Resto</h1>
                    <p class="text-xs opacity-90">Restaurant Management</p>
                </div>
            </a>

            <div class="hidden lg:flex items-center gap-6">
                <a href="orders_add.php" class="bg-white text-orange-600 px-4 py-2 rounded shadow-sm hover:opacity-95 text-sm">+ New Order</a>
                <nav class="flex items-center space-x-4 text-sm opacity-90">
                    <a href="orders_list.php" class="hover:underline">Orders</a>
                    <a href="menuitems_list.php" class="hover:underline">Menu</a>
                    <a href="tables_list.php" class="hover:underline">Tables</a>
                    <a href="customers_list.php" class="hover:underline">Customers</a>
                    <a href="employees_list.php" class="hover:underline">Employees</a>
                    <a href="register.php" class="text-sm bg-white/20 px-3 py-1 rounded hover:bg-white/30">Register</a>
                </nav>
            </div>

            <div class="flex items-center gap-4">
                <?php if (!empty($_SESSION['admin_name'])): ?>
                    <div class="hidden md:flex items-center gap-3 bg-white/10 px-3 py-2 rounded">
                        <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">👤</div>
                        <div class="text-sm">Hi, <span class="font-semibold"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></span></div>
                    </div>
                <?php endif; ?>
                <div class="hidden md:flex items-center gap-3">
                    <a href="logout.php" class="text-sm bg-white/20 px-3 py-1 rounded hover:bg-white/30 text-red-50">Logout</a>
                </div>
                <button id="mobileMenuBtn" class="lg:hidden p-2 rounded bg-white/10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobileNav" class="lg:hidden hidden bg-orange-50 text-orange-700">
            <div class="px-4 py-3 space-y-2">
                <a href="orders_add.php" class="block">New Order</a>
                <a href="orders_list.php" class="block">Orders</a>
                <a href="menuitems_list.php" class="block">Menu</a>
                <a href="tables_list.php" class="block">Tables</a>
                <a href="customers_list.php" class="block">Customers</a>
                <a href="logout.php" class="block text-red-600">Logout</a>
            </div>
        </div>
    </header>


    <main class="max-w-7xl mx-auto px-6 py-12">

        <section class="mb-10 bg-white rounded-2xl shadow-sm p-8 lg:p-10 grid grid-cols-1 lg:grid-cols-3 gap-6 items-center">
            <div class="lg:col-span-2">
                <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-900">Managing your restaurant has never been this easy.</h2>
                <p class="mt-3 text-gray-600 max-w-2xl">Smart restaurant management made simple: track orders, tables, staff, and more in real time.</p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="orders_add.php" class="inline-flex items-center gap-2 bg-orange-600 text-white px-4 py-2 rounded-lg shadow">+ New Order</a>
                    <a href="orders_list.php" class="inline-flex items-center gap-2 bg-white border border-gray-200 px-4 py-2 rounded-lg">View Orders</a>
                    <a href="menuitems_list.php" class="inline-flex items-center gap-2 bg-white border border-gray-200 px-4 py-2 rounded-lg">Menu Items</a>
                </div>
            </div>

            <div class="hidden lg:block">
                <div class="w-full h-36 bg-gradient-to-br from-orange-50 to-white rounded-lg flex items-center justify-center border border-gray-100">
                    <img src="images/heyy.jpg" alt="Restaurant" class="object-cover rounded-lg w-full h-full">
                </div>
            </div>
        </section>


        <section class="mb-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl shadow p-6 flex items-start gap-4 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center text-xl">👥</div>
                    <div>
                        <div class="text-xs text-gray-500">Customers</div>
                        <div class="text-2xl font-bold" data-count-target="<?php echo $stats['customers']; ?>">0</div>
                        <a href="customers_list.php" class="text-xs text-orange-500 mt-1 inline-block">Manage</a>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow p-6 flex items-start gap-4 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center text-xl">🧑‍🍳</div>
                    <div>
                        <div class="text-xs text-gray-500">Employees</div>
                        <div class="text-2xl font-bold" data-count-target="<?php echo $stats['employees']; ?>">0</div>
                        <a href="employees_list.php" class="text-xs text-orange-500 mt-1 inline-block">Manage</a>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow p-6 flex items-start gap-4 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center text-xl">🍽️</div>
                    <div>
                        <div class="text-xs text-gray-500">Menu Items</div>
                        <div class="text-2xl font-bold" data-count-target="<?php echo $stats['menuitems']; ?>">0</div>
                        <a href="menuitems_list.php" class="text-xs text-orange-500 mt-1 inline-block">Manage</a>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow p-6 flex items-start gap-4 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center text-xl">📚</div>
                    <div>
                        <div class="text-xs text-gray-500">Categories</div>
                        <div class="text-2xl font-bold" data-count-target="<?php echo $stats['categories']; ?>">0</div>
                        <a href="categories_list.php" class="text-xs text-orange-500 mt-1 inline-block">Manage</a>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow p-6 flex items-start gap-4 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center text-xl">🪑</div>
                    <div>
                        <div class="text-xs text-gray-500">Tables</div>
                        <div class="text-2xl font-bold" data-count-target="<?php echo $stats['tables']; ?>">0</div>
                        <a href="tables_list.php" class="text-xs text-orange-500 mt-1 inline-block">Manage</a>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow p-6 flex items-start gap-4 hover:shadow-md transition">
                    <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center text-xl">🧾</div>
                    <div>
                        <div class="text-xs text-gray-500">Orders</div>
                        <div class="text-2xl font-bold" data-count-target="<?php echo $stats['orders']; ?>">0</div>
                        <a href="orders_list.php" class="text-xs text-orange-500 mt-1 inline-block">Manage</a>
                    </div>
                </div>
            </div>
        </section>

    <footer class="bg-white border-t mt-10">
        <div class="max-w-6xl mx-auto px-4 py-6 flex flex-col md:flex-row justify-between items-center text-sm text-gray-600">
            <div> <?php echo date('Y'); ?> Seize your moment.</div>
            <div class="mt-3 md:mt-0">
                <a href="#" class="hover:text-orange-500 mx-2">Privacy</a>
                <a href="#" class="hover:text-orange-500 mx-2">Terms</a>
            </div>
        </div>
    </footer>

    <script>

        document.getElementById('mobileMenuBtn').addEventListener('click', function () {
            var nav = document.getElementById('mobileNav');
            nav.classList.toggle('hidden');
        });
    </script>
    <script src="assets/app.js"></script>
</body>
</html>