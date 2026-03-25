<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'airtel_money_td';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Erreur connexion: " . $conn->connect_error);
}

echo "<h1>Réparation de l'administrateur</h1>";

// Supprimer l'ancien admin
$conn->query("DELETE FROM admin WHERE username = 'admin'");
echo "<p>✓ Ancien admin supprimé</p>";

// Créer un nouvel admin avec mot de passe "admin123"
$new_hash = password_hash('admin123', PASSWORD_DEFAULT);
$sql = "INSERT INTO admin (username, password, email) VALUES ('admin', '$new_hash', 'admin@airtel.td')";

if ($conn->query($sql)) {
    echo "<p style='color:green'>✓ Nouvel admin créé avec succès !</p>";
} else {
    echo "<p style='color:red'>✗ Erreur: " . $conn->error . "</p>";
}

// Vérifier que l'admin a bien été créé
$result = $conn->query("SELECT * FROM admin WHERE username = 'admin'");
if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    echo "<p>✅ Admin trouvé dans la base</p>";
    
    // Tester le mot de passe
    if (password_verify('admin123', $admin['password'])) {
        echo "<p style='color:green'>✅ Le mot de passe 'admin123' est valide !</p>";
    } else {
        echo "<p style='color:red'>❌ Problème de hash</p>";
    }
}

echo "<hr>";
echo "<p><strong>Identifiants :</strong></p>";
echo "<ul>";
echo "<li>Nom d'utilisateur: <strong>admin</strong></li>";
echo "<li>Mot de passe: <strong>admin123</strong></li>";
echo "</ul>";
echo "<p><a href='admin.php' style='background:#1a472a; color:white; padding:10px 20px; text-decoration:none; border-radius:30px;'>Aller à la page de connexion</a></p>";
?>