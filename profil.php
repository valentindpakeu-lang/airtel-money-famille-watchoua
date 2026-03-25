<?php
require_once 'db.php';
$page_title = "Mon profil";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil - Airtel Money Famille Watchoud</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="script.js" defer></script>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="images/airtel.png" alt="Airtel Logo">
                <h1>Airtel Money Famille Watchouad</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php"><i class="fas fa-home"></i> Accueil</a></li>
                    <li><a href="depot.php"><i class="fas fa-plus-circle"></i> Dépôt</a></li>
                    <li><a href="retrait.php"><i class="fas fa-minus-circle"></i> Retrait</a></li>
                    <li><a href="transfert.php"><i class="fas fa-exchange-alt"></i> Transfert</a></li>
                    <li><a href="recharge.php"><i class="fas fa-battery-full"></i> Recharge</a></li>
                    <li><a href="forfaits.php"><i class="fas fa-wifi"></i> Forfaits</a></li>
                    <li><a href="paiement.php"><i class="fas fa-credit-card"></i> Paiement</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-btn"><i class="fas fa-ellipsis-h"></i> Plus</a>
                        <ul class="dropdown-menu">
                            <li><a href="check_balance.php"><i class="fas fa-chart-line"></i> Mon solde</a></li>
                            <li><a href="historique.php"><i class="fas fa-history"></i> Historique</a></li>
                            <li><a href="profil.php"><i class="fas fa-user"></i> Mon profil</a></li>
                            <li><a href="aide.php"><i class="fas fa-question-circle"></i> Aide</a></li>
                            <li><a href="https://chat.whatsapp.com/IzTnNREarTeLwvA5gsZ8r9" target="_blank"><i class="fab fa-whatsapp"></i> Groupe Famille</a></li>
                            <li><a href="admin.php"><i class="fas fa-user-shield"></i> Admin</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="form-container">
                <h2><i class="fas fa-user"></i> Mon profil</h2>
                <p class="subtitle">Consultez et modifiez vos informations personnelles</p>
                
                <?php
                // Récupérer les infos de l'utilisateur connecté (si session)
                $phone = isset($_SESSION['user_phone']) ? $_SESSION['user_phone'] : '';
                
                if ($phone) {
                    $result = $conn->query("SELECT * FROM users WHERE phone = '$phone'");
                    if ($user = $result->fetch_assoc()) {
                        ?>
                        <div class="info-box">
                            <p><strong><i class="fas fa-phone"></i> Téléphone :</strong> <?php echo $user['phone']; ?></p>
                            <p><strong><i class="fas fa-user"></i> Nom :</strong> <?php echo $user['name'] ?? 'Non renseigné'; ?></p>
                            <p><strong><i class="fas fa-money-bill-wave"></i> Solde :</strong> <?php echo formatAmount($user['balance']); ?></p>
                            <p><strong><i class="fas fa-lock"></i> Code secret :</strong> <?php echo $user['secret_code']; ?></p>
                            <p><strong><i class="fas fa-envelope"></i> Email :</strong> <?php echo $user['email'] ?? 'Non renseigné'; ?></p>
                        </div>
                        <?php
                    }
                } else {
                    ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Veuillez vous connecter pour voir votre profil.
                        <br><br>
                        <a href="check_balance.php" class="btn btn-primary" style="display: inline-block; width: auto;">Consulter mon solde</a>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 Airtel Money Famille Watchouad</p>
            <div class="footer-whatsapp">
                <i class="fab fa-whatsapp"></i> 
                <span>Rejoignez notre groupe Whatsapp familial :</span>
                <a href="https://chat.whatsapp.com/IzTnNREarTeLwvA5gsZ8r9" target="_blank" class="btn-whatsapp">
                    FAMILLE WATCHOUA
                </a>
            </div>
        </div>
    </footer>

    <a href="https://chat.whatsapp.com/IzTnNREarTeLwvA5gsZ8r9" target="_blank" class="whatsapp-float">
        <i class="fab fa-whatsapp"></i> 
        <span>Groupe Famille Watchoua</span>
    </a>
</body>
</html>