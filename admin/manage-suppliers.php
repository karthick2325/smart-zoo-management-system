<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

/* ADD SUPPLIER */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['supplier_name']);
    $phone   = trim($_POST['phone']);
    $email   = trim($_POST['email']);
    $address = trim($_POST['address']);

    if ($name !== '') {
        $stmt = $conn->prepare("
            INSERT INTO suppliers (supplier_name, phone, email, address)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("ssss", $name, $phone, $email, $address);
        $stmt->execute();
    }

    header("Location: manage-suppliers.php");
    exit();
}

/* FETCH SUPPLIERS */
$suppliers = $conn->query("SELECT * FROM suppliers ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Suppliers</title>
<link rel="stylesheet" href="../css/manage-suppliers.css">
</head>
<body>

<div class="page">

<h2>Manage Suppliers</h2>

<!-- ADD SUPPLIER -->
<form method="post" class="add-form">
    <input type="text" name="supplier_name" placeholder="Supplier Name" required>
    <input type="text" name="phone" placeholder="Phone">
    <input type="email" name="email" placeholder="Email">
    <textarea name="address" placeholder="Address"></textarea>
    <button type="submit">Add Supplier</button>
</form>

<!-- SUPPLIER LIST -->
<table>
<tr>
    <th>Name</th>
    <th>Phone</th>
    <th>Email</th>
    <th>Address</th>
    <th>Action</th>
</tr>

<?php if ($suppliers->num_rows == 0): ?>
<tr>
    <td colspan="5">No suppliers added yet.</td>
</tr>
<?php endif; ?>

<?php while ($s = $suppliers->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($s['supplier_name']); ?></td>
    <td><?= htmlspecialchars($s['phone']); ?></td>
    <td><?= htmlspecialchars($s['email']); ?></td>
    <td><?= htmlspecialchars($s['address']); ?></td>
    <td>
        <a class="delete"
           onclick="return confirm('Delete this supplier?')"
           href="delete-supplier.php?id=<?= $s['id']; ?>">
           Delete
        </a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<div class="back">
    <button onclick="location.href='food-stock-management-dashboard.php'">
        ← Back to Dashboard
    </button>
</div>

</div>
</body>
</html>
