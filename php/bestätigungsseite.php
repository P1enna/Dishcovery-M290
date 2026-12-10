<?php
session_start();

// Bestellung abschliessen: Warenkorb als Bestellung merken und leeren
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['aktion'] ?? '') === 'bestellen'
    && !empty($_SESSION['warenkorb'])
) {
    $_SESSION['bestellung'] = $_SESSION['warenkorb'];
    $_SESSION['warenkorb'] = [];

    // TODO: Bestellung in der Datenbank speichern

    // Seite neu laden, damit beim Aktualisieren nicht nochmals bestellt wird
    header('Location: ' . rawurlencode('bestätigungsseite.php'));
    exit;
}

$bestellung = $_SESSION['bestellung'] ?? [];
?>
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DISHCOVERY | Bestätigung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <div class="page">

        <header class="site-header">
            <nav class="navbar" aria-label="Hauptnavigation">
                <a href="../index.php" class="logo">
                    <!-- PLATZHALTER: rote Fläche löschen und den Kommentar darunter wieder aktivieren -->
                    <span class="logo-placeholder">LOGO</span>
                    <!-- <img src="../media/logo.png" alt="DISHCOVERY: cook your way around the world"> -->
                </a>

                <ul class="nav-links">
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="laender-uebersicht.php">Länder</a></li>
                </ul>

                <div class="nav-actions">
                    <a href="warenkorb.php" class="cart" aria-label="Warenkorb">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="9" cy="20" r="1.5" />
                            <circle cx="18" cy="20" r="1.5" />
                            <path d="M2 3h3l2.7 12.4a1.5 1.5 0 0 0 1.5 1.1h8.9a1.5 1.5 0 0 0 1.5-1.1L22 7H6" />
                        </svg>
                        <span class="cart-badge"><?= count($_SESSION['warenkorb'] ?? []) ?></span>
                    </a>
                </div>
            </nav>
        </header>

        <main class="content">

            <?php if (empty($bestellung)): ?>

                <h1 class="page-title">Keine Bestellung</h1>
                <span class="hero-line" aria-hidden="true"></span>
                <p class="cart-empty">Du hast noch nichts bestellt.</p>
                <a href="laender-uebersicht.php" class="btn">Länder entdecken</a>

            <?php else: ?>

                <h1 class="page-title">Vielen Dank für deine Bestellung!</h1>
                <span class="hero-line" aria-hidden="true"></span>

                <p class="order-text ph-text">[Platzhalter: Dankestext, z. B. wann die Zutaten geliefert werden]</p>

                <p class="order-meta">
                    Bestellnummer: <span class="ph-text">[Platzhalter: Bestellnummer]</span><br>
                    Lieferdatum: <span class="ph-text">[Platzhalter: Lieferdatum]</span>
                </p>

                <h2 class="order-heading">Deine Bestellung</h2>

                <ul class="cart-list">
                    <?php foreach ($bestellung as $artikel): ?>
                        <li class="cart-item">
                            <!-- PLATZHALTER: rote Fläche löschen und den Kommentar darunter wieder aktivieren -->
                            <span class="cart-img-placeholder">BILD</span>
                            <!-- <img class="cart-img" src="../media/dishes/<?= htmlspecialchars($artikel['bild']) ?>" alt=""> -->

                            <div class="cart-info">
                                <span class="dialog-country"><?= htmlspecialchars($artikel['land']) ?></span>
                                <strong class="cart-dish"><?= htmlspecialchars($artikel['gericht']) ?></strong>
                                <span><?= $artikel['personen'] ?> Personen</span>
                                <?php if ($artikel['wuensche'] !== ''): ?>
                                    <span class="cart-notes">Wünsche: <?= htmlspecialchars($artikel['wuensche']) ?></span>
                                <?php endif; ?>
                                <span>Preis: <span class="ph-text">[Platzhalter: Preis]</span></span>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <p class="cart-total">Total: <span class="ph-text">[Platzhalter: Total]</span></p>

                <a href="../index.php" class="btn">Zurück zur Startseite</a>

            <?php endif; ?>

        </main>

    </div>

</body>

</html>
