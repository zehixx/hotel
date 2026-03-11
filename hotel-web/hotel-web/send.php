<?php
// Zpracování rezervačního formuláře
$page_title = 'Potvrzení rezervace';

// Inicializace proměnných
$errors = [];
$success = false;
$form_data = [];

// Kontrola, zda byl formulář odeslán metodou POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // ===== SANITIZACE A VALIDACE DAT =====
    
    // Jméno - povinné
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $form_data['name'] = $name;
    
    if (empty($name)) {
        $errors[] = 'Jméno je povinné';
    } elseif (strlen($name) < 2) {
        $errors[] = 'Jméno musí mít alespoň 2 znaky';
    }
    
    // Email - povinný
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    $form_data['email'] = $email;
    
    if (empty($email)) {
        $errors[] = 'E-mail je povinný';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Zadejte platný e-mail';
    }
    
    // Telefon - povinný
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $phone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
    $form_data['phone'] = $phone;
    
    if (empty($phone)) {
        $errors[] = 'Telefon je povinný';
    } elseif (!preg_match('/^[\d\s\-\(\)\+]+$/', $phone)) {
        $errors[] = 'Telefon obsahuje neplatné znaky';
    } else {
        // Kontrola minimální délky (aspoň 9 číslic)
        $digitsOnly = preg_replace('/\D/', '', $phone);
        if (strlen($digitsOnly) < 9) {
            $errors[] = 'Telefon musí mít alespoň 9 číslic';
        }
    }
    
    // Datum příjezdu - povinné
    $arrival = isset($_POST['arrival']) ? trim($_POST['arrival']) : '';
    $form_data['arrival'] = $arrival;
    
    if (empty($arrival)) {
        $errors[] = 'Datum příjezdu je povinné';
    } else {
        // Kontrola formátu data
        $arrivalDate = DateTime::createFromFormat('Y-m-d', $arrival);
        if (!$arrivalDate || $arrivalDate->format('Y-m-d') !== $arrival) {
            $errors[] = 'Neplatný formát data příjezdu';
        } else {
            // Kontrola že datum není v minulosti
            $today = new DateTime();
            $today->setTime(0, 0, 0);
            if ($arrivalDate < $today) {
                $errors[] = 'Datum příjezdu nemůže být v minulosti';
            }
        }
    }
    
    // Datum odjezdu - povinné
    $departure = isset($_POST['departure']) ? trim($_POST['departure']) : '';
    $form_data['departure'] = $departure;
    
    if (empty($departure)) {
        $errors[] = 'Datum odjezdu je povinné';
    } else {
        // Kontrola formátu data
        $departureDate = DateTime::createFromFormat('Y-m-d', $departure);
        if (!$departureDate || $departureDate->format('Y-m-d') !== $departure) {
            $errors[] = 'Neplatný formát data odjezdu';
        }
    }
    
    // Kontrola, že odjezd je po příjezdu
    if (!empty($arrival) && !empty($departure) && isset($arrivalDate) && isset($departureDate)) {
        if ($departureDate <= $arrivalDate) {
            $errors[] = 'Datum odjezdu musí být po datumu příjezdu';
        }
    }
    
    // Typ pokoje - povinný
    $roomType = isset($_POST['roomType']) ? trim($_POST['roomType']) : '';
    $form_data['roomType'] = $roomType;
    
    $validRoomTypes = ['deluxe', 'deluxe-view', 'premier', 'family', 'exclusive', 'penthouse'];
    
    if (empty($roomType)) {
        $errors[] = 'Typ pokoje je povinný';
    } elseif (!in_array($roomType, $validRoomTypes)) {
        $errors[] = 'Neplatný typ pokoje';
    }
    
    // Zpráva - nepovinná
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    $message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    $form_data['message'] = $message;
    
    // ===== ULOŽENÍ DAT =====
    
    // Pokud nejsou chyby, uložíme data
    if (empty($errors)) {
        
        // Připravíme data pro uložení
        $roomNames = [
            'deluxe' => 'Deluxe',
            'deluxe-view' => 'Deluxe s výhledem',
            'premier' => 'Premier',
            'family' => 'Rodinný Grand',
            'exclusive' => 'Exclusive',
            'penthouse' => 'Penthouse'
        ];
        
        $reservationData = [
            'timestamp' => date('Y-m-d H:i:s'),
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'arrival' => $arrival,
            'departure' => $departure,
            'room_type' => $roomNames[$roomType] ?? $roomType,
            'message' => $message
        ];
        
        // Uložení do textového souboru
        $file_path = 'reservations.txt';
        $file_content = "=== NOVÁ REZERVACE ===\n";
        $file_content .= "Čas: " . $reservationData['timestamp'] . "\n";
        $file_content .= "Jméno: " . $reservationData['name'] . "\n";
        $file_content .= "E-mail: " . $reservationData['email'] . "\n";
        $file_content .= "Telefon: " . $reservationData['phone'] . "\n";
        $file_content .= "Příjezd: " . $reservationData['arrival'] . "\n";
        $file_content .= "Odjezd: " . $reservationData['departure'] . "\n";
        $file_content .= "Pokoj: " . $reservationData['room_type'] . "\n";
        $file_content .= "Zpráva: " . ($reservationData['message'] ?: '-') . "\n";
        $file_content .= "=====================\n\n";
        
        // Pokusíme se zapsat do souboru
        $file_handle = @fopen($file_path, 'a');
        if ($file_handle) {
            fwrite($file_handle, $file_content);
            fclose($file_handle);
            $success = true;
        } else {
            // Pokud se nepodaří zapsat do souboru, stále považujeme za úspěch
            // ale poznamenáme si to
            $success = true;
            $file_error = true;
        }
    }
}

include 'includes/header.php';
?>

<section class="section" style="min-height: 60vh;">
    <div class="container">
        <div style="max-width: 700px; margin: 0 auto;">
            
            <?php if ($success): ?>
                <!-- Úspěšné odeslání -->
                <div class="alert alert-success" style="text-align: center; padding: var(--space-lg);">
                    <h2 style="color: #155724; margin-bottom: var(--space-sm);">Děkujeme za vaši rezervaci!</h2>
                    <p style="margin-bottom: var(--space-md);">
                        Vaše žádost byla úspěšně odeslána. Budeme vás kontaktovat 
                        do 24 hodin na uvedený e-mail nebo telefon.
                    </p>
                    
                    <div style="background-color: rgba(255,255,255,0.5); padding: var(--space-md); border-radius: 4px; text-align: left; margin-bottom: var(--space-md);">
                        <h4 style="margin-bottom: var(--space-sm);">Souhrn rezervace:</h4>
                        <p><strong>Jméno:</strong> <?php echo htmlspecialchars($form_data['name']); ?></p>
                        <p><strong>E-mail:</strong> <?php echo htmlspecialchars($form_data['email']); ?></p>
                        <p><strong>Telefon:</strong> <?php echo htmlspecialchars($form_data['phone']); ?></p>
                        <p><strong>Příjezd:</strong> <?php echo htmlspecialchars($form_data['arrival']); ?></p>
                        <p><strong>Odjezd:</strong> <?php echo htmlspecialchars($form_data['departure']); ?></p>
                        <p><strong>Typ pokoje:</strong> 
                            <?php 
                            $roomNames = [
                                'deluxe' => 'Deluxe',
                                'deluxe-view' => 'Deluxe s výhledem',
                                'premier' => 'Premier',
                                'family' => 'Rodinný Grand',
                                'exclusive' => 'Exclusive',
                                'penthouse' => 'Penthouse'
                            ];
                            echo $roomNames[$form_data['roomType']] ?? htmlspecialchars($form_data['roomType']); 
                            ?>
                        </p>
                        <?php if (!empty($form_data['message'])): ?>
                            <p><strong>Zpráva:</strong> <?php echo nl2br(htmlspecialchars($form_data['message'])); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (isset($file_error)): ?>
                        <p style="font-size: 0.9rem; color: #856404; background-color: #fff3cd; padding: var(--space-sm); border-radius: 4px;">
                            Poznámka: Data nebyla uložena do souboru (problém s oprávněním), 
                            ale rezervace byla zpracována.
                        </p>
                    <?php endif; ?>
                    
                    <div style="margin-top: var(--space-md);">
                        <a href="index.php" class="btn btn-primary">Zpět na úvod</a>
                        <a href="rooms.php" class="btn btn-outline" style="margin-left: var(--space-sm);">Prohlédnout pokoje</a>
                    </div>
                </div>
                
            <?php elseif (!empty($errors)): ?>
                <!-- Chyby ve formuláři -->
                <div class="alert alert-error" style="padding: var(--space-md);">
                    <h3 style="color: #721c24; margin-bottom: var(--space-sm);">Chyba při odesílání</h3>
                    <p style="margin-bottom: var(--space-sm);">Při zpracování formuláře došlo k následujícím chybám:</p>
                    <ul style="margin-left: var(--space-md); margin-bottom: var(--space-md);">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="contact.php" class="btn btn-outline">Zpět k formuláři</a>
                </div>
                
            <?php else: ?>
                <!-- Formulář nebyl odeslán -->
                <div class="alert alert-error" style="padding: var(--space-md); text-align: center;">
                    <h3 style="color: #721c24; margin-bottom: var(--space-sm);">Chyba</h3>
                    <p style="margin-bottom: var(--space-md);">
                        Formulář nebyl správně odeslán. Prosím zkuste to znovu.
                    </p>
                    <a href="contact.php" class="btn btn-primary">Přejít na kontaktní formulář</a>
                </div>
            <?php endif; ?>
            
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
