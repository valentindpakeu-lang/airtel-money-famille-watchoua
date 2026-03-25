<?php require_once 'db.php'; 

$message = '';
$error = '';

if ($_POST) {
    $phone = trim($_POST['phone']);
    $amount = floatval($_POST['amount']);
    $service = trim($_POST['service']);
    $ref_client = trim($_POST['ref_client']);
    
    $phone = formatPhone($phone);
    $balance = getBalance($phone);
    
    if (!$phone) {
        $error = "Numéro invalide";
    } elseif ($amount < 100) {
        $error = "Montant minimum: 100 FCFA";
    } elseif ($amount > $balance) {
        $error = "Solde insuffisant. Votre solde: " . formatAmount($balance);
    } elseif (empty($service)) {
        $error = "Veuillez indiquer le service à payer";
    } else {
        $ref = generateRef('paiement');
        $desc = "Paiement $service";
        if ($ref_client) $desc .= " - Réf: $ref_client";
        
        updateBalance($phone, $amount, 'subtract');
        saveTransaction('paiement', $ref, $phone, null, $amount, 0, $desc);
        
        $message = "✓ Paiement effectué avec succès !<br>Référence: $ref<br>Service: $service<br>Montant: " . formatAmount($amount);
        if ($ref_client) $message .= "<br>Réf client: $ref_client";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement chez Airtel Money Famille Watchouad</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav>
        <div class="container">
            <h1><i class="fas fa-mobile-alt"></i> Airtel Money Famille Watchouad</h1>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> Accueil</a></li>
                <li><a href="depot.php"><i class="fas fa-plus-circle"></i> Dépôt</a></li>
                <li><a href="retrait.php"><i class="fas fa-minus-circle"></i> Retrait</a></li>
                <li><a href="transfert.php"><i class="fas fa-exchange-alt"></i> Transfert</a></li>
                <li><a href="recharge.php"><i class="fas fa-battery-full"></i> Recharge</a></li>
                <li><a href="forfaits.php"><i class="fas fa-wifi"></i> Forfaits</a></li>
                <li><a href="paiement.php"><i class="fas fa-credit-card"></i> Paiement</a></li>
                <li><a href="admin.php"><i class="fas fa-user-shield"></i> Admin</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="form-container">
            <h2><i class="fas fa-credit-card"></i> Paiement par Airtel Money Chez Famille Watchouad</h2>
            <p class="subtitle">Payez vos factures et services en ligne chez Airtel Money Famille Watchouad</p>
            
            <?php if($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="info-box">
                <strong><i class="fas fa-building"></i> Services acceptés chez Airtel Money Famillle Watchouad</strong>
                <ul>
                    <li>Factures d'électricité (SNE)</li>
                    <li>Factures d'eau (STEE)</li>
                    <li>Abonnements internet</li>
                    <li>Frais scolaires</li>
                    <li>Autres services</li>
                </ul>
            </div>
            
            <form method="POST">
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> Votre numéro Airtel Money</label>
                    <input type="tel" name="phone" required placeholder="Ex: 23560123456">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-store"></i> Service / Commerçant</label>
                    <input type="text" name="service" required placeholder="Ex: SNE, STEE, Ecole X">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-hashtag"></i> Référence client (optionnel)</label>
                    <input type="text" name="ref_client" placeholder="Numéro de facture ou contrat">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-money-bill-wave"></i> Montant (FCFA)</label>
                    <input type="number" name="amount" required min="100" placeholder="Ex: 5000">
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check-circle"></i> Payer maintenant
                </button>
            </form>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2026 Airtel Money Famille Watchouad- Tous droits réservés</p>
        </div>
    </footer>
</body>
</html>