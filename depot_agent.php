<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'airtel_money_td';

$conn = new mysqli($host, $user, $pass);
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

// Créer les tables si besoin
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    phone VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100),
    balance DECIMAL(10,2) DEFAULT 0,
    secret_code VARCHAR(10) DEFAULT '1234',
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS agents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100),
    balance DECIMAL(10,2) DEFAULT 0,
    agent_code VARCHAR(10) NOT NULL,
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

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

$message = '';
$error = '';

if ($_POST && isset($_POST['depot'])) {
    $agent_code = trim($_POST['agent_code']);
    $agent_password = trim($_POST['agent_password']);
    $client_phone = trim($_POST['client_phone']);
    $amount = floatval($_POST['amount']);
    
    // NETTOYER LE NUMÉRO CLIENT (accepte tous les formats)
    $client_phone = preg_replace('/[^0-9]/', '', $client_phone);
    
    // Formater le numéro (si 8 ou 9 chiffres, ajouter 235)
    if (strlen($client_phone) == 8) {
        $client_phone = '235' . $client_phone;
    } elseif (strlen($client_phone) == 9) {
        $client_phone = '235' . $client_phone;
    } elseif (strlen($client_phone) == 11 && substr($client_phone, 0, 3) == '235') {
        // Déjà au bon format
    } elseif (strlen($client_phone) == 11) {
        $client_phone = '235' . $client_phone;
    }
    
    // Vérifier l'agent
    $agent = $conn->query("SELECT * FROM agents WHERE code = '$agent_code'");
    
    if ($agent->num_rows == 0) {
        $error = "Code agent invalide";
    } else {
        $agent_data = $agent->fetch_assoc();
        
        if ($agent_data['agent_code'] != $agent_password) {
            $error = "Mot de passe agent incorrect";
        } elseif (strlen($client_phone) != 11) {
            $error = "Numéro client invalide. Format: 235XXXXXXXXX (11 chiffres)";
        } elseif ($amount < 100) {
            $error = "Montant minimum: 100 FCFA";
        } elseif ($amount > 500000) {
            $error = "Montant maximum: 500 000 FCFA";
        } elseif ($amount > $agent_data['balance']) {
            $error = "Solde agent insuffisant. Solde: " . number_format($agent_data['balance'], 0, ',', ' ') . " FCFA";
        } else {
            $ref = 'DEP' . date('dmy') . time() . rand(100, 999);
            
            // 1. Débiter l'agent
            $conn->query("UPDATE agents SET balance = balance - $amount WHERE code = '$agent_code'");
            
            // 2. Créditer le client (création automatique si nouveau numéro)
            $client = $conn->query("SELECT * FROM users WHERE phone = '$client_phone'");
            if ($client->num_rows == 0) {
                $conn->query("INSERT INTO users (phone, balance, secret_code, name) VALUES ('$client_phone', $amount, '1234', 'Client')");
                $new_client = true;
            } else {
                $conn->query("UPDATE users SET balance = balance + $amount WHERE phone = '$client_phone'");
                $new_client = false;
            }
            
            // 3. Enregistrer la transaction
            $conn->query("INSERT INTO transactions (type, reference, phone, receiver, amount, fees) 
                          VALUES ('depot_agent', '$ref', '$client_phone', '$agent_code', $amount, 0)");
            
            // 4. Récupérer les nouveaux soldes
            $new_agent_balance = $conn->query("SELECT balance FROM agents WHERE code = '$agent_code'")->fetch_assoc()['balance'];
            $new_client_balance = $conn->query("SELECT balance FROM users WHERE phone = '$client_phone'")->fetch_assoc()['balance'];
            
            $message = "✓ DÉPÔT RÉUSSI !<br>";
            $message .= "Référence: $ref<br>";
            $message .= "Client: $client_phone<br>";
            $message .= "Montant: " . number_format($amount, 0, ',', ' ') . " FCFA<br>";
            if ($new_client) $message .= "ℹ️ Nouveau compte créé pour ce client<br>";
            $message .= "Nouveau solde agent: " . number_format($new_agent_balance, 0, ',', ' ') . " FCFA<br>";
            $message .= "Nouveau solde client: " . number_format($new_client_balance, 0, ',', ' ') . " FCFA";
        }
    }
}

// Récupérer le solde de l'agent test
$agent_balance = $conn->query("SELECT balance FROM agents WHERE code = 'AG001'")->fetch_assoc();
$agent_balance = $agent_balance ? $agent_balance['balance'] : 100000;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dépôt par agent - Airtel Money</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="container">
            <div class="form-container">
                <h2><i class="fas fa-user-check"></i> Dépôt par agent</h2>
                <p class="subtitle">L'agent dépose de l'argent sur n'importe quel compte client</p>
                
                <div class="info-box">
                    <strong>Agent AG001</strong><br>
                    Solde actuel: <strong><?php echo number_format($agent_balance, 0, ',', ' '); ?> FCFA</strong>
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
                    Client: n'importe quel numéro (235XXXXXXXXX)<br>
                    Nouveaux clients créés automatiquement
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
                        <input type="tel" name="client_phone" required placeholder="Ex: 23560123456 ou 60123456">
                        <small>Format accepté: 235XXXXXXXXX, 6XXXXXXXX, 60XXXXXX</small>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-money-bill-wave"></i> Montant (FCFA)</label>
                        <input type="number" name="amount" required min="100" placeholder="Ex: 5000">
                    </div>
                    
                    <button type="submit" name="depot" class="btn btn-primary">
                        <i class="fas fa-check-circle"></i> Effectuer le dépôt
                    </button>
                </form>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>