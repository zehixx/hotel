<?php
// Hlavní stránka - úvod
$page_title = 'Úvod';
include 'includes/header.php';
?>

<!-- Hero sekce s velkým bannerem -->
<section class="hero">
    <div class="hero-image"></div>
    <div class="hero-content">
        <h1 class="hero-title">The Grand</h1>
        <p class="hero-subtitle">Klasická vznešenost se setkává s moderní elegancí</p>
        <div class="hero-buttons">
            <a href="contact.php" class="btn btn-primary">Rezervovat</a>
            <a href="about.php" class="btn btn-secondary">Více o nás</a>
        </div>
    </div>
</section>

<!-- Úvodní sekce o hotelu -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Vítejte v The Grand</h2>
            <p class="section-subtitle">
                Náš hotel nabízí dokonalou kombinaci historické elegance a moderního pohodlí. 
                Užijte si nezapomenutelný pobyt v srdci města.
            </p>
        </div>
    </div>
</section>

<!-- Výhody / ocenění hotelu -->
<section class="section section-light">
    <div class="container">
        <div class="card-grid">
            <!-- Karta 1 -->
            <div class="card">
                <div class="card-icon">★</div>
                <h3 class="card-title">5hvězdičkový standard</h3>
                <p class="card-text">
                    Ocenění pro naši oddanost dokonalosti a prvotřídní služby, 
                    které předčí vaše očekávání.
                </p>
            </div>
            
            <!-- Karta 2 -->
            <div class="card">
                <div class="card-icon">♨</div>
                <h3 class="card-title">Wellness & Spa</h3>
                <p class="card-text">
                    Relaxujte v našem luxusním wellness centru s bazénem, 
                    saunou a profesionálními masážemi.
                </p>
            </div>
            
            <!-- Karta 3 -->
            <div class="card">
                <div class="card-icon">🍽</div>
                <h3 class="card-title">Gastronomický zážitek</h3>
                <p class="card-text">
                    Naše restaurace nabízí vybrané speciality připravované 
                    z čerstvých lokálních surovin.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Přehled sekcí s odkazy -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Objevte náš hotel</h2>
            <p class="section-subtitle">
                Vyberte si z naší nabídky a zažijte nezapomenutelný pobyt
            </p>
        </div>
        
        <div class="card-grid">
            <!-- Pokoje -->
            <div class="card">
                <h3 class="card-title">Naše pokoje</h3>
                <p class="card-text">
                    Od elegantních deluxe pokojů po luxusní penthouse suite. 
                    Najděte ten pravý pro váš pobyt.
                </p>
                <a href="rooms.php" class="btn btn-outline">Prohlédnout pokoje</a>
            </div>
            
            <!-- Nabídky -->
            <div class="card">
                <h3 class="card-title">Speciální nabídky</h3>
                <p class="card-text">
                    Využijte naše akční balíčky a slevy pro členy klubu. 
                    Ušetřete při delším pobytu.
                </p>
                <a href="offers.php" class="btn btn-outline">Zobrazit nabídky</a>
            </div>
            
            <!-- Kontakt -->
            <div class="card">
                <h3 class="card-title">Kontaktujte nás</h3>
                <p class="card-text">
                    Máte dotazy nebo chcete provést rezervaci? 
                    Jsme tu pro vás 24 hodin denně.
                </p>
                <a href="contact.php" class="btn btn-outline">Kontakt</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
