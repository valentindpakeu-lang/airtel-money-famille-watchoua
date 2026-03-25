<?php
require_once 'db.php';

echo "<h1>Vérification de votre compte</h1>";

$phone = '23560123456';
$result = $conn->query("SELECT * FROM users WHERE phone = '$phone'");

if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "<p style='color:green'>✅ Compte trouvé !</p>";
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>Champ</th><th>Valeur</th></tr>";
    echo "<tr><td>Téléphone</td><td>" . $user['phone'] . "</td></tr>";
    echo "<tr><td>Nom</td><td>" . ($user['name'] ?? 'Non défini') . "</td></tr>";
    echo "<tr><td>Solde</td><td>" . number_format($user['balance'], 0, ',', ' ') . " FCFA</td></tr>";
    echo "<tr><td>Code secret</td><td>" . $user['secret_code'] . "</td></tr>";
    echo "</table>";
} else {
    echo "<p style='color:red'>❌ Compte non trouvé ! Création...</p>";
    $conn->query("INSERT INTO users (phone, name, balance, secret_code) VALUES ('$phone', 'Client Test', 50000, '1234')");
    echo "<p style='color:green'>✅ Compte créé avec 50 000 FCFA</p>";
}

echo "<p><a href='transfert.php'>Aller au transfert</a></p>";
?>