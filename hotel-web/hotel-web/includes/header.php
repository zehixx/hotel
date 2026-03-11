<?php
// Hlavička webu - společná pro všechny stránky
// Určení aktivní stránky pro menu
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | ' : ''; ?>The Grand Hotel</title>
    <link rel="stylesheet" href="style.css">
    <!-- Google Fonts - serif pro nadpisy, sans-serif pro text -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Open+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Hlavní navigace -->
    <header class="main-header">
        <div class="container">
            <div class="logo">
                <a href="index.php">
                    <span class="logo-text">The Grand</span>
                </a>
            </div>
            
            <!-- Mobilní menu tlačítko -->
            <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Otevřít menu">
                <span class="hamburger"></span>
                <span class="hamburger"></span>
                <span class="hamburger"></span>
            </button>
            
            <!-- Hlavní menu -->
            <nav class="main-nav" id="mainNav">
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link <?php echo $current_page == 'index' ? 'active' : ''; ?>">Úvod</a>
                    </li>
                    <li class="nav-item">
                        <a href="about.php" class="nav-link <?php echo $current_page == 'about' ? 'active' : ''; ?>">O hotelu</a>
                    </li>
                    <li class="nav-item">
                        <a href="rooms.php" class="nav-link <?php echo $current_page == 'rooms' ? 'active' : ''; ?>">Pokoje</a>
                    </li>
                    <li class="nav-item">
                        <a href="offers.php" class="nav-link <?php echo $current_page == 'offers' ? 'active' : ''; ?>">Nabídky</a>
                    </li>
                    <li class="nav-item">
                        <a href="contact.php" class="nav-link <?php echo $current_page == 'contact' ? 'active' : ''; ?>">Kontakt</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>
    
    <!-- Hlavní obsah stránky začíná zde -->
    <main>
