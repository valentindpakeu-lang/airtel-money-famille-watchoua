<?php
require_once 'db.php';
$page_title = "Transfert d'argent";

$message = '';
$error = '';

// Récupérer le solde AVANT le transfert pour l'afficher
$phone_test = '23560123456';
$solde_avant = getBalance($phone_test);

if ($_POST && isset($_POST['transfert'])) {
    $from = trim($_POST['from']);
    $to = trim($_POST['to']);
    $code = trim($_POST['code']);
    $amount = floatval($_POST['amount']);
    
    $from = formatPhone($from);
    $to = formatPhone($to);
    
    if (!$from || !$to) {
        $error = "Numéro(s) invalide(s). Format: 235XXXXXXXXX";
    } elseif (empty($code)) {
        $error = "Veuillez entrer votre code secret";
    } elseif (!verifySecretCode($from, $code)) {
        $error = "Code secret incorrect";
    } elseif ($amount < 100) {
        $error = "Montant minimum: 100 FCFA";
    } elseif ($amount > 500000) {
        $error = "Montant maximum: 500 000 FCFA";
    } else {
        $balance = getBalance($from);
        $fees = max($amount * 0.015, 25);
        $total = $amount + $fees;
        
        if ($amount > $balance) {
            $error = "Solde insuffisant. Votre solde: " . formatAmount($balance);
        } elseif ($total > $balance) {
            $error = "Solde insuffisant (frais inclus). Frais: " . formatAmount($fees);
        } else {
            $ref = generateRef('transfert');
            
            // 1. DÉBITER L'EXPÉDITEUR (montant + frais)
            $conn->query("UPDATE users SET balance = balance - $total WHERE phone = '$from'");
            
            // 2. CRÉDITER LE DESTINATAIRE
            $check = $conn->query("SELECT * FROM users WHERE phone = '$to'");
            if ($check->num_rows == 0) {
                $conn->query("INSERT INTO users (phone, balance, secret_code, name) VALUES ('$to', $amount, '1234', 'Nouveau client')");
            } else {
                $conn->query("UPDATE users SET balance = balance + $amount WHERE phone = '$to'");
            }
            
            // 3. ENREGISTRER LA TRANSACTION
            $conn->query("INSERT INTO transactions (type, reference, phone, receiver, amount, fees, description) 
                          VALUES ('transfert', '$ref', '$from', '$to', $amount, $fees, 'Transfert vers $to')");
            
            // 4. RÉCUPÉRER LE NOUVEAU SOLDE
            $solde_apres = getBalance($from);
            
            $message = "✓ TRANSFERT RÉUSSI !<br>";
            $message .= "Référence: <strong>$ref</strong><br>";
            $message .= "Montant envoyé: " . formatAmount($amount) . "<br>";
            $message .= "Frais: " . formatAmount($fees) . "<br>";
            $message .= "Total débité: " . formatAmount($total) . "<br>";
            $message .= "Destinataire: $to<br>";
            $message .= "<hr>";
            $message .= "💰 Solde avant: " . formatAmount($solde_avant) . "<br>";
            $message .= "💰 Solde après: <strong style='color:green;'>" . formatAmount($solde_apres) . "</strong>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transfert - Airtel Money</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .solde-card {
            background: linear-gradient(135deg, #1a472a, #0e2a1a);
            color: white;
            padding: 20px;
            border-radius: 20px;
            text-align: center;
            margin-bottom: 25px;
        }
        .solde-card h3 {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-bottom: 5px;
        }
        .solde-card .montant {
            font-size: 2rem;
            font-weight: bold;
            color: #ffd700;
        }
        .amount-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
        }
        .amount-btn {
            background: rgba(240,240,240,0.9);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            cursor: pointer;
            border: none;
        }
        .amount-btn:hover {
            background: #1a472a;
            color: white;
        }
        .frais-preview {
            background: rgba(255,215,0,0.15);
            padding: 12px;
            border-radius: 12px;
            margin: 15px 0;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="container">
            <div class="form-container">
                <h2><i class="fas fa-exchange-alt"></i> Transfert d'argent</h2>
                <p class="subtitle">Envoyez de l'argent à un autre client</p>
                
                <!-- Affichage du solde actuel -->
                <div class="solde-card">
                    <h3><i class="fas fa-money-bill-wave"></i> Votre solde actuel</h3>
                    <div class="montant"><?php echo formatAmount($solde_avant); ?></div>
                </div>
                
                <?php if($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>
                
                <?php if($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <div class="info-box">
                    <strong><i class="fas fa-info-circle"></i> Informations</strong>
                    <ul>
                        <li>Frais de transfert: <strong>1.5%</strong> (minimum 25 FCFA)</li>
                        <li>Montant minimum: <strong>100 FCFA</strong></li>
                        <li>Le destinataire reçoit le montant intégral</li>
                    </ul>
                </div>
                
                <form method="POST">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Votre numéro</label>
                        <input type="tel" name="from" required value="23560123456" readonly style="background:#f5f5f5;">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Code secret</label>
                        <input type="password" name="code" required maxlength="4" placeholder="1234">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-user-friends"></i> Numéro du destinataire</label>
                        <input type="tel" name="to" required placeholder="Ex: 23560987654">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-money-bill-wave"></i> Montant (FCFA)</label>
                        <input type="number" id="amount" name="amount" required min="100" placeholder="Ex: 1000">
                        <div class="amount-buttons">
                            <button type="button" class="amount-btn" onclick="setAmount(500)">500</button>
                            <button type="button" class="amount-btn" onclick="setAmount(1000)">1 000</button>
                            <button type="button" class="amount-btn" onclick="setAmount(2000)">2 000</button>
                            <button type="button" class="amount-btn" onclick="setAmount(5000)">5 000</button>
                            <button type="button" class="amount-btn" onclick="setAmount(10000)">10 000</button>
                        </div>
                    </div>
                    
                    <div class="frais-preview" id="fraisPreview">
                        <i class="fas fa-calculator"></i> Frais: <span id="frais">0</span> FCFA<br>
                        <strong>Total à débiter: <span id="total">0</span> FCFA</strong>
                    </div>
                    
                    <button type="submit" name="transfert" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Transférer
                    </button>
                </form>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
    
    <script>
        function calculateFees(amount) {
            let fees = amount * 0.015;
            if (fees < 25) fees = 25;
            return Math.round(fees);
        }
        
        function updateFees() {
            const amount = parseFloat(document.getElementById('amount').value) || 0;
            const fees = calculateFees(amount);
            const total = amount + fees;
            document.getElementById('frais').textContent = fees.toLocaleString();
            document.getElementById('total').textContent = total.toLocaleString();
        }
        
        function setAmount(amount) {
            document.getElementById('amount').value = amount;
            updateFees();
        }
        
        document.getElementById('amount').addEventListener('input', updateFees);
        updateFees();
    </script>
</body>
</html>