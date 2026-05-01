<?php
session_start();
require_once("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN'){
    header("Location: ../login.php");
    exit();
}

$msg = "";

/* ================= HANDLE REPLY ================= */
if(isset($_POST['send_reply'])){
    $reviewer = mysqli_real_escape_string($conn, $_POST['reviewer']);
    $reply    = mysqli_real_escape_string($conn, $_POST['reply']);

    // You can create a table 'review_replies' if needed
    // Example insert (optional)
    /*
    mysqli_query($conn, "
        INSERT INTO review_replies (reviewer_name, reply_message)
        VALUES ('$reviewer', '$reply')
    ");
    */

    $msg = "Reply sent successfully to $reviewer!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Daily Reports Dashboard</title>
<link rel="stylesheet" href="../css/daily-reports.css">
<style>
.reply-form{
    display:none;
    background:#fff;
    padding:15px;
    border-radius:8px;
    margin-top:10px;
}
</style>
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
        <h2>DAILY REPORTS DASHBOARD</h2>
    </div>

    <?php if($msg!=""){ ?>
        <p style="color:green; text-align:center;"><?php echo $msg; ?></p>
    <?php } ?>

    <!-- STATUS ROW -->
    <div class="status-row">
        <div class="status-box">
            <p>Overall Rating</p>
            <h1>4.5</h1>
            <p class="stars">★★★★★</p>
        </div>
        <div class="status-box green">
            <p>Positive Reviews</p>
            <h1>140</h1>
        </div>
        <div class="status-box yellow">
            <p>Neutral Reviews</p>
            <h1>45</h1>
        </div>
        <div class="status-box red">
            <p>Negative Reviews</p>
            <h1>20</h1>
        </div>
    </div>

    <!-- CHARTS -->
    <div class="charts">
        <div class="chart-box">
            <h3>AVERAGE RATING OVER TIME</h3>
            <img src="../images/icons/rating_chart.png" class="chart-img">
        </div>
        <div class="chart-box">
            <h3>REVIEW SENTIMENTS</h3>
            <img src="../images/icons/sentiment_chart.png" class="chart-img">
        </div>
    </div>

    <!-- REVIEWS -->
    <div class="reviews">
        <h3>RECENT VISITOR REVIEWS</h3>

        <div class="review-grid">

            <?php
            $reviews = [
                ["Michael Harris","★★★★★","Great experience for the family!"],
                ["Sarah Johnson","★★★★☆","Nice zoo, slightly crowded."],
                ["Emily Garcia","★★★☆☆","Gorilla enclosure needs improvement."],
                ["Robert Lee","★★★★★","Very clean and well maintained."],
                ["Natalie Young","★★★★☆","Kids enjoyed a lot."],
                ["Ratalie Garcia","★★★★☆","Friendly staff and guides."]
            ];

            foreach($reviews as $index => $r){
            ?>
            <div class="review-card">
                <img src="../images/users/<?php echo $index+1; ?>.png">
                <h4><?php echo $r[0]; ?></h4>
                <p class="stars"><?php echo $r[1]; ?></p>
                <p><?php echo $r[2]; ?></p>
                <button onclick="showReply('<?php echo $r[0]; ?>', <?php echo $index; ?>)">REPLY</button>

                <div class="reply-form" id="reply-<?php echo $index; ?>">
                    <form method="post">
                        <input type="hidden" name="reviewer" value="<?php echo $r[0]; ?>">
                        <textarea name="reply" rows="3" placeholder="Type your reply..." required></textarea>
                        <button type="submit" name="send_reply">Send Reply</button>
                    </form>
                </div>
            </div>
            <?php } ?>

        </div>
    </div>

    <!-- BOTTOM BAR -->
    <div class="bottom-bar">
    <div onclick="window.location.href='../admin-dashboard.php'" style="cursor:pointer;">
        <img src="../images/icons/home.png">
        <p>HOME</p>
    </div>
</div>

</div>

<script>
function showReply(name, index){
    document.getElementById("reply-"+index).style.display = "block";
}
</script>

</body>
</html>