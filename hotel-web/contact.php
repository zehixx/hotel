<?php
// Stránka s kontaktem a formulářem
$page_title = 'Kontakt';
include 'includes/header.php';
?>

<!-- Kontaktní banner -->
<section class="contact-banner">
    <div class="contact-banner-content">
        <h1 class="contact-banner-title">Kontakt</h1>
        <p class="hero-subtitle">Jsme tu pro vás 24 hodin denně</p>
    </div>
</section>

<!-- Kontaktní informace -->
<section class="section">
    <div class="container">
        <div class="contact-info-grid">
            <!-- Blok 1: Rezervace a adresa -->
            <div class="contact-info-box">
                <h3>Rezervace & Adresa</h3>
                <p><strong>The Grand Hotel</strong></p>
                <p>Pařížská 123</p>
                <p>110 00 Praha 1</p>
                <p style="margin-top: var(--space-sm);">
                    <a href="tel:+420123456789">+420 123 456 789</a>
                </p>
                <p>
                    <a href="mailto:info@thegrand.cz">info@thegrand.cz</a>
                </p>
                <p>
                    <a href="mailto:rezervace@thegrand.cz">rezervace@thegrand.cz</a>
                </p>
            </div>
            
            <!-- Blok 2: Otevírací doba -->
            <div class="contact-info-box">
                <h3>Otevírací doba</h3>
                <p><strong>Recepce:</strong></p>
                <p>Non-stop, 24/7</p>
                <p style="margin-top: var(--space-sm);"><strong>Snídaně:</strong></p>
                <p>Po-Pá: 7:00 - 10:30</p>
                <p>So-Ne: 7:30 - 11:00</p>
                <p style="margin-top: var(--space-sm);"><strong>Wellness:</strong></p>
                <p>7:00 - 22:00</p>
            </div>
            
            <!-- Blok 3: Sociální sítě -->
            <div class="contact-info-box">
                <h3>Sledujte nás</h3>
                <p>Sledujte náš hotel na sociálních sítích a buďte v obraze s novinkami a nabídkami.</p>
                <div class="social-links" style="justify-content: center; margin-top: var(--space-sm);">
                    <a href="#" class="social-link">FB</a>
                    <a href="#" class="social-link">IG</a>
                    <a href="#" class="social-link">TW</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Rezervační formulář -->
<section class="section section-light">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Rezervační formulář</h2>
            <p class="section-subtitle">
                Vyplňte formulář níže a my vás budeme kontaktovat 
                s potvrzením rezervace do 24 hodin.
            </p>
        </div>
        
        <div class="form-container">
            <form id="contactForm" action="send.php" method="POST" novalidate>
                
                <!-- Jméno -->
                <div class="form-group">
                    <label for="name" class="form-label">Jméno a příjmení *</label>
                    <input type="text" id="name" name="name" class="form-input" placeholder="Jan Novák" required>
                    <span class="form-error">Prosím zadejte své jméno</span>
                </div>
                
                <!-- Email a telefon -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="email" class="form-label">E-mail *</label>
                        <input type="email" id="email" name="email" class="form-input" placeholder="jan.novak@email.cz" required>
                        <span class="form-error">Prosím zadejte platný e-mail</span>
                    </div>
                    <div class="form-group">
                        <label for="phone" class="form-label">Telefon *</label>
                        <input type="tel" id="phone" name="phone" class="form-input" placeholder="+420 123 456 789" required>
                        <span class="form-error">Prosím zadejte platný telefon</span>
                    </div>
                </div>
                
                <!-- Datumy -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="arrival" class="form-label">Datum příjezdu *</label>
                        <input type="date" id="arrival" name="arrival" class="form-input" required>
                        <span class="form-error">Prosím vyberte datum příjezdu</span>
                    </div>
                    <div class="form-group">
                        <label for="departure" class="form-label">Datum odjezdu *</label>
                        <input type="date" id="departure" name="departure" class="form-input" required>
                        <span class="form-error">Datum odjezdu musí být po datumu příjezdu</span>
                    </div>
                </div>
                
                <!-- Typ pokoje -->
                <div class="form-group">
                    <label for="roomType" class="form-label">Typ pokoje *</label>
                    <select id="roomType" name="roomType" class="form-select" required>
                        <option value="">Vyberte typ pokoje</option>
                        <option value="deluxe">Deluxe - 4 500 Kč/noc</option>
                        <option value="deluxe-view">Deluxe s výhledem - 5 200 Kč/noc</option>
                        <option value="premier">Premier - 6 800 Kč/noc</option>
                        <option value="family">Rodinný Grand - 8 500 Kč/noc</option>
                        <option value="exclusive">Exclusive - 12 000 Kč/noc</option>
                        <option value="penthouse">Penthouse - 25 000 Kč/noc</option>
                    </select>
                    <span class="form-error">Prosím vyberte typ pokoje</span>
                </div>
                
                <!-- Zpráva -->
                <div class="form-group">
                    <label for="message" class="form-label">Zpráva / Poznámky</label>
                    <textarea id="message" name="message" class="form-textarea" placeholder="Máte speciální požadavky? Napište nám..."></textarea>
                </div>
                
                <!-- Odeslat -->
                <div class="form-group" style="margin-bottom: 0; text-align: center;">
                    <button type="submit" class="btn btn-primary" style="min-width: 200px;">Odeslat rezervaci</button>
                    <p style="font-size: 0.85rem; color: var(--color-text-light); margin-top: var(--space-sm);">
                        * Povinné pole
                    </p>
                </div>
                
            </form>
        </div>
    </div>
</section>

<!-- Mapa sekce -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Kde nás najdete</h2>
        </div>
        
        <div style="height: 400px; background-color: var(--color-bg-dark); border: 1px solid var(--color-border); display: flex; align-items: center; justify-content: center; color: var(--color-text-light);">
            Mapa - placeholder (zde by byla Google Maps nebo jiná mapa)
        </div>
        
        <div style="text-align: center; margin-top: var(--space-md);">
            <p style="color: var(--color-text-light);">
                <strong>Adresa:</strong> Pařížská 123, 110 00 Praha 1<br>
                <strong>Parkování:</strong> Hotelové parkoviště dostupné za příplatek 500 Kč/den
            </p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
