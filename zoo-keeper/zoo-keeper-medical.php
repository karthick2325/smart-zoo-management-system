<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ZOO_KEEPER'){
    header("Location: ../login.php");
    exit();
}

/* ===========================
   ALL ANIMALS LIST
=========================== */

$animals = [
"Lion","Tiger","Elephant","Giraffe","Zebra","Panda","Rhino","Bear","Polar Bear","Hippopotamus",
"Monkey","Chimpanzee","Gorilla","Orangutan","Deer","Moose","Elk","Bison","Wolf","Fox","Jackal",
"Hyena","Leopard","Cheetah","Cougar","Lynx","Bobcat","Wild Boar","Pig","Goat","Sheep","Cow",
"Buffalo","Yak","Kangaroo","Koala","Platypus","Sloth","Armadillo","Anteater","Meerkat","Otter",
"Beaver","Mole","Hedgehog","Rabbit","Hare","Squirrel","Chinchilla","Bat",
"Dolphin","Whale","Shark","Orca","Octopus","Squid","Jellyfish","Crab","Lobster","Sea Turtle",
"Starfish","Seahorse","Manta Ray","Eel","Piranha","Salmon","Tuna","Clownfish","Anglerfish","Swordfish",
"Peacock","Parrot","Eagle","Owl","Flamingo","Penguin","Swan","Duck","Goose","Ostrich",
"Emu","Falcon","Hawk","Vulture","Crow","Sparrow","Woodpecker","Pigeon","Kingfisher","Heron",
"Snake","Anaconda","Cobra","Python","Crocodile","Alligator","Iguana","Gecko","Chameleon",
"Komodo Dragon","Monitor Lizard","Sea Snake",
"Frog","Toad","Salamander","Newt","Caecilian",
"Butterfly","Bee","Ant","Spider","Scorpion","Grasshopper",
"Cricket","Ladybug","Mantis","Cockroach"
];

sort($animals);

/* ===========================
   SEND MEDICAL REQUEST
=========================== */

if(isset($_POST['send_request'])){
    $animal  = $_POST['animal'];
    $issue   = $_POST['issue'];
    $status  = $_POST['status'];
    $message = $_POST['message'];

    $sql = "INSERT INTO animal_medical_updates 
            (animal_name, issue, status, message)
            VALUES (?,?,?,?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss",$animal,$issue,$status,$message);
    $stmt->execute();

    header("Location: ../zoo-keeper.php?sent=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Request Medical Checkup</title>
<link rel="stylesheet" href="../css/zoo-keeper-medical.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

<div class="dashboard">

    <!-- HEADER -->
    <div class="header">
        <div class="user">
            <img src="../images/icons/profile.png" class="icon">
            <div>
                <h3>Welcome, <?= htmlspecialchars($_SESSION['name']); ?></h3>
                <p><?= strtoupper($_SESSION['role']); ?></p>
            </div>
        </div>
        <h1>REQUEST MEDICAL CHECKUP DASHBOARD</h1>
    </div>

    <!-- FORM -->
    <div class="form-area">
<form method="POST">

    <!-- SEARCHABLE DROPDOWN -->
    <div class="field">
        <label>Select Animal:</label>
        <input type="text" name="animal" list="animalList" 
               placeholder="Type first 2 letters..." required>

        <datalist id="animalList">
            <?php foreach($animals as $animal): ?>
                <option value="<?= htmlspecialchars($animal); ?>">
            <?php endforeach; ?>
        </datalist>
    </div>

    <div class="field">
        <label>Issue:</label>
        <input type="text" name="issue" required>
    </div>

    <div class="field">
        <label>Status:</label>
        <select name="status" required>
            <option>CRITICAL</option>
            <option>UNDER TREATMENT</option>
            <option>STABLE</option>
            <option>RECOVERED</option>
        </select>
    </div>

    <div class="field">
        <label>Message:</label>
        <textarea name="message" rows="4" required></textarea>
    </div>

    <div class="confirm-btn-area">
        <button type="submit" name="send_request" class="confirm-btn">
            ✔ SEND TO ADMIN
        </button>
    </div>

</form>
</div>

    <!-- BOTTOM NAV -->
    <div class="bottom-nav">
        <a href="../zoo-keeper.php">
            <img src="../images/icons/home.png">
            <p>HOME</p>
        </a>
        <a href="#">
            <img src="../images/icons/health.png">
            <p>HEALTH</p>
        </a>
        <a href="#">
            <img src="../images/icons/alerts.png">
            <p>ALERTS</p>
        </a>
    </div>

</div>

</body>
</html>