<?php
// Session für den Warenkorb (Anzahl im Warenkorb-Symbol)
session_start();

// Alle Länder mit ihren Gerichten: [Name des Gerichts, Bilddatei in media/dishes/]
// Später können diese Daten aus der Datenbank geladen werden.
$laender = [
    'Ägypten'         => [['Koshari', 'Aegypten_Koshari.jpg'], ['Sayadeya', 'Aegypten_Sayadeya.jpg']],
    'Argentinien'     => [['Empanadas mit Rindfleisch', 'Argentinien_Empanadas_mit_Rindfleisch.jpg'], ['Humita', 'Argentinien_Humita.jpg']],
    'Äthiopien'       => [['Doro Wat', 'Aethiopien_Doro_Wat.jpg'], ['Misir Wot', 'Aethiopien_Misir_Wot.jpg']],
    'Brasilien'       => [['Feijoada', 'Brasilien_Feijoada.jpg'], ['Moqueca mit Kochbanane', 'Brasilien_Moqueca_mit_Kochbanane.jpg']],
    'China'           => [['Gong Bao Hühnchen', 'China_Gong_Bao_Huehnchen.jpg'], ['Tomaten-Rührei', 'China_Tomaten_Ruehrei.jpg']],
    'Deutschland'     => [['Käsespätzle', 'Deutschland_Kaesespaetzle.jpg'], ['Rinderrouladen', 'Deutschland_Rinderrouladen.jpg']],
    'Frankreich'      => [['Coq au vin', 'Frankreich_Coq_au_vin.jpg'], ['Ratatouille', 'Frankreich_Ratatouille.jpg']],
    'Georgien'        => [['Chakhokhbili (Huhn)', 'Georgien_Chakhokbili_Huhn.jpg'], ['Khachapuri', 'Georgien_Khachapuri.jpg']],
    'Ghana'           => [['Erdnusssuppe mit Huhn', 'Ghana_Erdnusssuppe_mit_Huhn.jpg'], ['Red Red', 'Ghana_Red_Red.jpg']],
    'Griechenland'    => [['Moussaka', 'Griechenland_Moussaka.jpg'], ['Spanakopita', 'Griechenland_Spanakopita.jpg']],
    'Grossbritannien' => [['Cauliflower Cheese', 'Grossbritannien_Cauliflower_Cheese.jpg'], ['Fish and Chips', 'Grossbritannien_Fish_and_Chips.jpg']],
    'Indien'          => [['Butter Chicken', 'Indien_Butterchicken.jpg'], ['Palak Paneer', 'Indien_Palak_Paneer.jpg']],
    'Indonesien'      => [['Gado-Gado', 'Indonesien_Gado_Gado.jpg'], ['Rendang', 'Indonesien_Rendang.jpg']],
    'Iran'            => [['Fesenjan', 'Iran_Fesenjan.jpg'], ['Kuku Sabzi', 'Iran_Kuku_Sabzi.jpg']],
    'Italien'         => [['Pasta alla Norma', 'Italien_Pasta_alla_norma.jpg'], ['Saltimbocca alla romana', 'Italien_Saltimbocca_alla_romana.jpg']],
    'Jamaika'         => [['Ital Stew', 'Jamaika_Ital_Stew.jpg'], ['Jerk Chicken', 'Jamaika_Jerk_Chicken.jpg']],
    'Japan'           => [['Gemüse-Tempura', 'Japan_Gemuese_Tempura.jpg'], ['Maki-Sushi', 'Japan_Maki_Sushi.jpg']],
    'Kanada'          => [['Ahornsirup-Lachs', 'Kanada_Ahornsirup_Lachs.jpg'], ['Poutine mit vegetarischer Sauce', 'Kanada_Poutine_vegetarische_Sauce.jpg']],
    'Kenia'           => [['Nyama Choma', 'Kenia_Nyama_Choma.jpg'], ['Sukuma Wiki mit Ugali', 'Kenia_Sukuma_Wiki_mit_Ugali.jpg']],
    'Kolumbien'       => [['Ajiaco (Hühnersuppe)', 'Kolumbien_Aijoco_Huehnersuppe.jpg'], ['Arepas mit Käse', 'Kolumbien_Arepas_mit_Kaese.jpg']],
    'Libanon'         => [['Falafel mit Tabbouleh', 'Libanon_Falafel_mit_Tabbouleh.jpg'], ['Shish Taouk', 'Libanon_Shish_Taouk.jpg']],
    'Marokko'         => [['Gemüse-Couscous', 'Marokko_Gemuese_Couscous.jpg'], ['Hühnchen-Tajine mit Zitrone', 'Marokko_Huehnchen_Tajine_mit_Zitrone.jpg']],
    'Mexiko'          => [['Bohnen-Enchiladas', 'Mexiko_Bohnen_Enchiladas.jpg'], ['Tacos al Pastor', 'Mexiko_Tacos_al_Pastor.jpg']],
    'Nepal'           => [['Dal Bhat', 'Nepal_Dal_Bhat.jpg'], ['Momos mit Huhn', 'Nepal_Momos_mit_Huhn.jpg']],
    'Nigeria'         => [['Jollof Rice', 'Nigeria_Jollof_Rice.jpg'], ['Suya', 'Nigeria_Suya.jpg']],
    'Peru'            => [['Ceviche', 'Peru_Ceviche.jpg'], ['Papa a la Huancaína', 'Peru_Papa_a_la_Huancaina.jpg']],
    'Philippinen'     => [['Chicken Adobo', 'Philippinen_Chicken_Adobo.jpg'], ['Ginataang Gulay', 'Philippinen_Ginataang_Gulay.jpg']],
    'Polen'           => [['Bigos', 'Polen_Bigos.jpg'], ['Pierogi Ruskie', 'Polen_Pierogi_Ruskie.jpg']],
    'Portugal'        => [['Arroz de tomate', 'Portugal_Arroz_de_tomate.jpg'], ['Bacalhau à Brás', 'Portugal_Bacalhau_a_Bras.jpg']],
    'Schweiz'         => [['Älplermagronen', 'Schweiz_Aelplermagronen.jpg'], ['Zürcher Geschnetzeltes', 'Schweiz_Zuercher_Geschnetzeltes.jpg']],
    'Spanien'         => [['Paella mit Meeresfrüchten', 'Spanien_Paella_mit_Meeresfruechten.jpg'], ['Tortilla de patatas', 'Spanien_Torilla_de_patatas.jpg']],
    'Sri Lanka'       => [['Fischcurry', 'Sri_Lanka_Fischcurry.jpg'], ['Jackfruit-Curry', 'Sri_Lanka_Jackfruit_Curry.jpg']],
    'Südafrika'       => [['Bobotie', 'Suedafrika_Bobotie.jpg'], ['Chakalaka mit Pap', 'Suedafrika_Chakalaka_mit_Pap.jpg']],
    'Südkorea'        => [['Bibimbap mit Tofu', 'Suedkorea_Bibimbap_mit_Tofu.jpg'], ['Bulgogi', 'Suedkorea_Bulgogi.jpg']],
    'Thailand'        => [['Grünes Gemüsecurry', 'Thailand_Gruenes_Gemuesecurry.jpg'], ['Pad Thai mit Crevetten', 'Thailand_Pad_Thaio_mit_Creveten.jpg']],
    'Tunesien'        => [['Brik mit Thunfisch', 'Tunesien_Brik_mit_Thunfisch.jpg'], ['Chakchouka', 'Tunesien_Chakchouka.jpg']],
    'Türkei'          => [['Imam bayildi', 'Tuerkei_Imam_bayildi.jpg'], ['Köfte', 'Tuerkei_Koefte.jpg']],
    'Ungarn'          => [['Gulasch', 'Ungarn_Gulasch.jpg'], ['Lecsó', 'Ungarn_Lecso.jpg']],
    'USA'             => [['Mac and Cheese', 'USA_Mac_and_Cheese.jpg'], ['Pulled Pork', 'USA_Pulled_Pork.jpg']],
    'Vietnam'         => [['Pho Bo', 'Vietnam_Pho_Bo.jpg'], ['Sommerrollen mit Tofu', 'Vietnam_Sommerrollen_mit_Tofu.jpg']],
];

// Ländercode pro Land für die Flagge: Bild in media/flags/<code>.png
$flaggen = [
    'Ägypten' => 'eg',
    'Argentinien' => 'ar',
    'Äthiopien' => 'et',
    'Brasilien' => 'br',
    'China' => 'cn',
    'Deutschland' => 'de',
    'Frankreich' => 'fr',
    'Georgien' => 'ge',
    'Ghana' => 'gh',
    'Griechenland' => 'gr',
    'Grossbritannien' => 'gb',
    'Indien' => 'in',
    'Indonesien' => 'id',
    'Iran' => 'ir',
    'Italien' => 'it',
    'Jamaika' => 'jm',
    'Japan' => 'jp',
    'Kanada' => 'ca',
    'Kenia' => 'ke',
    'Kolumbien' => 'co',
    'Libanon' => 'lb',
    'Marokko' => 'ma',
    'Mexiko' => 'mx',
    'Nepal' => 'np',
    'Nigeria' => 'ng',
    'Peru' => 'pe',
    'Philippinen' => 'ph',
    'Polen' => 'pl',
    'Portugal' => 'pt',
    'Schweiz' => 'ch',
    'Spanien' => 'es',
    'Sri Lanka' => 'lk',
    'Südafrika' => 'za',
    'Südkorea' => 'kr',
    'Thailand' => 'th',
    'Tunesien' => 'tn',
    'Türkei' => 'tr',
    'Ungarn' => 'hu',
    'USA' => 'us',
    'Vietnam' => 'vn',
];
?>
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DISHCOVERY | Länder</title>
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
                    <li><a href="laender-uebersicht.php" class="active">Länder</a></li>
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
                    </a>                </div>
            </nav>
        </header>

        <main class="content">

            <h1 class="page-title">Länder entdecken</h1>
            <span class="hero-line" aria-hidden="true"></span>

            <!-- Suche nach Land -->
            <div class="search">
                <label for="country-search">Land suchen</label>
                <input type="search" id="country-search" placeholder="z. B. Italien" autocomplete="off">
            </div>

            <!-- Alle Länder mit ihren Gerichten -->
            <section class="country-grid" aria-label="Länder und Gerichte">
                <?php foreach ($laender as $land => $gerichte): ?>
                    <article class="country-card" data-country="<?= htmlspecialchars($land) ?>">
                        <h2 class="country-name">
                            <!-- PLATZHALTER: rote Fläche löschen und den Kommentar darunter wieder aktivieren -->
                            <span class="flag-placeholder">FLAGGE</span>
                            <!-- <img class="flag" src="../media/flags/<?= $flaggen[$land] ?>.png" alt="Flagge <?= htmlspecialchars($land) ?>"> -->
                            <?= htmlspecialchars($land) ?>
                        </h2>
                        <div class="dish-list">
                            <?php foreach ($gerichte as [$gericht, $bild]): ?>
                                <button type="button" class="dish"
                                    data-name="<?= htmlspecialchars($gericht) ?>"
                                    data-country="<?= htmlspecialchars($land) ?>"
                                    data-img="../media/dishes/<?= htmlspecialchars($bild) ?>">
                                    <!-- PLATZHALTER: rote Fläche löschen und den Kommentar darunter wieder aktivieren -->
                                    <span class="dish-placeholder">BILD</span>
                                    <!-- <img src="../media/dishes/<?= htmlspecialchars($bild) ?>" alt="" loading="lazy"> -->
                                    <span class="dish-name"><?= htmlspecialchars($gericht) ?></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>

            <p class="no-results" id="no-results" hidden>Kein Land gefunden.</p>

        </main>

    </div>

    <!-- ---------- Pop-up für ein Gericht ---------- -->
    <dialog class="dish-dialog" id="dish-dialog" aria-labelledby="dialog-title">
        <button type="button" class="dialog-close" id="dialog-close" aria-label="Schliessen">&times;</button>

        <div class="dialog-grid">
            <!-- i. Bild vom Gericht -->
            <!-- PLATZHALTER: rote Fläche löschen und den Kommentar darunter wieder aktivieren (auch im Script unten) -->
            <span class="dialog-img-placeholder">BILD</span>
            <!-- <img class="dialog-img" id="dialog-img" src="" alt=""> -->

            <div class="dialog-info">
                <span class="dialog-country" id="dialog-country"></span>
                <h2 class="dialog-title" id="dialog-title"></h2>
                <span class="hero-line" aria-hidden="true"></span>

                <!-- Formular: schickt das Gericht an den Warenkorb -->
                <form method="post" action="warenkorb.php" id="cart-form">
                    <input type="hidden" name="aktion" value="hinzufuegen">
                    <input type="hidden" name="gericht" id="form-gericht">
                    <input type="hidden" name="land" id="form-land">
                    <input type="hidden" name="bild" id="form-bild">

                    <!-- Infos und Anpassen-Bereich liegen übereinander am selben Platz,
                         damit das Pop-up beim Umschalten gleich gross bleibt -->
                    <div class="dialog-swap">
                        <div class="dialog-details" id="dialog-details">
                            <!-- i. Informationen -->
                            <h3>Information</h3>
                            <p class="ph-text">[Platzhalter: Beschreibung des Gerichts]</p>

                            <!-- ii. Inhalte -->
                            <h3>Inhalt</h3>
                            <p class="ph-text">[Platzhalter: Zutaten / Inhalt der Box]</p>

                            <!-- ii. Allergien -->
                            <h3>Allergene</h3>
                            <ul class="tag-list">
                                <li class="tag ph-text">[Platzhalter: Allergen]</li>
                                <li class="tag ph-text">[Platzhalter: Allergen]</li>
                            </ul>

                            <!-- ii. weitere Kennzeichnungen -->
                            <h3>Kennzeichnung</h3>
                            <ul class="tag-list">
                                <li class="tag ph-text">[Platzhalter: z. B. vegetarisch]</li>
                                <li class="tag ph-text">[Platzhalter: z. B. scharf]</li>
                            </ul>

                            <p class="dialog-meta">
                                Zubereitungszeit: <span class="ph-text">[Platzhalter: Zeit]</span><br>
                                Preis: <span class="ph-text">[Platzhalter: Preis]</span>
                            </p>
                        </div>

                        <!-- iv. Modifikation: ersetzt die Infos beim Klick auf «Anpassen» -->
                        <div class="modify-panel is-hidden" id="modify-panel">
                            <label for="persons">Anzahl Personen</label>
                            <select id="persons" name="personen">
                                <?php for ($i = 2; $i <= 10; $i++): ?>
                                    <option value="<?= $i ?>"><?= $i ?> Personen</option>
                                <?php endfor; ?>
                            </select>

                            <span class="modify-label">Allergien / Unverträglichkeiten</span>
                            <p class="ph-text">[Platzhalter: Auswahl der Allergien]</p>

                            <label for="notes">Weitere Wünsche</label>
                            <textarea id="notes" name="wuensche" rows="3" placeholder="z. B. ohne Koriander"></textarea>
                        </div>
                    </div>

                    <div class="dialog-actions">
                        <!-- iii. Warenkorb -->
                        <button type="submit" class="btn">In den Warenkorb</button>
                        <!-- iv. Modifikation -->
                        <button type="button" class="btn btn-outline" id="btn-modify"
                            aria-expanded="false" aria-controls="modify-panel">Anpassen</button>
                    </div>
                </form>
            </div>
        </div>
    </dialog>

    <script>
        // Suche: zeigt nur die Länder, deren Name den Suchtext enthält
        const searchInput = document.getElementById("country-search");
        const countryCards = document.querySelectorAll(".country-card");
        const noResults = document.getElementById("no-results");

        searchInput.addEventListener("input", () => {
            const query = searchInput.value.trim().toLowerCase();
            let visible = 0;

            countryCards.forEach((card) => {
                const match = card.dataset.country.toLowerCase().includes(query);
                card.hidden = !match;
                if (match) visible++;
            });

            noResults.hidden = visible > 0;
        });

        // Pop-up: öffnet sich beim Klick auf ein Gericht
        const dialog = document.getElementById("dish-dialog");
        const dialogTitle = document.getElementById("dialog-title");
        const dialogCountry = document.getElementById("dialog-country");
        // const dialogImg = document.getElementById("dialog-img");
        const modifyButton = document.getElementById("btn-modify");
        const modifyPanel = document.getElementById("modify-panel");
        const dialogDetails = document.getElementById("dialog-details");
        const cartForm = document.getElementById("cart-form");

        // Wechselt zwischen Infos und Anpassen-Bereich (gleicher Platz, Pop-up bleibt gleich gross)
        function showModifyPanel(open) {
            modifyPanel.classList.toggle("is-hidden", !open);
            dialogDetails.classList.toggle("is-hidden", open);
            modifyButton.textContent = open ? "Zurück zu den Infos" : "Anpassen";
            modifyButton.setAttribute("aria-expanded", String(open));
        }

        document.querySelectorAll(".dish").forEach((dish) => {
            dish.addEventListener("click", () => {
                dialogTitle.textContent = dish.dataset.name;
                dialogCountry.textContent = dish.dataset.country;

                // Formular leeren und mit dem angeklickten Gericht füllen
                cartForm.reset();
                document.getElementById("form-gericht").value = dish.dataset.name;
                document.getElementById("form-land").value = dish.dataset.country;
                document.getElementById("form-bild").value = dish.dataset.img;
                // dialogImg.src = dish.dataset.img;
                // dialogImg.alt = dish.dataset.name;

                // Bei jedem Öffnen wieder die Infos anzeigen
                showModifyPanel(false);

                dialog.showModal();
            });
        });

        // Schliessen über den X-Knopf
        document.getElementById("dialog-close").addEventListener("click", () => dialog.close());

        // Schliessen per Klick auf den dunklen Hintergrund
        dialog.addEventListener("click", (event) => {
            if (event.target === dialog) dialog.close();
        });

        // Anpassen-Bereich ein- und ausblenden
        modifyButton.addEventListener("click", () => {
            showModifyPanel(modifyPanel.classList.contains("is-hidden"));
        });
    </script>

</body>

</html>