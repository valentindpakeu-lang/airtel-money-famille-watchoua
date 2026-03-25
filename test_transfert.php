<?php
require_once 'db.php';

echo "<h1>Test de mise à jour du solde</h1>";

$phone = '23560123456';

// Solde avant
$avant = getBalance($phone);
echo "<p>Solde AVANT: <strong>" . formatAmount($avant) . "</strong></p>";

// Effectuer un débit de 100 FCFA
echo "<p>Débit de 100 FCFA...</p>";
$conn->query("UPDATE users SET balance = balance - 100 WHERE phone = '$phone'");

// Solde après
$apres = getBalance($phone);
echo "<p>Solde APRÈS: <strong>" . formatAmount($apres) . "</strong></p>";

if ($apres == $avant - 100) {
    echo "<p style='color:green'>✅ Le débit fonctionne correctement !</p>";
} else {
    echo "<p style='color:red'>❌ Le débit ne fonctionne pas. Avant: $avant, Après: $apres</p>";
}

echo "<p><a href='transfert.php'>Retour au transfert</a></p>";
?>