<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

/* SYSTEM THRESHOLD */
$SYSTEM_THRESHOLD = $SYSTEM_THRESHOLD ?? 5;

/* FETCH LOW STOCK ITEMS */
$lowStock = $conn->query("
    SELECT id, item_name, quantity, price
    FROM food_stock
    WHERE quantity < $SYSTEM_THRESHOLD
    ORDER BY quantity ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Generate Orders</title>
<link rel="stylesheet" href="../css/generate-orders.css">
</head>
<body>

<div class="page">

<h2>Generate Food Orders</h2>

<?php if ($lowStock->num_rows == 0): ?>
    <p class="empty">All food items are sufficiently stocked 👍</p>
<?php else: ?>

<table>
<tr>
    <th>Item Name</th>
    <th>Current Stock</th>
    <th>Minimum Required</th>
    <th>Order Quantity</th>
</tr>

<?php while ($f = $lowStock->fetch_assoc()): 
    $orderQty = $SYSTEM_THRESHOLD - $f['quantity'];
?>
<tr>
    <td><?= htmlspecialchars($f['item_name']); ?></td>
    <td><?= (int)$f['quantity']; ?></td>
    <td><?= $SYSTEM_THRESHOLD; ?></td>
    <td><b><?= $orderQty; ?></b></td>
</tr>
<?php endwhile; ?>

</table>

<?php endif; ?>

<div class="actions">
    <button onclick="window.print()">Print Order</button>
    <button onclick="location.href='food-stock-management-dashboard.php'">
        ← Back to Dashboard
    </button>
</div>

</div>

</body>
</html>
