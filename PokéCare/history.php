<?php
declare(strict_types=1);

$historyFile = __DIR__ . '/data/history.json';
$histories   = [];

if (file_exists($historyFile)) {
    $json = file_get_contents($historyFile);
    $histories = json_decode($json, true) ?: [];
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>PokéCare - Riwayat</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">

    <h2 class="card">Riwayat Latihan</h2>

    <div class="card history-list">
      <?php if (empty($histories)): ?>
        <p class="small">Belum ada sesi latihan.</p>
      <?php else: ?>
        <?php foreach (array_reverse($histories) as $h): ?>
          <div class="history-item">
            <strong><?= $h['pokemon'] ?></strong>
            <span class="small"> — <?= $h['time'] ?></span>
            <p>Jenis: <?= $h['type'] ?> | Intensitas: <?= $h['intensity'] ?></p>
            <p>Level: <?= $h['level_before'] ?> → <?= $h['level_after'] ?></p>
            <p>HP: <?= $h['hp_before'] ?> → <?= $h['hp_after'] ?></p>
            <p class="small">Jurus: <?= $h['special'] ?></p>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div style="margin-top:10px">
      <a class="btn" href="index.php">Beranda</a>
      <a class="btn" href="train.php">Latihan</a>
    </div>

  </div>
</body>
</html>
