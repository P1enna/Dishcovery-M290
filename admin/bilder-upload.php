<?php
// Upload-Seite für Gerichts- und Flaggenbilder.
// Die Bilder landen auf dem Server, auf dem diese Seite läuft (z. B. Plesk):
//   Gerichte -> uploads/dishes/
//   Flaggen  -> uploads/flags/
//   Logo     -> uploads/logo/   (Datei muss logo.png heissen)
// Der Dateiname bleibt gleich, damit die Seiten das Bild über den Namen finden.
//
// WICHTIG: Diesen Ordner (admin/) in Plesk mit Passwort schützen
// oder die Datei nach dem Hochladen vom Server löschen.

$zielOrdner = [
    'dishes' => __DIR__ . '/../uploads/dishes/',
    'flags'  => __DIR__ . '/../uploads/flags/',
    'logo'   => __DIR__ . '/../uploads/logo/',
];

$erlaubt = ['jpg', 'jpeg', 'png', 'webp'];
$meldungen = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $typ = $_POST['typ'] ?? '';

    if (!isset($zielOrdner[$typ])) {
        $meldungen[] = ['fehler', 'Bitte «Gerichte», «Flaggen» oder «Logo» auswählen.'];
    } elseif (empty($_FILES['files']['name'][0])) {
        $meldungen[] = ['fehler', 'Keine Datei ausgewählt.'];
    } else {
        $ordner = $zielOrdner[$typ];

        // Ordner anlegen, falls er noch nicht existiert
        if (!is_dir($ordner)) {
            mkdir($ordner, 0755, true);
        }

        // Jede ausgewählte Datei einzeln prüfen und speichern
        foreach ($_FILES['files']['name'] as $i => $name) {
            $name = basename($name);

            if ($_FILES['files']['error'][$i] !== UPLOAD_ERR_OK) {
                $meldungen[] = ['fehler', "$name: Upload-Fehler (Code {$_FILES['files']['error'][$i]})."];
                continue;
            }

            // Nur einfache Dateinamen erlauben: Buchstaben, Zahlen, _ - .
            if (!preg_match('/^[A-Za-z0-9_\-.]+$/', $name)) {
                $meldungen[] = ['fehler', "$name: Dateiname enthält ungültige Zeichen (keine Umlaute oder Leerzeichen)."];
                continue;
            }

            $endung = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (!in_array($endung, $erlaubt, true)) {
                $meldungen[] = ['fehler', "$name: Dateityp nicht erlaubt."];
                continue;
            }

            // Prüfen, ob es wirklich ein Bild ist
            if (getimagesize($_FILES['files']['tmp_name'][$i]) === false) {
                $meldungen[] = ['fehler', "$name: Ist kein gültiges Bild."];
                continue;
            }

            // Speichern (ein Bild mit gleichem Namen wird ersetzt)
            if (move_uploaded_file($_FILES['files']['tmp_name'][$i], $ordner . $name)) {
                $meldungen[] = ['ok', "$name hochgeladen."];
            } else {
                $meldungen[] = ['fehler', "$name: Speichern fehlgeschlagen."];
            }
        }
    }
}

// Bereits hochgeladene Bilder zählen
$anzahl = [];
foreach ($zielOrdner as $typ => $ordner) {
    $anzahl[$typ] = is_dir($ordner) ? count(glob($ordner . '*.{jpg,jpeg,png,webp}', GLOB_BRACE)) : 0;
}
?>
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>DISHCOVERY | Bilder hochladen</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <div class="page">
        <main class="content">

            <h1 class="page-title">Bilder hochladen</h1>
            <span class="hero-line" aria-hidden="true"></span>

            <p class="upload-info">
                Auf dem Server: <?= $anzahl['dishes'] ?> Gerichtsbilder, <?= $anzahl['flags'] ?> Flaggen,
                Logo <?= $anzahl['logo'] > 0 ? 'vorhanden' : 'fehlt' ?>.<br>
                Das Logo muss <strong>logo.png</strong> heissen.<br>
                Erlaubt: <?= implode(', ', $erlaubt) ?>. Mehrere Dateien auf einmal möglich.
            </p>

            <?php if ($meldungen): ?>
                <ul class="upload-messages">
                    <?php foreach ($meldungen as [$art, $text]): ?>
                        <li class="upload-<?= $art ?>"><?= htmlspecialchars($text) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="upload-form">
                <fieldset>
                    <legend>Art der Bilder</legend>
                    <label><input type="radio" name="typ" value="dishes" checked> Gerichte</label>
                    <label><input type="radio" name="typ" value="flags"> Flaggen</label>
                    <label><input type="radio" name="typ" value="logo"> Logo</label>
                </fieldset>

                <input type="file" name="files[]" multiple required accept=".jpg,.jpeg,.png,.webp">

                <button type="submit" class="btn">Hochladen</button>
            </form>

        </main>
    </div>

</body>

</html>
