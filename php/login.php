<?php
session_start();
require_once("../config/db.php");

$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$role     = trim($_POST['role'] ?? '');

if(empty($email) || empty($password)){
    die("Invalid Login Details");
}

/* =========================
   ZOO STAFF (No Role Required)
========================= */
if(empty($role)){   // Zoo Keeper or Vet login
    // Check Zoo Keepers
    $stmt = $conn->prepare("SELECT id, name, password FROM zookeepers WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result && $result->num_rows === 1){
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['password']) || $password === $row['password']){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name']    = $row['name'];
            $_SESSION['role']    = "ZOO_KEEPER";
            header("Location: ../zoo-keeper.php");
            exit();
        }
    }
    $stmt->close();

    // Check Veterinary Doctors
    $stmt = $conn->prepare("SELECT id, name, password FROM veterinary_doctors WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result && $result->num_rows === 1){
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['password']) || $password === $row['password']){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name']    = $row['name'];
            $_SESSION['role']    = "VET_DOCTOR";
            header("Location: ../vet-dashboard.php");
            exit();
        }
    }
    $stmt->close();
}

/* =========================
   ADMIN LOGIN
========================= */
if($role === "ADMIN"){
    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email=? AND role='ADMIN'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result && $result->num_rows === 1){
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['password']) || $password === $row['password']){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name']    = $row['name'];
            $_SESSION['role']    = "ADMIN";
            header("Location: ../admin-dashboard.php");
            exit();
        }
    }
    $stmt->close();
}

/* =========================
   VISITOR LOGIN
========================= */
if($role === "VISITOR"){
    $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email=? AND role='VISITOR'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result && $result->num_rows === 1){
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['password']) || $password === $row['password']){
            $_SESSION['user_id']       = $row['id'];
            $_SESSION['name']          = $row['name'];
            $_SESSION['role']          = "VISITOR";
            $_SESSION['visitor_email'] = $row['email'];
            $_SESSION['visitor_name']  = $row['name'];
            header("Location: ../zoo-visitor-dashboard.php");
            exit();
        }
    }
    $stmt->close();
}

echo "Invalid Login Details";
exit();
?>
