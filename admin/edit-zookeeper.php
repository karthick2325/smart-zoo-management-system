<?php
session_start();
require_once("../config/db.php");

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

/* ================= VALIDATE ID ================= */
if (!isset($_GET['id']) && !isset($_POST['id'])) {
    die("Invalid Request");
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : (int)$_GET['id'];

/* ================= UPDATE ZOOKEEPER ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = trim($_POST['name'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $section = trim($_POST['section'] ?? '');

    if ($name === '' || $phone === '') {
        die("Name and Phone are required");
    }

    /* IMAGE UPLOAD (OPTIONAL) */
    $imageName = null;

    if (!empty($_FILES['image']['name'])) {

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if (!in_array($ext, $allowed)) {
            die("Invalid image format");
        }

        $imageName = "staff_" . time() . "." . $ext;
        $target = "../images/staff/" . $imageName;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            die("Image upload failed");
        }
    }

    /* ================= UPDATE QUERY ================= */
    if ($imageName) {
        $stmt = $conn->prepare("
            UPDATE zookeepers
            SET name=?, phone=?, email=?, section=?, image=?
            WHERE id=?
        ");
        $stmt->bind_param(
            "sssssi",
            $name, $phone, $email, $section, $imageName, $id
        );
    } else {
        $stmt = $conn->prepare("
            UPDATE zookeepers
            SET name=?, phone=?, email=?, section=?
            WHERE id=?
        ");
        $stmt->bind_param(
            "ssssi",
            $name, $phone, $email, $section, $id
        );
    }

    $stmt->execute();

    header("Location: zookeeper-profile.php?id=" . $id);
    exit();
}

/* ================= FETCH ZOOKEEPER ================= */
$stmt = $conn->prepare("SELECT * FROM zookeepers WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    die("Zookeeper not found");
}

$z = $res->fetch_assoc();

/* SAFE VALUES */
$name    = $z['name'] ?? '';
$phone   = $z['phone'] ?? '';
$email   = $z['email'] ?? '';
$section = $z['section'] ?? '';
$image   = $z['image'] ?? 'default.png';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Zookeeper</title>
<link rel="stylesheet" href="../css/edit-zookeeper.css">
</head>
<body>

<div class="edit-box glass">

<h2>Edit Zookeeper</h2>

<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="img-preview">
        <img src="../images/staff/<?= htmlspecialchars($image) ?>" alt="Zookeeper">
    </div>

    <label>Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>

    <label>Phone</label>
    <input type="text" name="phone" value="<?= htmlspecialchars($phone) ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>">

    <label>Section</label>
    <select name="section">
        <option value="">-- Select Section --</option>
        <?php
        $sections = [
            "Reptile House",
            "Bird Zone",
            "Mammal Zone",
            "Aquatic Zone",
            "Safari Area"
        ];
        foreach ($sections as $s) {
            $sel = ($section === $s) ? "selected" : "";
            echo "<option value=\"$s\" $sel>$s</option>";
        }
        ?>
    </select>

    <label>Change Photo</label>
    <input type="file" name="image" accept="image/*">

    <div class="buttons">
        <button type="submit">Save Changes</button>
        <a href="zookeeper-profile.php?id=<?= $id ?>">Cancel</a>
    </div>
</form>

</div>

</body>
</html>
