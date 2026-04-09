<?php
session_start();
require 'db.php';

if ($_SESSION['role'] != 'Restaurant Owner') {
    header("Location: login.php");
    exit();
}

$my_restaurant_id = 1;

$stmt_revenue = $pdo->prepare("SELECT SUM(total_amount) as daily_total FROM asm_orders WHERE restaurant_id = ? AND status = 'delivered'");
$stmt_revenue->execute([$my_restaurant_id]);
$revenue = $stmt_revenue->fetch();

$stmt_menu = $pdo->prepare("SELECT * FROM asm_menuitem WHERE restaurant_id = ?");
$stmt_menu->execute([$my_restaurant_id]);
$my_menu = $stmt_menu->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Merchant Dashboard - Foodies</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <h3>Merchant Admin</h3>
            <ul>
                <li><a href="#">Dashboard</a></li>
                <li><a href="#">Orders</a></li>
                <li><a href="add_item.php">Menu Management</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </aside>

        <main class="content">
            <h2>Restaurant Owner Dashboard</h2>
            
            <div class="stats-row">
                <div class="stat-card">
                    <h3>Daily Revenue</h3>
                    <p class="amt"><?php echo number_format($revenue['daily_total'] ?? 0); ?> VND</p>
                </div>
                <div class="stat-card">
                    <h3>Total Orders</h3>
                    <p class="amt">106</p>
                </div>
            </div>

            <h3>My Menu</h3>
            <table>
                <thead>
                    <tr>
                        <th>Dish Name</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($my_menu as $item): ?>
                    <tr>
                        <td><?php echo $item['name']; ?></td>
                        <td><?php echo number_format($item['price']); ?> VND</td>
                        <td>
                            <span class="badge <?php echo $item['status']; ?>">
                                <?php echo ucfirst($item['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="toggle_status.php?id=<?php echo $item['menu_item_id']; ?>">Toggle Status</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>