<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN'){
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

$message = "";

/* ===================== HANDLE FORM ===================== */
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $area_name = trim($_POST['area_name']);

    if($area_name == ""){
        $message = "Area name is required";
    } else {

        /* IMAGE UPLOAD */
        $imagePath = "../images/areas/default_area.jpg";

        if(!empty($_FILES['image']['name'])){
            $dir = "../images/areas/";
            if(!is_dir($dir)){
                mkdir($dir, 0777, true);
            }

            $fileName = time()."_".basename($_FILES['image']['name']);
            $target = $dir.$fileName;

            if(move_uploaded_file($_FILES['image']['tmp_name'], $target)){
                $imagePath = $target;
            }
        }

        /* INSERT AREA */
        $stmt = $conn->prepare("
            INSERT INTO zoo_areas (area_name, image)
            VALUES (?, ?)
        ");

        $stmt->bind_param("ss", $area_name, $imagePath);

        if($stmt->execute()){
            header("Location: zoo-area-cage-dashboard.php");
            exit();
        } else {
            $message = "Failed to add zoo area";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Zoo Area</title>
<link rel="stylesheet" href="../css/add-area.css">
</head>
<body>

<div class="container">

<h2>Add Zoo Area</h2>

<?php if($message): ?>
    <p class="error"><?= htmlspecialchars($message); ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">

    <!-- ✅ DEFAULT (STATIC) AREA LIST -->
    <label>Area Name</label>
    <select name="area_name" required>
        <option value="">-- Select Area --</option>
        <option value="African Savannah">African Savannah</option>
        <option value="Gorilla Habitat">Gorilla Habitat</option>
        <option value="Elephant Enclosure">Elephant Enclosure</option>
        <option value="Reptile House">Reptile House</option>
        <option value="Bird Aviary">Bird Aviary</option>
        <option value="Aquatic Zone">Aquatic Zone</option>
        <option value="Big Cats Zone">Big Cats Zone</option>
        <option value="Petting Zoo">Petting Zoo</option>
    </select>

    <label>Area Image (optional)</label>
    <input type="file" name="image" accept="image/*">

    <button type="submit">Add Area</button>

    <button type="button" class="back"
        onclick="location.href='zoo-area-cage-dashboard.php'">
        ← Back
    </button>

</form>

</div>

</body>
</html>
