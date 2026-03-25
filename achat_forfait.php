<?php
require_once 'db.php';
$page_title = "Achat de forfait";

$message = '';
$error = '';
$forfait = null;

// Récupérer l'ID du forfait
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $forfait = $conn->query("SELECT * FROM forfaits WHERE id = $id")->fetch_assoc();
}

if (!$forfait) {
    header('Location: forfaits.php');
    exit;
}

// Traitement de l'achat
if ($_POST && isset($_POST['buy_forfait'])) {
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
        if ($forfait['amount'] > $balance) {
            $error = "Solde insuffisant. Votre solde: " . formatAmount($balance);
        } else {
            $ref = generateRef('forfait');
            $desc = "Forfait: " . $forfait['name'];
            if ($forfait['data_mb']) $desc .= " - " . $forfait['data_mb'] . " Mo";
            if ($forfait['call_min']) $desc .= " - " . $forfait['call_min'] . " min";
            if ($forfait['sms']) $desc .= " - " . $forfait['sms'] . " SMS";
            
            updateBalance($phone, $forfait['amount'], 'subtract');
            saveTransaction('forfait', $ref, $phone, null, $forfait['amount'], 0, $desc);
            
            $message = "✓ Forfait activé avec succès !<br>";
            $message .= "Référence: $ref<br>";
            $message .= $desc . "<br>";
            $message .= "Valable " . $forfait['days'] . " jours";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Achat forfait - Airtel Money Tchad</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="container">
            <div class="form-container">
                <h2><i class="fas fa-shopping-cart"></i> Achat de forfait</h2>
                <p class="subtitle">Confirmez votre achat</p>
                
                <?php if($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>
                
                <?php if($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <div class="info-box">
                    <strong><i class="fas fa-gift"></i> Forfait sélectionné</strong>
                    <div style="margin-top: 8px;">
                        <strong><?php echo $forfait['name']; ?></strong><br>
                        Prix: <?php echo formatAmount($forfait['amount']); ?><br>
                        <?php if($forfait['data_mb'] > 0): ?>
                            📶 <?php echo $forfait['data_mb']; ?> Mo<br>
                        <?php endif; ?>
                        <?php if($forfait['call_min'] > 0): ?>
                            📞 <?php echo $forfait['call_min']; ?> minutes<br>
                        <?php endif; ?>
                        <?php if($forfait['sms'] > 0): ?>
                            💬 <?php echo $forfait['sms']; ?> SMS<br>
                        <?php endif; ?>
                        ⏱️ Valable <?php echo $forfait['days']; ?> jours
                    </div>
                </div>
                
                <form method="POST">
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Numéro Airtel Money</label>
                        <input type="tel" name="phone" required placeholder="23560123456">
                        <small>Format: 235XXXXXXXXX</small>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Code secret</label>
                        <input type="password" name="code" required maxlength="4" placeholder="1234">
                        <small>Code secret par défaut: 1234</small>
                    </div>
                    
                    <div class="info-box" style="background: #e8f5e9;">
                        <strong>Récapitulatif</strong><br>
                        Forfait: <?php echo $forfait['name']; ?><br>
                        Montant à débiter: <?php echo formatAmount($forfait['amount']); ?>
                    </div>
                    
                    <button type="submit" name="buy_forfait" class="btn btn-primary">
                        <i class="fas fa-check-circle"></i> Confirmer l'achat
                    </button>
                    
                    <a href="forfaits.php" class="btn btn-secondary" style="display: block; text-align: center; margin-top: 10px;">
                        <i class="fas fa-arrow-left"></i> Annuler et retourner aux forfaits
                    </a>
                </form>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>