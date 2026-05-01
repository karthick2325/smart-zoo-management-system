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
$msg     = "";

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

$allAnimals = array_map('ucwords', array_keys($speciesMap));
sort($allAnimals);

/* ================= SAVE PRESCRIPTION (FIXED PRG) ================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $animal  = trim($_POST['animal_name']);
    $disease = trim($_POST['disease']);
    $meds    = trim($_POST['medicines']);
    $date    = $_POST['prescription_date'];

    $species = $speciesMap[strtolower($animal)] ?? "Unknown";

    $stmt = $conn->prepare("
        INSERT INTO vet_prescriptions
        (vet_id, animal_name, species, disease, medicines, prescription_date)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param("isssss",
        $vetId,
        $animal,
        $species,
        $disease,
        $meds,
        $date
    );

    if ($stmt->execute()) {
        $_SESSION['success_msg'] = "Prescription saved successfully!";
    }

    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

/* ================= SHOW MESSAGE ONCE ================= */

if (isset($_SESSION['success_msg'])) {
    $msg = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']); // remove after showing once
}

/* ================= FETCH PREVIOUS PRESCRIPTIONS ================= */

$stmt = $conn->prepare("
    SELECT *
    FROM vet_prescriptions
    WHERE vet_id = ?
    ORDER BY created_at DESC
");
$stmt->bind_param("i", $vetId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Vet Prescriptions</title>
<link rel="stylesheet" href="../css/vet-prescriptions.css">
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- ================= HEADER ================= -->
<div class="header">
    <div class="header-left">
        <i class="fa-solid fa-pills"></i>
        <div>
            <h2>Prescriptions</h2>
            <p>Dr. <?= htmlspecialchars($vetName); ?></p>
        </div>
    </div>

    <div class="header-right">
        <button onclick="window.location.href='../vet-dashboard.php'">
            ⬅ Back
        </button>
    </div>
</div>

<!-- ================= FORM ================= -->
<div class="form-container">
    <h3>New Prescription</h3>

    <?php if ($msg): ?>
        <p style="color:#3fffd8;font-weight:bold;margin-bottom:15px;">
            <?= htmlspecialchars($msg); ?>
        </p>
    <?php endif; ?>

    <form method="post">

        <div class="form-row">
            <input type="text"
                   id="animalInput"
                   name="animal_name"
                   list="animalList"
                   placeholder="Type first 2 letters..."
                   required>

            <datalist id="animalList">
                <?php foreach($allAnimals as $animal): ?>
                    <option value="<?= $animal ?>">
                <?php endforeach; ?>
            </datalist>

            <input type="text"
                   id="speciesInput"
                   placeholder="Species"
                   readonly required>
        </div>

        <div class="form-row">
            <input type="text" name="disease"
                   placeholder="Disease"
                   required>

            <input type="date" name="prescription_date" required>
        </div>

        <textarea name="medicines"
                  rows="4"
                  placeholder="Medicines & Dosage"
                  required></textarea>

        <button type="submit" class="btn-save">
            SAVE PRESCRIPTION
        </button>
    </form>
</div>

<!-- ================= TABLE ================= -->
<div class="table-container">
    <h3>Previous Prescriptions</h3>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Animal</th>
                <th>Species</th>
                <th>Disease</th>
                <th>Dosage Details</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>

        <?php
        if ($result->num_rows > 0) {
            $i = 1;
            while ($row = $result->fetch_assoc()) {
        ?>
            <tr>
                <td><?= $i++; ?></td>
                <td><?= htmlspecialchars($row['animal_name']); ?></td>
                <td><?= htmlspecialchars($row['species']); ?></td>
                <td><?= htmlspecialchars($row['disease']); ?></td>
                <td><?= nl2br(htmlspecialchars($row['medicines'])); ?></td>
                <td><?= htmlspecialchars($row['prescription_date']); ?></td>
            </tr>
        <?php }} else { ?>
            <tr><td colspan="6">No prescriptions found.</td></tr>
        <?php } ?>

        </tbody>
    </table>
</div>

<!-- ================= JS ================= -->
<script>
const speciesMap = <?= json_encode($speciesMap); ?>;

document.getElementById("animalInput").addEventListener("input", function() {
    const animal = this.value.trim().toLowerCase();
    const speciesField = document.getElementById("speciesInput");
    speciesField.value = speciesMap[animal] || "";
});
</script>

</body>
</html>