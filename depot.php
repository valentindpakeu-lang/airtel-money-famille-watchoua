<?php
require_once 'db.php';
$page_title = "Dépôt d'argent";

$message = '';
$error = '';

if ($_POST) {
    $phone = trim($_POST['phone']);
    $code = trim($_POST['code']);
    $amount = floatval($_POST['amount']);
    
    $phone = formatPhone($phone);
    
    if (!$phone) {
        $error = "Numéro invalide. Format: 235XXXXXXXXX";
    } elseif (empty($code)) {
        $error = "Veuillez entrer votre code secret";
    } elseif (!verifySecretCode($phone, $code)) {
        $error = "Code secret incorrect";
    } elseif ($amount < 100) {
        $error = "Montant minimum: 100 FCFA";
    } elseif ($amount > 500000) {
        $error = "Montant maximum: 500 000 FCFA";
    } else {
        $ref = generateRef('depot');
        
        updateBalance($phone, $amount, 'add');
        
        // saveTransaction avec 7 paramètres (type, ref, phone, receiver, amount, fees, desc)
        saveTransaction('depot', $ref, $phone, null, $amount, 0, "Dépôt de " . formatAmount($amount));
        
        $message = "✓ Dépôt effectué avec succès !<br>Référence: $ref<br>Montant: " . formatAmount($amount);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dépôt - Airtel Money Tchad</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="container">
            <div class="form-container">
                <h2><i class="fas fa-plus-circle"></i> Dépôt d'argent</h2>
                <p class="subtitle">Ajoutez de l'argent sur votre compte</p>
                
                <?php if($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>
                
                <?php if($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <div class="info-box">
                    <strong><i class="fas fa-info-circle"></i> Informations</strong>
                    <ul>
                        <li>Montant minimum: 100 FCFA</li>
                        <li>Montant maximum: 500 000 FCFA</li>
                        <li>Frais de dépôt: 0%</li>
                        <li>Code secret par défaut: <strong>1234</strong></li>
                    </ul>
                </div>
                
                <form method="POST">
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Numéro Airtel Money</label>
                        <input type="tel" name="phone" required placeholder="Ex: 23560123456">
                        <small>Format: 235XXXXXXXXX</small>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Code secret</label>
                        <input type="password" name="code" required maxlength="4" placeholder="Code à 4 chiffres">
                        <small>Votre code confidentiel</small>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-money-bill-wave"></i> Montant (FCFA)</label>
                        <input type="number" name="amount" required min="100" placeholder="Ex: 1000">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check-circle"></i> Effectuer le dépôt
                    </button>
                </form>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>