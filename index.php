<?php
// Session für den Warenkorb (Anzahl im Warenkorb-Symbol)
session_start();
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
                    <!-- PLATZHALTER: rote Fläche löschen und den Kommentar darunter wieder aktivieren -->
                    <span class="logo-placeholder">LOGO</span>
                    <!-- <img src="media/logo.png" alt="DISHCOVERY: cook your way around the world"> -->
                </a>

                <ul class="nav-links">
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="php/laender-uebersicht.php">Länder</a></li>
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
                    <!-- PLATZHALTER: rote Fläche löschen und den Kommentar darunter wieder aktivieren -->
                    <div class="img-placeholder">BILD FEHLT<br>media/hero.jpg</div>
                    <!-- <img src="media/hero.jpg" alt="Teller mit Pad Thai mit Crevetten"> -->
                    <div class="hero-card">
                        <span class="hero-card-label">Gericht der Woche</span>
                        <strong>Pad Thai mit Crevetten</strong>
                        <span class="hero-card-country">Thailand</span>
                    </div>
                </div>
            </section>
        </main>

    </div>

</body>

</html>