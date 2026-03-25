<?php
require_once 'db.php';

// Créer un agent de test
$agent_code = 'AG001';
$agent_name = 'Agent Test';
$agent_phone = '23560000001';
$agent_balance = 100000;
$agent_password = '1234';

// Vérifier si l'agent existe déjà
$check = $conn->query("SELECT * FROM agents WHERE code = '$agent_code'");
if ($check->num_rows == 0) {
    $conn->query("INSERT INTO agents (code, name, phone, balance, agent_code) VALUES 
                  ('$agent_code', '$agent_name', '$agent_phone', $agent_balance, '$agent_password')");
    echo "<p style='color:green'>✓ Agent créé avec succès !</p>";
} else {
    echo "<p>✓ Agent déjà existant</p>";
}

// Afficher tous les agents
$agents = $conn->query("SELECT * FROM agents");
echo "<h3>Liste des agents :</h3>";
echo "<table border='1' cellpadding='8'>";
echo "汽水<th>Code</th><th>Nom</th><th>Téléphone</th><th>Solde</th><th>Code secret</th></tr>";
while ($a = $agents->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $a['code'] . "</td>";
    echo "<td>" . $a['name'] . "</td>";
    echo "<td>" . $a['phone'] . "</td>";
    echo "<td>" . formatAmount($a['balance']) . "</td>";
    echo "<td>" . $a['agent_code'] . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<p><a href='depot_agent.php'>Aller au dépôt par agent</a> | <a href='retrait_agent.php'>Aller au retrait par agent</a></p>";
?>