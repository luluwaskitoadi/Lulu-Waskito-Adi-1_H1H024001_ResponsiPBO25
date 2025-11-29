<?php
declare(strict_types=1);
require_once __DIR__ . '/classes/Charmander.php';
session_start();

$_SESSION['pokemon'] = serialize(new Charmander());
file_put_contents(__DIR__ . '/data/history.json', json_encode([], JSON_PRETTY_PRINT));

header("Location: index.php");
exit;
