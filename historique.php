<?php
require_once 'db.php';
$page_title = "Historique des transactions";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique - Airtel Money Famille Watchouad</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="script.js" defer></script>
    <style>
        .filter-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .filter-bar select, .filter-bar input {
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }
        .transaction-item {
            background: rgba(255,255,255,0.9);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            transition: all 0.3s;
        }
        .transaction-item:hover {
            background: white;
            transform: translateX(5px);
        }
        .transaction-icon {
            width: 50px;
            height: 50px;
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }
        .icon-depot { background: #d4edda; color: #155724; }
        .icon-retrait { background: #f8d7da; color: #721c24; }
        .icon-transfert { background: #d1ecf1; color: #0c5460; }
        .icon-recharge { background: #fff3cd; color: #856404; }
        .icon-forfait { background: #e2e3e5; color: #383d41; }
        .icon-paiement { background: #cce5ff; color: #004085; }
        
        .transaction-info {
            flex: 2;
            margin-left: 15px;
        }
        .transaction-info h4 {
            margin-bottom: 5px;
            font-size: 0.9rem;
        }
        .transaction-info p {
            font-size: 0.7rem;
            color: #666;
        }
        .transaction-amount {
            text-align: right;
        }
        .amount-positive { color: #28a745; font-weight: bold; }
        .amount-negative { color: #dc3545; font-weight: bold; }
        .transaction-date {
            font-size: 0.7rem;
            color: #888;
        }
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }
        .pagination a {
            padding: 8px 12px;
            background: rgba(255,255,255,0.9);
            border-radius: 8px;
            text-decoration: none;
            color: #1a472a;
        }
        .pagination a:hover {
            background: #ffd700;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            background: rgba(255,255,255,0.9);
            border-radius: 12px;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="images/airtel.png" alt="Airtel Logo">
                <h1>Airtel Money Famille Watchouad</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php"><i class="fas fa-home"></i> Accueil</a></li>
                    <li><a href="depot.php"><i class="fas fa-plus-circle"></i> Dépôt</a></li>
                    <li><a href="retrait.php"><i class="fas fa-minus-circle"></i> Retrait</a></li>
                    <li><a href="transfert.php"><i class="fas fa-exchange-alt"></i> Transfert</a></li>
                    <li><a href="recharge.php"><i class="fas fa-battery-full"></i> Recharge</a></li>
                    <li><a href="forfaits.php"><i class="fas fa-wifi"></i> Forfaits</a></li>
                    <li><a href="paiement.php"><i class="fas fa-credit-card"></i> Paiement</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-btn"><i class="fas fa-ellipsis-h"></i> Plus</a>
                        <ul class="dropdown-menu">
                            <li><a href="check_balance.php"><i class="fas fa-chart-line"></i> Mon solde</a></li>
                            <li><a href="historique.php"><i class="fas fa-history"></i> Historique</a></li>
                            <li><a href="profil.php"><i class="fas fa-user"></i> Mon profil</a></li>
                            <li><a href="aide.php"><i class="fas fa-question-circle"></i> Aide</a></li>
                            <li><a href="https://chat.whatsapp.com/IzTnNREarTeLwvA5gsZ8r9" target="_blank"><i class="fab fa-whatsapp"></i> Groupe Famille</a></li>
                            <li><a href="admin.php"><i class="fas fa-user-shield"></i> Admin</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="form-container" style="max-width: 700px;">
                <h2><i class="fas fa-history"></i> Historique des transactions</h2>
                <p class="subtitle">Consultez toutes vos opérations</p>

                <!-- Formulaire de consultation -->
                <div class="info-box">
                    <form method="GET" class="filter-bar">
                        <input type="tel" name="phone" placeholder="Votre numéro" value="<?php echo isset($_GET['phone']) ? htmlspecialchars($_GET['phone']) : ''; ?>">
                        <input type="password" name="code" placeholder="Code secret" maxlength="4">
                        <select name="type">
                            <option value="">Tous les types</option>
                            <option value="depot" <?php echo (isset($_GET['type']) && $_GET['type'] == 'depot') ? 'selected' : ''; ?>>Dépôt</option>
                            <option value="retrait" <?php echo (isset($_GET['type']) && $_GET['type'] == 'retrait') ? 'selected' : ''; ?>>Retrait</option>
                            <option value="transfert" <?php echo (isset($_GET['type']) && $_GET['type'] == 'transfert') ? 'selected' : ''; ?>>Transfert</option>
                            <option value="recharge" <?php echo (isset($_GET['type']) && $_GET['type'] == 'recharge') ? 'selected' : ''; ?>>Recharge</option>
                            <option value="forfait" <?php echo (isset($_GET['type']) && $_GET['type'] == 'forfait') ? 'selected' : ''; ?>>Forfait</option>
                            <option value="paiement" <?php echo (isset($_GET['type']) && $_GET['type'] == 'paiement') ? 'selected' : ''; ?>>Paiement</option>
                        </select>
                        <button type="submit" class="btn-primary" style="padding: 8px 20px; width: auto;">🔍 Voir</button>
                    </form>
                </div>

                <?php
                // Traitement de la recherche
                $phone = isset($_GET['phone']) ? trim($_GET['phone']) : '';
                $code = isset($_GET['code']) ? trim($_GET['code']) : '';
                $type = isset($_GET['type']) ? $_GET['type'] : '';
                
                if ($phone && $code) {
                    $formattedPhone = formatPhone($phone);
                    
                    if (!$formattedPhone) {
                        echo '<div class="alert alert-error">Numéro invalide. Format: 235XXXXXXXXX</div>';
                    } elseif (!verifySecretCode($formattedPhone, $code)) {
                        echo '<div class="alert alert-error">Code secret incorrect</div>';
                    } else {
                        // Récupérer les transactions
                        $sql = "SELECT * FROM transactions WHERE phone = '$formattedPhone'";
                        if ($type) $sql .= " AND type = '$type'";
                        $sql .= " ORDER BY date DESC LIMIT 50";
                        
                        $transactions = $conn->query($sql);
                        
                        if ($transactions->num_rows > 0) {
                            echo '<h3>Vos transactions :</h3>';
                            while ($t = $transactions->fetch_assoc()) {
                                $icon_class = '';
                                $type_label = '';
                                $amount_class = '';
                                
                                switch($t['type']) {
                                    case 'depot':
                                        $icon_class = 'icon-depot';
                                        $type_label = 'Dépôt';
                                        $amount_class = 'amount-positive';
                                        $amount_display = '+' . formatAmount($t['amount']);
                                        break;
                                    case 'retrait':
                                        $icon_class = 'icon-retrait';
                                        $type_label = 'Retrait';
                                        $amount_class = 'amount-negative';
                                        $amount_display = '-' . formatAmount($t['amount']);
                                        break;
                                    case 'transfert':
                                        $icon_class = 'icon-transfert';
                                        $type_label = 'Transfert vers ' . ($t['receiver'] ?? 'inconnu');
                                        $amount_class = 'amount-negative';
                                        $amount_display = '-' . formatAmount($t['amount']);
                                        break;
                                    case 'recharge':
                                        $icon_class = 'icon-recharge';
                                        $type_label = 'Recharge crédit';
                                        $amount_class = 'amount-negative';
                                        $amount_display = '-' . formatAmount($t['amount']);
                                        break;
                                    case 'forfait':
                                        $icon_class = 'icon-forfait';
                                        $type_label = 'Achat forfait';
                                        $amount_class = 'amount-negative';
                                        $amount_display = '-' . formatAmount($t['amount']);
                                        break;
                                    case 'paiement':
                                        $icon_class = 'icon-paiement';
                                        $type_label = 'Paiement';
                                        $amount_class = 'amount-negative';
                                        $amount_display = '-' . formatAmount($t['amount']);
                                        break;
                                    default:
                                        $icon_class = 'icon-depot';
                                        $type_label = $t['type'];
                                        $amount_class = 'amount-positive';
                                        $amount_display = formatAmount($t['amount']);
                                }
                                ?>
                                <div class="transaction-item">
                                    <div class="transaction-icon <?php echo $icon_class; ?>">
                                        <i class="fas <?php 
                                            if($t['type'] == 'depot') echo 'fa-plus-circle';
                                            elseif($t['type'] == 'retrait') echo 'fa-minus-circle';
                                            elseif($t['type'] == 'transfert') echo 'fa-exchange-alt';
                                            elseif($t['type'] == 'recharge') echo 'fa-battery-full';
                                            elseif($t['type'] == 'forfait') echo 'fa-wifi';
                                            else echo 'fa-credit-card';
                                        ?>"></i>
                                    </div>
                                    <div class="transaction-info">
                                        <h4><?php echo $type_label; ?></h4>
                                        <p>Réf: <?php echo $t['reference']; ?></p>
                                        <?php if($t['description']): ?>
                                            <p><small><?php echo $t['description']; ?></small></p>
                                        <?php endif; ?>
                                        <?php if($t['fees'] > 0): ?>
                                            <p><small>Frais: <?php echo formatAmount($t['fees']); ?></small></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="transaction-amount">
                                        <div class="<?php echo $amount_class; ?>"><?php echo $amount_display; ?></div>
                                        <div class="transaction-date"><?php echo date('d/m/Y H:i', strtotime($t['date'])); ?></div>
                                    </div>
                                </div>
                                <?php
                            }
                        } else {
                            echo '<div class="no-data">';
                            echo '<i class="fas fa-inbox" style="font-size: 3rem; color: #ccc;"></i>';
                            echo '<p>Aucune transaction trouvée</p>';
                            echo '</div>';
                        }
                    }
                } else {
                    echo '<div class="no-data">';
                    echo '<i class="fas fa-search" style="font-size: 3rem; color: #ccc;"></i>';
                    echo '<p>Entrez votre numéro et code secret pour voir vos transactions</p>';
                    echo '<p><small>Code secret par défaut: 1234</small></p>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Airtel Money Tchad</p>
            <div class="footer-whatsapp">
                <i class="fab fa-whatsapp"></i> 
                <span>Rejoignez notre groupe familial :</span>
                <a href="https://chat.whatsapp.com/IzTnNREarTeLwvA5gsZ8r9" target="_blank" class="btn-whatsapp">
                    FAMILLE WATCHOUA
                </a>
            </div>
        </div>
    </footer>

    <a href="https://chat.whatsapp.com/IzTnNREarTeLwvA5gsZ8r9" target="_blank" class="whatsapp-float">
        <i class="fab fa-whatsapp"></i> 
        <span>Groupe Famille Watchoua</span>
    </a>
</body>
</html>