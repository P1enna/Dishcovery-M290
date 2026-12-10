<?php
require __DIR__ . '/db.php';
$tables = db()->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="utf-8">
    <title>Tabellen</title>
</head>

<body>
    <h1>Tabellen in der Datenbank</h1>
    <ul>
        <?php foreach ($tables as $t): ?>
            <li><?= htmlspecialchars($t) ?></li>
        <?php endforeach; ?>
    </ul>
</body>

</html>