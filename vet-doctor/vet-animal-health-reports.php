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
   NORMALIZE ARRAYS (LOWERCASE)
========================= */
$mammals      = array_map('strtolower', $mammals);
$aquatic      = array_map('strtolower', $aquatic);
$birds        = array_map('strtolower', $birds);
$reptiles     = array_map('strtolower', $reptiles);
$amphibians   = array_map('strtolower', $amphibians);
$insects      = array_map('strtolower', $insects);

/* =========================
   SPECIES DETECTION FUNCTION
========================= */
function getSpecies($animal, $mammals, $aquatic, $birds, $reptiles, $amphibians, $insects) {

    $animal = strtolower(trim($animal));

    if (in_array($animal, $mammals)) return "Mammal";
    if (in_array($animal, $aquatic)) return "Aquatic";
    if (in_array($animal, $birds)) return "Bird";
    if (in_array($animal, $reptiles)) return "Reptile";
    if (in_array($animal, $amphibians)) return "Amphibian";
    if (in_array($animal, $insects)) return "Insect";

    return "Unknown";
}

/* =========================
   FETCH ASSIGNED HEALTH REPORTS
========================= */
$stmt = $conn->prepare("
    SELECT
        amu.id,
        amu.animal_name,
        amu.issue,
        amu.update_text AS diagnosis,
        amu.created_at,
        amu.status
    FROM animal_medical_updates amu
    INNER JOIN vet_tasks vt
        ON amu.animal_name = vt.animal_name
        AND amu.issue = vt.issue
    WHERE vt.vet_id = ?
    ORDER BY amu.created_at DESC
");
$stmt->bind_param("i", $vetId);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Animal Health Reports</title>

    <link rel="stylesheet" href="../css/vet-animal-health-reports.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="header">
    <div class="header-left">
        <i class="fa-solid fa-file-medical"></i>
        <div>
            <h2>Animal Health Reports</h2>
            <p><?= htmlspecialchars($vetName); ?></p>
        </div>
    </div>

    <div class="header-right">
        <button onclick="window.location.href='../vet-dashboard.php'">
            ⬅ Back to Dashboard
        </button>
    </div>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Animal Name</th>
                <th>Species</th>
                <th>Health Issue</th>
                <th>Diagnosis</th>
                <th>Report Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>

        <?php
        if ($result->num_rows > 0) {
            $i = 1;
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
            <tr>
                <td><?= $i++; ?></td>
                <td><?= htmlspecialchars($row['animal_name']); ?></td>
                <td><?= $species; ?></td>
                <td><?= htmlspecialchars($row['issue']); ?></td>
                <td><?= htmlspecialchars($row['diagnosis'] ?: 'Under observation'); ?></td>
                <td><?= date("d M Y", strtotime($row['created_at'])); ?></td>
                <td class="<?= strtolower($row['status']); ?>">
                    <?= htmlspecialchars($row['status']); ?>
                </td>
            </tr>
        <?php
            }
        } else {
        ?>
            <tr>
                <td colspan="7">No health reports assigned to you.</td>
            </tr>
        <?php } ?>

        </tbody>
    </table>
</div>

</body>
</html>