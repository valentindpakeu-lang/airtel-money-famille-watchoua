<?php require_once 'db.php'; 

$message = '';
$error = '';
$balance = null;
$show_form = true;

if ($_POST && isset($_POST['check_balance'])) {
    $phone = trim($_POST['phone']);
    $code = trim($_POST['code']);
    
    $phone = formatPhone($phone);
    
    if (!$phone) {
        $error = "Numéro invalide. Format: 235XXXXXXXXX";
    } elseif (empty($code)) {
        $error = "Veuillez entrer votre code secret";
    } elseif (!verifySecretCode($phone, $code)) {
        $error = "Code secret incorrect";
    } else {
        $balance = getBalance($phone);
        $show_form = false;
        $message = "Votre solde est de: " . formatAmount($balance);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulter solde - Airtel Money</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="images/airtel.png" alt="Airtel Logo">
                <h1>Airtel Money Tchad</h1>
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
                    <li><a href="check_balance.php"><i class="fas fa-chart-line"></i> Solde</a></li>
                    <li><a href="admin.php"><i class="fas fa-user-shield"></i> Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="form-container">
                <h2><i class="fas fa-chart-line"></i> Consultation de solde</h2>
                
                <?php if($message): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                        <div style="margin-top: 10px;">
                            <a href="check_balance.php" class="btn btn-primary" style="display: inline-block; width: auto; padding: 5px 15px;">Nouvelle consultation</a>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if($show_form): ?>
                <div class="info-box">
                    <strong>Informations</strong>
                    <ul>
                        <li>Code secret par défaut: <strong>1234</strong></li>
                        <li>Compte test: +23560349594</li>
                    </ul>
                </div>
                
                <form method="POST">
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Numéro Airtel Money</label>
                        <input type="tel" name="phone" required placeholder="Ex: 23560123456">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Code secret</label>
                        <input type="password" name="code" required maxlength="4" placeholder="Code à 4 chiffres">
                    </div>
                    
                    <button type="submit" name="check_balance" class="btn btn-primary">Consulter mon solde</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Airtel Money Tchad</p>
        </div>
    </footer>
</body>
</html>