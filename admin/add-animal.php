<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN'){
    header("Location: ../login.html");
    exit();
}

if(isset($_POST['save'])){

    $name     = $_POST['name'];
    $category = $_POST['category'];
    $count    = $_POST['count'];
    $empty    = $_POST['empty'];
    $status   = $_POST['status'];

    /* IMAGE UPLOAD */
    $imageName = time() . "_" . $_FILES['image']['name'];
    $imageTmp  = $_FILES['image']['tmp_name'];
    move_uploaded_file($imageTmp, "../images/animals/" . $imageName);

    /* INSERT */
    $conn->query("
        INSERT INTO animals
        (name, category, total_count, empty_enclosures, image, status)
        VALUES
        ('$name','$category','$count','$empty','$imageName','$status')
    ");

    header("Location: animals-management-dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Animal</title>

<!-- CSS -->
<link rel="stylesheet" href="../css/add-animal.css">
</head>
<body>

<div class="add-animal-container">

    <h2>Add Animal</h2>

    <form method="post" enctype="multipart/form-data">

        <label>Animal Name</label>
        <input type="text" name="name" required>

        <label>Category</label>
        <input type="text" name="category" required>

        <label>Total Count</label>
        <input type="number" name="count" required>

        <label>Empty Enclosures</label>
        <input type="number" name="empty" required>

        <label>Status</label>
        <select name="status">
            <option value="EXHIBIT">On Exhibit</option>
            <option value="QUARANTINE">Quarantine</option>
            <option value="TREATMENT">Treatment</option>
        </select>

        <label>Animal Image</label>
        <input type="file" name="image" accept="image/*" required>

        <button type="submit" name="save">SAVE ANIMAL</button>
    </form>

    <div class="back-link">
        <a href="animals-management-dashboard.php">← Back to Dashboard</a>
    </div>

</div>

</body>
</html>
