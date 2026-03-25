<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Airtel Money Tchad' : 'Airtel Money Tchad'; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="script.js" defer></script>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="images/airtel.png" alt="Airtel Logo" onerror="this.style.display='none'">
                <h1>Airtel Money Tchad</h1>
            </div>
            <nav>
                <ul>
                    <!-- ACCUEIL -->
                    <li><a href="index.php"><i class="fas fa-home"></i> Accueil</a></li>
                    
                    <!-- TRANSACTIONS -->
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
                    
                    <!-- PAIEMENT -->
                    <li><a href="paiement.php"><i class="fas fa-credit-card"></i> Paiement</a></li>
                    
                    <!-- PLUS -->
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