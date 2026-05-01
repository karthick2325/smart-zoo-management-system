<?php
session_start();
require_once("../config/db.php");

/* =========================
   LOGIN PROTECTION
========================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "VET_DOCTOR") {
    header("Location: ../login.php");
    exit();
}

$vetId   = $_SESSION['user_id'];
$vetName = $_SESSION['name'];

/* =========================
   ANIMAL CATEGORY DATA
========================= */

$mammals = [
"Lion","Tiger","Elephant","Giraffe","Zebra","Panda","Rhino","Bear","Polar Bear","Hippopotamus",
"Monkey","Chimpanzee","Gorilla","Orangutan","Deer","Moose","Elk","Bison","Wolf","Fox","Jackal",
"Hyena","Leopard","Cheetah","Cougar","Lynx","Bobcat","Wild Boar","Pig","Goat","Sheep","Cow",
"Buffalo","Yak","Kangaroo","Koala","Platypus","Sloth","Armadillo","Anteater","Meerkat","Otter",
"Beaver","Mole","Hedgehog","Rabbit","Hare","Squirrel","Chinchilla","Bat"
];

$aquatic = [
"Dolphin","Whale","Shark","Orca","Octopus","Squid","Jellyfish","Crab","Lobster","Sea Turtle",
"Starfish","Seahorse","Manta Ray","Eel","Piranha","Salmon","Tuna","Clownfish","Anglerfish","Swordfish"
];

$birds = [
"Peacock","Parrot","Eagle","Owl","Flamingo","Penguin","Swan","Duck","Goose","Ostrich",
"Emu","Falcon","Hawk","Vulture","Crow","Sparrow","Woodpecker","Pigeon","Kingfisher","Heron"
];

$reptiles = [
"Snake","Anaconda","Cobra","Python","Crocodile","Alligator","Iguana","Gecko","Chameleon",
"Komodo Dragon","Monitor Lizard","Sea Snake"
];

$amphibians = ["Frog","Toad","Salamander","Newt","Caecilian"];

$insects = [
"Butterfly","Bee","Ant","Spider","Scorpion","Grasshopper",
"Cricket","Ladybug","Mantis","Cockroach"
];

/* =========================
   FUNCTION TO DETECT SPECIES
========================= */
function getSpecies($animal, $mammals, $aquatic, $birds, $reptiles, $amphibians, $insects) {

    if (in_array($animal, $mammals)) return "Mammal";
    if (in_array($animal, $aquatic)) return "Aquatic";
    if (in_array($animal, $birds)) return "Bird";
    if (in_array($animal, $reptiles)) return "Reptile";
    if (in_array($animal, $amphibians)) return "Amphibian";
    if (in_array($animal, $insects)) return "Insect";

    return "Unknown";
}

/* =========================
   FETCH CRITICAL CASES
========================= */
$stmt = $conn->prepare("
    SELECT
        vt.animal_name,
        vt.issue,
        vt.assigned_date,
        amu.status,
        amu.update_text
    FROM vet_tasks vt
    INNER JOIN animal_medical_updates amu
        ON vt.animal_name = amu.animal_name
        AND vt.issue = amu.issue
    WHERE vt.vet_id = ?
      AND amu.status = 'CRITICAL'
    ORDER BY vt.assigned_date DESC
");
$stmt->bind_param("i", $vetId);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Emergency Alerts - Vet Doctor</title>

    <link rel="stylesheet" href="../css/vet-emergency-alerts.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- HEADER -->
<div class="header">
    <div class="header-left">
        <i class="fa-solid fa-triangle-exclamation"></i>
        <div>
            <h2>Emergency Alerts</h2>
            <p>Dr. <?= htmlspecialchars($vetName); ?></p>
        </div>
    </div>

    <div class="header-right">
        <button onclick="window.location.href='../vet-dashboard.php'">
            ⬅ Back to Dashboard
        </button>
    </div>
</div>

<!-- ALERTS -->
<div class="alerts-container">

<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {

        $species = getSpecies(
            $row['animal_name'],
            $mammals,
            $aquatic,
            $birds,
            $reptiles,
            $amphibians,
            $insects
        );
?>
    <div class="alert-card critical">
        <div class="alert-header">
            <h3>Critical Emergency</h3>
            <span class="badge critical">CRITICAL</span>
        </div>

        <p><strong>Animal:</strong>
            <?= htmlspecialchars($row['animal_name']); ?>
            (<?= $species; ?>)
        </p>

        <p><strong>Issue:</strong>
            <?= htmlspecialchars($row['issue']); ?>
        </p>

        <p><strong>Last Update:</strong>
            <?= htmlspecialchars($row['update_text'] ?: 'Immediate attention required'); ?>
        </p>

        <p><strong>Assigned At:</strong>
            <?= date("d M Y", strtotime($row['assigned_date'])); ?>
        </p>

        <div class="alert-actions">
            <button class="btn-primary"
                onclick="window.location.href='../vet-medical-reports.php'">
                View Details
            </button>

            <button class="btn-success"
                onclick="window.location.href='../vet-medical-reports.php'">
                Mark Treated
            </button>
        </div>
    </div>
<?php
    }
} else {
?>
    <p style="text-align:center;opacity:0.8;">
        No critical emergency alerts assigned to you.
    </p>
<?php } ?>

</div>

</body>
</html>