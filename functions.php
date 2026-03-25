<?php
function getForfaitsByType($type = null) {
    $conn = getConnection();
    $sql = "SELECT * FROM forfaits WHERE is_active = 1";
    if ($type) {
        $sql .= " AND type = '$type'";
    }
    $sql .= " ORDER BY amount ASC";
    $result = $conn->query($sql);
    $forfaits = [];
    while ($row = $result->fetch_assoc()) {
        $forfaits[] = $row;
    }
    $conn->close();
    return $forfaits;
}

function getForfaitById($id) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT * FROM forfaits WHERE id = ? AND is_active = 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $forfait = $result->fetch_assoc();
    $conn->close();
    return $forfait;
}

function getUserBalance($phone) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT balance FROM users WHERE phone_number = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $conn->close();
    return $user ? $user['balance'] : 0;
}

function updateUserBalance($phone, $amount, $operation = 'add') {
    $conn = getConnection();
    if ($operation == 'add') {
        $stmt = $conn->prepare("UPDATE users SET balance = balance + ? WHERE phone_number = ?");
    } else {
        $stmt = $conn->prepare("UPDATE users SET balance = balance - ? WHERE phone_number = ?");
    }
    $stmt->bind_param("ds", $amount, $phone);
    $result = $stmt->execute();
    
    if ($stmt->affected_rows == 0 && $operation == 'add') {
        $stmt2 = $conn->prepare("INSERT INTO users (phone_number, balance) VALUES (?, ?)");
        $stmt2->bind_param("sd", $phone, $amount);
        $result = $stmt2->execute();
        $stmt2->close();
    }
    
    $stmt->close();
    $conn->close();
    return $result;
}

function getTransactionsByPhone($phone, $limit = 20) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT * FROM transactions WHERE phone_number = ? ORDER BY created_at DESC LIMIT ?");
    $stmt->bind_param("si", $phone, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $transactions = [];
    while ($row = $result->fetch_assoc()) {
        $transactions[] = $row;
    }
    $conn->close();
    return $transactions;
}

function getTransactionStats() {
    $conn = getConnection();
    $stats = [];
    
    $result = $conn->query("SELECT COUNT(*) as total FROM transactions");
    $stats['total'] = $result->fetch_assoc()['total'];
    
    $result = $conn->query("SELECT SUM(amount) as total_amount FROM transactions WHERE status = 'success'");
    $stats['total_amount'] = $result->fetch_assoc()['total_amount'] ?? 0;
    
    $result = $conn->query("SELECT type, COUNT(*) as count, SUM(amount) as amount FROM transactions WHERE status = 'success' GROUP BY type");
    $stats['by_type'] = [];
    while ($row = $result->fetch_assoc()) {
        $stats['by_type'][$row['type']] = $row;
    }
    
    $conn->close();
    return $stats;
}

function formatAmount($amount) {
    return number_format($amount, 0, ',', ' ') . ' FCFA';
}

function getServiceName($type) {
    $names = [
        'depot' => 'Dépôt',
        'retrait' => 'Retrait',
        'transfert' => 'Transfert',
        'recharge' => 'Recharge crédit',
        'forfait' => 'Achat forfait',
        'paiement' => 'Paiement'
    ];
    return $names[$type] ?? $type;
}
?>