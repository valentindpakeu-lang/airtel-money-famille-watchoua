<?php
require_once 'db.php';
$page_title = "Retrait d'argent";

$message = '';
$error = '';

if ($_POST) {
    $phone = trim($_POST['phone']);
    $code = trim($_POST['code']);
    $amount = floatval($_POST['amount']);
    
    $phone = formatPhone($phone);
    
    if (!$phone) {
        $error = "Numéro invalide";
    } elseif (empty($code)) {
        $error = "Veuillez entrer votre code secret";
    } elseif (!verifySecretCode($phone, $code)) {
        $error = "Code secret incorrect";
    } elseif ($amount < 100) {
        $error = "Montant minimum: 100 FCFA";
    } else {
        $balance = getBalance($phone);
        $fees = max($amount * 0.025, 50);
        $total = $amount + $fees;
        
        if ($amount > $balance) {
            $error = "Solde insuffisant. Votre solde: " . formatAmount($balance);
        } elseif ($total > $balance) {
            $error = "Solde insuffisant (frais inclus). Frais: " . formatAmount($fees);
        } else {
            $ref = generateRef('retrait');
            updateBalance($phone, $total, 'subtract');
            saveTransaction('retrait', $ref, $phone, null, $amount, $fees, "Retrait de " . formatAmount($amount));
            
            $message = "✓ Retrait effectué !<br>Réf: $ref<br>Montant: " . formatAmount($amount) . "<br>Frais: " . formatAmount($fees);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retrait - Airtel Money Tchad</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="container">
            <div class="form-container">
                <h2><i class="fas fa-minus-circle"></i> Retrait d'argent</h2>
                <p class="subtitle">Retirez de l'argent depuis votre compte</p>
                
                <?php if($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>
                <?php if($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <div class="info-box">
                    <strong>Informations</strong>
                    <ul>
                        <li>Frais: 2.5% (min 50 FCFA)</li>
                        <li>Montant min: 100 FCFA</li>
                        <li>Code secret par défaut: 1234</li>
                    </ul>
                </div>
                
                <form method="POST">
                    <div class="form-group">
                        <label>Numéro Airtel Money</label>
                        <input type="tel" name="phone" required placeholder="23560123456">
                    </div>
                    <div class="form-group">
                        <label>Code secret</label>
                        <input type="password" name="code" required maxlength="4">
                    </div>
                    <div class="form-group">
                        <label>Montant (FCFA)</label>
                        <input type="number" name="amount" required min="100">
                    </div>
                    <button type="submit" class="btn btn-primary">Effectuer le retrait</button>
                </form>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>