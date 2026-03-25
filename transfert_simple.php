<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'airtel_money_td';

// Connexion directe (sans passer par database.php)
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) die("Erreur: " . $conn->connect_error);
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

// Créer la table users si elle n'existe pas
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    phone VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100),
    balance DECIMAL(10,2) DEFAULT 0,
    secret_code VARCHAR(10) DEFAULT '1234',
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Créer la table transactions
$conn->query("CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(30) NOT NULL,
    reference VARCHAR(50) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    receiver VARCHAR(20),
    amount DECIMAL(10,2) NOT NULL,
    fees DECIMAL(10,2) DEFAULT 0,
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Vérifier que le compte existe
$result = $conn->query("SELECT * FROM users WHERE phone = '23560123456'");
if ($result->num_rows == 0) {
    $conn->query("INSERT INTO users (phone, name, balance, secret_code) VALUES ('23560123456', 'Client Test', 50000, '1234')");
}

$message = '';
$error = '';

if ($_POST && isset($_POST['transfert'])) {
    $from = trim($_POST['from']);
    $to = trim($_POST['to']);
    $code = trim($_POST['code']);
    $amount = floatval($_POST['amount']);
    
    // Nettoyer les numéros
    $from = preg_replace('/[^0-9]/', '', $from);
    $to = preg_replace('/[^0-9]/', '', $to);
    
    if (strlen($from) == 8) $from = '235' . $from;
    if (strlen($to) == 8) $to = '235' . $to;
    if (strlen($from) == 9) $from = '235' . $from;
    if (strlen($to) == 9) $to = '235' . $to;
    
    // Vérifier l'expéditeur
    $sender = $conn->query("SELECT * FROM users WHERE phone = '$from'")->fetch_assoc();
    
    if (!$sender) {
        $error = "Expéditeur introuvable";
    } elseif ($sender['secret_code'] != $code) {
        $error = "Code secret incorrect";
    } elseif ($amount < 100) {
        $error = "Montant minimum: 100 FCFA";
    } elseif ($amount > $sender['balance']) {
        $error = "Solde insuffisant. Votre solde: " . number_format($sender['balance'], 0, ',', ' ') . " FCFA";
    } else {
        $frais = max($amount * 0.015, 25);
        $total = $amount + $frais;
        
        // 1. DÉBITER L'EXPÉDITEUR
        $conn->query("UPDATE users SET balance = balance - $total WHERE phone = '$from'");
        
        // 2. CRÉDITER LE DESTINATAIRE
        $dest = $conn->query("SELECT * FROM users WHERE phone = '$to'");
        if ($dest->num_rows == 0) {
            $conn->query("INSERT INTO users (phone, balance, secret_code, name) VALUES ('$to', $amount, '1234', 'Nouveau client')");
        } else {
            $conn->query("UPDATE users SET balance = balance + $amount WHERE phone = '$to'");
        }
        
        // 3. ENREGISTRER
        $ref = 'TRF' . date('dmy') . time() . rand(100, 999);
        $conn->query("INSERT INTO transactions (type, reference, phone, receiver, amount, fees) 
                      VALUES ('transfert', '$ref', '$from', '$to', $amount, $frais)");
        
        // 4. RÉCUPÉRER LE NOUVEAU SOLDE
        $new_balance = $conn->query("SELECT balance FROM users WHERE phone = '$from'")->fetch_assoc()['balance'];
        
        $message = "✓ TRANSFERT RÉUSSI !<br>";
        $message .= "Montant: " . number_format($amount, 0, ',', ' ') . " FCFA<br>";
        $message .= "Frais: " . number_format($frais, 0, ',', ' ') . " FCFA<br>";
        $message .= "Total débité: " . number_format($total, 0, ',', ' ') . " FCFA<br>";
        $message .= "<strong>Nouveau solde: " . number_format($new_balance, 0, ',', ' ') . " FCFA</strong>";
    }
}

// Récupérer le solde actuel
$solde = $conn->query("SELECT balance FROM users WHERE phone = '23560123456'")->fetch_assoc()['balance'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transfert - Airtel Money</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; }
        .card { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        h2 { color: #1a472a; text-align: center; margin-bottom: 10px; }
        .subtitle { text-align: center; color: #666; margin-bottom: 25px; font-size: 0.9rem; }
        .solde { background: linear-gradient(135deg, #1a472a, #0e2a1a); color: white; padding: 20px; border-radius: 15px; text-align: center; margin-bottom: 25px; }
        .solde h3 { font-size: 0.9rem; opacity: 0.9; }
        .solde .montant { font-size: 2rem; font-weight: bold; color: #ffd700; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
        .form-group input { width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 10px; font-size: 1rem; }
        .btn { background: #1a472a; color: white; padding: 12px; border: none; border-radius: 30px; width: 100%; font-size: 1rem; cursor: pointer; }
        .btn:hover { background: #0e2a1a; }
        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin-bottom: 20px; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px; margin-bottom: 20px; }
        .info { background: #f8f9fa; padding: 15px; border-radius: 10px; margin-bottom: 20px; font-size: 0.85rem; border-left: 4px solid #ffd700; }
        .amount-buttons { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px; }
        .amount-btn { background: #f0f0f0; padding: 6px 12px; border-radius: 20px; border: none; cursor: pointer; }
        .amount-btn:hover { background: #1a472a; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h2><i class="fas fa-exchange-alt"></i> Transfert d'argent</h2>
            <p class="subtitle">Envoyez de l'argent à un autre numéro</p>
            
            <div class="solde">
                <h3>Votre solde actuel</h3>
                <div class="montant"><?php echo number_format($solde, 0, ',', ' '); ?> FCFA</div>
            </div>
            
            <?php if($message): ?>
                <div class="alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="info">
                <strong>Informations</strong><br>
                Frais: 1.5% (min 25 FCFA)<br>
                Votre code secret: 1234
            </div>
            
            <form method="POST">
                <div class="form-group">
                    <label>Votre numéro</label>
                    <input type="tel" name="from" required value="23560123456" readonly style="background:#f5f5f5;">
                </div>
                
                <div class="form-group">
                    <label>Code secret</label>
                    <input type="password" name="code" required maxlength="4" placeholder="1234">
                </div>
                
                <div class="form-group">
                    <label>Numéro du destinataire</label>
                    <input type="tel" name="to" required placeholder="Ex: 23560987654 ou 60987654">
                </div>
                
                <div class="form-group">
                    <label>Montant (FCFA)</label>
                    <input type="number" id="amount" name="amount" required min="100" placeholder="Ex: 1000">
                    <div class="amount-buttons">
                        <button type="button" class="amount-btn" onclick="document.getElementById('amount').value=500">500</button>
                        <button type="button" class="amount-btn" onclick="document.getElementById('amount').value=1000">1 000</button>
                        <button type="button" class="amount-btn" onclick="document.getElementById('amount').value=2000">2 000</button>
                        <button type="button" class="amount-btn" onclick="document.getElementById('amount').value=5000">5 000</button>
                        <button type="button" class="amount-btn" onclick="document.getElementById('amount').value=10000">10 000</button>
                    </div>
                </div>
                
                <button type="submit" name="transfert" class="btn">Transférer</button>
            </form>
        </div>
    </div>
</body>
</html>