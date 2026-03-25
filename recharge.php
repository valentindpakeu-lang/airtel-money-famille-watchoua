<?php
require_once 'db.php';
$page_title = "Recharge crédit";

$message = '';
$error = '';

$montants = [100, 200, 500, 1000, 2000, 5000, 10000];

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
    } else {
        $balance = getBalance($phone);
        
        if ($amount > $balance) {
            $error = "Solde insuffisant. Votre solde: " . formatAmount($balance);
        } else {
            $ref = generateRef('recharge');
            updateBalance($phone, $amount, 'subtract');
            
            // CORRECTION: 8 paramètres (type, ref, phone, agentCode, receiver, amount, fees, desc)
            saveTransaction('recharge', $ref, $phone, null, $phone, $amount, 0, "Recharge crédit de " . formatAmount($amount));
            
            $message = "✓ Recharge effectuée avec succès !<br>";
            $message .= "Référence: $ref<br>";
            $message .= "Montant: " . formatAmount($amount) . "<br>";
            $message .= "Crédit ajouté à votre compte téléphonique.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recharge - Airtel Money</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .amount-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }
        .amount-btn {
            background: rgba(240,240,240,0.9);
            padding: 8px 15px;
            border-radius: 25px;
            font-size: 0.8rem;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }
        .amount-btn:hover {
            background: #1a472a;
            color: white;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="container">
            <div class="form-container">
                <h2><i class="fas fa-battery-full"></i> Recharge crédit</h2>
                <p class="subtitle">Achetez du crédit téléphonique Airtel</p>
                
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
                        <li>Recharge instantanée</li>
                        <li>Code secret par défaut: <strong>1234</strong></li>
                        <li>Compte test: <strong>23560123456</strong></li>
                    </ul>
                </div>
                
                <div class="amount-buttons">
                    <?php foreach($montants as $m): ?>
                        <button type="button" class="amount-btn" onclick="document.getElementById('amount').value = <?php echo $m; ?>">
                            <?php echo formatAmount($m); ?>
                        </button>
                    <?php endforeach; ?>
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
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-money-bill-wave"></i> Montant (FCFA)</label>
                        <input type="number" id="amount" name="amount" required min="100" placeholder="Ex: 1000">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-bolt"></i> Recharger maintenant
                    </button>
                </form>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>