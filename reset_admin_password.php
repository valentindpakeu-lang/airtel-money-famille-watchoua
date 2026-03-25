<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'airtel_money_td';

// Connexion à la base de données
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Erreur de connexion: " . $conn->connect_error);
}

$message = '';
$error = '';

// Traitement du formulaire
if ($_POST && isset($_POST['reset'])) {
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);
    
    if (empty($new_password)) {
        $error = "Veuillez entrer un nouveau mot de passe";
    } elseif ($new_password != $confirm_password) {
        $error = "Les mots de passe ne correspondent pas";
    } elseif (strlen($new_password) < 4) {
        $error = "Le mot de passe doit contenir au moins 4 caractères";
    } else {
        // Hacher le nouveau mot de passe
        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
        
        // Mettre à jour le mot de passe admin
        $sql = "UPDATE admin SET password = '$new_hash' WHERE username = 'admin'";
        
        if ($conn->query($sql)) {
            $message = "✓ Mot de passe administrateur réinitialisé avec succès !";
        } else {
            $error = "Erreur lors de la réinitialisation: " . $conn->error;
        }
    }
}

// Récupérer les informations de l'admin
$result = $conn->query("SELECT username, email FROM admin WHERE username = 'admin'");
$admin = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation mot de passe admin - Airtel Money</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('images/airtel2.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: -1;
        }
        .reset-container {
            max-width: 450px;
            width: 100%;
            margin: 0 auto;
        }
        .reset-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 32px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
        }
        .reset-header {
            text-align: center;
            margin-bottom: 25px;
        }
        .reset-header img {
            width: 80px;
            height: auto;
            margin-bottom: 15px;
        }
        .reset-header h1 {
            color: #1a472a;
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        .reset-header p {
            color: #666;
            font-size: 0.85rem;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1a472a;
            font-size: 0.85rem;
        }
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 30px;
            font-size: 0.9rem;
            transition: all 0.3s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #1a472a;
            box-shadow: 0 0 0 3px rgba(26, 71, 42, 0.1);
        }
        .btn-reset {
            background: linear-gradient(135deg, #1a472a, #0e2a1a);
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 30px;
            width: 100%;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-reset:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 71, 42, 0.4);
        }
        .alert {
            padding: 12px 15px;
            border-radius: 30px;
            margin-bottom: 20px;
            font-size: 0.85rem;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        .info-box {
            background: #f8f9fa;
            padding: 12px 15px;
            border-radius: 30px;
            margin-bottom: 20px;
            border-left: 4px solid #ffd700;
            font-size: 0.85rem;
        }
        .info-box i {
            color: #ffd700;
            margin-right: 8px;
        }
        .links {
            text-align: center;
            margin-top: 20px;
        }
        .links a {
            color: #1a472a;
            text-decoration: none;
            font-size: 0.85rem;
            margin: 0 10px;
        }
        .links a:hover {
            text-decoration: underline;
        }
        .warning {
            background: #fff3cd;
            color: #856404;
            padding: 10px;
            border-radius: 30px;
            font-size: 0.75rem;
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <div class="reset-card">
            <div class="reset-header">
                <img src="images/airtel.png" alt="Airtel Money" onerror="this.style.display='none'">
                <h1>Réinitialisation du mot de passe</h1>
                <p>Administrateur Airtel Money Tchad</p>
            </div>
            
            <?php if($message): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                </div>
                <div class="info-box">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Nouveaux identifiants :</strong><br>
                    Nom d'utilisateur: <strong>admin</strong><br>
                    Nouveau mot de passe: <strong><?php echo htmlspecialchars($_POST['new_password']); ?></strong>
                </div>
                <div class="links">
                    <a href="admin.php"><i class="fas fa-sign-in-alt"></i> Se connecter</a>
                    <a href="index.php"><i class="fas fa-home"></i> Accueil</a>
                </div>
            <?php else: ?>
                <?php if($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <div class="info-box">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Informations :</strong><br>
                    Nom d'utilisateur: <strong><?php echo $admin['username'] ?? 'admin'; ?></strong><br>
                    Email: <?php echo $admin['email'] ?? 'admin@airtel.td'; ?>
                </div>
                
                <form method="POST">
                    <div class="form-group">
                        <label><i class="fas fa-key"></i> Nouveau mot de passe</label>
                        <input type="password" name="new_password" required minlength="4" placeholder="Entrez le nouveau mot de passe">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-check-circle"></i> Confirmer le mot de passe</label>
                        <input type="password" name="confirm_password" required minlength="4" placeholder="Confirmez le nouveau mot de passe">
                    </div>
                    <button type="submit" name="reset" class="btn-reset">
                        <i class="fas fa-sync-alt"></i> Réinitialiser le mot de passe
                    </button>
                </form>
                
                <div class="warning">
                    <i class="fas fa-exclamation-triangle"></i> 
                    Après réinitialisation, utilisez le nouveau mot de passe pour vous connecter.
                </div>
                
                <div class="links">
                    <a href="admin.php"><i class="fas fa-arrow-left"></i> Retour à la connexion</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>