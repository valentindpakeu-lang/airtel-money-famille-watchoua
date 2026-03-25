<?php
session_start();
require_once 'db.php';

$error = '';

// Vérifier si déjà connecté
if (isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true) {
    header('Location: admin_dashboard.php');
    exit;
}

// Traitement du login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // Requête directe
    $result = $conn->query("SELECT * FROM admin WHERE username = '$username'");
    
    if ($result && $result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged'] = true;
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: admin_dashboard.php');
            exit;
        } else {
            $error = "Mot de passe incorrect";
        }
    } else {
        $error = "Nom d'utilisateur incorrect";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - Airtel Money Tchad</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('images/Airtel2.png') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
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
        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 32px;
            padding: 35px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        /* LOGO AU-DESSUS DU FORMULAIRE */
        .login-logo {
            text-align: center;
            margin-bottom: 25px;
        }
        .login-logo img {
            width: 90px;
            height: auto;
            margin-bottom: 10px;
        }
        .login-logo h2 {
            color: #1a472a;
            font-size: 1.3rem;
            margin-bottom: 5px;
        }
        .login-logo p {
            color: #666;
            font-size: 0.8rem;
        }
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1a472a;
            font-size: 0.85rem;
        }
        .form-group label i {
            margin-right: 8px;
            color: #ffd700;
        }
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 30px;
            font-size: 0.9rem;
            transition: all 0.3s;
            background: rgba(255, 255, 255, 0.9);
        }
        .form-group input:focus {
            outline: none;
            border-color: #1a472a;
            box-shadow: 0 0 0 3px rgba(26, 71, 42, 0.1);
            background: white;
        }
        .btn-login {
            background: linear-gradient(135deg, #1a472a, #0e2a1a);
            color: white;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 30px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 71, 42, 0.4);
        }
        .btn-login:active {
            transform: translateY(1px);
        }
        .error {
            background: rgba(248, 215, 218, 0.95);
            color: #721c24;
            padding: 12px;
            border-radius: 30px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            text-align: center;
            border-left: 4px solid #dc3545;
        }
        .info {
            text-align: center;
            margin-top: 20px;
            font-size: 0.75rem;
            color: #666;
        }
        .info i {
            color: #ffd700;
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <!-- ============================================ -->
            <!-- LOGO AIRTEL MONEY AU-DESSUS DE LA CONNEXION -->
            <!-- ============================================ -->
            <div class="login-logo">
                <img src="images/Airtel.jpg" alt="Airtel Money" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/9/9a/Airtel.svg/1200px-Airtel.svg.png'">
                <h2>Airtel Money Tchad</h2>
                <p>Espace Administrateur</p>
            </div>
            
            <?php if($error): ?>
                <div class="error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nom d'utilisateur</label>
                    <input type="text" name="username" required autocomplete="off" placeholder="admin">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Mot de passe</label>
                    <input type="password" name="password" required placeholder="admin123">
                </div>
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </button>
            </form>
            <div class="info">
                <i class="fas fa-info-circle"></i> Identifiants par défaut: <strong>admin</strong> / <strong>admin123</strong>
            </div>
        </div>
    </div>
</body>
</html>