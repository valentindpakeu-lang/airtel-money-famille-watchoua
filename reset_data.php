<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'airtel_money_td';

$conn = new mysqli($host, $user, $pass);
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

echo "<h1>Réinitialisation des données en français</h1>";

// Supprimer les anciens forfaits
$conn->query("DELETE FROM forfaits");
echo "<p>✓ Anciens forfaits supprimés</p>";

// Réinsérer les forfaits en français
$forfaits = [
    ['Internet 1 Go', 'internet', 1000, 1024, 0, 0, 30],
    ['Internet 2 Go', 'internet', 2000, 2048, 0, 0, 30],
    ['Internet 5 Go', 'internet', 5000, 5120, 0, 0, 30],
    ['Internet 10 Go', 'internet', 10000, 10240, 0, 0, 30],
    ['Appels 100 minutes', 'appels', 1000, 0, 100, 0, 7],
    ['Appels 300 minutes', 'appels', 2500, 0, 300, 0, 30],
    ['SMS 100', 'sms', 500, 0, 0, 100, 30],
    ['Combo 2Go + 200min + 50SMS', 'combo', 3000, 2048, 200, 50, 30]
];

foreach ($forfaits as $f) {
    $conn->query("INSERT INTO forfaits (name, type, amount, data_mb, call_min, sms, days) VALUES 
                  ('{$f[0]}', '{$f[1]}', {$f[2]}, {$f[3]}, {$f[4]}, {$f[5]}, {$f[6]})");
}
echo "<p>✓ Forfaits réinsérés en français</p>";

// Mettre à jour l'utilisateur test
$conn->query("UPDATE users SET name = 'Client Test' WHERE phone = '23560123456'");
echo "<p>✓ Utilisateur test mis à jour</p>";

// Afficher les forfaits
$result = $conn->query("SELECT * FROM forfaits");
echo "<h3>Forfaits actuels :</h3><ul>";
while ($row = $result->fetch_assoc()) {
    echo "<li>" . $row['name'] . " - " . number_format($row['amount'], 0, ',', ' ') . " FCFA</li>";
}
echo "</ul>";

echo "<p><a href='forfaits.php'>Voir les forfaits</a> | <a href='index.php'>Accueil</a></p>";
?>