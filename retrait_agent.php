<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'airtel_money_td';

$conn = new mysqli($host, $user, $pass);
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

$message = '';
$error = '';

if ($_POST && isset($_POST['retrait'])) {
    $agent_code = trim($_POST['agent_code']);
    $agent_password = trim($_POST['agent_password']);
    $client_phone = trim($_POST['client_phone']);
    $client_code = trim($_POST['client_code']);
    $amount = floatval($_POST['amount']);
    
    // Nettoyer le numéro client
    $client_phone = preg_replace('/[^0-9]/', '', $client_phone);
    if (strlen($client_phone) == 8) $client_phone = '235' . $client_phone;
    if (strlen($client_phone) == 9) $client_phone = '235' . $client_phone;
    
    // Vérifier l'agent
    $agent = $conn->query("SELECT * FROM agents WHERE code = '$agent_code'");
    
    if ($agent->num_rows == 0) {
        $error = "Code agent invalide";
    } else {
        $agent_data = $agent->fetch_assoc();
        
        if ($agent_data['agent_code'] != $agent_password) {
            $error = "Mot de passe agent incorrect";
        } elseif (strlen($client_phone) != 11) {
            $error = "Numéro client invalide. Format: 235XXXXXXXXX";
        } elseif (empty($client_code)) {
            $error = "Veuillez entrer le code secret du client";
        } elseif ($amount < 100) {
            $error = "Montant minimum: 100 FCFA";
        } elseif ($amount > 500000) {
            $error = "Montant maximum: 500 000 FCFA";
        } else {
            // Vérifier le client
            $client = $conn->query("SELECT * FROM users WHERE phone = '$client_phone'");
            
            if ($client->num_rows == 0) {
                $error = "Client introuvable. Le client doit d'abord avoir un compte (faites un dépôt d'abord)";
            } else {
                $client_data = $client->fetch_assoc();
                
                if ($client_data['secret_code'] != $client_code) {
                    $error = "Code secret client incorrect";
                } else {
                    $balance = $client_data['balance'];
                    $fees = max($amount * 0.025, 50);
                    $total = $amount + $fees;
                    
                    if ($amount > $balance) {
                        $error = "Solde client insuffisant. Solde: " . number_format($balance, 0, ',', ' ') . " FCFA";
                    } elseif ($total > $balance) {
                        $error = "Solde insuffisant (frais inclus). Frais: " . number_format($fees, 0, ',', ' ') . " FCFA";
                    } else {
                        $ref = 'RET' . date('dmy') . time() . rand(100, 999);
                        
                        // 1. Débiter le client
                        $conn->query("UPDATE users SET balance = balance - $total WHERE phone = '$client_phone'");
                        
                        // 2. Créditer l'agent
                        $conn->query("UPDATE agents SET balance = balance + $amount WHERE code = '$agent_code'");
                        
                        // 3. Enregistrer la transaction
                        $conn->query("INSERT INTO transactions (type, reference, phone, receiver, amount, fees) 
                                      VALUES ('retrait_agent', '$ref', '$client_phone', '$agent_code', $amount, $fees)");
                        
                        // 4. Récupérer les nouveaux soldes
                        $new_client_balance = $conn->query("SELECT balance FROM users WHERE phone = '$client_phone'")->fetch_assoc()['balance'];
                        $new_agent_balance = $conn->query("SELECT balance FROM agents WHERE code = '$agent_code'")->fetch_assoc()['balance'];
                        
                        $message = "✓ RETRAIT RÉUSSI !<br>";
                        $message .= "Référence: $ref<br>";
                        $message .= "Client: $client_phone<br>";
                        $message .= "Montant: " . number_format($amount, 0, ',', ' ') . " FCFA<br>";
                        $message .= "Frais: " . number_format($fees, 0, ',', ' ') . " FCFA<br>";
                        $message .= "Total débité client: " . number_format($total, 0, ',', ' ') . " FCFA<br>";
                        $message .= "Nouveau solde client: " . number_format($new_client_balance, 0, ',', ' ') . " FCFA<br>";
                        $message .= "Nouveau solde agent: " . number_format($new_agent_balance, 0, ',', ' ') . " FCFA";
                    }
                }
            }
        }
    }
}

// Récupérer les soldes
$agent_balance = $conn->query("SELECT balance FROM agents WHERE code = 'AG001'")->fetch_assoc();
$agent_balance = $agent_balance ? $agent_balance['balance'] : 100000;

// Récupérer les 5 derniers clients
$recent_clients = $conn->query("SELECT phone, name, balance FROM users ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retrait par agent - Airtel Money</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="container">
            <div class="form-container">
                <h2><i class="fas fa-user-check"></i> Retrait par agent</h2>
                <p class="subtitle">L'agent retire de l'argent du compte client</p>
                
                <div class="info-box">
                    <strong>Agent AG001</strong><br>
                    Solde: <?php echo number_format($agent_balance, 0, ',', ' '); ?> FCFA
                </div>
                
                <div class="info-box">
                    <strong>📱 Derniers clients</strong>
                    <?php if($recent_clients && $recent_clients->num_rows > 0): ?>
                        <?php while($c = $recent_clients->fetch_assoc()): ?>
                            <div><strong><?php echo $c['phone']; ?></strong> - Solde: <?php echo number_format($c['balance'], 0, ',', ' '); ?> FCFA</div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div>Aucun client pour le moment</div>
                    <?php endif; ?>
                </div>
                
                <?php if($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>
                
                <?php if($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <div class="info-box">
                    <strong>Informations</strong><br>
                    Agent: AG001 / 1234<br>
                    Code secret client par défaut: 1234<br>
                    Frais de retrait: 2.5% (min 50 FCFA)
                </div>
                
                <form method="POST">
                    <div class="form-group">
                        <label><i class="fas fa-id-badge"></i> Code agent</label>
                        <input type="text" name="agent_code" required placeholder="AG001" value="AG001">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Mot de passe agent</label>
                        <input type="password" name="agent_password" required maxlength="4" placeholder="1234" value="1234">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Numéro du client</label>
                        <input type="tel" name="client_phone" required placeholder="Ex: 23560123456">
                        <small>Le client doit avoir un compte existant</small>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Code secret du client</label>
                        <input type="password" name="client_code" required maxlength="4" placeholder="1234">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-money-bill-wave"></i> Montant (FCFA)</label>
                        <input type="number" id="amount" name="amount" required min="100" placeholder="Ex: 5000">
                    </div>
                    
                    <div class="fees-preview" id="feesPreview">
                        Frais: <span id="fees">0</span> FCFA<br>
                        <strong>Total à débiter au client: <span id="total">0</span> FCFA</strong>
                    </div>
                    
                    <button type="submit" name="retrait" class="btn btn-primary">
                        <i class="fas fa-check-circle"></i> Effectuer le retrait
                    </button>
                </form>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script>
        function calculateFees(amount) {
            let fees = amount * 0.025;
            if (fees < 50) fees = 50;
            return Math.round(fees);
        }
        
        function updateFees() {
            const amount = parseFloat(document.getElementById('amount').value) || 0;
            const fees = calculateFees(amount);
            const total = amount + fees;
            document.getElementById('fees').textContent = fees.toLocaleString();
            document.getElementById('total').textContent = total.toLocaleString();
        }
        
        document.getElementById('amount').addEventListener('input', updateFees);
        updateFees();
    </script>
</body>
</html>