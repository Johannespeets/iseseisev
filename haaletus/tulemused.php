<?php
require 'db.php';
require 'seaded.php';

$read = $db->query(
    'SELECT valik, COUNT(*) AS arv
     FROM haaled
     GROUP BY valik'
)->fetchAll();

// Iga valik algab null hälega, et tulemustes saaks näha ka valikuid, milleks pole veel häält antud.
$haaled = array_fill_keys($valikud, 0);
foreach ($read as $r) {
    if (isset($haaled[$r['valik']])) {
        $haaled[$r['valik']] = (int) $r['arv'];
    }
}

arsort($haaled);
$kokku = array_sum($haaled);
$suurim = max($haaled) ?: 1;
$voitja = $kokku > 0 ? array_key_first($haaled) : null;

// Täiendus: näita viimast viit häält koos salvestamise ajaga.
$viimased = $db->query(
    'SELECT valik, aeg
     FROM haaled
     ORDER BY id DESC
     LIMIT 5'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="et">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tulemused</title>
    <link rel="stylesheet" href="stiil.css">
</head>
<body>
<main>
    <h1>Tulemused</h1>
    <p class="vaike"><?= htmlspecialchars($kusimus) ?> · hääli kokku: <?= $kokku ?></p>

    <?php foreach ($haaled as $valik => $arv): ?>
        <?php
        $laius = round(($arv / $suurim) * 100);
        $protsent = $kokku > 0 ? round(($arv / $kokku) * 100) : 0;
        ?>
        <div class="rida<?= $valik === $voitja ? ' voitja' : '' ?>">
            <div class="silt">
                <span><?= htmlspecialchars($valik) ?></span>
                <strong><?= $arv ?> (<?= $protsent ?>%)</strong>
            </div>
            <div class="tulp" aria-label="<?= htmlspecialchars($valik) ?>: <?= $protsent ?>%">
                <div class="taide" style="width: <?= $laius ?>%"></div>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if ($viimased): ?>
        <section class="viimased">
            <h2>Viimased 5 häält</h2>
            <ul>
                <?php foreach ($viimased as $haal): ?>
                    <li>
                        <?= htmlspecialchars($haal['valik']) ?>
                        <time><?= htmlspecialchars($haal['aeg']) ?></time>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <p><a href="index.php">Tagasi hääletama</a></p>
</main>
</body>
</html>
