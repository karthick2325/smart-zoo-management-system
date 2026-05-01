<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

$SYSTEM_THRESHOLD = $SYSTEM_THRESHOLD ?? 5;

if (!isset($_GET['id'])) {
    die("Invalid Food Item");
}

$foodId = (int)$_GET['id'];

/* FETCH FOOD DETAILS */
$stmt = $conn->prepare("SELECT * FROM food_stock WHERE id = ?");
$stmt->bind_param("i", $foodId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Food item not found");
}

$f = $result->fetch_assoc();

/* SAFE FALLBACKS */
$foodName = $f['food_name'] ?? $f['item_name'] ?? ('Food Item #' . $f['id']);
$image    = (!empty($f['image'])) ? $f['image'] : '../images/food/default_food.png';
$price    = $f['price'] ?? 0;
$quantity = (int)$f['quantity'];
$stockValue = $price * $quantity;
$isLow = ($quantity < $SYSTEM_THRESHOLD);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Food Details</title>
<link rel="stylesheet" href="../css/food-details.css">
</head>
<body>

<div class="details-container">

    <h2>Food Item Details</h2>

    <div class="card">

        <img src="<?= htmlspecialchars($image); ?>" class="food-img">

        <div class="info">
            <h3><?= htmlspecialchars($foodName); ?></h3>

            <p><b>Quantity Available:</b> <?= $quantity; ?></p>
            <p><b>Price per Unit:</b> ₹<?= number_format($price, 2); ?></p>
            <p><b>Total Stock Value:</b> ₹<?= number_format($stockValue, 2); ?></p>

            <p>
                <b>Status:</b>
                <span class="<?= $isLow ? 'low' : 'ok'; ?>">
                    <?= $isLow ? 'Below Threshold' : 'Sufficient Stock'; ?>
                </span>
            </p>

        </div>

    </div>

    <div class="actions">
        <button onclick="location.href='food-stock-management-dashboard.php'">
            ← Back to Dashboard
        </button>

        <button onclick="location.href='edit-food-item.php?id=<?= $foodId; ?>'">
            ✎ Edit Item
        </button>
    </div>

</div>

</body>
</html>
