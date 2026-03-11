<?php
// Stránka s pokoji
$page_title = 'Ubytování';
include 'includes/header.php';
?>

<!-- Hero sekce -->
<section class="hero" style="height: 50vh; min-height: 300px;">
    <div class="hero-image" style="background: linear-gradient(rgba(61, 41, 20, 0.7), rgba(61, 41, 20, 0.5)), url('data:image/svg+xml,<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 1200 600\"><rect fill=\"%235c3d1e\" width=\"1200\" height=\"600\"/><text fill=\"%23c9a962\" font-family=\"serif\" font-size=\"24\" x=\"50%25\" y=\"50%25\" text-anchor=\"middle\">Luxusní pokoje - placeholder</text></svg>'); background-size: cover; background-position: center;"></div>
    <div class="hero-content">
        <h1 class="hero-title">Ubytování</h1>
        <p class="hero-subtitle">Vyberte si z naší nabídky luxusních pokojů a suit</p>
    </div>
</section>

<!-- Sekce s pokoji -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Naše pokoje</h2>
            <p class="section-subtitle">
                Všechny naše pokoje jsou navrženy s důrazem na pohodlí a eleganci. 
                Každý pokoj je vybaven klimatizací, smart TV, minibarem a bezplatným Wi-Fi.
            </p>
        </div>
        
        <!-- Grid s pokoji -->
        <div class="card-grid" style="grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));">
            
            <!-- Pokoj 1: Deluxe -->
            <div class="room-card">
                <div class="room-image">
                    Deluxe pokoj - placeholder
                </div>
                <div class="room-content">
                    <h3 class="room-title">Deluxe</h3>
                    <p class="room-description">
                        Elegantní pokoj s manželskou postelí a moderním vybavením. 
                        Ideální pro páry hledající pohodlí a klid.
                    </p>
                    <div class="room-meta">
                        <span class="room-price">4 500 Kč <span>/ noc</span></span>
                        <span style="color: var(--color-text-light); font-size: 0.9rem;">2 osoby | 28 m²</span>
                    </div>
                    <a href="room-detail.php?room=deluxe" class="btn btn-outline" style="width: 100%;">Zobrazit detail</a>
                </div>
            </div>
            
            <!-- Pokoj 2: Deluxe s výhledem -->
            <div class="room-card">
                <div class="room-image">
                    Deluxe s výhledem - placeholder
                </div>
                <div class="room-content">
                    <h3 class="room-title">Deluxe s výhledem</h3>
                    <p class="room-description">
                        Prostorný pokoj s panoramatickým výhledem na město. 
                        Velká okna prosvětlují celý prostor.
                    </p>
                    <div class="room-meta">
                        <span class="room-price">5 200 Kč <span>/ noc</span></span>
                        <span style="color: var(--color-text-light); font-size: 0.9rem;">2 osoby | 32 m²</span>
                    </div>
                    <a href="room-detail.php?room=deluxe-view" class="btn btn-outline" style="width: 100%;">Zobrazit detail</a>
                </div>
            </div>
            
            <!-- Pokoj 3: Premier -->
            <div class="room-card">
                <div class="room-image">
                    Premier pokoj - placeholder
                </div>
                <div class="room-content">
                    <h3 class="room-title">Premier</h3>
                    <p class="room-description">
                        Luxusní pokoj s odděleným obývacím koutem a pracovním stolem. 
                        Perfektní pro business cesty.
                    </p>
                    <div class="room-meta">
                        <span class="room-price">6 800 Kč <span>/ noc</span></span>
                        <span style="color: var(--color-text-light); font-size: 0.9rem;">2 osoby | 42 m²</span>
                    </div>
                    <a href="room-detail.php?room=premier" class="btn btn-outline" style="width: 100%;">Zobrazit detail</a>
                </div>
            </div>
            
            <!-- Pokoj 4: Rodinný Grand -->
            <div class="room-card">
                <div class="room-image">
                    Rodinný Grand - placeholder
                </div>
                <div class="room-content">
                    <h3 class="room-title">Rodinný Grand</h3>
                    <p class="room-description">
                        Prostorný pokoj se dvěma ložnicemi a obývacím prostorem. 
                        Ideální pro rodiny s dětmi.
                    </p>
                    <div class="room-meta">
                        <span class="room-price">8 500 Kč <span>/ noc</span></span>
                        <span style="color: var(--color-text-light); font-size: 0.9rem;">4 osoby | 55 m²</span>
                    </div>
                    <a href="room-detail.php?room=family" class="btn btn-outline" style="width: 100%;">Zobrazit detail</a>
                </div>
            </div>
            
            <!-- Pokoj 5: Exclusive -->
            <div class="room-card">
                <div class="room-image">
                    Exclusive suite - placeholder
                </div>
                <div class="room-content">
                    <h3 class="room-title">Exclusive</h3>
                    <p class="room-description">
                        Exkluzivní suite s jacuzzi vanou a privátním balkonem. 
                        Nejvyšší standard pohodlí a soukromí.
                    </p>
                    <div class="room-meta">
                        <span class="room-price">12 000 Kč <span>/ noc</span></span>
                        <span style="color: var(--color-text-light); font-size: 0.9rem;">2 osoby | 65 m²</span>
                    </div>
                    <a href="room-detail.php?room=exclusive" class="btn btn-outline" style="width: 100%;">Zobrazit detail</a>
                </div>
            </div>
            
            <!-- Pokoj 6: Penthouse -->
            <div class="room-card">
                <div class="room-image">
                    Penthouse - placeholder
                </div>
                <div class="room-content">
                    <h3 class="room-title">Penthouse</h3>
                    <p class="room-description">
                        Naše vlajková loď - dvoupodlažní penthouse s terasou 
                        a 360° výhledem na město. Luxus bez kompromisů.
                    </p>
                    <div class="room-meta">
                        <span class="room-price">25 000 Kč <span>/ noc</span></span>
                        <span style="color: var(--color-text-light); font-size: 0.9rem;">4 osoby | 120 m²</span>
                    </div>
                    <a href="room-detail.php?room=penthouse" class="btn btn-outline" style="width: 100%;">Zobrazit detail</a>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- Informace k rezervaci -->
<section class="section section-light">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Informace k pobytu</h2>
        </div>
        
        <div class="card-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
            <div class="card" style="text-align: center;">
                <h4 class="card-title">Check-in</h4>
                <p class="card-text">Od 15:00</p>
            </div>
            <div class="card" style="text-align: center;">
                <h4 class="card-title">Check-out</h4>
                <p class="card-text">Do 11:00</p>
            </div>
            <div class="card" style="text-align: center;">
                <h4 class="card-title">Snídaně</h4>
                <p class="card-text">7:00 - 10:30</p>
            </div>
            <div class="card" style="text-align: center;">
                <h4 class="card-title">Wellness</h4>
                <p class="card-text">7:00 - 22:00</p>
            </div>
        </div>
        
        <div class="text-center mt-lg">
            <p style="color: var(--color-text-light); margin-bottom: var(--space-sm);">
                Máte zájem o rezervaci? Kontaktujte nás nebo použijte náš rezervační formulář.
            </p>
            <a href="contact.php" class="btn btn-primary">Rezervovat pobyt</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
