<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

/* ===================== SYSTEM CONFIG ===================== */
$SYSTEM_THRESHOLD = $SYSTEM_THRESHOLD ?? 5;

/* ===================== DASHBOARD COUNTS ===================== */

// Total items in stock
$totalItems = $conn->query("
    SELECT COUNT(*) AS total 
    FROM food_stock
")->fetch_assoc()['total'] ?? 0;

// Total stock value (price column may exist)
$stockValueResult = $conn->query("
    SELECT IFNULL(SUM(quantity * price),0) AS total 
    FROM food_stock
");
$stockValue = $stockValueResult ? ($stockValueResult->fetch_assoc()['total'] ?? 0) : 0;

// Below threshold items
$belowThreshold = $conn->query("
    SELECT COUNT(*) AS total 
    FROM food_stock
    WHERE quantity < $SYSTEM_THRESHOLD
")->fetch_assoc()['total'] ?? 0;

// Spoiled / wasted items (table not implemented yet)
$wasted = 0;

/* ===================== FOOD INVENTORY ===================== */
$foods = $conn->query("
    SELECT * FROM food_stock
    ORDER BY id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Food Stock Management Dashboard</title>
<link rel="stylesheet" href="../css/food-stock-management-dashboard.css">
</head>
<body>

<div class="dashboard">

<!-- HEADER -->
<div class="header">
    <div class="user">
        <img src="../images/icons/admin.png">
        <div>
            <h4>Welcome, <?= htmlspecialchars($_SESSION['name']); ?></h4>
            <span><?= $_SESSION['role']; ?></span>
        </div>
    </div>
    <h2>FOOD STOCK MANAGEMENT DASHBOARD</h2>
</div>

<!-- STATUS -->
<div class="status-row">

    <div class="status-box">
        <img src="../images/icons/box.png">
        <div>
            <p>Items in Stock</p>
            <h1><?= $totalItems; ?></h1>
        </div>
    </div>

    <div class="status-box">
        <img src="../images/icons/money.png">
        <div>
            <p>Stock Value</p>
            <h1>₹<?= number_format($stockValue); ?></h1>
        </div>
    </div>

    <div class="status-box">
        <img src="../images/icons/warning.png">
        <div>
            <p>Below Threshold</p>
            <h1><?= $belowThreshold; ?></h1>
        </div>
    </div>

    <div class="status-box">
        <img src="../images/icons/trash.png">
        <div>
            <p>Spoiled / Wasted</p>
            <h1><?= $wasted; ?></h1>
        </div>
    </div>

</div>

<!-- ACTIONS -->
<div class="actions">
    <button onclick="location.href='add-food-item.php'">
        <img src="../images/icons/add.png"> Add Item
    </button>

    <button class="notify-btn" onclick="location.href='manage-suppliers.php'">
        <img src="../images/icons/supplier.png"> Manage Suppliers
    </button>

    <button onclick="location.href='generate-orders.php'">
    <img src="../images/icons/order.png"> Generate Orders
</button>

</div>

<!-- INVENTORY -->
<h3 class="section-title">Food Inventory</h3>

<div class="inventory">

<?php if (!$foods || $foods->num_rows == 0): ?>
    <p style="color:white;text-align:center;width:100%;">
        No food items available.
    </p>
<?php endif; ?>

<?php while ($foods && $f = $foods->fetch_assoc()): ?>

<?php
// SAFE FALLBACKS (NO WARNINGS)
$foodName = $f['food_name'] ?? $f['item_name'] ?? ('Food Item #' . $f['id']);
$image    = (!empty($f['image'])) ? $f['image'] : '../images/food/default_food.png';
?>

    <div class="food-card">
        <img src="<?= htmlspecialchars($image); ?>">
        <h4><?= htmlspecialchars($foodName); ?></h4>
        <p>In Stock: <b><?= (int)$f['quantity']; ?></b></p>
        <p>Below Threshold:
            <b><?= ($f['quantity'] < $SYSTEM_THRESHOLD) ? "Yes" : "No"; ?></b>
        </p>
        <button onclick="location.href='food-details.php?id=<?= $f['id']; ?>'">
            VIEW DETAILS
        </button>
        <button 
    onclick="if(confirm('Are you sure you want to delete this item?')) 
    location.href='delete-food-item.php?id=<?= $f['id']; ?>'">
    DELETE
</button>

    </div>

<?php endwhile; ?>

</div>

<!-- BOTTOM BAR -->
<div class="bottom-bar">
    <div onclick="location.href='../admin-dashboard.php'" style="cursor:pointer;">
        <img src="../images/icons/home.png">
        <p>HOME</p>
    </div>
    <div>
        <img src="../images/icons/stock.png">
        <p>STOCK</p>
    </div>
    <div>
        <img src="../images/icons/orders.png">
        <p>ORDERS</p>
    </div>
</div>

</div>

</body>
</html>
