<?php
// Stránka s nabídkami
$page_title = 'Nabídky';
include 'includes/header.php';
?>

<!-- Hero sekce -->
<section class="hero" style="height: 50vh; min-height: 300px;">
    <div class="hero-image" style="background: linear-gradient(rgba(61, 41, 20, 0.7), rgba(61, 41, 20, 0.5)), url('data:image/svg+xml,<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 1200 600\"><rect fill=\"%235c3d1e\" width=\"1200\" height=\"600\"/><text fill=\"%23c9a962\" font-family=\"serif\" font-size=\"24\" x=\"50%25\" y=\"50%25\" text-anchor=\"middle\">Speciální nabídky - placeholder</text></svg>'); background-size: cover; background-position: center;"></div>
    <div class="hero-content">
        <h1 class="hero-title">Nabídky</h1>
        <p class="hero-subtitle">Využijte naše speciální balíčky a slevy</p>
    </div>
</section>

<!-- Sekce nabídek -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Promos and Offers</h2>
            <p class="section-subtitle">
                Objevte naše aktuální nabídky a ušetřete při vašem pobytu. 
                Členové našeho klubu získávají exkluzivní výhody.
            </p>
        </div>
        
        <!-- Grid s nabídkami -->
        <div class="card-grid" style="grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));">
            
            <!-- Nabídka 1: Early Bird -->
            <div class="offer-card">
                <span class="offer-badge">Ušetřete 20%</span>
                <h3 class="offer-title">Early Bird Discount</h3>
                <p class="offer-text">
                    Rezervujte svůj pobyt alespoň 30 dní předem a získejte slevu 20 % 
                    na ubytování. Platí pro všechny typy pokojů.
                </p>
                <a href="contact.php" class="btn btn-outline">Rezervovat</a>
            </div>
            
            <!-- Nabídka 2: Members Club -->
            <div class="offer-card">
                <span class="offer-badge">Exkluzivní</span>
                <h3 class="offer-title">Grand Members Club</h3>
                <p class="offer-text">
                    Staňte se členem našeho klubu a získejte slevu 15 % na každý pobyt, 
                    pozdní check-out zdarma a speciální nabídky.
                </p>
                <a href="contact.php" class="btn btn-outline">Přidat se</a>
            </div>
            
            <!-- Nabídka 3: 3 noci + 1 zdarma -->
            <div class="offer-card">
                <span class="offer-badge">1 noc zdarma</span>
                <h3 class="offer-title">Book 3 Nights, Get 1 Night Free</h3>
                <p class="offer-text">
                    Při pobytu na 3 noci získáte 4. noc zcela zdarma. 
                    Ideální pro prodloužený víkend nebo krátkou dovolenou.
                </p>
                <a href="contact.php" class="btn btn-outline">Využít nabídku</a>
            </div>
            
            <!-- Nabídka 4: Milestone -->
            <div class="offer-card">
                <span class="offer-badge">Speciální příležitosti</span>
                <h3 class="offer-title">Milestone Discount</h3>
                <p class="offer-text">
                    Oslavte významný životní okamžik s námi - narozeniny, výročí, 
                    promoce. Získejte láhev šampaňského a upgrade pokoje zdarma.
                </p>
                <a href="contact.php" class="btn btn-outline">Zjistit více</a>
            </div>
            
            <!-- Nabídka 5: Restaurant Promo -->
            <div class="offer-card">
                <span class="offer-badge">Gastronomie</span>
                <h3 class="offer-title">Restaurant Promo</h3>
                <p class="offer-text">
                    Při pobytu na 2 a více nocí získáte večeři pro dvě osoby 
                    v naší restauraci v hodnotě 2 000 Kč zdarma.
                </p>
                <a href="contact.php" class="btn btn-outline">Rezervovat</a>
            </div>
            
            <!-- Nabídka 6: Business Event -->
            <div class="offer-card">
                <span class="offer-badge">Business</span>
                <h3 class="offer-title">Business Event Package</h3>
                <p class="offer-text">
                    Kompletní balíček pro firemní akce - konferenční místnost, 
                    občerstvení, ubytování pro účastníky. Sleva až 25 %.
                </p>
                <a href="contact.php" class="btn btn-outline">Poptat</a>
            </div>
            
        </div>
    </div>
</section>

<!-- Sekce In the Press / Reference -->
<section class="section section-light">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Co o nás píší</h2>
            <p class="section-subtitle">
                Přečtěte si, co říkají o našem hotelu hosté a odborná média.
            </p>
        </div>
        
        <div class="card-grid">
            <!-- Reference 1 -->
            <div class="card" style="text-align: center;">
                <p class="card-text" style="font-style: italic; font-size: 1.1rem;">
                    "The Grand je skutečným klenotem mezi pražskými hotely. 
                    Služby na nejvyšší úrovni a atmosféra, která vás okouzlí."
                </p>
                <p style="color: var(--color-secondary); font-weight: 600; margin-bottom: 0;">
                    — Forbes Travel Guide
                </p>
            </div>
            
            <!-- Reference 2 -->
            <div class="card" style="text-align: center;">
                <p class="card-text" style="font-style: italic; font-size: 1.1rem;">
                    "Naprosto dokonalý pobyt. Personál byl nesmírně ochotný, 
                    pokoj nádherný a snídaně vynikající."
                </p>
                <p style="color: var(--color-secondary); font-weight: 600; margin-bottom: 0;">
                    — Marie K., TripAdvisor
                </p>
            </div>
            
            <!-- Reference 3 -->
            <div class="card" style="text-align: center;">
                <p class="card-text" style="font-style: italic; font-size: 1.1rem;">
                    "Penthouse je zážitek na celý život. Výhled na město při západu slunce 
                    je něco, na co nikdy nezapomeneme."
                </p>
                <p style="color: var(--color-secondary); font-weight: 600; margin-bottom: 0;">
                    — Jan P., Google Reviews
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA sekce -->
<section class="section section-dark">
    <div class="container">
        <div style="text-align: center; max-width: 600px; margin: 0 auto;">
            <h2 style="color: var(--color-white); margin-bottom: var(--space-sm);">Máte zájem o nabídku?</h2>
            <p style="color: rgba(255,255,255,0.8); margin-bottom: var(--space-md);">
                Kontaktujte nás a my vám rádi poskytneme více informací 
                a pomůžeme s rezervací.
            </p>
            <a href="contact.php" class="btn btn-primary">Kontaktujte nás</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
