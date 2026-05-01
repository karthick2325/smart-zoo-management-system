<?php
session_start();
require_once("../config/db.php");

/* ================= SESSION CHECK ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "VISITOR") {
    header("Location: ../login.php");
    exit();
}

$visitorId = $_SESSION['user_id'];

/* ================= GET FORM DATA ================= */
$visitDate = $_POST['visit_date'] ?? '';
$adults    = (int)($_POST['adults'] ?? 0);
$children  = (int)($_POST['children'] ?? 0);
$seniors   = (int)($_POST['seniors'] ?? 0);
$tier      = $_POST['tier'] ?? 'standard';

if (empty($visitDate)) {
    die("Visit date required.");
}

/* ================= PRICE CALCULATION ================= */
$priceAdult  = ($tier === "vip") ? 1000 : 500;
$priceChild  = 300;
$priceSenior = 200;

$totalAmount = ($adults * $priceAdult) +
               ($children * $priceChild) +
               ($seniors * $priceSenior);

if ($totalAmount <= 0) {
    die("Please select at least one ticket.");
}

/* ================= INSERT INTO DATABASE ================= */
$stmt = $conn->prepare("
    INSERT INTO ticket_bookings
    (visitor_id, visit_date, adults, children, seniors, tier, total_amount)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "isiiisd",
    $visitorId,
    $visitDate,
    $adults,
    $children,
    $seniors,
    $tier,
    $totalAmount
);

if (!$stmt->execute()) {
    die("Database Error: " . $stmt->error);
}

$stmt->close();

/* ================= GET USER DETAILS ================= */
$getUser = $conn->prepare("SELECT email, name, phone FROM users WHERE id=?");
$getUser->bind_param("i", $visitorId);
$getUser->execute();
$userResult = $getUser->get_result();
$userData   = $userResult->fetch_assoc();

$visitorEmail = $userData['email'] ?? '';
$visitorName  = $userData['name'] ?? 'Visitor';
$mobile       = $userData['phone'] ?? '';

$getUser->close();

/* ================= STORE SESSION FOR MAIL ================= */
$_SESSION['visitor_email'] = $visitorEmail;
$_SESSION['visitor_name']  = $visitorName;
$_SESSION['visit_date']    = $visitDate;
$_SESSION['total_amount']  = $totalAmount;

/* ================= OPTIONAL SMS ================= */
if (!empty($mobile)) {

    $message = "SMART ZOO Booking Confirmed! Date: $visitDate | Amount: Rs.$totalAmount";

    $fields = [
        "route" => "q",
        "message" => $message,
        "language" => "english",
        "numbers" => $mobile,
    ];

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => "https://www.fast2sms.com/dev/bulkV2",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($fields),
        CURLOPT_HTTPHEADER => [
            "authorization: YOUR_REAL_API_KEY_HERE",
            "accept: */*",
            "cache-control: no-cache",
            "content-type: application/json"
        ],
    ]);

    curl_exec($curl);
    curl_close($curl);
}

/* ================= SEND EMAIL ================= */
if (!empty($visitorEmail)) {
    include("../php/send_ticket_mail.php");
}

/* ================= SUCCESS REDIRECT ================= */
header("Location: ../zoo-visitor-dashboard.php");
exit();
?>
