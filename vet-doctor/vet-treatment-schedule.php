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
   FETCH VET TASKS (NO JOIN)
========================= */
$stmt = $conn->prepare("
    SELECT 
        id,
        animal_name,
        issue AS treatment,
        assigned_date,
        status
    FROM vet_tasks
    WHERE vet_id = ?
    ORDER BY assigned_date DESC
");
$stmt->bind_param("i", $vetId);
$stmt->execute();
$result = $stmt->get_result();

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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vet Treatment Schedule</title>

    <link rel="stylesheet" href="../css/vet-treatment-schedule.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- HEADER -->
<div class="header">
    <div class="header-left">
        <i class="fa-solid fa-calendar-check"></i>
        <div>
            <h2>Treatment Schedule</h2>
            <p>Dr. <?= htmlspecialchars($vetName); ?></p>
        </div>
    </div>

    <div class="header-right">
        <button onclick="window.location.href='../vet-dashboard.php'">
            ⬅ Back to Dashboard
        </button>
    </div>
</div>

<!-- TABLE -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Animal Name</th>
                <th>Species</th>
                <th>Treatment / Issue</th>
                <th>Assigned Date</th>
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
                <td><?= htmlspecialchars($row['treatment']); ?></td>
                <td><?= htmlspecialchars($row['assigned_date']); ?></td>
                <td class="<?= strtolower($row['status']); ?>">
                    <?= htmlspecialchars($row['status']); ?>
                </td>
            </tr>
        <?php
            }
        } else {
        ?>
            <tr>
                <td colspan="6">No treatment schedule assigned.</td>
            </tr>
        <?php } ?>

        </tbody>
    </table>
</div>

</body>
</html>