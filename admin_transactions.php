<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: admin.php');
    exit;
}

$message = '';
$error = '';

// ============================================
// ANNULER UNE TRANSACTION (avec remboursement)
// ============================================
if ($_POST && isset($_POST['cancel_transaction'])) {
    $id = intval($_POST['id']);
    $reason = trim($_POST['reason']);
    
    $tx = $conn->query("SELECT * FROM transactions WHERE id = $id")->fetch_assoc();
    
    if ($tx && $tx['status'] != 'cancelled') {
        // Remboursement selon le type
        if ($tx['type'] == 'depot') {
            $conn->query("UPDATE users SET balance = balance - {$tx['amount']} WHERE phone = '{$tx['phone']}'");
        } 
        elseif ($tx['type'] == 'retrait') {
            $total = $tx['amount'] + $tx['fees'];
            $conn->query("UPDATE users SET balance = balance + $total WHERE phone = '{$tx['phone']}'");
        }
        elseif ($tx['type'] == 'transfert') {
            $total = $tx['amount'] + $tx['fees'];
            $conn->query("UPDATE users SET balance = balance + $total WHERE phone = '{$tx['phone']}'");
            if ($tx['receiver']) {
                $conn->query("UPDATE users SET balance = balance - {$tx['amount']} WHERE phone = '{$tx['receiver']}'");
            }
        }
        else {
            $conn->query("UPDATE users SET balance = balance + {$tx['amount']} WHERE phone = '{$tx['phone']}'");
        }
        
        $conn->query("UPDATE transactions SET status = 'cancelled', description = CONCAT(description, ' [ANNULE: $reason]') WHERE id = $id");
        $message = "Transaction #$id annulée et remboursement effectué !";
    } else {
        $error = "Transaction introuvable ou déjà annulée";
    }
}

// ============================================
// MODIFIER LE MONTANT D'UNE TRANSACTION
// ============================================
if ($_POST && isset($_POST['edit_transaction'])) {
    $id = intval($_POST['id']);
    $new_amount = floatval($_POST['new_amount']);
    $new_fees = floatval($_POST['new_fees']);
    
    $old = $conn->query("SELECT * FROM transactions WHERE id = $id")->fetch_assoc();
    
    if ($old && $old['status'] != 'cancelled') {
        $difference = $new_amount - $old['amount'];
        $fees_difference = $new_fees - $old['fees'];
        
        // Ajuster le solde
        if ($old['type'] == 'depot') {
            $conn->query("UPDATE users SET balance = balance + $difference WHERE phone = '{$old['phone']}'");
        } 
        elseif ($old['type'] == 'retrait') {
            $conn->query("UPDATE users SET balance = balance - $difference WHERE phone = '{$old['phone']}'");
        }
        elseif ($old['type'] == 'transfert') {
            $conn->query("UPDATE users SET balance = balance - $difference WHERE phone = '{$old['phone']}'");
            if ($old['receiver']) {
                $conn->query("UPDATE users SET balance = balance + $difference WHERE phone = '{$old['receiver']}'");
            }
        }
        else {
            $conn->query("UPDATE users SET balance = balance - $difference WHERE phone = '{$old['phone']}'");
        }
        
        $conn->query("UPDATE transactions SET amount = $new_amount, fees = $new_fees WHERE id = $id");
        $message = "Transaction #$id modifiée avec succès !";
    } else {
        $error = "Transaction introuvable ou déjà annulée";
    }
}

// ============================================
// SUPPRIMER UNE TRANSACTION
// ============================================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM transactions WHERE id = $id");
    $message = "Transaction #$id supprimée !";
}

// ============================================
// RÉCUPÉRER LES TRANSACTIONS
// ============================================
$filter_type = isset($_GET['type']) ? $_GET['type'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$filter_search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT * FROM transactions WHERE 1=1";
if ($filter_type) $sql .= " AND type = '$filter_type'";
if ($filter_status) $sql .= " AND status = '$filter_status'";
if ($filter_search) $sql .= " AND (phone LIKE '%$filter_search%' OR reference LIKE '%$filter_search%')";
$sql .= " ORDER BY id DESC LIMIT 200";

$transactions = $conn->query($sql);

// Statistiques
$stats = [
    'total' => $conn->query("SELECT COUNT(*) as c FROM transactions")->fetch_assoc()['c'],
    'success' => $conn->query("SELECT COUNT(*) as c FROM transactions WHERE status = 'success'")->fetch_assoc()['c'],
    'cancelled' => $conn->query("SELECT COUNT(*) as c FROM transactions WHERE status = 'cancelled'")->fetch_assoc()['c'],
    'total_amount' => $conn->query("SELECT SUM(amount) as s FROM transactions WHERE status = 'success'")->fetch_assoc()['s']
];

$types = ['depot', 'retrait', 'transfert', 'recharge', 'forfait', 'paiement'];
$type_labels = [
    'depot' => 'Dépôt',
    'retrait' => 'Retrait',
    'transfert' => 'Transfert',
    'recharge' => 'Recharge',
    'forfait' => 'Forfait',
    'paiement' => 'Paiement'
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des transactions - Admin Airtel Money</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: url('images/airtel2.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .container {
            max-width: 1300px;
            margin: 20px auto;
            padding: 0 20px;
        }
        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            background: rgba(255,255,255,0.95);
            padding: 15px 25px;
            border-radius: 30px;
        }
        .btn-back {
            background: #6c757d;
            color: white;
            padding: 8px 20px;
            border-radius: 30px;
            text-decoration: none;
        }
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: rgba(255,255,255,0.95);
            padding: 15px;
            border-radius: 24px;
            text-align: center;
        }
        .stat-card .number {
            font-size: 1.8rem;
            font-weight: bold;
            color: #1a472a;
        }
        .filter-bar {
            background: rgba(255,255,255,0.95);
            padding: 15px;
            border-radius: 30px;
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }
        .filter-bar select, .filter-bar input {
            padding: 8px 15px;
            border-radius: 25px;
            border: 1px solid #ddd;
        }
        .filter-bar button {
            padding: 8px 20px;
            border-radius: 25px;
            background: #1a472a;
            color: white;
            border: none;
            cursor: pointer;
        }
        .card {
            background: rgba(255,255,255,0.95);
            border-radius: 28px;
            padding: 25px;
            margin-bottom: 20px;
        }
        .table-responsive {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px 10px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #1a472a;
            color: white;
        }
        .status-success {
            color: #28a745;
            font-weight: bold;
        }
        .status-cancelled {
            color: #dc3545;
            font-weight: bold;
            text-decoration: line-through;
        }
        .btn-cancel, .btn-edit, .btn-delete {
            padding: 5px 12px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.7rem;
            margin: 0 2px;
            display: inline-block;
            border: none;
            cursor: pointer;
        }
        .btn-cancel {
            background: #dc3545;
            color: white;
        }
        .btn-edit {
            background: #ffc107;
            color: #333;
        }
        .btn-delete {
            background: #6c757d;
            color: white;
        }
        .type-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: bold;
        }
        .type-depot { background: #d4edda; color: #155724; }
        .type-retrait { background: #f8d7da; color: #721c24; }
        .type-transfert { background: #d1ecf1; color: #0c5460; }
        .type-recharge { background: #fff3cd; color: #856404; }
        .type-forfait { background: #e2e3e5; color: #383d41; }
        .type-paiement { background: #cce5ff; color: #004085; }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 28px;
            max-width: 450px;
            width: 90%;
        }
        .modal-content h3 {
            color: #1a472a;
            margin-bottom: 20px;
        }
        .modal-content textarea, .modal-content input {
            width: 100%;
            padding: 10px;
            border-radius: 25px;
            border: 1px solid #ddd;
            margin: 10px 0;
        }
        .modal-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        .btn-primary {
            background: #1a472a;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <div class="header-actions">
            <h2><i class="fas fa-exchange-alt"></i> Gestion des transactions</h2>
            <a href="admin_dashboard.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>

        <?php if($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Statistiques -->
        <div class="stats-cards">
            <div class="stat-card">
                <div class="number"><?php echo $stats['total']; ?></div>
                <div>Total transactions</div>
            </div>
            <div class="stat-card">
                <div class="number"><?php echo $stats['success']; ?></div>
                <div>Réussies</div>
            </div>
            <div class="stat-card">
                <div class="number"><?php echo $stats['cancelled']; ?></div>
                <div>Annulées</div>
            </div>
            <div class="stat-card">
                <div class="number"><?php echo number_format($stats['total_amount'], 0, ',', ' '); ?> FCFA</div>
                <div>Volume total</div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="filter-bar">
            <form method="GET" style="display: flex; gap: 10px; flex-wrap: wrap; width: 100%;">
                <select name="type">
                    <option value="">Tous les types</option>
                    <?php foreach($types as $t): ?>
                    <option value="<?php echo $t; ?>" <?php echo $filter_type == $t ? 'selected' : ''; ?>>
                        <?php echo $type_labels[$t]; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <select name="status">
                    <option value="">Tous les statuts</option>
                    <option value="success" <?php echo $filter_status == 'success' ? 'selected' : ''; ?>>Réussis</option>
                    <option value="cancelled" <?php echo $filter_status == 'cancelled' ? 'selected' : ''; ?>>Annulés</option>
                </select>
                <input type="text" name="search" placeholder="Rechercher (téléphone, référence)" value="<?php echo htmlspecialchars($filter_search); ?>">
                <button type="submit">Filtrer</button>
                <a href="admin_transactions.php" style="background:#6c757d; color:white; padding:8px 20px; border-radius:25px; text-decoration:none;">Réinitialiser</a>
            </form>
        </div>

        <!-- Liste des transactions -->
        <div class="card">
            <div class="table-responsive">
                <table>
                    <thead>
                        汽水
                            <th>ID</th>
                            <th>Type</th>
                            <th>Référence</th>
                            <th>Téléphone</th>
                            <th>Destinataire</th>
                            <th>Montant</th>
                            <th>Frais</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </thead>
                    <tbody>
                        <?php if($transactions && $transactions->num_rows > 0): ?>
                        <?php while($t = $transactions->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $t['id']; ?></td>
                            <td>
                                <span class="type-badge type-<?php echo $t['type']; ?>">
                                    <?php echo $type_labels[$t['type']] ?? $t['type']; ?>
                                </span>
                            </td>
                            <td><code><?php echo $t['reference']; ?></code></td>
                            <td><?php echo $t['phone']; ?></td>
                            <td><?php echo $t['receiver'] ?? '-'; ?></td>
                            <td><strong><?php echo number_format($t['amount'], 0, ',', ' '); ?> FCFA</strong></td>
                            <td><?php echo number_format($t['fees'], 0, ',', ' '); ?> FCFA</td>
                            <td class="status-<?php echo $t['status']; ?>">
                                <?php if($t['status'] == 'success'): ?>
                                    ✓ Réussi
                                <?php elseif($t['status'] == 'cancelled'): ?>
                                    ✗ Annulé
                                <?php else: ?>
                                    ⏳ En attente
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($t['date'])); ?></td>
                            <td>
                                <?php if($t['status'] != 'cancelled'): ?>
                                    <button onclick="openCancelModal(<?php echo $t['id']; ?>)" class="btn-cancel">
                                        ❌ Annuler
                                    </button>
                                    <button onclick="openEditModal(<?php echo $t['id']; ?>, <?php echo $t['amount']; ?>, <?php echo $t['fees']; ?>)" class="btn-edit">
                                        ✏️ Modifier
                                    </button>
                                <?php endif; ?>
                                <a href="?delete=<?php echo $t['id']; ?>" onclick="return confirm('Supprimer définitivement cette transaction ?')" class="btn-delete">
                                    🗑️ Supprimer
                                </a>
                            </td>
                        </tr>
                        <?php if($t['description']): ?>
                        <tr class="transaction-details">
                            <td colspan="10" style="background: #f9f9f9; font-size: 0.7rem; color: #666; padding: 5px 12px;">
                                📝 Description: <?php echo $t['description']; ?>
                            </td>
                        </tr>
                        <?php endif; ?>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="10" style="text-align: center;">Aucune transaction trouvée</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL ANNULER -->
    <div id="cancelModal" class="modal">
        <div class="modal-content">
            <h3><i class="fas fa-ban"></i> Annuler la transaction</h3>
            <p>Êtes-vous sûr de vouloir annuler cette transaction ?</p>
            <p><small>⚠️ Le client sera remboursé intégralement.</small></p>
            <form method="POST">
                <input type="hidden" name="id" id="cancel_id">
                <div class="form-group">
                    <label>Motif d'annulation</label>
                    <textarea name="reason" rows="3" required placeholder="Expliquez pourquoi cette transaction est annulée..."></textarea>
                </div>
                <div class="modal-buttons">
                    <button type="submit" name="cancel_transaction" class="btn-primary">Confirmer l'annulation</button>
                    <button type="button" onclick="closeModal('cancelModal')" class="btn-secondary">Annuler</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL MODIFIER -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <h3><i class="fas fa-edit"></i> Modifier la transaction</h3>
            <form method="POST">
                <input type="hidden" name="id" id="edit_id">
                <div class="form-group">
                    <label>Nouveau montant (FCFA)</label>
                    <input type="number" name="new_amount" id="edit_amount" required min="100">
                </div>
                <div class="form-group">
                    <label>Nouveaux frais (FCFA)</label>
                    <input type="number" name="new_fees" id="edit_fees" min="0">
                </div>
                <div class="info-box" style="background:#e8f5e9; padding:10px; border-radius:20px; margin-top:10px;">
                    <small>⚠️ Modification du montant : le solde du client sera automatiquement ajusté.</small>
                </div>
                <div class="modal-buttons">
                    <button type="submit" name="edit_transaction" class="btn-primary">Enregistrer</button>
                    <button type="button" onclick="closeModal('editModal')" class="btn-secondary">Annuler</button>
                </div>
            </form>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script>
        function openCancelModal(id) {
            document.getElementById('cancel_id').value = id;
            document.getElementById('cancelModal').style.display = 'flex';
        }
        
        function openEditModal(id, amount, fees) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_amount').value = amount;
            document.getElementById('edit_fees').value = fees;
            document.getElementById('editModal').style.display = 'flex';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>