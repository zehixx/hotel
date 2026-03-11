<?php
// Stránka O hotelu
$page_title = 'O hotelu';
include 'includes/header.php';
?>

<!-- Hero sekce pro about -->
<section class="hero" style="height: 50vh; min-height: 300px;">
    <div class="hero-image" style="background: linear-gradient(rgba(61, 41, 20, 0.7), rgba(61, 41, 20, 0.5)), url('data:image/svg+xml,<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 1200 600\"><rect fill=\"%235c3d1e\" width=\"1200\" height=\"600\"/><text fill=\"%23c9a962\" font-family=\"serif\" font-size=\"24\" x=\"50%25\" y=\"50%25\" text-anchor=\"middle\">Hotelový interiér - placeholder</text></svg>'); background-size: cover; background-position: center;"></div>
    <div class="hero-content">
        <h1 class="hero-title">O nás</h1>
        <p class="hero-subtitle">Vítejte ve svém luxusním domově daleko od domova</p>
    </div>
</section>

<!-- Úvodní text -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">The Grand Hotel</h2>
            <p class="section-subtitle">
                Od roku 1925 vytváříme nezapomenutelné zážitky pro naše hosty. 
                Naše historická budova byla pečlivě zrestaurována, 
                aby zachovala svou původní eleganci a zároveň nabídla moderní pohodlí.
            </p>
        </div>
        
        <!-- Obrázek hotelu -->
        <div style="text-align: center; margin: var(--space-lg) 0;">
            <div style="max-width: 600px; margin: 0 auto; height: 300px; background-color: var(--color-bg-dark); border: 1px solid var(--color-border); display: flex; align-items: center; justify-content: center; color: var(--color-text-light);">
                Historická budova hotelu - placeholder
            </div>
        </div>
    </div>
</section>

<!-- Vizuální sekce přes šířku -->
<section class="section section-dark">
    <div class="container">
        <div style="text-align: center; max-width: 800px; margin: 0 auto;">
            <h2 style="color: var(--color-white); margin-bottom: var(--space-md);">Atmosféra, která vás okouzlí</h2>
            <p style="color: rgba(255,255,255,0.8); font-size: 1.1rem; line-height: 1.8;">
                Od okamžiku, kdy vstoupíte do naší úchvatné lobby, vás obklopí atmosféra 
                klidu a elegance. Každý detail byl pečlivě navržen, abyste se cítili 
                jako v bavlnce. Vysoké stropy, křišťálové lustry a mramorové podlahy 
                vytvářejí prostředí hodné skutečného grandhotelu.
            </p>
        </div>
    </div>
</section>

<!-- Sekce o pohodlí a službách -->
<section class="section">
    <div class="container">
        <div class="card-grid">
            <div class="card">
                <h3 class="card-title">Pohodlí na prvním místě</h3>
                <p class="card-text">
                    Naše pokoje jsou vybaveny těmi nejkvalitnějšími matracemi, 
                    prémiovým ložním prádlem a moderními technologiemi pro váš maximální komfort. 
                    Každý pokoj má klimatizaci, smart TV a vysokorychlostní Wi-Fi.
                </p>
            </div>
            
            <div class="card">
                <h3 class="card-title">Wellness & Relaxace</h3>
                <p class="card-text">
                    V našem wellness centru najdete krytý bazén, finskou saunu, 
                    parní lázeň a širokou nabídku masáží a kosmetických procedur. 
                    Naši profesionální terapeuté se postarají o vaši dokonalou relaxaci.
                </p>
            </div>
            
            <div class="card">
                <h3 class="card-title">Prvotřídní služby</h3>
                <p class="card-text">
                    Náš tým je vám k dispozici 24 hodin denně. Od concierge služeb, 
                    přes pokojovou službu, až po organizaci výletů a rezervací v restauracích. 
                    Vaše přání je pro nás rozkazem.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Sekce s obrázkem -->
<section class="section section-light">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-lg); align-items: center;">
            <div>
                <div style="height: 350px; background-color: var(--color-bg-dark); border: 1px solid var(--color-border); display: flex; align-items: center; justify-content: center; color: var(--color-text-light);">
                    Wellness bazén - placeholder
                </div>
            </div>
            <div>
                <h2 class="section-title" style="text-align: left;">Wellness centrum</h2>
                <p style="color: var(--color-text-light); line-height: 1.8; margin-bottom: var(--space-sm);">
                    Náše wellness centrum je oázou klidu a regenerace. Krytý bazén 
                    s protiproudem, relaxační zóna s lehátky a široká nabídka masáží 
                    a kosmetických procedur vám pomohou zapomenout na každodenní stres.
                </p>
                <p style="color: var(--color-text-light); line-height: 1.8;">
                    Pro hotelové hosty je vstup do wellness centra zdarma. 
                    Masáže a kosmetické procedury je nutné rezervovat předem.
                </p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
