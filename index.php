<?php
require_once 'db.php';
$page_title = "Accueil";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Airtel Money Famille Watchoua - Accueil</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Styles pour la page d'accueil */
        .hero {
            background: rgba(26, 71, 42, 0.8);
            backdrop-filter: blur(6px);
            color: white;
            text-align: center;
            padding: 40px 20px;
            border-radius: 32px;
            margin: 20px 0 30px;
        }
        .hero h2 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }
        .hero p {
            font-size: 1rem;
            opacity: 0.9;
        }
        .services {
            padding: 20px 0;
        }
        .services h3 {
            text-align: center;
            font-size: 1.5rem;
            color: #ffd700;
            margin-bottom: 30px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 20px;
        }
        .card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(4px);
            padding: 20px 15px;
            text-align: center;
            text-decoration: none;
            border-radius: 28px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,215,0,0.3);
        }
        .card:hover {
            transform: translateY(-5px);
            background: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            border-color: #ffd700;
        }
        .card:active {
            transform: scale(0.97);
            background: #ffd700;
        }
        .card i {
            font-size: 2rem;
            color: #1a472a;
            margin-bottom: 10px;
            display: block;
        }
        .card span {
            font-size: 0.9rem;
            font-weight: 600;
            color: #1a472a;
        }
        .card small {
            display: block;
            margin-top: 5px;
            color: #666;
            font-size: 0.7rem;
        }
        @media (max-width: 768px) {
            .hero h2 {
                font-size: 1.3rem;
            }
            .grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }
            .card {
                padding: 15px 10px;
            }
            .card i {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER AVEC 4 GROUPES : Accueil, Transactions, Paiement, Plus -->
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="images/airtel.png" alt="Airtel Logo" onerror="this.style.display='none'">
                <h1>AIRTEL MONEY FAMILLE WATCHOUA</h1>
            </div>
            <nav>
                <ul>
                    <!-- 1. ACCUEIL -->
                    <li><a href="index.php"><i class="fas fa-home"></i> Accueil</a></li>
                    
                    <!-- 2. TRANSACTIONS (Menu déroulant) -->
                    <li class="dropdown">
                        <a href="#" class="dropdown-btn">
                            <i class="fas fa-exchange-alt"></i> Transactions <i class="fas fa-chevron-down"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="depot.php"><i class="fas fa-plus-circle"></i> Dépôt</a></li>
                            <li><a href="retrait.php"><i class="fas fa-minus-circle"></i> Retrait</a></li>
                            <li><a href="transfert.php"><i class="fas fa-exchange-alt"></i> Transfert</a></li>
                            <li><a href="recharge.php"><i class="fas fa-battery-full"></i> Recharge crédit</a></li>
                            <li><a href="forfaits.php"><i class="fas fa-wifi"></i> Forfaits</a></li>
                        </ul>
                    </li>
                    
                    <!-- 3. PAIEMENT -->
                    <li><a href="paiement.php"><i class="fas fa-credit-card"></i> Paiement</a></li>
                    
                    <!-- 4. PLUS (Menu déroulant) -->
                    <li class="dropdown">
                        <a href="#" class="dropdown-btn">
                            <i class="fas fa-ellipsis-h"></i> Plus <i class="fas fa-chevron-down"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="check_balance.php"><i class="fas fa-chart-line"></i> Mon solde</a></li>
                            <li><a href="historique.php"><i class="fas fa-history"></i> Historique</a></li>
                            <li><a href="profil.php"><i class="fas fa-user"></i> Mon profil</a></li>
                            <li><a href="depot_agent.php"><i class="fas fa-user-check"></i> Dépôt par agent</a></li>
                            <li><a href="retrait_agent.php"><i class="fas fa-user-check"></i> Retrait par agent</a></li>
                            <li><a href="aide.php"><i class="fas fa-question-circle"></i> Aide</a></li>
                            <li><a href="https://chat.whatsapp.com/IzTnNREarTeLwvA5gsZ8r9" target="_blank">
                                <i class="fab fa-whatsapp"></i> Groupe Famille
                            </a></li>
                            <li><a href="admin.php"><i class="fas fa-user-shield"></i> Admin</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <!-- HERO SECTION -->
            <div class="hero">
                <h2><i class="fas fa-hand-holding-usd"></i> Bienvenue sur le Site Airtel Money Famille Watchoua!</h2>
                <p>Gérez vos transactions mobile money en toute simplicité et sécurité</p>
            </div>

            <!-- SERVICES GRID -->
            <div class="services">
                <h3><i class="fas fa-star"></i> Nos Services</h3>
                <div class="grid">
                    <a href="depot.php" class="card">
                        <i class="fas fa-plus-circle"></i>
                        <span>Dépôt</span>
                        <small>Ajoutez de l'argent</small>
                    </a>
                    <a href="retrait.php" class="card">
                        <i class="fas fa-minus-circle"></i>
                        <span>Retrait</span>
                        <small>Retirez votre argent</small>
                    </a>
                    <a href="transfert.php" class="card">
                        <i class="fas fa-exchange-alt"></i>
                        <span>Transfert</span>
                        <small>Envoyez à un proche</small>
                    </a>
                    <a href="recharge.php" class="card">
                        <i class="fas fa-battery-full"></i>
                        <span>Recharge</span>
                        <small>Achetez du crédit</small>
                    </a>
                    <a href="forfaits.php" class="card">
                        <i class="fas fa-wifi"></i>
                        <span>Forfaits</span>
                        <small>Internet, appels, SMS</small>
                    </a>
                    <a href="paiement.php" class="card">
                        <i class="fas fa-credit-card"></i>
                        <span>Paiement</span>
                        <small>Payez vos factures</small>
                    </a>
                    <a href="check_balance.php" class="card">
                        <i class="fas fa-chart-line"></i>
                        <span>Mon solde</span>
                        <small>Consultez votre solde</small>
                    </a>
                </div>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <p>&copy; 2026 Airtel Money Famille Watchoua - Tous droits réservés</p>
            <div class="footer-whatsapp">
                <i class="fab fa-whatsapp"></i> 
                <span>Rejoignez notre groupe familial :</span>
                <a href="https://chat.whatsapp.com/IzTnNREarTeLwvA5gsZ8r9" target="_blank" class="btn-whatsapp">
                    FAMILLE WATCHOUA
                </a>
            </div>
        </div>
    </footer>

    <!-- BOUTON WHATSAPP FLOTTANT -->
    <a href="https://chat.whatsapp.com/IzTnNREarTeLwvA5gsZ8r9" target="_blank" class="whatsapp-float">
        <i class="fab fa-whatsapp"></i> 
        <span>Groupe Whasapp Famille Watchoua</span>
    </a>

    <!-- SCRIPT POUR LE MENU MOBILE -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dropdowns = document.querySelectorAll('.dropdown');
            
            dropdowns.forEach(dropdown => {
                const btn = dropdown.querySelector('.dropdown-btn');
                if (btn) {
                    btn.addEventListener('click', function(e) {
                        if (window.innerWidth <= 768) {
                            e.preventDefault();
                            e.stopPropagation();
                            dropdowns.forEach(d => {
                                if (d !== dropdown) d.classList.remove('active');
                            });
                            dropdown.classList.toggle('active');
                        }
                    });
                }
            });
            
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.dropdown')) {
                    dropdowns.forEach(d => d.classList.remove('active'));
                }
            });
        });
    </script>
</body>
</html>