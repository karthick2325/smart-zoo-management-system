<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $item_name = trim($_POST['item_name']);
    $quantity  = (int)$_POST['quantity'];
    $price     = (float)$_POST['price'];

    if ($item_name === '') {
        $message = "Item name is required.";
    } else {

        /* IMAGE UPLOAD */
        $imagePath = "../images/food/default_food.png";

        if (!empty($_FILES['image']['name'])) {
            $targetDir = "../images/food/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }

            $safeName = preg_replace("/[^a-zA-Z0-9._-]/", "_", $_FILES['image']['name']);
            $fileName = time() . "_" . $safeName;
            $targetFile = $targetDir . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                $imagePath = $targetFile;
            }
        }

        /* INSERT */
        $stmt = $conn->prepare("
            INSERT INTO food_stock (item_name, quantity, price, image)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->bind_param("sids", $item_name, $quantity, $price, $imagePath);

        if ($stmt->execute()) {
            header("Location: food-stock-management-dashboard.php");
            exit();
        } else {
            $message = "Failed to add food item.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Food Item</title>
<link rel="stylesheet" href="../css/add-food-item.css">
</head>
<body>

<div class="container">
<h2>Add Food Item</h2>

<?php if ($message): ?>
<p class="error"><?= htmlspecialchars($message); ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">

<label>Item Name</label>
<input type="text" name="item_name" required>

<label>Quantity</label>
<input type="number" name="quantity" min="0" required>

<label>Price per Unit (₹)</label>
<input type="number" name="price" step="0.01" min="0" required>

<label>Item Image</label>
<input type="file" name="image" accept="image/*">

<button type="submit">Add Item</button>

<button type="button" class="back"
onclick="location.href='food-stock-management-dashboard.php'">
← Back
</button>

</form>
</div>

</body>
</html>
