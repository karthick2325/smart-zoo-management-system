<?php
session_start();
include("../config/db.php");

/* ============================
   ADMIN ONLY ACCESS
============================ */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.php");
    exit();
}

/* Admin identity */
$adminName = $_SESSION['name'];
$adminRole = 'ADMIN';


/* ============================
   TODAY VISITOR COUNTS
============================ */
$countQuery = $conn->query("
    SELECT 
        SUM(adults)   AS total_adults,
        SUM(children) AS total_children,
        SUM(seniors)  AS total_seniors
    FROM ticket_bookings
    WHERE visit_date = CURDATE()
");

$counts = $countQuery->fetch_assoc();

$adultToday = ($counts['total_adults'] ?? 0) + ($counts['total_seniors'] ?? 0);
$childToday = $counts['total_children'] ?? 0;

$totalVisitors   = $adultToday + $childToday;
$enteredVisitors = $totalVisitors;
$exitedVisitors  = 0;
$currentInside   = $enteredVisitors - $exitedVisitors;


/* ============================
   RECENT CHECK-INS (TODAY)
============================ */
$recentQuery = $conn->query("
    SELECT u.name,
           tb.adults,
           tb.children,
           tb.seniors
    FROM ticket_bookings tb
    JOIN users u ON tb.visitor_id = u.id
    WHERE tb.visit_date = CURDATE()
    ORDER BY tb.id DESC
    LIMIT 6
");


/* ============================
   ZOOKEEPERS LIST (DATABASE ONLY)
============================ */
$staffQuery = $conn->query("
    SELECT name, image
    FROM zookeepers
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Today's Visitors Dashboard</title>
<link rel="stylesheet" href="../css/today-visitors-dashboard.css">
</head>
<body>

<div class="dashboard">

    <!-- HEADER -->
    <div class="header">
        <div class="user">
            <img src="../images/icons/admin.png">
            <div>
                <h3>Welcome, <?php echo htmlspecialchars($adminName); ?></h3>
                <span><?php echo $adminRole; ?></span>
            </div>
        </div>
        <h2>TODAY'S VISITORS DASHBOARD</h2>
    </div>

    <!-- STATUS ROW -->
    <div class="status-row">
        <div class="status-box">
            <p>Total Visitors</p>
            <h1><?php echo $totalVisitors; ?></h1>
        </div>
        <div class="status-box green">
            <p>Entered</p>
            <h1><?php echo $enteredVisitors; ?></h1>
        </div>
        <div class="status-box yellow">
            <p>Exited</p>
            <h1><?php echo $exitedVisitors; ?></h1>
        </div>
        <div class="status-box blue">
            <p>Currently Inside</p>
            <h1><?php echo $currentInside; ?></h1>
        </div>
    </div>

    <!-- CHART -->
    <div class="chart-box">
        <h3>VISITORS OVER TIME</h3>
        <div class="chart">
            <img src="../images/icons/graph.png" class="chart-img">
        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- RECENT VISITORS TABLE -->
        <div class="table-section">
            <h3>RECENT CHECK-INS (TODAY)</h3>
            <table>
                <thead>
                    <tr>
                        <th>NAME</th>
                        <th>TYPE</th>
                        <th>TICKETS</th>
                    </tr>
                </thead>
                <tbody>

                <?php if ($recentQuery && $recentQuery->num_rows > 0): ?>
                    <?php while ($row = $recentQuery->fetch_assoc()):
                        $adultCount = $row['adults'] + $row['seniors'];
                        $childCount = $row['children'];
                        $totalTix   = $adultCount + $childCount;
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td>
                            <?php if ($adultCount > 0): ?>
                                <span class="badge green">Adult</span>
                            <?php endif; ?>
                            <?php if ($childCount > 0): ?>
                                <span class="badge yellow">Child</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $totalTix; ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align:center;">No visitors today</td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>
        </div>

        <!-- ZOOKEEPER CARDS (DATABASE ONLY) -->
        <div class="right-cards">
            <?php if ($staffQuery && $staffQuery->num_rows > 0): ?>
                <?php while ($staff = $staffQuery->fetch_assoc()): ?>
                    <div class="visitor-card">
                        <img src="<?php echo $staff['image'] ?? '../images/staff/default.png'; ?>">
                        <div>
                            <h4><?php echo htmlspecialchars($staff['name']); ?></h4>
                            <p>Zookeeper</p>
                            <button>PROFILE</button>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align:center; opacity:0.7;">
                    No zookeepers available
                </p>
            <?php endif; ?>
        </div>

    </div>

    <!-- BOTTOM BAR -->
    <div class="bottom-bar">
        <div onclick="location.href='../admin-dashboard.php'">
            <img src="../images/icons/home.png">
            <p>HOME</p>
        </div>
        <div>
            <img src="../images/icons/visitors.png">
            <p>VISITORS</p>
        </div>
        <div>
            <img src="../images/icons/message.png">
            <p>MESSAGES</p>
        </div>
    </div>

</div>

</body>
</html>
