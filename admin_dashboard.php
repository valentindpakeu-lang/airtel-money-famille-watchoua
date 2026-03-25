<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: admin.php');
    exit;
}

// Déconnexion
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Statistiques
$total_users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$total_transactions = $conn->query("SELECT COUNT(*) as total FROM transactions")->fetch_assoc()['total'];
$total_amount = $conn->query("SELECT SUM(amount) as total FROM transactions")->fetch_assoc()['total'];
$users = $conn->query("SELECT * FROM users ORDER BY id DESC LIMIT 10");
$transactions = $conn->query("SELECT * FROM transactions ORDER BY id DESC LIMIT 20");
$forfaits = $conn->query("SELECT * FROM forfaits ORDER BY type");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Airtel Money Tchad</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .dashboard-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: rgba(255,255,255,0.95);
            padding: 15px 25px;
            border-radius: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            backdrop-filter: blur(5px);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: rgba(255,255,255,0.95);
            padding: 20px;
            border-radius: 24px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            backdrop-filter: blur(5px);
        }
        .stat-card h3 {
            font-size: 0.8rem;
            color: #666;
            margin-bottom: 8px;
        }
        .stat-card .value {
            font-size: 1.8rem;
            font-weight: bold;
            color: #1a472a;
        }
        .section {
            background: rgba(255,255,255,0.95);
            border-radius: 24px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            backdrop-filter: blur(5px);
        }
        .section h3 {
            margin-bottom: 15px;
            color: #1a472a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: rgba(26, 71, 42, 0.9);
            color: white;
        }
        .btn-logout {
            background: #dc3545;
            color: white;
            padding: 8px 20px;
            border-radius: 30px;
            text-decoration: none;
        }
        .btn-logout:hover {
            background: #c82333;
        }
        .forfait-item {
            display: inline-block;
            background: #e8f5e9;
            padding: 5px 12px;
            border-radius: 20px;
            margin: 3px;
            font-size: 0.7rem;
        }
        .btn-forfait {
            display: inline-block;
            padding: 8px 20px;
            background: #1a472a;
            color: white;
            border-radius: 30px;
            text-decoration: none;
            margin-top: 15px;
        }
        .btn-forfait:hover {
            background: #0e2a1a;
        }
        .table-responsive {
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <h2><i class="fas fa-chart-line"></i> Tableau de bord</h2>
            <a href="?logout=1" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3><i class="fas fa-users"></i> Utilisateurs</h3>
                <div class="value"><?php echo $total_users; ?></div>
            </div>
            <div class="stat-card">
                <h3><i class="fas fa-exchange-alt"></i> Transactions</h3>
                <div class="value"><?php echo $total_transactions; ?></div>
            </div>
            <div class="stat-card">
                <h3><i class="fas fa-money-bill-wave"></i> Volume total</h3>
                <div class="value"><?php echo number_format($total_amount, 0, ',', ' '); ?> FCFA</div>
            </div>
        </div>

        <div class="section">
            <h3><i class="fas fa-users"></i> Derniers clients</h3>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Téléphone</th>
                            <th>Nom</th>
                            <th>Solde</th>
                            <th>Code secret</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($u = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $u['id']; ?></td>
                            <td><?php echo $u['phone']; ?></td>
                            <td><?php echo $u['name'] ?? '-'; ?></td>
                            <td><?php echo number_format($u['balance'], 0, ',', ' '); ?> FCFA</td>
                            <td><?php echo $u['secret_code']; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($u['date'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section">
            <h3><i class="fas fa-list"></i> Dernières transactions</h3>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Référence</th>
                            <th>Téléphone</th>
                            <th>Montant</th>
                            <th>Frais</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($t = $transactions->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $t['type']; ?></td>
                            <td><?php echo $t['reference']; ?></td>
                            <td><?php echo $t['phone']; ?></td>
                            <td><?php echo number_format($t['amount'], 0, ',', ' '); ?> FCFA</td>
                            <td><?php echo number_format($t['fees'], 0, ',', ' '); ?> FCFA</td>
                            <td><?php echo date('d/m/Y H:i', strtotime($t['date'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section">
            <h3><i class="fas fa-box"></i> Forfaits disponibles</h3>
            <?php while($f = $forfaits->fetch_assoc()): ?>
                <span class="forfait-item">
                    <?php echo $f['name']; ?> (<?php echo number_format($f['amount'], 0, ',', ' '); ?> FCFA)
                </span>
            <?php endwhile; ?>
            <div>
                <a href="admin_transactions.php" class="btn-forfait">
                <i class="fas fa-exchange-alt"></i> Gérer les transactions
                </a>
                <a href="admin_forfaits.php" class="btn-forfait">
                    <i class="fas fa-edit"></i> Gérer les forfaits
                </a>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>