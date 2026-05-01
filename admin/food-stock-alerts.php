<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN'){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

/* ============================
   APPROVE REQUEST
============================ */
if(isset($_GET['approve'])){
    $id = intval($_GET['approve']);
    $conn->query("UPDATE food_requests SET status='APPROVED' WHERE id=$id");
    header("Location: food-stock-alerts.php");
    exit();
}

/* ============================
   COMPLETE REQUEST + REDUCE STOCK
============================ */
if(isset($_GET['complete'])){

    $id = intval($_GET['complete']);

    /* Get request details */
    $req = $conn->query("SELECT item, quantity FROM food_requests WHERE id=$id AND status='APPROVED'")->fetch_assoc();

    if($req){

        $item = $conn->real_escape_string($req['item']);
        $reqQty = (int)$req['quantity'];

        /* Get current stock */
        $stock = $conn->query("SELECT quantity FROM food_stock WHERE item_name='$item'")->fetch_assoc();

        if($stock){

            $currentQty = (int)$stock['quantity'];

            /* Prevent negative stock */
            if($currentQty >= $reqQty){

                $newQty = $currentQty - $reqQty;

                /* Update stock */
                $conn->query("UPDATE food_stock SET quantity=$newQty WHERE item_name='$item'");

                /* Mark request completed */
                $conn->query("UPDATE food_requests SET status='COMPLETED' WHERE id=$id");

            }
        }
    }

    header("Location: food-stock-alerts.php");
    exit();
}

/* ============================
   GET REQUESTS
============================ */
$requests = $conn->query("
    SELECT * FROM food_requests
    ORDER BY created_at DESC
");

$pendingCount = $conn->query("
    SELECT COUNT(*) AS total FROM food_requests WHERE status='PENDING'
")->fetch_assoc()['total'];

/* ============================
   FOOD STOCK COUNTS
============================ */
$inStock = 0;
$lowStock = 0;
$outOfStock = 0;

$tableCheck = $conn->query("SHOW TABLES LIKE 'food_stock'");

if($tableCheck && $tableCheck->num_rows > 0){

    $inStock = $conn->query("
        SELECT COUNT(*) AS total 
        FROM food_stock 
        WHERE quantity > 10
    ")->fetch_assoc()['total'];

    $lowStock = $conn->query("
        SELECT COUNT(*) AS total 
        FROM food_stock 
        WHERE quantity BETWEEN 1 AND 10
    ")->fetch_assoc()['total'];

    $outOfStock = $conn->query("
        SELECT COUNT(*) AS total 
        FROM food_stock 
        WHERE quantity = 0
    ")->fetch_assoc()['total'];
}

/* ============================
   FOOD STOCK DETAILS
============================ */
$stockItems = [];

if($tableCheck && $tableCheck->num_rows > 0){
    $stockRes = $conn->query("
        SELECT item_name, quantity, image
        FROM food_stock
    ");

    if($stockRes){
        while($row = $stockRes->fetch_assoc()){
            $stockItems[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Food Stock Management Dashboard</title>
<link rel="stylesheet" href="../css/food-stock-alerts.css">
</head>
<body>

<div class="dashboard">

<!-- HEADER -->
<div class="header">
    <div class="user">
        <img src="../images/icons/admin.png">
        <div>
            <h3>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h3>
            <span><?php echo strtoupper($_SESSION['role']); ?></span>
        </div>
    </div>
    <h2>FOOD STOCK MANAGEMENT DASHBOARD</h2>
</div>

<!-- TOP STATUS -->
<div class="status-row">
    <div class="status-box" onclick="showStock('in')">
        <p>In Stock Items</p>
        <h1><?php echo $inStock; ?></h1>
    </div>

    <div class="status-box yellow" onclick="showStock('low')">
        <p>Low Stock Items</p>
        <h1><?php echo $lowStock; ?></h1>
    </div>

    <div class="status-box red" onclick="showStock('out')">
        <p>Out of Stock</p>
        <h1><?php echo $outOfStock; ?></h1>
    </div>

    <div class="status-box blue">
        <p>Pending Requests</p>
        <h1><?php echo $pendingCount; ?></h1>
    </div>
</div>


<!-- RECENT FOOD REQUESTS -->
<div class="recent-section">
<h3>RECENT FOOD REQUESTS (From Zoo Keepers)</h3>

<table>
<thead>
<tr>
    <th>TIME</th>
    <th>ZOOKEEPER</th>
    <th>ITEM</th>
    <th>QTY</th>
    <th>PRIORITY</th>
    <th>STATUS</th>
    <th>ACTION</th>
</tr>
</thead>
<tbody>

<?php if($requests->num_rows == 0){ ?>
<tr>
    <td colspan="7">No food requests received yet</td>
</tr>
<?php } else { 
while($r = $requests->fetch_assoc()){ 

    $badgeClass = "blue";
    if($r['status']=="PENDING")   $badgeClass = "yellow";
    if($r['status']=="APPROVED")  $badgeClass = "green";
    if($r['status']=="COMPLETED") $badgeClass = "green";
?>
<tr>
    <td><?php echo date("d M h:i A", strtotime($r['created_at'])); ?></td>
    <td><?php echo htmlspecialchars($r['zookeeper_name']); ?></td>
    <td><?php echo htmlspecialchars($r['item']); ?></td>
    <td><?php echo $r['quantity']; ?> kg</td>
    <td>
        <span class="badge yellow"><?php echo htmlspecialchars($r['priority']); ?></span>
    </td>
    <td>
        <span class="badge <?php echo $badgeClass; ?>">
            <?php echo htmlspecialchars($r['status']); ?>
        </span>
    </td>
    <td>
        <?php if($r['status']=="PENDING"){ ?>
            <a href="?approve=<?php echo $r['id']; ?>" class="action-btn approve">Approve</a>
        <?php } elseif($r['status']=="APPROVED"){ ?>
            <a href="?complete=<?php echo $r['id']; ?>" class="action-btn complete">Complete</a>
        <?php } else { ?>
            ✔
        <?php } ?>
    </td>
</tr>
<?php } } ?>

</tbody>
</table>
</div>

<!-- STOCK DETAILS -->
<!-- STOCK DETAILS -->
<div class="table-section" id="stockDetails" style="display:none;">
    <h3 id="stockTitle">Stock Details</h3>

    <table>
        <thead>
            <tr>
                <th>IMAGE</th>
                <th>ITEM</th>
                <th>QUANTITY</th>
                <th>STATUS</th>
            </tr>
        </thead>
        <tbody id="stockBody">
        <?php foreach($stockItems as $s):

            $status = "In Stock";
            $cls = "green";

            if($s['quantity'] == 0){
                $status = "Out of Stock";
                $cls = "red";
            } elseif($s['quantity'] <= 10){
                $status = "Low Stock";
                $cls = "yellow";
            }

            $img = !empty($s['image']) ? $s['image'] : '../images/food/default_food.png';
        ?>
        <tr data-status="<?php echo $cls; ?>">
            <td>
                <img src="<?php echo htmlspecialchars($img); ?>" class="item-img">
            </td>
            <td><?php echo htmlspecialchars($s['item_name']); ?></td>
            <td><?php echo (int)$s['quantity']; ?> kg</td>
            <td>
                <span class="badge <?php echo $cls; ?>">
                    <?php echo $status; ?>
                </span>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>


<!-- BOTTOM NAVIGATION -->
    <!-- BOTTOM NAVIGATION -->
    <div class="bottom-bar">
        <div onclick="location.href='../admin-dashboard.php'">
            <img src="../images/icons/home.png">
            <p>HOME</p>
        </div>

        <div class="active">
            <img src="../images/icons/food.png">
            <p>STOCK</p>
        </div>
    </div>

</div> <!-- dashboard end -->

<!-- ✅ PLACE SCRIPT HERE -->
<script>
function showStock(type){
    const rows = document.querySelectorAll("#stockBody tr");
    const box  = document.getElementById("stockDetails");
    const title= document.getElementById("stockTitle");

    box.style.display = "block";

    rows.forEach(r => {
        r.style.display = "none";

        if(type === "in" && r.dataset.status === "green") r.style.display = "";
        if(type === "low" && r.dataset.status === "yellow") r.style.display = "";
        if(type === "out" && r.dataset.status === "red") r.style.display = "";
    });

    if(type === "in")  title.innerText = "In Stock Items";
    if(type === "low") title.innerText = "Low Stock Items";
    if(type === "out") title.innerText = "Out of Stock Items";
}
</script>

</body>
</html>
