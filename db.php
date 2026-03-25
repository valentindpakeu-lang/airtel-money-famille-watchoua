<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'airtel_money_td';

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) die("Erreur: " . $conn->connect_error);

$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

// ============================================
// TABLES
// ============================================

// Table transactions - STRUCTURE CORRIGÉE
$conn->query("CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(30) NOT NULL,
    reference VARCHAR(50) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    receiver VARCHAR(20) NULL,
    amount DECIMAL(10,2) NOT NULL,
    fees DECIMAL(10,2) DEFAULT 0,
    status VARCHAR(20) DEFAULT 'success',
    description TEXT,
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Table users
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    phone VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100),
    balance DECIMAL(10,2) DEFAULT 0,
    secret_code VARCHAR(10) DEFAULT '1234',
    email VARCHAR(100),
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Table forfaits
$conn->query("CREATE TABLE IF NOT EXISTS forfaits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    type VARCHAR(30) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    data_mb INT,
    call_min INT,
    sms INT,
    days INT DEFAULT 30
)");

// Table admin
$conn->query("CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// ============================================
// DONNÉES PAR DÉFAUT
// ============================================

$result = $conn->query("SELECT * FROM forfaits");
if ($result->num_rows == 0) {
    $conn->query("INSERT INTO forfaits (name, type, amount, data_mb, call_min, sms, days) VALUES
        ('Internet 1 Go', 'internet', 1000, 1024, 0, 0, 30),
        ('Internet 2 Go', 'internet', 2000, 2048, 0, 0, 30),
        ('Internet 5 Go', 'internet', 5000, 5120, 0, 0, 30),
        ('Internet 10 Go', 'internet', 10000, 10240, 0, 0, 30),
        ('Appels 100 min', 'appels', 1000, 0, 100, 0, 7),
        ('Appels 300 min', 'appels', 2500, 0, 300, 0, 30),
        ('SMS 100', 'sms', 500, 0, 0, 100, 30),
        ('Combo 2Go+200min+50SMS', 'combo', 3000, 2048, 200, 50, 30)");
}

$result = $conn->query("SELECT * FROM admin WHERE username = 'admin'");
if ($result->num_rows == 0) {
    $pass_hash = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO admin (username, password, email) VALUES ('admin', '$pass_hash', 'admin@airtel.td')");
}

$result = $conn->query("SELECT * FROM users WHERE phone = '23560123456'");
if ($result->num_rows == 0) {
    $conn->query("INSERT INTO users (phone, name, balance, secret_code) VALUES 
        ('23560123456', 'Client Test', 50000, '1234')");
}

// ============================================
// FONCTIONS
// ============================================

function getBalance($phone) {
    global $conn;
    $result = $conn->query("SELECT balance FROM users WHERE phone = '$phone'");
    if ($row = $result->fetch_assoc()) return floatval($row['balance']);
    return 0;
}

function verifySecretCode($phone, $code) {
    global $conn;
    $result = $conn->query("SELECT secret_code FROM users WHERE phone = '$phone'");
    if ($row = $result->fetch_assoc()) return $row['secret_code'] == $code;
    return false;
}

function updateBalance($phone, $amount, $operation = 'add') {
    global $conn;
    if ($operation == 'add') {
        $conn->query("UPDATE users SET balance = balance + $amount WHERE phone = '$phone'");
        if ($conn->affected_rows == 0) {
            $conn->query("INSERT INTO users (phone, balance, secret_code, name) VALUES ('$phone', $amount, '1234', 'Nouveau client')");
        }
    } else {
        $conn->query("UPDATE users SET balance = balance - $amount WHERE phone = '$phone'");
    }
}

// ============================================
// FONCTION saveTransaction CORRIGÉE
// ============================================
function saveTransaction($type, $ref, $phone, $receiver, $amount, $fees, $desc) {
    global $conn;
    
    // Échapper les valeurs pour éviter les erreurs SQL
    $type = $conn->real_escape_string($type);
    $ref = $conn->real_escape_string($ref);
    $phone = $conn->real_escape_string($phone);
    $receiver = $receiver ? $conn->real_escape_string($receiver) : null;
    $desc = $conn->real_escape_string($desc);
    
    $sql = "INSERT INTO transactions (type, reference, phone, receiver, amount, fees, description) 
            VALUES ('$type', '$ref', '$phone', " . ($receiver ? "'$receiver'" : "NULL") . ", $amount, $fees, '$desc')";
    
    $conn->query($sql);
    
    if ($conn->error) {
        die("Erreur SQL: " . $conn->error . "<br>SQL: " . $sql);
    }
}

function formatPhone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($phone) == 8) return '235' . $phone;
    if (strlen($phone) == 9) return '235' . $phone;
    if (strlen($phone) == 11 && substr($phone, 0, 3) == '235') return $phone;
    return false;
}

function formatAmount($amount) {
    return number_format($amount, 0, ',', ' ') . ' FCFA';
}

function generateRef($type) {
    return strtoupper(substr($type, 0, 3)) . date('dmy') . time() . rand(100, 999);
}

if (session_status() == PHP_SESSION_NONE) session_start();
?>