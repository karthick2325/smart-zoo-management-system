<?php
session_start();
require_once("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN') {
    header("Location: ../login.html");
    exit();
}

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM zookeepers WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    die("Zookeeper not found");
}

$z = $res->fetch_assoc();

$name    = $z['name'] ?? 'N/A';
$section = $z['section'] ?? 'Not Assigned';
$phone   = $z['phone'] ?? 'N/A';
$email   = $z['email'] ?? 'N/A';
$joined  = $z['joined_date'] ?? '';
$status  = $z['status'] ?? 'OFF';
$image   = $z['image'] ?? 'default.png';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zookeeper Profile</title>
<link rel="stylesheet" href="../css/zookeeper-profile.css">
</head>
<body>

<div class="page">

<!-- TOP BAR -->
<div class="top-bar glass">
    <h2>ZOOKEEPER PROFILE</h2>
    <div class="top-right">
        <span>ID : #<?= $id ?></span>
        <a href="zoo-keepers-dashboard.php">Back</a>
    </div>
</div>

<div class="grid">

<!-- PROFILE CARD -->
<div class="profile-card glass">

    <div class="profile-header">
    <img src="<?= htmlspecialchars($image ?: '../images/staff/default.png') ?>" alt="Zookeeper Photo">
    <h3><?= htmlspecialchars($name) ?></h3>
    <span class="role-tag">Zookeeper</span>
</div>


    <div class="profile-info">
        <div><b>Section</b><span><?= htmlspecialchars($section) ?></span></div>
        <div><b>Phone</b><span><?= htmlspecialchars($phone) ?></span></div>
        <div><b>Email</b><span><?= htmlspecialchars($email) ?></span></div>
        <div><b>Joined</b>
            <span><?= $joined ? date("M d, Y", strtotime($joined)) : 'N/A' ?></span>
        </div>
    </div>

    <?php
$statusClass =
    ($status === 'ON DUTY')  ? 'on' :
    (($status === 'ON LEAVE') ? 'leave' : 'off');
?>

<div class="status <?= $statusClass ?>">
    <?= htmlspecialchars($status) ?>
</div>



    <div class="profile-stats">
        <div class="stat-box"><h4>24</h4><p>Days Worked</p></div>
        <div class="stat-box"><h4>2</h4><p>Leaves</p></div>
        <div class="stat-box"><h4>18</h4><p>Tasks Done</p></div>
    </div>

</div>

<!-- SHIFT DETAILS -->
<div class="box glass">
    <h3>Shift Details</h3>
    <p>Shift Time : 8:00 AM - 4:00 PM</p>
    <p>Working Days : Mon - Fri</p>
    <p>Last Login : Today 7:45 AM</p>
</div>

<!-- ASSIGNED ANIMALS -->
<div class="box glass">
    <h3>Assigned Animals</h3>
    <div class="animals">
        <div class="animal">
            <img src="../images/animals/python.png">
            <p>Python</p>
            <small>Cage 4 | 9:00 AM</small>
        </div>
        <div class="animal">
            <img src="../images/animals/iguana.png">
            <p>Iguana</p>
            <small>Cage 2 | 1:00 PM</small>
        </div>
        <div class="animal">
            <img src="../images/animals/turtle.png">
            <p>Turtle</p>
            <small>Cage 5 | 3:30 PM</small>
        </div>
    </div>
</div>

<!-- MEDICAL TASKS -->
<div class="box glass">
    <h3>Medical Tasks</h3>
    <p>Last Checkup : April 15, 2024</p>
    <p>Medication Due : Vitamin Supplements</p>
</div>

<!-- LEAVE HISTORY -->
<div class="box glass">
    <h3>Leave History</h3>
    <table>
        <tr>
            <th>From</th>
            <th>To</th>
            <th>Reason</th>
            <th>Status</th>
        </tr>
        <tr>
            <td>Mar 10</td>
            <td>Mar 12</td>
            <td>Family</td>
            <td class="green">Approved</td>
        </tr>
        <tr>
            <td>Feb 05</td>
            <td>Feb 08</td>
            <td>Personal</td>
            <td class="yellow">Completed</td>
        </tr>
    </table>
</div>

<!-- ACTIONS -->
<div class="actions">

    <!-- CHANGE STATUS -->
    <form action="change-status.php" method="post">
        <input type="hidden" name="id" value="<?= $id ?>">
        <button type="submit">Change Status</button>
    </form>

    <!-- ASSIGN SECTION -->
    <a href="assign-section.php?id=<?= $id ?>">
        <button type="button">Assign Section</button>
    </a>

    <!-- APPROVE LEAVE -->
    <a href="approve-leave.php?id=<?= $id ?>">
        <button type="button">Approve Leave</button>
    </a>

    <!-- EDIT DETAILS -->
    <form action="edit-zookeeper.php" method="get">
        <input type="hidden" name="id" value="<?= $id ?>">
        <button type="submit">Edit Details</button>
    </form>

    <!-- REMOVE STAFF -->
    <form action="delete-zookeeper.php" method="post"
          onsubmit="return confirm('Are you sure?');">
        <input type="hidden" name="id" value="<?= $id ?>">
        <button type="submit" class="danger">Remove Staff</button>
    </form>

    <!-- 🏠 HOME / DASHBOARD BUTTON (ADDED) -->
    <a href="zoo-keepers-dashboard.php">
        <button type="button">Home</button>
    </a>

</div>


</div>
</div>

</body>
</html>
