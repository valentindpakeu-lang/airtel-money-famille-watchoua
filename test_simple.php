<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'airtel_money_td';

// Connexion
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

// Créer ou réinitialiser le compte test
$conn->query("DELETE FROM users WHERE phone = '23560123456'");
$conn->query("INSERT INTO users (phone, name, balance, secret_code) VALUES ('23560123456', 'Client Test', 50000, '1234')");

echo "<h1>✅ Compte réinitialisé !</h1>";
echo "<p>Téléphone: 23560123456</p>";
echo "<p>Code secret: 1234</p>";
echo "<p>Solde: 50 000 FCFA</p>";

// Afficher le solde actuel
$result = $conn->query("SELECT balance FROM users WHERE phone = '23560123456'");
$row = $result->fetch_assoc();
echo "<p><strong>Solde actuel: " . number_format($row['balance'], 0, ',', ' ') . " FCFA</strong></p>";

echo "<hr>";

// Faire un test de débit
echo "<h2>Test de débit de 1000 FCFA</h2>";
$conn->query("UPDATE users SET balance = balance - 1000 WHERE phone = '23560123456'");

$result = $conn->query("SELECT balance FROM users WHERE phone = '23560123456'");
$row = $result->fetch_assoc();
echo "<p>Nouveau solde: <strong style='color:green'>" . number_format($row['balance'], 0, ',', ' ') . " FCFA</strong></p>";

if ($row['balance'] == 49000) {
    echo "<p style='color:green'>✅ Le débit fonctionne correctement !</p>";
} else {
    echo "<p style='color:red'>❌ Problème détecté</p>";
}

echo "<hr>";
echo "<p><a href='transfert_simple.php' style='background:#1a472a; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Aller au formulaire de transfert</a></p>";
echo "<p><a href='verif_solde.php'>Vérifier le solde</a></p>";
?>