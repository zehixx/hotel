<?php
// Detail pokoje - zobrazuje detail konkrétního pokoje
$page_title = 'Detail pokoje';

// Získání typu pokoje z URL (výchozí je penthouse)
$room_type = isset($_GET['room']) ? htmlspecialchars($_GET['room']) : 'penthouse';

// Jednoduchá data o pokojích (v reálné aplikaci by byly v databázi)
$rooms = [
    'penthouse' => [
        'name' => 'Penthouse',
        'description' => 'Naše vlajková loď - dvoupodlažní penthouse s terasou a 360° výhledem na město. Tento exkluzivní apartmán nabízí ten nejvyšší standard pohodlí a luxusu.',
        'price' => '25 000',
        'size' => '120',
        'guests' => '4',
        'bedroom' => '2 ložnice',
        'bathroom' => '2 koupelny',
        'features' => [
            'Dvoupodlažní prostor',
            'Privátní terasa s výhledem',
            'Jacuzzi vana',
            'Plně vybavená kuchyň',
            'Obývací pokoj s krbem',
            'Jídelna pro 8 osob',
            'Smart TV v každé místnosti',
            'Klimatizace',
            'Minibar',
            'Bezplatné Wi-Fi',
            'Župany a pantofle',
            'Toaletní potřeby značky L\'Occitane',
            '24h pokojová služba',
            'Concierge služby'
        ]
    ],
    'exclusive' => [
        'name' => 'Exclusive',
        'description' => 'Exkluzivní suite s jacuzzi vanou a privátním balkonem. Nejvyšší standard pohodlí a soukromí pro náročné hosty.',
        'price' => '12 000',
        'size' => '65',
        'guests' => '2',
        'bedroom' => '1 ložnice',
        'bathroom' => '1 koupelna',
        'features' => [
            'Jacuzzi vana',
            'Privátní balkon',
            'Oddělený obývací kout',
            'Smart TV',
            'Klimatizace',
            'Minibar',
            'Bezplatné Wi-Fi',
            'Župany a pantofle',
            'Toaletní potřeby',
            'Pokojová služba'
        ]
    ],
    'family' => [
        'name' => 'Rodinný Grand',
        'description' => 'Prostorný pokoj se dvěma ložnicemi a obývacím prostorem. Ideální pro rodiny s dětmi.',
        'price' => '8 500',
        'size' => '55',
        'guests' => '4',
        'bedroom' => '2 ložnice',
        'bathroom' => '1 koupelna',
        'features' => [
            'Dvě ložnice',
            'Obývací prostor',
            'Smart TV',
            'Klimatizace',
            'Minibar',
            'Bezplatné Wi-Fi',
            'Dětská postýlka na vyžádání',
            'Župany a pantofle'
        ]
    ],
    'premier' => [
        'name' => 'Premier',
        'description' => 'Luxusní pokoj s odděleným obývacím koutem a pracovním stolem. Perfektní pro business cesty.',
        'price' => '6 800',
        'size' => '42',
        'guests' => '2',
        'bedroom' => '1 ložnice',
        'bathroom' => '1 koupelna',
        'features' => [
            'Oddělený obývací kout',
            'Pracovní stůl',
            'Smart TV',
            'Klimatizace',
            'Minibar',
            'Bezplatné Wi-Fi',
            'Župany a pantofle'
        ]
    ],
    'deluxe-view' => [
        'name' => 'Deluxe s výhledem',
        'description' => 'Prostorný pokoj s panoramatickým výhledem na město. Velká okna prosvětlují celý prostor.',
        'price' => '5 200',
        'size' => '32',
        'guests' => '2',
        'bedroom' => '1 ložnice',
        'bathroom' => '1 koupelna',
        'features' => [
            'Panoramatický výhled',
            'Velká okna',
            'Smart TV',
            'Klimatizace',
            'Minibar',
            'Bezplatné Wi-Fi',
            'Župany a pantofle'
        ]
    ],
    'deluxe' => [
        'name' => 'Deluxe',
        'description' => 'Elegantní pokoj s manželskou postelí a moderním vybavením. Ideální pro páry hledající pohodlí a klid.',
        'price' => '4 500',
        'size' => '28',
        'guests' => '2',
        'bedroom' => '1 ložnice',
        'bathroom' => '1 koupelna',
        'features' => [
            'Manželská postel',
            'Smart TV',
            'Klimatizace',
            'Minibar',
            'Bezplatné Wi-Fi',
            'Župany a pantofle'
        ]
    ]
];

// Získání dat aktuálního pokoje
$current_room = isset($rooms[$room_type]) ? $rooms[$room_type] : $rooms['penthouse'];
$page_title = $current_room['name'];

include 'includes/header.php';
?>

<!-- Detail pokoje header -->
<section class="room-detail-header">
    <div class="container">
        <h1 class="section-title"><?php echo $current_room['name']; ?></h1>
        <p class="section-subtitle" style="max-width: 700px; margin: 0 auto;">
            <?php echo $current_room['description']; ?>
        </p>
    </div>
</section>

<!-- Galerie obrázků -->
<section class="section" style="padding-top: 0;">
    <div class="container">
        <div class="room-gallery">
            <div class="gallery-main">
                Hlavní fotografie pokoje - placeholder
            </div>
            <div class="gallery-thumb">
                Fotografie 2 - placeholder
            </div>
            <div class="gallery-thumb">
                Fotografie 3 - placeholder
            </div>
        </div>
    </div>
</section>

<!-- Informace o pokoji -->
<section class="section section-light">
    <div class="container">
        <div class="room-detail-info">
            <!-- Levý sloupec - vybavení -->
            <div>
                <h3 style="margin-bottom: var(--space-md);">Vybavení pokoje</h3>
                <ul class="room-features">
                    <?php foreach ($current_room['features'] as $feature): ?>
                        <li><?php echo htmlspecialchars($feature); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <!-- Pravý sloupec - půdorys a info -->
            <div>
                <div class="room-plan" style="margin-bottom: var(--space-md);">
                    <h4 style="margin-bottom: var(--space-sm);">Základní informace</h4>
                    <div class="room-plan-placeholder">
                        Půdorys - placeholder
                    </div>
                </div>
                
                <div style="background-color: var(--color-white); border: 1px solid var(--color-border); padding: var(--space-md);">
                    <div style="margin-bottom: var(--space-sm); padding-bottom: var(--space-sm); border-bottom: 1px solid var(--color-border);">
                        <span style="color: var(--color-text-light); font-size: 0.9rem;">Velikost</span>
                        <p style="font-family: var(--font-serif); font-size: 1.2rem; margin: 0;"><?php echo $current_room['size']; ?> m²</p>
                    </div>
                    <div style="margin-bottom: var(--space-sm); padding-bottom: var(--space-sm); border-bottom: 1px solid var(--color-border);">
                        <span style="color: var(--color-text-light); font-size: 0.9rem;">Počet osob</span>
                        <p style="font-family: var(--font-serif); font-size: 1.2rem; margin: 0;"><?php echo $current_room['guests']; ?> osoby</p>
                    </div>
                    <div style="margin-bottom: var(--space-sm); padding-bottom: var(--space-sm); border-bottom: 1px solid var(--color-border);">
                        <span style="color: var(--color-text-light); font-size: 0.9rem;">Ložnice</span>
                        <p style="font-family: var(--font-serif); font-size: 1.2rem; margin: 0;"><?php echo $current_room['bedroom']; ?></p>
                    </div>
                    <div>
                        <span style="color: var(--color-text-light); font-size: 0.9rem;">Koupelna</span>
                        <p style="font-family: var(--font-serif); font-size: 1.2rem; margin: 0;"><?php echo $current_room['bathroom']; ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Cena a tlačítka -->
        <div style="background-color: var(--color-primary); padding: var(--space-md); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: var(--space-sm);">
            <div>
                <span style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">Cena od</span>
                <p style="font-family: var(--font-serif); font-size: 2rem; color: var(--color-secondary); margin: 0;">
                    <?php echo $current_room['price']; ?> Kč <span style="font-size: 1rem; color: rgba(255,255,255,0.7);">/ noc</span>
                </p>
            </div>
            <div style="display: flex; gap: var(--space-sm);">
                <a href="rooms.php" class="btn btn-secondary">Zpět na pokoje</a>
                <a href="contact.php" class="btn btn-primary">Rezervovat</a>
            </div>
        </div>
    </div>
</section>

<!-- Další pokoje -->
<section class="section">
    <div class="container">
        <h2 class="section-title" style="text-align: center; margin-bottom: var(--space-lg);">Další pokoje</h2>
        
        <div class="card-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
            <?php 
            // Zobrazíme max 3 další pokoje
            $count = 0;
            foreach ($rooms as $key => $room): 
                if ($key != $room_type && $count < 3):
                    $count++;
            ?>
                <div class="room-card">
                    <div class="room-image" style="height: 180px;">
                        <?php echo $room['name']; ?> - placeholder
                    </div>
                    <div class="room-content" style="padding: var(--space-sm);">
                        <h4 class="room-title" style="font-size: 1.2rem;"><?php echo $room['name']; ?></h4>
                        <p class="room-price" style="font-size: 1.1rem;"><?php echo $room['price']; ?> Kč <span>/ noc</span></p>
                        <a href="room-detail.php?room=<?php echo $key; ?>" class="btn btn-outline" style="width: 100%; padding: 0.7rem;">Zobrazit</a>
                    </div>
                </div>
            <?php 
                endif;
            endforeach; 
            ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
