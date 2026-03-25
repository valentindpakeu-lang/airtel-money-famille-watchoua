// ============================================
// SCRIPT.JS - FONCTIONS DYNAMIQUES
// ============================================

// Attendre le chargement complet du DOM
document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Animation des cartes de services
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // 2. Gestion des montants rapides (pour recharge)
    const amountButtons = document.querySelectorAll('.btn-amount');
    amountButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const amount = this.getAttribute('data-amount');
            if (amount) {
                const amountInput = document.getElementById('amount');
                if (amountInput) {
                    amountInput.value = amount;
                    // Effet visuel
                    this.style.background = '#1a472a';
                    this.style.color = 'white';
                    setTimeout(() => {
                        this.style.background = '#f0f0f0';
                        this.style.color = '#333';
                    }, 200);
                }
            }
        });
    });
    
    // 3. Validation des formulaires
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Traitement en cours...';
                
                // Réactiver après 3 secondes (en cas d'erreur)
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = submitBtn.getAttribute('data-original-text') || submitBtn.innerHTML;
                }, 3000);
            }
        });
    });
    
    // 4. Formatage automatique des numéros de téléphone
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    phoneInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            let value = this.value.replace(/\D/g, '');
            if (value.length === 8) {
                this.value = value;
            } else if (value.length === 11 && value.startsWith('235')) {
                this.value = value;
            }
        });
    });
    
    // 5. Animation de scroll fluide
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '') {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
    
    // 6. Affichage du solde en temps réel (si présent)
    const checkBalanceBtn = document.getElementById('checkBalance');
    if (checkBalanceBtn) {
        checkBalanceBtn.addEventListener('click', async function() {
            const phone = document.getElementById('phone').value;
            if (phone) {
                try {
                    const response = await fetch(`get_balance.php?phone=${phone}`);
                    const data = await response.json();
                    if (data.success) {
                        alert(`Votre solde est de: ${data.balance} FCFA`);
                    }
                } catch (error) {
                    console.error('Erreur:', error);
                }
            }
        });
    }
    
    // 7. Confirmation avant action importante
    const confirmButtons = document.querySelectorAll('.confirm-action');
    confirmButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir effectuer cette action ?')) {
                e.preventDefault();
            }
        });
    });
    
    // 8. Effet de fade-in pour les éléments
    const fadeElements = document.querySelectorAll('.fade-in');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });
    
    fadeElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(el);
    });
    
    // 9. Horloge dynamique (optionnel)
    function updateClock() {
        const clock = document.getElementById('live-clock');
        if (clock) {
            const now = new Date();
            clock.textContent = now.toLocaleTimeString('fr-FR');
        }
    }
    setInterval(updateClock, 1000);
    updateClock();
    
    // 10. Message de bienvenue
    console.log('Airtel Money Tchad - Site chargé avec succès !');
    
    // 11. Gestion des notifications toast (optionnel)
    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i> ${message}`;
        toast.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: ${type === 'success' ? '#28a745' : '#dc3545'};
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            z-index: 9999;
            animation: slideIn 0.3s ease;
        `;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
    
    // Exporter la fonction pour une utilisation globale
    window.showToast = showToast;
});

// Animation CSS pour les toasts
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
// ============================================
// MENU DÉROULANT "PLUS" POUR MOBILE
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    const dropdownBtn = document.querySelector('.dropdown-btn');
    const dropdown = document.querySelector('.dropdown');
    
    if (dropdownBtn && dropdown) {
        // Pour mobile : ouvrir/fermer au clic
        dropdownBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            dropdown.classList.toggle('active');
        });
        
        // Fermer le menu si on clique ailleurs
        document.addEventListener('click', function(e) {
            if (!dropdown.contains(e.target)) {
                dropdown.classList.remove('active');
            }
        });
    }
    
    // Pour les écrans > 768px, le menu s'ouvre au survol
    function checkScreenSize() {
        if (window.innerWidth > 768) {
            if (dropdown) {
                dropdown.classList.remove('active');
            }
        }
    }
    
    window.addEventListener('resize', checkScreenSize);
    checkScreenSize();
});
// ============================================
// MENUS DÉROULANTS POUR MOBILE
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    // Gérer tous les menus déroulants
    const dropdowns = document.querySelectorAll('.dropdown');
    
    dropdowns.forEach(dropdown => {
        const btn = dropdown.querySelector('.dropdown-btn');
        
        if (btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                // Fermer les autres menus
                dropdowns.forEach(d => {
                    if (d !== dropdown) {
                        d.classList.remove('active');
                    }
                });
                
                dropdown.classList.toggle('active');
            });
        }
    });
    
    // Fermer les menus si on clique ailleurs
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown')) {
            dropdowns.forEach(d => {
                d.classList.remove('active');
            });
        }
    });
    // Menu déroulant pour mobile
document.addEventListener('DOMContentLoaded', function() {
    const dropdowns = document.querySelectorAll('.dropdown');
    
    dropdowns.forEach(dropdown => {
        const btn = dropdown.querySelector('.dropdown-btn');
        
        if (btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                // Fermer les autres menus
                dropdowns.forEach(d => {
                    if (d !== dropdown) {
                        d.classList.remove('active');
                    }
                });
                
                dropdown.classList.toggle('active');
            });
        }
    });
    
    // Fermer les menus en cliquant ailleurs
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown')) {
            dropdowns.forEach(d => {
                d.classList.remove('active');
            });
        }
    });
    
    // Désactiver le mode clic sur desktop
    if (window.innerWidth > 768) {
        dropdowns.forEach(d => {
            d.classList.remove('active');
        });
    }
});
    // Pour les écrans > 768px, désactiver le mode clic
    function checkScreenSize() {
        if (window.innerWidth > 768) {
            dropdowns.forEach(d => {
                d.classList.remove('active');
            });
        }
    }
    
    window.addEventListener('resize', checkScreenSize);
    checkScreenSize();
});
document.head.appendChild(style);