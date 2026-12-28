<?php
// Session für den Warenkorb (Anzahl im Warenkorb-Symbol) und für Meldungen
session_start();

// =====================================================================
// SQL-BEFEHLE: Tabellen- und Spaltennamen hier an eure Tabelle
// in Plesk anpassen
// =====================================================================
const SQL_GET_ALLE  = 'SELECT id, land, name, bild, beschreibung, preis FROM gerichte ORDER BY land, name';
const SQL_GET_EINS  = 'SELECT id, land, name, bild, beschreibung, preis FROM gerichte WHERE id = ?';
const SQL_INSERT    = 'INSERT INTO gerichte (land, name, bild, beschreibung, preis) VALUES (?, ?, ?, ?, ?)';
const SQL_UPDATE    = 'UPDATE gerichte SET land = ?, name = ?, bild = ?, beschreibung = ?, preis = ? WHERE id = ?';
const SQL_DELETE    = 'DELETE FROM gerichte WHERE id = ?';

// Ordner für hochgeladene Gerichtsbilder (im Browser: /media/dishes/...)
$bildOrdner = __DIR__ . '/media/dishes/';

// Text sicher ins HTML schreiben
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Bild aus dem Formular speichern. Gibt den Dateinamen zurück,
// oder null, wenn kein Bild ausgewählt wurde.
function bildHochladen($ordner)
{
    if (empty($_FILES['bild']) || $_FILES['bild']['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($_FILES['bild']['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Fehler beim Hochladen des Bildes.');
    }

    $endung = strtolower(pathinfo($_FILES['bild']['name'], PATHINFO_EXTENSION));
    if (!in_array($endung, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        throw new RuntimeException('Nur Bilder vom Typ jpg, jpeg, png oder webp sind erlaubt.');
    }
    if (getimagesize($_FILES['bild']['tmp_name']) === false) {
        throw new RuntimeException('Die Datei ist kein gültiges Bild.');
    }

    if (!is_dir($ordner)) {
        mkdir($ordner, 0755, true);
    }

    // Zufälliger Name, damit kein bestehendes Bild überschrieben wird
    $neuerName = bin2hex(random_bytes(16)) . '.' . $endung;

    if (!move_uploaded_file($_FILES['bild']['tmp_name'], $ordner . $neuerName)) {
        throw new RuntimeException('Das Bild konnte nicht gespeichert werden.');
    }
    return $neuerName;
}

// Bild löschen, aber nur, wenn es über diese Seite hochgeladen wurde
// (zufälliger Name). So bleiben die Originalbilder in media/dishes/ sicher.
function bildLoeschen($bild, $ordner)
{
    if (preg_match('/^[0-9a-f]{32}\.(jpg|jpeg|png|webp)$/', $bild) && is_file($ordner . $bild)) {
        unlink($ordner . $bild);
    }
}

// ---------- Verbindung zur Datenbank ----------
// Zugangsdaten stehen in php/config.php (nicht auf GitHub)
$pdo = null;
$dbFehler = '';

if (!file_exists(__DIR__ . '/php/config.php')) {
    $dbFehler = 'php/config.php fehlt. Vorlage: php/config.beispiel.php';
} else {
    require __DIR__ . '/php/config.php';
    try {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    } catch (PDOException $ex) {
        // Genaue Fehlermeldung anzeigen (hilft beim Einrichten, später wieder entfernen)
        $dbFehler = 'Keine Verbindung zur Datenbank. Bitte Zugangsdaten in php/config.php prüfen. Fehler: ' . $ex->getMessage();
    }
}

// ---------- INSERT, UPDATE, DELETE (Formulare schicken POST) ----------
if ($pdo && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $aktion       = $_POST['aktion'] ?? '';
    $id           = (int) ($_POST['id'] ?? 0);
    $land         = trim($_POST['land'] ?? '');
    $name         = trim($_POST['name'] ?? '');
    $beschreibung = trim($_POST['beschreibung'] ?? '');
    $preis        = trim($_POST['preis'] ?? '');

    try {
        // Eingaben prüfen (für INSERT und UPDATE)
        if ($aktion === 'insert' || $aktion === 'update') {
            if ($land === '' || $name === '') {
                throw new RuntimeException('Land und Name müssen ausgefüllt sein.');
            }
            if ($preis !== '' && !is_numeric($preis)) {
                throw new RuntimeException('Der Preis muss eine Zahl sein.');
            }
            $preis        = $preis === '' ? null : (float) $preis;
            $beschreibung = $beschreibung === '' ? null : $beschreibung;
        }

        // INSERT: neues Gericht anlegen
        if ($aktion === 'insert') {
            $bild = bildHochladen($bildOrdner);
            if ($bild === null) {
                throw new RuntimeException('Bitte ein Bild auswählen.');
            }
            $pdo->prepare(SQL_INSERT)->execute([$land, $name, $bild, $beschreibung, $preis]);
            $_SESSION['meldung'] = ['ok', "«{$name}» wurde hinzugefügt."];
        }

        // UPDATE: bestehendes Gericht ändern (Bild nur, wenn ein neues gewählt wurde)
        if ($aktion === 'update') {
            $abfrage = $pdo->prepare(SQL_GET_EINS);
            $abfrage->execute([$id]);
            $alt = $abfrage->fetch();
            if (!$alt) {
                throw new RuntimeException('Gericht nicht gefunden.');
            }

            $neuesBild = bildHochladen($bildOrdner);
            $bild = $neuesBild ?? $alt['bild'];

            $pdo->prepare(SQL_UPDATE)->execute([$land, $name, $bild, $beschreibung, $preis, $id]);

            if ($neuesBild !== null) {
                bildLoeschen($alt['bild'], $bildOrdner);
            }
            $_SESSION['meldung'] = ['ok', "«{$name}» wurde gespeichert."];
        }

        // DELETE: Gericht löschen
        if ($aktion === 'delete') {
            $abfrage = $pdo->prepare(SQL_GET_EINS);
            $abfrage->execute([$id]);
            $alt = $abfrage->fetch();

            if ($alt) {
                $pdo->prepare(SQL_DELETE)->execute([$id]);
                bildLoeschen($alt['bild'], $bildOrdner);
                $_SESSION['meldung'] = ['ok', "«{$alt['name']}» wurde gelöscht."];
            }
        }
    } catch (RuntimeException $ex) {
        $_SESSION['meldung'] = ['fehler', $ex->getMessage()];
    } catch (PDOException $ex) {
        $_SESSION['meldung'] = ['fehler', 'Datenbankfehler: ' . $ex->getMessage()];
    }

    // Seite neu laden, damit beim Aktualisieren nichts doppelt gespeichert wird
    header('Location: index.php#verwaltung');
    exit;
}

// ---------- GET: Daten zum Anzeigen holen ----------
$gerichte   = [];
$bearbeiten = null;

if ($pdo) {
    try {
        $gerichte = $pdo->query(SQL_GET_ALLE)->fetchAll();

        // index.php?bearbeiten=5 lädt Gericht 5 ins Formular
        if (isset($_GET['bearbeiten'])) {
            $abfrage = $pdo->prepare(SQL_GET_EINS);
            $abfrage->execute([(int) $_GET['bearbeiten']]);
            $bearbeiten = $abfrage->fetch() ?: null;
        }
    } catch (PDOException $ex) {
        $dbFehler = 'Datenbankfehler: ' . $ex->getMessage();
    }
}

// Meldung nach dem Speichern einmal anzeigen
$meldung = $_SESSION['meldung'] ?? null;
unset($_SESSION['meldung']);
?>
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DISHCOVERY | Home</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="page">

        <header class="site-header">
            <nav class="navbar" aria-label="Hauptnavigation">
                <a href="index.php" class="logo">
                    <img src="/media/logo.png" alt="DISHCOVERY: cook your way around the world">
                </a>

                <ul class="nav-links">
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="php/laender-uebersicht.php">Länder</a></li>
                    <li><a href="php/tabellen.php">Tabellen</a></li>
                </ul>

                <div class="nav-actions">
                    <a href="php/warenkorb.php" class="cart" aria-label="Warenkorb">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="9" cy="20" r="1.5" />
                            <circle cx="18" cy="20" r="1.5" />
                            <path d="M2 3h3l2.7 12.4a1.5 1.5 0 0 0 1.5 1.1h8.9a1.5 1.5 0 0 0 1.5-1.1L22 7H6" />
                        </svg>
                        <span class="cart-badge"><?= count($_SESSION['warenkorb'] ?? []) ?></span>
                    </a>                </div>
            </nav>
        </header>

        <main class="content">
            <section class="hero">
                <div class="hero-text">
                    <h1>
                        <span class="hero-title">kulinarische</span>
                        <span class="hero-subtitle">Weltreise</span>
                    </h1>
                    <span class="hero-line" aria-hidden="true"></span>
                    <p>40 Länder, 80 Gerichte: Wähle ein Land und wir liefern dir die passenden Zutaten für 2 bis 10 Personen nach Hause.</p>
                    <a href="php/laender-uebersicht.php" class="btn">Länder entdecken</a>
                </div>

                <div class="hero-image">
                    <img src="/media/dishes/Thailand_Pad_Thaio_mit_Creveten.jpg" alt="Teller mit Pad Thai mit Crevetten">
                    <div class="hero-card">
                        <span class="hero-card-label">Gericht der Woche</span>
                        <strong>Pad Thai mit Crevetten</strong>
                        <span class="hero-card-country">Thailand</span>
                    </div>
                </div>
            </section>

            <!-- =========================================================
                 VERWALTUNG: GET, INSERT, UPDATE, DELETE
                 ========================================================= -->
            <section class="admin" id="verwaltung">
                <h2 class="page-title">Gerichte verwalten</h2>
                <span class="hero-line" aria-hidden="true"></span>

                <?php if ($meldung): ?>
                    <p class="upload-<?= e($meldung[0]) ?>"><?= e($meldung[1]) ?></p>
                <?php endif; ?>

                <?php if ($dbFehler): ?>
                    <p class="upload-fehler"><?= e($dbFehler) ?></p>
                <?php else: ?>

                    <!-- INSERT (neu) oder UPDATE (bearbeiten) -->
                    <form method="post" action="index.php" enctype="multipart/form-data" class="admin-form">
                        <h3><?= $bearbeiten ? 'Gericht bearbeiten (UPDATE)' : 'Neues Gericht (INSERT)' ?></h3>

                        <input type="hidden" name="aktion" value="<?= $bearbeiten ? 'update' : 'insert' ?>">
                        <?php if ($bearbeiten): ?>
                            <input type="hidden" name="id" value="<?= (int) $bearbeiten['id'] ?>">
                        <?php endif; ?>

                        <label for="land">Land</label>
                        <input type="text" id="land" name="land" maxlength="100" required
                            value="<?= e($bearbeiten['land'] ?? '') ?>">

                        <label for="name">Name des Gerichts</label>
                        <input type="text" id="name" name="name" maxlength="150" required
                            value="<?= e($bearbeiten['name'] ?? '') ?>">

                        <label for="beschreibung">Beschreibung</label>
                        <textarea id="beschreibung" name="beschreibung" rows="3"><?= e($bearbeiten['beschreibung'] ?? '') ?></textarea>

                        <label for="preis">Preis (CHF)</label>
                        <input type="number" id="preis" name="preis" min="0" step="0.05"
                            value="<?= e($bearbeiten['preis'] ?? '') ?>">

                        <?php if ($bearbeiten): ?>
                            <span>Aktuelles Bild</span>
                            <img class="admin-thumb" src="/media/dishes/<?= e($bearbeiten['bild']) ?>" alt="">
                        <?php endif; ?>

                        <label for="bild"><?= $bearbeiten ? 'Neues Bild (leer lassen = Bild behalten)' : 'Bild' ?></label>
                        <input type="file" id="bild" name="bild" accept=".jpg,.jpeg,.png,.webp" <?= $bearbeiten ? '' : 'required' ?>>

                        <div class="admin-actions">
                            <button type="submit" class="btn">Speichern</button>
                            <?php if ($bearbeiten): ?>
                                <a href="index.php#verwaltung" class="btn btn-outline">Abbrechen</a>
                            <?php endif; ?>
                        </div>
                    </form>

                    <!-- GET: alle Gerichte aus der Datenbank -->
                    <h3 class="admin-heading">Alle Gerichte (GET)</h3>

                    <?php if (empty($gerichte)): ?>
                        <p>Noch keine Gerichte in der Datenbank.</p>
                    <?php else: ?>
                        <div class="admin-table-wrap">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Bild</th>
                                        <th>Land</th>
                                        <th>Name</th>
                                        <th>Preis</th>
                                        <th>Aktionen</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($gerichte as $g): ?>
                                        <tr>
                                            <td><img class="admin-thumb" src="/media/dishes/<?= e($g['bild']) ?>" alt=""></td>
                                            <td><?= e($g['land']) ?></td>
                                            <td><?= e($g['name']) ?></td>
                                            <td><?= $g['preis'] !== null ? 'CHF ' . number_format((float) $g['preis'], 2, '.', "'") : '–' ?></td>
                                            <td class="admin-row-actions">
                                                <!-- UPDATE: lädt das Gericht ins Formular oben -->
                                                <a href="index.php?bearbeiten=<?= (int) $g['id'] ?>#verwaltung" class="btn btn-outline">Bearbeiten</a>

                                                <!-- DELETE -->
                                                <form method="post" action="index.php"
                                                    onsubmit="return confirm('Gericht wirklich löschen?');">
                                                    <input type="hidden" name="aktion" value="delete">
                                                    <input type="hidden" name="id" value="<?= (int) $g['id'] ?>">
                                                    <button type="submit" class="btn btn-delete">Löschen</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>
            </section>
        </main>

    </div>

</body>

</html>