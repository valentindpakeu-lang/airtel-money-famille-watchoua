<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'airtel_money_td';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Erreur: " . $conn->connect_error);
}

// Supprimer tous les forfaits existants
$conn->query("DELETE FROM forfaits");

// Réinsérer les forfaits en français (propre)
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
    $stmt = $conn->prepare("INSERT INTO forfaits (name, type, amount, data_mb, call_min, sms, days) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdiiii", $f[0], $f[1], $f[2], $f[3], $f[4], $f[5], $f[6]);
    $stmt->execute();
}

echo "<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Réinitialisation des forfaits</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1a472a, #0e2a1a);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            padding: 20px;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 28px;
            text-align: center;
            max-width: 600px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        h1 { color: #1a472a; margin-bottom: 20px; }
        .success { color: green; font-size: 2rem; margin-bottom: 15px; }
        table { width: 100%; margin: 20px 0; border-collapse: collapse; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #1a472a; color: white; }
        .btn { background: #1a472a; color: white; padding: 10px 20px; text-decoration: none; border-radius: 30px; display: inline-block; margin: 5px; }
        .btn:hover { background: #0e2a1a; }
    </style>
</head>
<body>
    <div class='card'>
        <div class='success'>✓</div>
        <h1>Forfaits réinitialisés !</h1>
        <p>Tous les forfaits ont été remis en français.</p>
        
        <table>
            <thead>
                <tr><th>Nom</th><th>Prix</th><th>Type</th> </thead>
            <tbody>";

$result = $conn->query("SELECT * FROM forfaits ORDER BY type, amount");
while ($row = $result->fetch_assoc()) {
    $type_label = '';
    if($row['type'] == 'internet') $type_label = 'Internet';
    elseif($row['type'] == 'appels') $type_label = 'Appels';
    elseif($row['type'] == 'sms') $type_label = 'SMS';
    else $type_label = 'Combo';
    
    echo "汽水";
    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
    echo "<td>" . number_format($row['amount'], 0, ',', ' ') . " FCFA</td>";
    echo "<td>" . $type_label . "</td>";
    echo "</tr>";
}

echo "      </tbody>
        </table>
        
        <a href='admin_forfaits.php' class='btn'>Voir la gestion des forfaits</a>
        <a href='admin_dashboard.php' class='btn' style='background:#6c757d;'>Retour au tableau de bord</a>
    </div>
</body>
</html>";

$conn->close();
?>