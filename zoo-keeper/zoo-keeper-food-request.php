<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ZOO_KEEPER'){
    header("Location: ../login.php");
    exit();
}

/* ===============================
   FETCH FOOD STOCK ITEMS
=================================*/
$stockItems = [];
$tableCheck = $conn->query("SHOW TABLES LIKE 'food_stock'");

if($tableCheck && $tableCheck->num_rows > 0){
    $stockRes = $conn->query("SELECT item_name FROM food_stock ORDER BY item_name ASC");
    if($stockRes){
        while($row = $stockRes->fetch_assoc()){
            $stockItems[] = $row['item_name'];
        }
    }
}

/* ===============================
   SAVE FOOD REQUEST
=================================*/
if(isset($_POST['send_request'])){

    $item = $_POST['item'];
    $quantity = $_POST['quantity'];
    $priority = $_POST['priority'];
    $description = trim($_POST['description']);

    $zookeeper_id = $_SESSION['user_id'];
    $zookeeper_name = $_SESSION['name'];

    $stmt = $conn->prepare("
        INSERT INTO food_requests 
        (zookeeper_id, zookeeper_name, item, quantity, priority, description)
        VALUES (?,?,?,?,?,?)
    ");
    $stmt->bind_param("ississ",
        $zookeeper_id,
        $zookeeper_name,
        $item,
        $quantity,
        $priority,
        $description
    );
    $stmt->execute();

    header("Location: zoo-keeper-food-request.php?success=1");
    exit();
}

/* ===============================
   FETCH RECENT REQUESTS
=================================*/
$recent = $conn->prepare("
    SELECT * FROM food_requests 
    WHERE zookeeper_id = ? 
    ORDER BY created_at DESC 
    LIMIT 5
");
$recent->bind_param("i", $_SESSION['user_id']);
$recent->execute();
$result = $recent->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Zoo Keeper Food Request Dashboard</title>
<link rel="stylesheet" href="../css/zoo-keeper-food-request.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

<div class="dashboard">

<!-- HEADER -->
<div class="header">
    <div class="user">
        <img src="../images/icons/profile.png" class="icon">
        <div>
            <h3>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h3>
            <p><?php echo htmlspecialchars($_SESSION['role']); ?></p>
        </div>
    </div>
    <h1>ZOO KEEPER FOOD REQUEST DASHBOARD</h1>
</div>

<?php if(isset($_GET['success'])){ ?>
<script>alert("Food request sent successfully to Admin!");</script>
<?php } ?>

<!-- FORM AREA -->
<form method="POST" class="form-area">

    <div class="field">
        <label>Select Item:</label>
        <select name="item" required>
            <?php if(empty($stockItems)){ ?>
                <option disabled>No Food Items Available</option>
            <?php } else { 
                foreach($stockItems as $item){ ?>
                    <option value="<?php echo htmlspecialchars($item); ?>">
                        <?php echo htmlspecialchars($item); ?>
                    </option>
            <?php }} ?>
        </select>
    </div>

    <div class="field">
        <label>Quantity Needed:</label>
        <div class="quantity-box">
            <input type="number" name="quantity" value="50" required>
            <span>kg</span>
        </div>
    </div>

    <div class="field">
        <label>Priority Level:</label>
        <select name="priority" required>
            <option>High</option>
            <option>Medium</option>
            <option>Low</option>
        </select>
    </div>

    <div class="field">
        <label>Description:</label>
        <textarea name="description" rows="2" required>
Urgent: Need fresh delivery.
        </textarea>
    </div>

    <div class="send-btn-area">
        <button type="submit" name="send_request" class="send-btn">
            SEND REQUEST
        </button>
    </div>

</form>

<!-- RECENT FOOD REQUESTS -->
<div class="recent-requests">
<h3>RECENT FOOD REQUESTS</h3>

<?php if($result->num_rows == 0){ ?>
    <div class="request-box">
        <div>No requests yet</div>
    </div>
<?php } else { 
    while($r = $result->fetch_assoc()){ ?>
    <div class="request-box">
        <div><?php echo date("M d, Y", strtotime($r['created_at'])); ?></div>
        <div><?php echo htmlspecialchars($r['item']); ?></div>
        <div><?php echo $r['quantity']; ?> kg</div>
        <div class="<?php echo strtolower($r['priority']); ?>">
            <?php echo htmlspecialchars($r['priority']); ?>
        </div>
        <div class="<?php 
            if($r['status']=="PENDING") echo "progress";
            else echo "done";
        ?>">
            <?php echo htmlspecialchars($r['status']); ?>
        </div>
    </div>
<?php }} ?>
</div>

<!-- BOTTOM NAVIGATION -->
<div class="bottom-nav">
    <a href="../zoo-keeper.php">
        <img src="../images/icons/home.png">
        <p>HOME</p>
    </a>
    <a href="#">
        <img src="../images/icons/food.png">
        <p>FOOD</p>
    </a>
    <a href="#">
        <img src="../images/icons/alerts.png">
        <p>ALERTS</p>
    </a>
</div>

</div>
</body>
</html>