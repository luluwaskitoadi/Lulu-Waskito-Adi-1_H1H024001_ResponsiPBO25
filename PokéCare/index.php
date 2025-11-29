<?php
declare(strict_types=1);
require_once __DIR__ . '/classes/Charmander.php';
session_start();

if (!isset($_SESSION['pokemon'])) {
    $_SESSION['pokemon'] = serialize(new Charmander());
}

$poke  = unserialize($_SESSION['pokemon']);

$userImage = 'assets/charmander.png'; 
$imageSrc  = $userImage;

$hp    = $poke->getHp();
$level = $poke->getLevel();

$phase = $level < 10 ? "Young Flame" :
         ($level < 25 ? "Blaze Growth" : "Inferno Stage");

$hpColor = $hp < 40 ? "#d62828" :
           ($hp < 80 ? "#f77f00" : "#43aa8b");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>PokéCare - Beranda</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

  <div class="header">

    <div class="fire">
      <img src="<?= htmlspecialchars($imageSrc) ?>"
           class="poke-img"
           onerror="this.src='https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/4.png'">
    </div>

    <div>

      <h1 class="card">PokéCare — <?= htmlspecialchars($poke->getName()) ?></h1>

      <div class="card small">
        <p>Type: <strong><?= $poke->getType() ?></strong></p>
        <p>Level: <strong><?= $level ?></strong></p>
        <p>HP: <strong><?= $hp ?></strong></p>
        <p>Stage: <strong><?= $phase ?></strong></p>
        <p style="color:<?= $hpColor ?>">HP Status Indicator</p>
        <p>Jurus Spesial: <strong><?= $poke->specialMove() ?></strong></p>

        <p>Charmander adalah Pokémon tipe api. Api pada ujung ekornya menunjukkan energi hidupnya. Semakin besar kekuatannya, semakin kuat cahaya apinya.</p>
      </div>

      <nav>
        <a href="train.php">Mulai Latihan</a>
        <a href="history.php">Riwayat Latihan</a>
      </nav>

    </div>

  </div>

</div>

</body>
</html>
