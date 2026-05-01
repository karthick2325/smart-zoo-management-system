<?php

include "animals-data.php";

/* =============================
   GET ANIMAL NAME
============================= */

$animal = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : "Unknown";

/* =============================
   IMAGE NAME FORMAT
============================= */

$image = strtolower(str_replace(" ","_",$animal));

/* =============================
   SOUND FILE
============================= */

$sound = "../sounds/".$image.".mp3";

/* =============================
   DEFAULT DATA
============================= */

$data = $animalData[$animal] ?? [
"zoo_name"=>$animal,
"name_ta"=>"தகவல் இல்லை",
"name_en"=>$animal,
"type"=>"Animal",
"scientific"=>"Unknown",
"habitat"=>"Unknown",
"diet"=>"Unknown",
"lifespan"=>"Unknown",
"weight"=>"Unknown",
"speed"=>"Unknown",
"status"=>"Unknown",
"fact"=>"Information coming soon.",
"fact_ta"=>"தகவல் இல்லை"
];

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title><?= $data['name_en'] ?> Details</title>

<link rel="stylesheet" href="../css/zoo_animals.css">

<style>

/* =============================
   DETAILS CONTAINER
============================= */

.details-container{

max-width:1000px;
margin:100px auto;
padding:40px;

background:rgba(255,255,255,0.06);

border:2px solid rgba(0,200,255,0.7);
border-radius:20px;

backdrop-filter:blur(12px);

box-shadow:
0 0 20px rgba(0,200,255,0.6),
0 0 40px rgba(0,200,255,0.4);

text-align:center;
color:white;

}

/* =============================
   ZOO TITLE
============================= */

.zoo-title{

font-size:22px;
margin-bottom:15px;

color:#00e1ff;
text-shadow:0 0 10px #00c8ff;

}

/* =============================
   ANIMAL NAME
============================= */

.animal-name{

font-size:36px;
color:#7ddcff;
text-shadow:0 0 12px #00c8ff;

}

.animal-name-ta{

font-size:22px;
margin-bottom:20px;

}

/* =============================
   IMAGE CARD
============================= */

.image-card{

width:280px;
margin:30px auto;

background:rgba(255,255,255,0.06);

border:2px solid rgba(0,200,255,0.7);
border-radius:16px;

padding:20px;

backdrop-filter:blur(10px);

box-shadow:0 0 20px rgba(0,200,255,0.6);

transition:0.3s;

}

.image-card:hover{

transform:scale(1.05);

box-shadow:
0 0 30px rgba(0,200,255,1),
0 0 60px rgba(0,200,255,0.6);

}

.image-card img{

width:100%;
height:220px;
object-fit:contain;

}

/* =============================
   SOUND CARD
============================= */

.sound-card{

margin-top:20px;

background:rgba(0,200,255,0.1);
border:1px solid rgba(0,200,255,0.6);

padding:15px;
border-radius:10px;

}

/* =============================
   INFO GRID
============================= */

.info-grid{

display:grid;

grid-template-columns:1fr 1fr;

gap:15px;

margin-top:30px;

text-align:left;

}

.info-box{

background:rgba(0,0,0,0.3);

padding:12px;

border-radius:8px;

border:1px solid rgba(0,200,255,0.5);

}

/* =============================
   FACT BOX
============================= */

.fact-box{

margin-top:30px;

background:rgba(0,200,255,0.1);

border:1px solid rgba(0,200,255,0.6);

padding:18px;

border-radius:10px;

}

/* =============================
   BACK BUTTON
============================= */

.back-btn{

margin-top:30px;

display:inline-block;

padding:10px 18px;

background:#3498db;

color:white;

text-decoration:none;

border-radius:6px;

font-size:14px;

}

.back-btn:hover{

background:#217dbb;

}

@media(max-width:700px){

.info-grid{
grid-template-columns:1fr;
}

}

</style>

</head>

<body>

<div class="bg-overlay"></div>

<div class="details-container">

<div class="zoo-title">SMART ZOO – ANIMAL INFORMATION</div>

<div class="animal-name"><?= $data['name_en'] ?></div>

<div class="animal-name-ta"><?= $data['name_ta'] ?></div>

<!-- IMAGE CARD -->

<div class="image-card">

<img src="../images/animals/<?= $image ?>.png">

</div>

<!-- SOUND PLAYER -->

<div class="sound-card">

<b>Animal Sound</b><br><br>

<audio controls>
<source src="<?= $sound ?>" type="audio/mpeg">
Your browser does not support audio.
</audio>

</div>

<div class="info-grid">

<div class="info-box"><b>Zoo Display Name:</b> <?= $data['zoo_name'] ?></div>

<div class="info-box"><b>Type:</b> <?= $data['type'] ?></div>

<div class="info-box"><b>Scientific Name:</b> <?= $data['scientific'] ?></div>

<div class="info-box"><b>Habitat:</b> <?= $data['habitat'] ?></div>

<div class="info-box"><b>Diet:</b> <?= $data['diet'] ?></div>

<div class="info-box"><b>Lifespan:</b> <?= $data['lifespan'] ?></div>

<div class="info-box"><b>Average Weight:</b> <?= $data['weight'] ?></div>

<div class="info-box"><b>Top Speed:</b> <?= $data['speed'] ?></div>

<div class="info-box"><b>Conservation Status:</b> <?= $data['status'] ?></div>

</div>

<div class="fact-box">

<b>Fun Fact (English):</b><br>
<?= $data['fact'] ?>

<br><br>

<b>சுவாரஸ்யமான தகவல் (Tamil):</b><br>
<?= $data['fact_ta'] ?>

</div>

<a class="back-btn" href="zoo_animals.php">⬅ Back to Animals</a>

</div>

</body>
</html>