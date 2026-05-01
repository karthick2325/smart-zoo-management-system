<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN'){
    header("Location: ../login.html");
    exit();
}

require_once("../config/db.php");

/* ===================== COUNTS ===================== */

$totalUsers = $conn->query("
    SELECT COUNT(*) AS total FROM users
")->fetch_assoc()['total'] ?? 0;

$adminUsers = $conn->query("
    SELECT COUNT(*) AS total FROM users WHERE role='ADMIN'
")->fetch_assoc()['total'] ?? 0;

$regularUsers = $conn->query("
    SELECT COUNT(*) AS total FROM users WHERE role='REGULAR'
")->fetch_assoc()['total'] ?? 0;

$maintenanceUsers = $conn->query("
    SELECT COUNT(*) AS total FROM users WHERE role='MAINTENANCE'
")->fetch_assoc()['total'] ?? 0;

/* ===================== USERS ===================== */
$users = $conn->query("
    SELECT id, name, role
    FROM users
    ORDER BY id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Permissions Dashboard</title>
<link rel="stylesheet" href="../css/user-permission-dashboard.css">
</head>
<body>

<div class="dashboard">

    <!-- HEADER (FIXED) -->
    <div class="header">
        <div class="user">
            <img src="../images/icons/admin.png">
            <div>
                <h4>Welcome, <?= htmlspecialchars($_SESSION['name']); ?></h4>
                <span><?= $_SESSION['role']; ?></span>
            </div>
        </div>
        <h2>USER PERMISSIONS DASHBOARD</h2>
    </div>

    <!-- 🔽 SCROLLABLE CONTENT START -->
    <div class="dashboard-scroll">

        <!-- STATUS ROW -->
        <div class="status-row">

            <div class="status-box">
                <img src="../images/icons/users.png">
                <div>
                    <p>Total Users</p>
                    <h1><?= $totalUsers; ?></h1>
                </div>
            </div>

            <div class="status-box">
                <img src="../images/icons/admin-user.png">
                <div>
                    <p>Admin Users</p>
                    <h1><?= $adminUsers; ?></h1>
                </div>
            </div>

            <div class="status-box">
                <img src="../images/icons/regular-user.png">
                <div>
                    <p>Regular Users</p>
                    <h1><?= $regularUsers; ?></h1>
                </div>
            </div>

            <div class="status-box">
                <img src="../images/icons/maintenance.png">
                <div>
                    <p>Maintenance</p>
                    <h1><?= $maintenanceUsers; ?></h1>
                </div>
            </div>

        </div>

        <!-- ACTION BUTTONS -->
        <div class="actions">
            <button onclick="location.href='add-user.php'">
                <img src="../images/icons/add.png"> New User
            </button>

            <button onclick="location.href='manage-roles.php'">
                <img src="../images/icons/roles.png"> Manage Roles
            </button>

            <button onclick="location.href='audit-logs.php'">
                <img src="../images/icons/logs.png"> Audit Logs
            </button>
        </div>

        <!-- USERS -->
        <h3 class="section-title">Users</h3>

        <div class="users-grid">

        <?php if(!$users || $users->num_rows == 0): ?>
            <p style="color:white;">No users found</p>
        <?php endif; ?>

        <?php while($u = $users->fetch_assoc()): 
            $img = '../images/users/default.png';
            $badgeClass = strtolower($u['role']);
            $accessText = ($u['role'] === 'ADMIN') 
                            ? 'Full Access' 
                            : 'Limited Access';
        ?>

            <div class="user-card">
                <div class="user-top">
                    <img src="<?= $img; ?>">
                    <div>
                        <h4><?= htmlspecialchars($u['name']); ?></h4>
                        <span class="badge <?= $badgeClass; ?>">
                            <?= strtoupper($u['role']); ?>
                        </span>
                    </div>
                </div>

                <p><?= $accessText; ?></p>
                <p class="activity">Last Activity: N/A</p>

                <button onclick="location.href='user-details.php?id=<?= $u['id']; ?>'">
                    VIEW DETAILS
                </button>
            </div>

        <?php endwhile; ?>

        </div>

    </div>
    <!-- 🔼 SCROLLABLE CONTENT END -->

    <!-- BOTTOM BAR (ALWAYS FIXED) -->
    <div class="bottom-bar">
        <div onclick="location.href='../admin-dashboard.php'">
            <img src="../images/icons/home.png">
            <p>HOME</p>
        </div>
        <div class="active">
            <img src="../images/icons/users.png">
            <p>USERS</p>
        </div>
        <div>
            <img src="../images/icons/roles.png">
            <p>ROLES</p>
        </div>
    </div>

</div>

</body>
</html>
