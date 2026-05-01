<?php
session_start();
require_once("../config/db.php");


/* ================= GET FORM DATA ================= */

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$password = trim($_POST['password'] ?? '');

/* ================= VALIDATION ================= */

if(empty($name) || empty($email) || empty($phone) || empty($password)){
    die("All fields are required.");
}

/* Mobile validation (10 digits only) */
if(!preg_match('/^[0-9]{10}$/', $phone)){
    die("Invalid mobile number.");
}

/* ================= CHECK EMAIL EXISTS ================= */

$check = $conn->prepare("SELECT id FROM users WHERE email=?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if($result->num_rows > 0){
    die("This Email is already registered! <a href='../register.php'>Try Again</a>");
}

/* ================= INSERT USERS (NO HASH) ================= */

$stmt = $conn->prepare("
    INSERT INTO users (name, email, phone, password, role)
    VALUES (?, ?, ?, ?, 'VISITOR')
");

$stmt->bind_param("ssss", $name, $email, $phone, $password);

if($stmt->execute()){
    echo "Registration successful. <a href='../login.php'>Go to Login</a>";
} else {
    echo "Registration failed. Please try again.";
}
?>
