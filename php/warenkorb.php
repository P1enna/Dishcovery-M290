<?php
// Der Warenkorb liegt in der Session, solange der Browser offen ist.
// Später kann er in der Datenbank gespeichert werden.
session_start();

if (!isset($_SESSION['warenkorb'])) {
    $_SESSION['warenkorb'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aktion = $_POST['aktion'] ?? '';

    // Gericht aus dem Pop-up der Länderseite hinzufügen
    if ($aktion === 'hinzufuegen' && !empty($_POST['gericht'])) {
        $personen = (int) ($_POST['personen'] ?? 2);
        $personen = max(2, min(10, $personen));

        $_SESSION['warenkorb'][] = [
            'gericht'  => trim($_POST['gericht']),
            'land'     => trim($_POST['land'] ?? ''),
            'bild'     => basename($_POST['bild'] ?? ''),
            'personen' => $personen,
            'wuensche' => trim($_POST['wuensche'] ?? ''),
        ];
    }

    // Gericht aus dem Warenkorb entfernen
    if ($aktion === 'entfernen' && isset($_POST['index'])) {
        unset($_SESSION['warenkorb'][(int) $_POST['index']]);
        $_SESSION['warenkorb'] = array_values($_SESSION['warenkorb']);
    }

    // Seite neu laden, damit beim Aktualisieren nichts doppelt hinzugefügt wird
    header('Location: warenkorb.php');
    exit;
}

$warenkorb = $_SESSION['warenkorb'];
?>
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DISHCOVERY | Warenkorb</title>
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
                    <a href="warenkorb.php" class="cart active" aria-label="Warenkorb" aria-current="page">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="9" cy="20" r="1.5" />
                            <circle cx="18" cy="20" r="1.5" />
                            <path d="M2 3h3l2.7 12.4a1.5 1.5 0 0 0 1.5 1.1h8.9a1.5 1.5 0 0 0 1.5-1.1L22 7H6" />
                        </svg>
                        <span class="cart-badge"><?= count($warenkorb) ?></span>
                    </a>
                </div>
            </nav>
        </header>

        <main class="content">

            <h1 class="page-title">Warenkorb</h1>
            <span class="hero-line" aria-hidden="true"></span>

            <?php if (empty($warenkorb)): ?>

                <p class="cart-empty">Dein Warenkorb ist leer.</p>
                <a href="laender-uebersicht.php" class="btn">Länder entdecken</a>

            <?php else: ?>

                <ul class="cart-list">
                    <?php foreach ($warenkorb as $i => $artikel): ?>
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

                            <form method="post" action="warenkorb.php">
                                <input type="hidden" name="aktion" value="entfernen">
                                <input type="hidden" name="index" value="<?= $i ?>">
                                <button type="submit" class="link-button">Entfernen</button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <p class="cart-total">Total: <span class="ph-text">[Platzhalter: Total]</span></p>

                <!-- Weiter zur Bestätigung -->
                <form method="post" action="bestätigungsseite.php">
                    <input type="hidden" name="aktion" value="bestellen">
                    <button type="submit" class="btn">Jetzt bestellen</button>
                </form>

            <?php endif; ?>

        </main>

    </div>

</body>

</html>
