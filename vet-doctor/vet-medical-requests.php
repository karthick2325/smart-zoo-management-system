<?php
session_start();
require_once("../config/db.php");

/* ================= LOGIN PROTECTION ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "VET_DOCTOR") {
    header("Location: ../login.php");
    exit();
}

$vetId   = $_SESSION['user_id'];
$vetName = $_SESSION['name'];

/* ================= ANIMAL CATEGORY DATA ================= */

$mammals = ["Lion","Tiger","Elephant","Giraffe","Zebra","Panda","Rhino","Bear","Polar Bear","Hippopotamus",
"Monkey","Chimpanzee","Gorilla","Orangutan","Deer","Moose","Elk","Bison","Wolf","Fox","Jackal",
"Hyena","Leopard","Cheetah","Cougar","Lynx","Bobcat","Wild Boar","Pig","Goat","Sheep","Cow",
"Buffalo","Yak","Kangaroo","Koala","Platypus","Sloth","Armadillo","Anteater","Meerkat","Otter",
"Beaver","Mole","Hedgehog","Rabbit","Hare","Squirrel","Chinchilla","Bat"];

$aquatic = ["Dolphin","Whale","Shark","Orca","Octopus","Squid","Jellyfish","Crab","Lobster","Sea Turtle",
"Starfish","Seahorse","Manta Ray","Eel","Piranha","Salmon","Tuna","Clownfish","Anglerfish","Swordfish"];

$birds = ["Peacock","Parrot","Eagle","Owl","Flamingo","Penguin","Swan","Duck","Goose","Ostrich",
"Emu","Falcon","Hawk","Vulture","Crow","Sparrow","Woodpecker","Pigeon","Kingfisher","Heron"];

$reptiles = ["Snake","Anaconda","Cobra","Python","Crocodile","Alligator","Iguana","Gecko","Chameleon",
"Komodo Dragon","Monitor Lizard","Sea Snake"];

$amphibians = ["Frog","Toad","Salamander","Newt","Caecilian"];
$insects = ["Butterfly","Bee","Ant","Spider","Scorpion","Grasshopper","Cricket","Ladybug","Mantis","Cockroach"];

/* ================= CREATE SPECIES MAP ================= */

$speciesMap = [];

foreach ($mammals as $a)     $speciesMap[strtolower($a)] = "Mammal";
foreach ($aquatic as $a)     $speciesMap[strtolower($a)] = "Aquatic";
foreach ($birds as $a)       $speciesMap[strtolower($a)] = "Bird";
foreach ($reptiles as $a)    $speciesMap[strtolower($a)] = "Reptile";
foreach ($amphibians as $a)  $speciesMap[strtolower($a)] = "Amphibian";
foreach ($insects as $a)     $speciesMap[strtolower($a)] = "Insect";

/* ================= FETCH ONLY ASSIGNED MEDICAL REQUESTS ================= */

$stmt = $conn->prepare("
    SELECT
        vt.id,
        vt.animal_name,
        vt.issue,
        vt.assigned_date,
        vt.status
    FROM vet_tasks vt
    WHERE vt.vet_id = ?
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
<title>Medical Requests</title>

<link rel="stylesheet" href="../css/vet-medical-requests.css">
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- ================= HEADER ================= -->
<div class="header">
    <div class="header-left">
        <i class="fa-solid fa-hand-holding-medical"></i>
        <div>
            <h2>Medical Requests</h2>
            <p><?= htmlspecialchars($vetName); ?></p>
        </div>
    </div>

    <div class="header-right">
        <button onclick="window.location.href='../vet-dashboard.php'">
            ⬅ Back to Dashboard
        </button>
    </div>
</div>

<!-- ================= REQUESTS TABLE ================= -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Animal Name</th>
                <th>Species</th>
                <th>Requested By</th>
                <th>Issue</th>
                <th>Request Date</th>
                <th>Priority</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>

        <?php
        if ($result->num_rows > 0) {
            $i = 1;
            while ($row = $result->fetch_assoc()) {

                $animalName = trim($row['animal_name']);
                $species = $speciesMap[strtolower($animalName)] ?? "Unknown";

                /* Priority logic */
                if ($row['status'] === 'CRITICAL') {
                    $priority = 'High';
                    $priorityClass = 'high';
                } elseif ($row['status'] === 'MODERATE') {
                    $priority = 'Medium';
                    $priorityClass = 'medium';
                } else {
                    $priority = 'Low';
                    $priorityClass = 'low';
                }
        ?>
            <tr>
                <td><?= $i++; ?></td>
                <td><?= htmlspecialchars($animalName); ?></td>
                <td><?= $species; ?></td>
                <td>Zoo Keeper</td>
                <td><?= htmlspecialchars($row['issue']); ?></td>
                <td><?= date("d M Y", strtotime($row['assigned_date'])); ?></td>
                <td class="<?= $priorityClass; ?>">
                    <?= $priority; ?>
                </td>
                <td class="<?= strtolower($row['status']); ?>">
                    <?= htmlspecialchars($row['status']); ?>
                </td>
            </tr>
        <?php
            }
        } else {
        ?>
            <tr>
                <td colspan="8">No medical requests assigned to you.</td>
            </tr>
        <?php } ?>

        </tbody>
    </table>
</div>

</body>
</html>