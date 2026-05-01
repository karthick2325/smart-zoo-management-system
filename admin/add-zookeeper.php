<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN'){
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

$msg = "";

/* ================= ADD STAFF ================= */
if(isset($_POST['save_zookeeper'])){

    $name   = mysqli_real_escape_string($conn, $_POST['name']);
    $role   = mysqli_real_escape_string($conn, $_POST['role']); // <-- FIXED
    $phone  = mysqli_real_escape_string($conn, $_POST['phone']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    /* CHECK IF EMAIL EXISTS */
    $table = ($role == "VET_DOCTOR") ? "veterinary_doctors" : "zookeepers";

    $checkEmail = mysqli_query($conn, "SELECT id FROM $table WHERE email='$email'");

    if(mysqli_num_rows($checkEmail) > 0){
        $msg = "Email already exists!";
    } 
    else {

        /* IMAGE UPLOAD */
        $imagePath = "../images/staff/default.png";

        if(!empty($_FILES['image']['name'])){
            $imgName = time() . "_" . $_FILES['image']['name'];
            $tmp     = $_FILES['image']['tmp_name'];
            $folder  = "../images/staff/" . $imgName;

            if(move_uploaded_file($tmp, $folder)){
                $imagePath = $folder;
            }
        }

        /* INSERT BASED ON ROLE */
        if($role == "VET_DOCTOR"){

            $insert = mysqli_query($conn,"
                INSERT INTO veterinary_doctors 
                (name, phone, image, status, email, password)
                VALUES 
                ('$name','$phone','$imagePath','$status','$email','$password')
            ");

        } else {

            $insert = mysqli_query($conn,"
                INSERT INTO zookeepers 
                (name, phone, image, status, email, password)
                VALUES 
                ('$name','$phone','$imagePath','$status','$email','$password')
            ");
        }

        if($insert){
            $msg = "$role added successfully!";
        } else {
            $msg = "Failed to add staff.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Staff</title>
<link rel="stylesheet" href="../css/add-zookeeper.css">
</head>
<body>

<div class="add-container">

    <h2>➕ Add Staff</h2>

    <?php if($msg!=""){ ?>
        <p class="msg"><?= $msg ?></p>
    <?php } ?>

    <form method="post" enctype="multipart/form-data">

        <label>Name</label>
        <input type="text" name="name" required>

        <!-- 🔹 UPDATED DROPDOWN SECTION -->
        <label>Staff Role</label>
<select name="role" required>
    <option value="ZOO_KEEPER">Zookeeper</option>
    <option value="VET_DOCTOR">Veterinary Doctor</option>
</select>


        <label>Phone Number</label>
        <input type="text" name="phone" required>

        <label>Status</label>
        <select name="status" required>
            <option value="ON DUTY">ON DUTY</option>
            <option value="OFF DUTY">OFF DUTY</option>
            <option value="ON LEAVE">ON LEAVE</option>
        </select>

        <label>Email (Login ID)</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Photo (optional)</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit" name="save_zookeeper">
            Save Staff
        </button>

        <a href="zookeepers-management-dashboard.php" class="back-btn">
            ← Back to Dashboard
        </a>

    </form>

</div>

</body>
</html>
