<?php
// Tabellen der Plesk-Datenbank anzeigen und bearbeiten.
// Die Seite liest Tabellen und Spalten direkt aus der Datenbank,
// darum muss hier nichts angepasst werden, wenn ihr Tabellen ändert.
// Anzeigemodus:      tabellen.php?tabelle=NAME
// Bearbeitungsmodus: tabellen.php?tabelle=NAME&modus=bearbeiten
session_start();

// Text sicher ins HTML schreiben
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Tabellen- oder Spaltennamen sicher in SQL einsetzen
function q($name)
{
    return '`' . str_replace('`', '``', $name) . '`';
}

// Ist die Spalte automatisch hochgezählt (z. B. id)?
function istAuto($spalte)
{
    return stripos($spalte['Extra'], 'auto_increment') !== false;
}

// Passendes Eingabefeld für eine Spalte erzeugen
function eingabe($spalte, $wert, $formId)
{
    if (istAuto($spalte)) {
        return '<span class="cell-auto">' . ($wert === null ? 'automatisch' : e($wert)) . '</span>';
    }

    $name = 'werte[' . $spalte['Field'] . ']';
    $typ = strtolower($spalte['Type']);
    $pflicht = ($spalte['Null'] === 'NO' && $spalte['Default'] === null) ? ' required' : '';
    $attribute = 'form="' . e($formId) . '" name="' . e($name) . '"' . $pflicht;

    if (preg_match('/text|blob/', $typ)) {
        return '<textarea class="cell-input" rows="2" ' . $attribute . '>' . e($wert ?? '') . '</textarea>';
    }

    if (preg_match('/^(tinyint|smallint|mediumint|int|bigint)/', $typ)) {
        $art = 'type="number" step="1"';
    } elseif (preg_match('/^(decimal|float|double)/', $typ)) {
        $art = 'type="number" step="any"';
    } elseif (preg_match('/^date$/', $typ)) {
        $art = 'type="date"';
    } else {
        $art = 'type="text"';
    }

    return '<input class="cell-input" ' . $art . ' ' . $attribute . ' value="' . e($wert ?? '') . '">';
}

// ---------- Verbindung zur Datenbank (Zugangsdaten in php/config.php) ----------
$pdo = null;
$fehler = '';

if (!file_exists(__DIR__ . '/config.php')) {
    $fehler = 'php/config.php fehlt. Vorlage: php/config.beispiel.php';
} else {
    require __DIR__ . '/config.php';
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
        $fehler = 'Keine Verbindung zur Datenbank. Bitte Zugangsdaten in php/config.php prüfen. Fehler: ' . $ex->getMessage();
    }
}

// ---------- Tabelle und Spalten bestimmen ----------
$tabellen = [];
$tabelle  = '';
$spalten  = [];
$pk       = [];   // Primärschlüssel-Spalten (nötig zum Ändern und Löschen)
$zeilen   = [];

$modus = (($_POST['modus'] ?? $_GET['modus'] ?? '') === 'bearbeiten') ? 'bearbeiten' : 'anzeigen';

if ($pdo) {
    try {
        $tabellen = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

        // Nur Tabellen erlauben, die es wirklich gibt
        $tabelle = $_POST['tabelle'] ?? $_GET['tabelle'] ?? '';
        if (!in_array($tabelle, $tabellen, true)) {
            $tabelle = $tabellen[0] ?? '';
        }

        if ($tabelle !== '') {
            $spalten = $pdo->query('SHOW COLUMNS FROM ' . q($tabelle))->fetchAll();
            foreach ($spalten as $s) {
                if ($s['Key'] === 'PRI') {
                    $pk[] = $s['Field'];
                }
            }
        }
    } catch (PDOException $ex) {
        $fehler = 'Datenbankfehler: ' . $ex->getMessage();
    }
}

// ---------- INSERT, UPDATE, DELETE ----------
if ($pdo && $tabelle !== '' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $aktion  = $_POST['aktion'] ?? '';
    $werte   = $_POST['werte'] ?? [];
    $pkWerte = $_POST['pk'] ?? [];

    try {
        // WHERE-Teil für UPDATE und DELETE: über den Primärschlüssel
        $where = [];
        $whereWerte = [];
        foreach ($pk as $spalte) {
            $where[] = q($spalte) . ' = ?';
            $whereWerte[] = $pkWerte[$spalte] ?? null;
        }

        if (($aktion === 'update' || $aktion === 'delete') && empty($pk)) {
            throw new RuntimeException('Diese Tabelle hat keinen Primärschlüssel. Zeilen können darum nicht geändert oder gelöscht werden.');
        }

        // INSERT: neue Zeile
        if ($aktion === 'insert') {
            $namen = [];
            $daten = [];
            foreach ($spalten as $s) {
                if (istAuto($s)) {
                    continue;
                }
                $wert = $werte[$s['Field']] ?? '';
                if ($wert === '') {
                    if ($s['Null'] === 'YES') {
                        $wert = null;
                    } elseif ($s['Default'] !== null) {
                        continue; // Standardwert der Datenbank verwenden
                    }
                }
                $namen[] = q($s['Field']);
                $daten[] = $wert;
            }
            if (empty($namen)) {
                throw new RuntimeException('Keine Werte eingegeben.');
            }
            $sql = 'INSERT INTO ' . q($tabelle) . ' (' . implode(', ', $namen) . ')'
                . ' VALUES (' . implode(', ', array_fill(0, count($namen), '?')) . ')';
            $pdo->prepare($sql)->execute($daten);
            $_SESSION['meldung'] = ['ok', 'Neue Zeile gespeichert.'];
        }

        // UPDATE: bestehende Zeile ändern
        if ($aktion === 'update') {
            $setzen = [];
            $daten = [];
            foreach ($spalten as $s) {
                if (istAuto($s) || !array_key_exists($s['Field'], $werte)) {
                    continue;
                }
                $wert = $werte[$s['Field']];
                if ($wert === '' && $s['Null'] === 'YES') {
                    $wert = null;
                }
                $setzen[] = q($s['Field']) . ' = ?';
                $daten[] = $wert;
            }
            if (empty($setzen)) {
                throw new RuntimeException('Nichts zu speichern.');
            }
            $sql = 'UPDATE ' . q($tabelle) . ' SET ' . implode(', ', $setzen)
                . ' WHERE ' . implode(' AND ', $where) . ' LIMIT 1';
            $pdo->prepare($sql)->execute(array_merge($daten, $whereWerte));
            $_SESSION['meldung'] = ['ok', 'Änderung gespeichert.'];
        }

        // DELETE: Zeile löschen
        if ($aktion === 'delete') {
            $sql = 'DELETE FROM ' . q($tabelle) . ' WHERE ' . implode(' AND ', $where) . ' LIMIT 1';
            $pdo->prepare($sql)->execute($whereWerte);
            $_SESSION['meldung'] = ['ok', 'Zeile gelöscht.'];
        }
    } catch (RuntimeException $ex) {
        $_SESSION['meldung'] = ['fehler', $ex->getMessage()];
    } catch (PDOException $ex) {
        $_SESSION['meldung'] = ['fehler', 'Datenbankfehler: ' . $ex->getMessage()];
    }

    // Seite neu laden, damit beim Aktualisieren nichts doppelt gespeichert wird
    header('Location: tabellen.php?tabelle=' . urlencode($tabelle) . '&modus=' . $modus);
    exit;
}

// ---------- GET: Zeilen laden ----------
$maxZeilen = 500;
if ($pdo && $tabelle !== '' && $fehler === '') {
    try {
        $sortierung = $pk ? ' ORDER BY ' . implode(', ', array_map('q', $pk)) : '';
        $zeilen = $pdo->query('SELECT * FROM ' . q($tabelle) . $sortierung . ' LIMIT ' . $maxZeilen)->fetchAll();
    } catch (PDOException $ex) {
        $fehler = 'Datenbankfehler: ' . $ex->getMessage();
    }
}

// Meldung nach dem Speichern einmal anzeigen
$meldung = $_SESSION['meldung'] ?? null;
unset($_SESSION['meldung']);

$basisLink = 'tabellen.php?tabelle=' . urlencode($tabelle);
?>
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DISHCOVERY | Tabellen</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <div class="page">

        <header class="site-header">
            <nav class="navbar" aria-label="Hauptnavigation">
                <a href="../index.php" class="logo">
                    <img src="/media/logo.png" alt="DISHCOVERY: cook your way around the world">
                </a>

                <ul class="nav-links">
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="laender-uebersicht.php">Länder</a></li>
                    <li><a href="tabellen.php" class="active">Tabellen</a></li>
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

            <h1 class="page-title">Tabellen</h1>
            <span class="hero-line" aria-hidden="true"></span>

            <?php if ($meldung): ?>
                <p class="upload-<?= e($meldung[0]) ?>"><?= e($meldung[1]) ?></p>
            <?php endif; ?>

            <?php if ($fehler): ?>
                <p class="upload-fehler"><?= e($fehler) ?></p>
            <?php elseif (empty($tabellen)): ?>
                <p>In der Datenbank gibt es noch keine Tabellen.</p>
            <?php else: ?>

                <!-- Tabelle auswählen und Modus wechseln -->
                <div class="table-toolbar">
                    <form method="get" action="tabellen.php" class="table-select">
                        <label for="tabelle">Tabelle</label>
                        <select id="tabelle" name="tabelle" onchange="this.form.submit()">
                            <?php foreach ($tabellen as $t): ?>
                                <option value="<?= e($t) ?>" <?= $t === $tabelle ? 'selected' : '' ?>><?= e($t) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="modus" value="<?= e($modus) ?>">
                        <noscript><button type="submit" class="btn">Anzeigen</button></noscript>
                    </form>

                    <div class="mode-switch" role="group" aria-label="Modus">
                        <a href="<?= e($basisLink) ?>&amp;modus=anzeigen"
                            class="<?= $modus === 'anzeigen' ? 'active' : '' ?>">Anzeigemodus</a>
                        <a href="<?= e($basisLink) ?>&amp;modus=bearbeiten"
                            class="<?= $modus === 'bearbeiten' ? 'active' : '' ?>">Bearbeitungsmodus</a>
                    </div>
                </div>

                <?php if ($modus === 'bearbeiten' && empty($pk)): ?>
                    <p class="upload-fehler">Diese Tabelle hat keinen Primärschlüssel. Ihr könnt nur neue Zeilen hinzufügen, aber keine ändern oder löschen.</p>
                <?php endif; ?>

                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <?php foreach ($spalten as $s): ?>
                                    <th><?= e($s['Field']) ?></th>
                                <?php endforeach; ?>
                                <?php if ($modus === 'bearbeiten'): ?>
                                    <th>Aktionen</th>
                                <?php endif; ?>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (empty($zeilen)): ?>
                                <tr>
                                    <td colspan="<?= count($spalten) + 1 ?>">Diese Tabelle ist leer.</td>
                                </tr>
                            <?php endif; ?>

                            <?php foreach ($zeilen as $nr => $zeile): ?>
                                <tr>
                                    <?php if ($modus === 'anzeigen'): ?>

                                        <!-- ANZEIGEMODUS: nur lesen -->
                                        <?php foreach ($spalten as $s): ?>
                                            <td>
                                                <?php if ($zeile[$s['Field']] === null): ?>
                                                    <span class="cell-null">–</span>
                                                <?php else: ?>
                                                    <?= nl2br(e($zeile[$s['Field']])) ?>
                                                <?php endif; ?>
                                            </td>
                                        <?php endforeach; ?>

                                    <?php else: ?>

                                        <!-- BEARBEITUNGSMODUS: jede Zelle ist ein Eingabefeld -->
                                        <?php foreach ($spalten as $s): ?>
                                            <td><?= eingabe($s, $zeile[$s['Field']], 'zeile-' . $nr) ?></td>
                                        <?php endforeach; ?>

                                        <td class="admin-row-actions">
                                            <?php if ($pk): ?>
                                                <!-- UPDATE -->
                                                <form method="post" action="tabellen.php" id="zeile-<?= $nr ?>">
                                                    <input type="hidden" name="aktion" value="update">
                                                    <input type="hidden" name="tabelle" value="<?= e($tabelle) ?>">
                                                    <input type="hidden" name="modus" value="bearbeiten">
                                                    <?php foreach ($pk as $spalte): ?>
                                                        <input type="hidden" name="pk[<?= e($spalte) ?>]" value="<?= e($zeile[$spalte]) ?>">
                                                    <?php endforeach; ?>
                                                    <button type="submit" class="btn">Speichern</button>
                                                </form>

                                                <!-- DELETE -->
                                                <form method="post" action="tabellen.php"
                                                    onsubmit="return confirm('Diese Zeile wirklich löschen?');">
                                                    <input type="hidden" name="aktion" value="delete">
                                                    <input type="hidden" name="tabelle" value="<?= e($tabelle) ?>">
                                                    <input type="hidden" name="modus" value="bearbeiten">
                                                    <?php foreach ($pk as $spalte): ?>
                                                        <input type="hidden" name="pk[<?= e($spalte) ?>]" value="<?= e($zeile[$spalte]) ?>">
                                                    <?php endforeach; ?>
                                                    <button type="submit" class="btn btn-delete">Löschen</button>
                                                </form>
                                            <?php endif; ?>
                                        </td>

                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                        <?php if ($modus === 'bearbeiten'): ?>
                            <!-- INSERT: neue Zeile -->
                            <tfoot>
                                <tr class="new-row">
                                    <?php foreach ($spalten as $s): ?>
                                        <td><?= eingabe($s, null, 'neue-zeile') ?></td>
                                    <?php endforeach; ?>
                                    <td class="admin-row-actions">
                                        <form method="post" action="tabellen.php" id="neue-zeile">
                                            <input type="hidden" name="aktion" value="insert">
                                            <input type="hidden" name="tabelle" value="<?= e($tabelle) ?>">
                                            <input type="hidden" name="modus" value="bearbeiten">
                                            <button type="submit" class="btn">Hinzufügen</button>
                                        </form>
                                    </td>
                                </tr>
                            </tfoot>
                        <?php endif; ?>
                    </table>
                </div>

                <?php if (count($zeilen) === $maxZeilen): ?>
                    <p class="cell-null">Es werden nur die ersten <?= $maxZeilen ?> Zeilen angezeigt.</p>
                <?php endif; ?>

            <?php endif; ?>

        </main>

    </div>

</body>

</html>
