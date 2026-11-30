<?php
// Calendrier de l'Avent 2026 - VERSION FINALE (correction)
require 'messages.php';

$jourDuMois = (int) date('j');
$mois       = (int) date('n');

// En décembre : les cases jusqu'au jour actuel sont ouvertes.
// Hors décembre (mode démo pour le TP) : toutes les cases sont ouvertes.
$derniereCaseOuverte = ($mois === 12) ? $jourDuMois : 24;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendrier de l'Avent</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>🎅 Calendrier de l'Avent</h1>
    <p class="sous-titre">
        <?= (25 - (int) date('j')) ?> jour(s) avant Noël 🎄
    </p>

    <div class="grille">
        <?php for ($jour = 1; $jour <= 24; $jour++): ?>
            <?php $ouverte = $jour <= $derniereCaseOuverte; ?>
            <div class="case <?= $ouverte ? 'ouverte' : 'fermee' ?>">
                <span class="numero"><?= $jour ?></span>
                <?php if ($ouverte): ?>
                    <p class="message" hidden><?= $messages[$jour] ?></p>
                <?php else: ?>
                    <p class="cadenas">🔒</p>
                <?php endif; ?>
            </div>
        <?php endfor; ?>
    </div>

    <script src="script.js" defer></script>
</body>
</html>
