<?php
declare(strict_types=1);
require_once __DIR__ . '/classes/Charmander.php';
session_start();

if (!isset($_SESSION['pokemon'])) {
    $_SESSION['pokemon'] = serialize(new Charmander());
}

$poke = unserialize($_SESSION['pokemon']);
$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $type      = $_POST['type'] ?? 'attack';
    $intensity = (int)($_POST['intensity'] ?? 10);

    $result = $poke->train($type, $intensity);

    $_SESSION['pokemon'] = serialize($poke);

    $historyFile = __DIR__ . '/data/history.json';
    if (!file_exists(dirname($historyFile))) {
        mkdir(dirname($historyFile), 0777, true);
    }

    $histories = [];
    if (file_exists($historyFile)) {
        $json = file_get_contents($historyFile);
        $histories = json_decode($json, true) ?: [];
    }

    $histories[] = [
        'pokemon'        => $poke->getName(),
        'type'           => $result['type'],
        'intensity'      => $result['intensity'],
        'level_before'   => $result['before']['level'],
        'level_after'    => $result['after']['level'],
        'hp_before'      => $result['before']['hp'],
        'hp_after'       => $result['after']['hp'],
        'special'        => $result['special'],
        'time'           => $result['time']
    ];

    file_put_contents($historyFile, json_encode($histories, JSON_PRETTY_PRINT));

    $message = $result;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>PokéCare - Latihan</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">

    <h2 class="card">Halaman Latihan - <?= $poke->getName() ?></h2>

    <div class="card">
      <form method="post">
        <div class="form-row">
          <label>Jenis Latihan</label>
          <select name="type">
            <option value="attack">Attack</option>
            <option value="defense">Defense</option>
            <option value="speed">Speed</option>
          </select>
        </div>

        <div class="form-row">
          <label>Intensitas</label>
          <input type="number" name="intensity" min="1" max="1000" value="20" required>
        </div>

        <div style="margin-top:12px">
          <button class="btn" type="submit">Lakukan Latihan</button>
          <a class="btn" style="background:#666;text-decoration:none" href="index.php">Beranda</a>
          <a class="btn" style="background:#444;text-decoration:none" href="history.php">Riwayat</a>
          <a class="btn" style="background:#555;text-decoration:none" href="reset.php">Reset Status</a>
        </div>

      </form>
    </div>

    <?php if ($message): ?>
      <div class="card" style="margin-top:12px">
        <h3>Hasil Latihan</h3>
        <p>Jenis: <?= $message['type'] ?> — Intensitas: <?= $message['intensity'] ?></p>
        <p>Level: <?= $message['before']['level'] ?> → <?= $message['after']['level'] ?></p>
        <p>HP: <?= $message['before']['hp'] ?> → <?= $message['after']['hp'] ?></p>
        <p>Jurus: <?= $message['special'] ?></p>
        <p class="small">Waktu: <?= $message['time'] ?></p>
      </div>
    <?php endif; ?>

  </div>
</body>
</html>
