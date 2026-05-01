<?php
/* ======================
   ANIMAL DATA
====================== */

$mammals = [
"Lion","Tiger","Elephant","Giraffe","Zebra","Panda","Rhino","Bear","PolarBear","Hippopotamus",
"Monkey","Chimpanzee","Gorilla","Orangutan","Deer","Moose","Elk","Bison","Wolf","Fox","Jackal",
"Hyena","Leopard","Cheetah","Cougar","Lynx","Bobcat","Wild Boar","Pig","Goat","Sheep","Cow",
"Buffalo","Yak","Kangaroo","Koala","Platypus","Sloth","Armadillo","Anteater","Meerkat","Otter",
"Beaver","Mole","Hedgehog","Rabbit","Hare","Squirrel","Chinchilla","Bat"
];

$aquatic = [
"Dolphin","Whale","Shark","Orca","Octopus","Squid","Jellyfish","Crab","Lobster","SeaTurtle",
"Starfish","Seahorse","MantaRay","Eel","Piranha","Salmon","Tuna","Clownfish","Anglerfish","Swordfish"
];

$birds = [
"Peacock","Parrot","Eagle","Owl","Flamingo","Penguin","Swan","Duck","Goose","Ostrich",
"Emu","Falcon","Hawk","Vulture","Crow","Sparrow","Woodpecker","Pigeon","Kingfisher","Heron"
];

$reptiles = [
"Snake","Anaconda","Cobra","Python","Crocodile","Alligator","Iguana","Gecko","Chameleon",
"KomodoDragon","MonitorLizard","SeaSnake"
];

$amphibians = ["Frog","Toad","Salamander","Newt","Caecilian"];

$insects = [
"Butterfly","Bee","Ant","Spider","Scorpion","Grasshopper",
"Cricket","Ladybug","Mantis","Cockroach"
];

/* ======================
   TOTAL COUNT CALCULATION
====================== */

$totalAnimals =
    count($mammals) +
    count($aquatic) +
    count($birds) +
    count($reptiles) +
    count($amphibians) +
    count($insects);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Zoo Animals Dashboard</title>
    <link rel="stylesheet" href="css/animals.css">
</head>
<body>

<div class="bg-overlay"></div>

<div class="dashboard">
    <h1 class="title">ZOO ANIMALS DASHBOARD</h1>
    <h3 style="text-align:center; margin-bottom:20px;">
        Total Animals: <?= $totalAnimals ?>
    </h3>

    <!-- ================= MAMMALS ================= -->
    <h2 class="category-title">🐾 Mammals</h2>
    <div class="cards-container">
        <?php foreach($mammals as $animal): 
            $img = strtolower(str_replace(" ","_",$animal)); ?>
            <div class="animal-card">
                <img src="images/animals/<?= $img ?>.png">
                <h3><?= $animal ?></h3>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ================= AQUATIC ================= -->
    <h2 class="category-title">🐟 Aquatic Animals</h2>
    <div class="cards-container">
        <?php foreach($aquatic as $animal): 
            $img = strtolower(str_replace(" ","_",$animal)); ?>
            <div class="animal-card">
                <img src="images/animals/<?= $img ?>.png">
                <h3><?= $animal ?></h3>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ================= BIRDS ================= -->
    <h2 class="category-title">🦜 Birds</h2>
    <div class="cards-container">
        <?php foreach($birds as $animal): 
            $img = strtolower(str_replace(" ","_",$animal)); ?>
            <div class="animal-card">
                <img src="images/animals/<?= $img ?>.png">
                <h3><?= $animal ?></h3>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ================= REPTILES ================= -->
    <h2 class="category-title">🦎 Reptiles</h2>
    <div class="cards-container">
        <?php foreach($reptiles as $animal): 
            $img = strtolower(str_replace(" ","_",$animal)); ?>
            <div class="animal-card">
                <img src="images/animals/<?= $img ?>.png">
                <h3><?= $animal ?></h3>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ================= AMPHIBIANS ================= -->
    <h2 class="category-title">🐸 Amphibians</h2>
    <div class="cards-container">
        <?php foreach($amphibians as $animal): 
            $img = strtolower(str_replace(" ","_",$animal)); ?>
            <div class="animal-card">
                <img src="images/animals/<?= $img ?>.png">
                <h3><?= $animal ?></h3>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ================= INSECTS ================= -->
    <h2 class="category-title">🐞 Insects</h2>
    <div class="cards-container">
        <?php foreach($insects as $animal): 
            $img = strtolower(str_replace(" ","_",$animal)); ?>
            <div class="animal-card">
                <img src="images/animals/<?= $img ?>.png">
                <h3><?= $animal ?></h3>
            </div>
        <?php endforeach; ?>
    </div>

</div>

</body>
</html>