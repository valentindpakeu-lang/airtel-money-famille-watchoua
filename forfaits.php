<?php
require_once 'db.php';
$page_title = "Forfaits";

$filter_type = isset($_GET['filter']) ? $_GET['filter'] : 'all';
if ($filter_type == 'all') {
    $forfaits = $conn->query("SELECT * FROM forfaits ORDER BY type, amount ASC");
} else {
    $forfaits = $conn->query("SELECT * FROM forfaits WHERE type = '$filter_type' ORDER BY amount ASC");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forfaits - Airtel Money Tchad</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .forfaits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .forfait-card {
            background: rgba(255,255,255,0.92);
            border-radius: 28px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s;
        }
        .forfait-card:hover {
            transform: translateY(-5px);
            background: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .forfait-card h3 {
            color: #1a472a;
            margin-bottom: 10px;
        }
        .forfait-card .price {
            font-size: 1.5rem;
            font-weight: bold;
            background: #1a472a;
            color: #ffd700;
            display: inline-block;
            padding: 5px 15px;
            border-radius: 30px;
            margin: 10px 0;
        }
        .forfait-card .details {
            text-align: left;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #eee;
        }
        .forfait-card .details div {
            padding: 5px 0;
            font-size: 0.85rem;
        }
        .filter-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .filter-btn {
            padding: 6px 18px;
            border-radius: 30px;
            background: rgba(255,255,255,0.9);
            color: #1a472a;
            text-decoration: none;
            font-size: 0.8rem;
        }
        .filter-btn.active, .filter-btn:hover {
            background: #ffd700;
        }
        .btn-buy {
            background: #1a472a;
            color: white;
            padding: 8px 20px;
            border-radius: 30px;
            border: none;
            cursor: pointer;
            margin-top: 10px;
            width: 100%;
            text-decoration: none;
            display: inline-block;
        }
        .btn-buy:hover {
            background: #ffd700;
            color: #1a472a;
        }
        .btn-buy a {
            color: white;
            text-decoration: none;
            display: block;
        }
        .btn-buy a:hover {
            color: #1a472a;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="container">
            <div class="form-container" style="max-width: 900px;">
                <h2><i class="fas fa-wifi"></i> Forfaits Internet, Appels & SMS</h2>
                <p class="subtitle">Choisissez votre forfait et activez-le immédiatement</p>
                
                <div class="filter-buttons">
                    <a href="?filter=all" class="filter-btn <?php echo $filter_type == 'all' ? 'active' : ''; ?>">Tous</a>
                    <a href="?filter=internet" class="filter-btn <?php echo $filter_type == 'internet' ? 'active' : ''; ?>">📶 Internet</a>
                    <a href="?filter=appels" class="filter-btn <?php echo $filter_type == 'appels' ? 'active' : ''; ?>">📞 Appels</a>
                    <a href="?filter=sms" class="filter-btn <?php echo $filter_type == 'sms' ? 'active' : ''; ?>">💬 SMS</a>
                    <a href="?filter=combo" class="filter-btn <?php echo $filter_type == 'combo' ? 'active' : ''; ?>">🎁 Combo</a>
                </div>
                
                <div class="forfaits-grid">
                    <?php while($f = $forfaits->fetch_assoc()): ?>
                    <div class="forfait-card">
                        <h3><?php echo $f['name']; ?></h3>
                        <div class="price"><?php echo formatAmount($f['amount']); ?></div>
                        <div class="details">
                            <?php if($f['data_mb'] > 0): ?>
                                <div><i class="fas fa-wifi"></i> <?php echo $f['data_mb']; ?> Mo</div>
                            <?php endif; ?>
                            <?php if($f['call_min'] > 0): ?>
                                <div><i class="fas fa-phone"></i> <?php echo $f['call_min']; ?> minutes</div>
                            <?php endif; ?>
                            <?php if($f['sms'] > 0): ?>
                                <div><i class="fas fa-envelope"></i> <?php echo $f['sms']; ?> SMS</div>
                            <?php endif; ?>
                            <div><i class="fas fa-calendar"></i> Valable <?php echo $f['days']; ?> jours</div>
                        </div>
                        <a href="achat_forfait.php?id=<?php echo $f['id']; ?>" class="btn-buy">
                            Acheter ce forfait
                        </a>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>