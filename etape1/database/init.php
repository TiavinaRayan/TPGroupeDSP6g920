<?php
// Recrée la base : php database/init.php
$f = __DIR__ . '/app.sqlite';
if (file_exists($f)) unlink($f);
$pdo = new PDO('sqlite:' . $f);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
foreach (['01_schema', '02_donnees'] as $s) $pdo->exec(file_get_contents(__DIR__ . "/../sql/$s.sql"));
echo "Base créée\n";
