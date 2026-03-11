/**
 * The Grand Hotel - JavaScript
 * Studentský projekt - jednoduché interakce
 */

document.addEventListener('DOMContentLoaded', function() {
    // ========== MOBILNÍ MENU ==========
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mainNav = document.getElementById('mainNav');
    
    if (mobileMenuToggle && mainNav) {
        mobileMenuToggle.addEventListener('click', function() {
            mainNav.classList.toggle('open');
            
            // Animace hamburger ikony
            const hamburgers = mobileMenuToggle.querySelectorAll('.hamburger');
            if (mainNav.classList.contains('open')) {
                hamburgers[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                hamburgers[1].style.opacity = '0';
                hamburgers[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
            } else {
                hamburgers[0].style.transform = 'none';
                hamburgers[1].style.opacity = '1';
                hamburgers[2].style.transform = 'none';
            }
        });
        
        // Zavření menu po kliknutí na odkaz
        const navLinks = mainNav.querySelectorAll('.nav-link');
        navLinks.forEach(function(link) {
            link.addEventListener('click', function() {
                mainNav.classList.remove('open');
                const hamburgers = mobileMenuToggle.querySelectorAll('.hamburger');
                hamburgers[0].style.transform = 'none';
                hamburgers[1].style.opacity = '1';
                hamburgers[2].style.transform = 'none';
            });
        });
    }
    
    // ========== VALIDACE FORMULÁŘE ==========
    const contactForm = document.getElementById('contactForm');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            // Nejdřív zkontrolujeme validaci
            if (!validateForm()) {
                e.preventDefault();
                return false;
            }
            // Pokud je validace OK, formulář se odešle normálně
            return true;
        });
        
        // Validace při opuštění pole (blur)
        const inputs = contactForm.querySelectorAll('.form-input, .form-select');
        inputs.forEach(function(input) {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            // Odstranění chyby při psaní
            input.addEventListener('input', function() {
                clearError(this);
            });
        });
    }
    
    // ========== FUNKCE PRO VALIDACI ==========
    
    /**
     * Validace celého formuláře
     * @returns {boolean} - true pokud je formulář validní
     */
    function validateForm() {
        let isValid = true;
        
        // Jméno - povinné
        const nameField = document.getElementById('name');
        if (nameField && !validateName(nameField)) {
            isValid = false;
        }
        
        // Email - povinný a formát
        const emailField = document.getElementById('email');
        if (emailField && !validateEmail(emailField)) {
            isValid = false;
        }
        
        // Telefon - povinný
        const phoneField = document.getElementById('phone');
        if (phoneField && !validatePhone(phoneField)) {
            isValid = false;
        }
        
        // Datum příjezdu - povinné
        const arrivalField = document.getElementById('arrival');
        if (arrivalField && !validateDate(arrivalField)) {
            isValid = false;
        }
        
        // Datum odjezdu - povinné a kontrola s příjezdem
        const departureField = document.getElementById('departure');
        if (departureField && !validateDeparture(departureField)) {
            isValid = false;
        }
        
        // Typ pokoje - povinný
        const roomTypeField = document.getElementById('roomType');
        if (roomTypeField && !validateSelect(roomTypeField)) {
            isValid = false;
        }
        
        return isValid;
    }
    
    /**
     * Validace jednoho pole
     * @param {HTMLElement} field - pole k validaci
     * @returns {boolean} - true pokud je pole validní
     */
    function validateField(field) {
        const fieldId = field.id;
        
        switch(fieldId) {
            case 'name':
                return validateName(field);
            case 'email':
                return validateEmail(field);
            case 'phone':
                return validatePhone(field);
            case 'arrival':
                return validateDate(field);
            case 'departure':
                return validateDeparture(field);
            case 'roomType':
                return validateSelect(field);
            default:
                return true;
        }
    }
    
    /**
     * Validace jména
     */
    function validateName(field) {
        const value = field.value.trim();
        
        if (value === '') {
            showError(field, 'Prosím zadejte své jméno');
            return false;
        }
        
        if (value.length < 2) {
            showError(field, 'Jméno musí mít alespoň 2 znaky');
            return false;
        }
        
        clearError(field);
        return true;
    }
    
    /**
     * Validace emailu
     */
    function validateEmail(field) {
        const value = field.value.trim();
        
        if (value === '') {
            showError(field, 'Prosím zadejte svůj e-mail');
            return false;
        }
        
        // Jednoduchý regex pro email
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            showError(field, 'Prosím zadejte platný e-mail');
            return false;
        }
        
        clearError(field);
        return true;
    }
    
    /**
     * Validace telefonu
     */
    function validatePhone(field) {
        const value = field.value.trim();
        
        if (value === '') {
            showError(field, 'Prosím zadejte svůj telefon');
            return false;
        }
        
        // Povolíme číslice, mezery, pomlčky a závorky
        const phoneRegex = /^[\d\s\-\(\)\+]+$/;
        if (!phoneRegex.test(value)) {
            showError(field, 'Telefon obsahuje neplatné znaky');
            return false;
        }
        
        // Kontrola minimální délky (aspoň 9 číslic)
        const digitsOnly = value.replace(/\D/g, '');
        if (digitsOnly.length < 9) {
            showError(field, 'Telefon musí mít alespoň 9 číslic');
            return false;
        }
        
        clearError(field);
        return true;
    }
    
    /**
     * Validace data
     */
    function validateDate(field) {
        const value = field.value;
        
        if (value === '') {
            showError(field, 'Prosím vyberte datum');
            return false;
        }
        
        // Kontrola že datum není v minulosti
        const selectedDate = new Date(value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate < today) {
            showError(field, 'Datum nemůže být v minulosti');
            return false;
        }
        
        clearError(field);
        return true;
    }
    
    /**
     * Validace data odjezdu (musí být po příjezdu)
     */
    function validateDeparture(field) {
        const value = field.value;
        
        if (value === '') {
            showError(field, 'Prosím vyberte datum odjezdu');
            return false;
        }
        
        // Kontrola s datem příjezdu
        const arrivalField = document.getElementById('arrival');
        if (arrivalField && arrivalField.value) {
            const arrivalDate = new Date(arrivalField.value);
            const departureDate = new Date(value);
            
            if (departureDate <= arrivalDate) {
                showError(field, 'Datum odjezdu musí být po datumu příjezdu');
                return false;
            }
        }
        
        clearError(field);
        return true;
    }
    
    /**
     * Validace select pole
     */
    function validateSelect(field) {
        const value = field.value;
        
        if (value === '' || value === null) {
            showError(field, 'Prosím vyberte možnost');
            return false;
        }
        
        clearError(field);
        return true;
    }
    
    /**
     * Zobrazení chyby u pole
     */
    function showError(field, message) {
        field.classList.add('error');
        
        // Najdeme nebo vytvoříme element pro chybu
        let errorElement = field.parentNode.querySelector('.form-error');
        if (!errorElement) {
            errorElement = document.createElement('span');
            errorElement.className = 'form-error';
            field.parentNode.appendChild(errorElement);
        }
        
        errorElement.textContent = message;
        errorElement.classList.add('visible');
    }
    
    /**
     * Odstranění chyby u pole
     */
    function clearError(field) {
        field.classList.remove('error');
        
        const errorElement = field.parentNode.querySelector('.form-error');
        if (errorElement) {
            errorElement.classList.remove('visible');
        }
    }
    
    // ========== HLADKÉ SCROLLOVÁNÍ PRO ANKROVÉ ODKAZY ==========
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // ========== EFEKT PRO ZMĚNU HLAVIČKY PŘI SCROLLOVÁNÍ ==========
    const header = document.querySelector('.main-header');
    
    if (header) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                header.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.1)';
            } else {
                header.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.05)';
            }
        });
    }
    
    console.log('The Grand Hotel - JavaScript načten');
});
