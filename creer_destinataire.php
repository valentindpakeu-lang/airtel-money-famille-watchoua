<?php
require_once 'db.php';

$phone_destinataire = '23560987654';
$code = '1234';

$result = $conn->query("SELECT * FROM users WHERE phone = '$phone_destinataire'");
if ($result->num_rows == 0) {
    $conn->query("INSERT INTO users (phone, name, balance, secret_code) VALUES 
        ('$phone_destinataire', 'Destinataire Test', 10000, '$code')");
    echo "<p style='color:green'>✓ Compte destinataire créé avec succès !</p>";
    echo "<p>Téléphone: $phone_destinataire</p>";
    echo "<p>Code secret: $code</p>";
    echo "<p>Solde initial: 10 000 FCFA</p>";
} else {
    echo "<p>✓ Le compte destinataire existe déjà</p>";
}

echo "<p><a href='transfert.php'>Retour au transfert</a></p>";
?>