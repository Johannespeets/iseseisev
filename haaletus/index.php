<?php
require 'db.php';
require 'seaded.php';

$teade = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valik = $_POST['valik'] ?? '';

    if (in_array($valik, $valikud, true)) {
        $lause = $db->prepare('INSERT INTO haaled (valik) VALUES (?)');
        $lause->execute([$valik]);
        header('Location: tulemused.php');
        exit;
    }

    $teade = 'Vali üks vastusevariant.';
}
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hääletus</title>
    <link rel="stylesheet" href="stiil.css">
</head>
<body>
<main>
    <h1><?= htmlspecialchars($kusimus) ?></h1>
    <?php if ($teade): ?>
        <p class="viga"><?= htmlspecialchars($teade) ?></p>
    <?php endif; ?>
    <form method="post">
        <?php foreach ($valikud as $v): ?>
            <label class="valik">
                <input type="radio" name="valik" value="<?= htmlspecialchars($v, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($v) ?>
            </label>
        <?php endforeach; ?>
        <button type="submit">Hääleta</button>
    </form>
    <p><a href="tulemused.php">Vaata tulemusi</a></p>
</main>
</body>
</html>
