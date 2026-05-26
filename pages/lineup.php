<?php
require '../config/database.php';

$stmt = $pdo->query("SELECT * FROM acts");
$acts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programma</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="topbar">
    <div class="logo">❤️U FESTIVAL</div>
</header>

<main class="container">

    <h1>Programma</h1>

    <div class="timetable">

        <div class="stage-row">
            <div class="stage-name">Poton</div>

            <?php foreach($acts as $act): ?>

                <div class="act">
                    <h3><?= $act['name']; ?></h3>
                    <p><?= $act['description_nl']; ?></p>
                </div>

            <?php endforeach; ?>

             </div>

    </div>

</main>

<nav class="bottom-nav">
    <a href="../index.php">🏠</a>
    <a href="info.php">ℹ️</a>
    <a href="lineup.php">🎵</a>
    <a href="map.php">📍</a>
</nav>

</body>
</html>