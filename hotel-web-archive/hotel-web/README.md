# The Grand Hotel - Webová prezentace

Jednoduchý vícestránkový web pro luxusní hotel vytvořený jako studentský projekt.

## Technologie

- **PHP** - server-side skriptování, includes pro hlavičku a patičku
- **HTML5** - struktura obsahu
- **CSS3** - stylování, CSS Grid, Flexbox, responzivní design
- **JavaScript** - validace formuláře, mobilní menu, interakce

*Bez frameworků a knihoven (žádný Bootstrap, Tailwind, React, Vue, jQuery)*

## Struktura projektu

```
hotel-web/
├── index.php           # Hlavní stránka
├── about.php           # O hotelu
├── rooms.php           # Přehled pokojů
├── room-detail.php     # Detail pokoje
├── offers.php          # Nabídky a akce
├── contact.php         # Kontakt a formulář
├── send.php            # Zpracování formuláře
├── style.css           # Hlavní styly
├── script.js           # JavaScript
├── .htaccess           # Apache konfigurace
├── README.md           # Tento soubor
└── includes/
    ├── header.php      # Společná hlavička
    └── footer.php      # Společná patička
```

## Požadavky

- PHP 7.0 nebo vyšší
- Apache webový server (s mod_rewrite - volitelné)
- XAMPP, WAMP, MAMP nebo LAMP

## Instalace

1. **Rozbalte soubory** do složky vašeho webového serveru:
   - XAMPP: `C:\xampp\htdocs\hotel-web\`
   - WAMP: `C:\wamp\www\hotel-web\`
   - MAMP: `/Applications/MAMP/htdocs/hotel-web/`

2. **Nastavte oprávnění** (pro ukládání rezervací):
   ```bash
   chmod 666 reservations.txt
   ```
   Nebo vytvořte prázdný soubor `reservations.txt` s oprávněním zápisu.

3. **Spusťte web**:
   - Otevřete prohlížeč a přejděte na: `http://localhost/hotel-web/`

## Funkce

### Webové stránky
- **Úvod** - Hero banner, představení hotelu, výhody, odkazy
- **O hotelu** - Historie, atmosféra, wellness, služby
- **Pokoje** - Grid s 6 typy pokojů, ceny, informace
- **Detail pokoje** - Galerie, vybavení, půdorys, rezervace
- **Nabídky** - 6 speciálních nabídek, reference
- **Kontakt** - Banner, kontaktní info, formulář, mapa

### Formulář
- Validace na straně klienta (JavaScript)
- Validace na straně serveru (PHP)
- Kontrola povinných polí
- Kontrola formátu e-mailu
- Kontrola data (odjezd > příjezd)
- Ukládání do textového souboru

### Responzivní design
- Desktop (1200px+)
- Tablet (768px)
- Mobil (480px)
- Mobilní menu (hamburger)

## Barevná paleta

- **Primární**: #3d2914 (tmavě hnědá)
- **Sekundární**: #c9a962 (zlatá)
- **Pozadí**: #faf8f5 (krémová)
- **Text**: #333333 (tmavý)
- **Bílá**: #ffffff

## Fonty

- **Nadpisy**: Playfair Display (serif)
- **Text**: Open Sans (sans-serif)

## Poznámky

- Obrázky jsou nahrazeny placeholdery (barevné boxy s popisem)
- Pro reálné použití nahraďte placeholdery skutečnými fotografiemi
- Formulář ukládá data do souboru `reservations.txt`
- V produkci by bylo vhodné přidat odesílání e-mailů (mail())

## Autor

Studentský projekt - 3. ročník IT
