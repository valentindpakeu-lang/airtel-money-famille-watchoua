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
// AJOUTER UN FORFAIT
// ============================================
if ($_POST && isset($_POST['add_forfait'])) {
    $name = trim($_POST['name']);
    $type = $_POST['type'];
    $amount = floatval($_POST['amount']);
    $data_mb = isset($_POST['data_mb']) ? intval($_POST['data_mb']) : 0;
    $call_min = isset($_POST['call_min']) ? intval($_POST['call_min']) : 0;
    $sms = isset($_POST['sms']) ? intval($_POST['sms']) : 0;
    $days = intval($_POST['days']);
    
    $stmt = $conn->prepare("INSERT INTO forfaits (name, type, amount, data_mb, call_min, sms, days) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdiiii", $name, $type, $amount, $data_mb, $call_min, $sms, $days);
    
    if ($stmt->execute()) {
        $message = "Forfait ajouté avec succès !";
    } else {
        $error = "Erreur lors de l'ajout";
    }
    $stmt->close();
}

// ============================================
// MODIFIER UN FORFAIT
// ============================================
if ($_POST && isset($_POST['edit_forfait'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $type = $_POST['type'];
    $amount = floatval($_POST['amount']);
    $data_mb = isset($_POST['data_mb']) ? intval($_POST['data_mb']) : 0;
    $call_min = isset($_POST['call_min']) ? intval($_POST['call_min']) : 0;
    $sms = isset($_POST['sms']) ? intval($_POST['sms']) : 0;
    $days = intval($_POST['days']);
    
    $stmt = $conn->prepare("UPDATE forfaits SET name=?, type=?, amount=?, data_mb=?, call_min=?, sms=?, days=? WHERE id=?");
    $stmt->bind_param("ssdiiiii", $name, $type, $amount, $data_mb, $call_min, $sms, $days, $id);
    
    if ($stmt->execute()) {
        $message = "Forfait modifié avec succès !";
    } else {
        $error = "Erreur lors de la modification";
    }
    $stmt->close();
}

// ============================================
// SUPPRIMER UN FORFAIT
// ============================================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM forfaits WHERE id = $id");
    $message = "Forfait supprimé avec succès !";
}

// ============================================
// RÉCUPÉRER LA LISTE DES FORFAITS
// ============================================
$forfaits = $conn->query("SELECT * FROM forfaits ORDER BY type, amount ASC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des forfaits - Admin Airtel Money</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: url('images/airtel2.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .container {
            max-width: 1200px;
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
        .btn-add {
            background: #28a745;
            color: white;
            padding: 8px 20px;
            border-radius: 30px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        .card {
            background: rgba(255,255,255,0.95);
            border-radius: 28px;
            padding: 25px;
            margin-bottom: 20px;
        }
        .card h2 {
            color: #1a472a;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #1a472a;
            color: white;
        }
        .btn-edit {
            background: #ffc107;
            color: #333;
            padding: 5px 12px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.7rem;
            margin-right: 5px;
            border: none;
            cursor: pointer;
            display: inline-block;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.7rem;
            display: inline-block;
        }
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
            max-width: 500px;
            width: 90%;
        }
        .modal-content h3 {
            color: #1a472a;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 25px;
        }
        .btn-save {
            background: #1a472a;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 30px;
            width: 100%;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-cancel {
            background: #6c757d;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 30px;
            width: 100%;
            cursor: pointer;
            margin-top: 10px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 30px;
            margin-bottom: 20px;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 30px;
            margin-bottom: 20px;
        }
        .type-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: bold;
        }
        .type-internet { background: #d4edda; color: #155724; }
        .type-appels { background: #d1ecf1; color: #0c5460; }
        .type-sms { background: #fff3cd; color: #856404; }
        .type-combo { background: #e2e3e5; color: #383d41; }
        .table-responsive {
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="container">
        <div class="header-actions">
            <h2><i class="fas fa-box"></i> Gestion des forfaits</h2>
            <div>
                <button onclick="openAddModal()" class="btn-add">
                    <i class="fas fa-plus"></i> Ajouter un forfait
                </button>
                <a href="admin_dashboard.php" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>
        </div>

        <?php if($message): ?>
            <div class="alert-success"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Type</th>
                            <th>Prix</th>
                            <th>Data</th>
                            <th>Appels</th>
                            <th>SMS</th>
                            <th>Validité</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($f = $forfaits->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $f['id']; ?></td>
                            <td><strong><?php echo $f['name']; ?></strong></td>
                            <td>
                                <span class="type-badge type-<?php echo $f['type']; ?>">
                                    <?php 
                                    if($f['type'] == 'internet') echo 'Internet';
                                    elseif($f['type'] == 'appels') echo 'Appels';
                                    elseif($f['type'] == 'sms') echo 'SMS';
                                    else echo 'Combo';
                                    ?>
                                </span>
                            </td>
                            <td><?php echo number_format($f['amount'], 0, ',', ' '); ?> FCFA</td>
                            <td><?php echo $f['data_mb'] ? $f['data_mb'] . ' Mo' : '-'; ?></td>
                            <td><?php echo $f['call_min'] ? $f['call_min'] . ' min' : '-'; ?></td>
                            <td><?php echo $f['sms'] ? $f['sms'] . ' SMS' : '-'; ?></td>
                            <td><?php echo $f['days']; ?> jours</td>
                            <td>
                                <button onclick="openEditModal(<?php echo htmlspecialchars(json_encode($f, JSON_UNESCAPED_UNICODE)); ?>)" class="btn-edit">
                                    <i class="fas fa-edit"></i> Modifier
                                </button>
                                <a href="?delete=<?php echo $f['id']; ?>" onclick="return confirm('Supprimer ce forfait ?')" class="btn-delete">
                                    <i class="fas fa-trash"></i> Supprimer
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL AJOUTER FORFAIT -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <h3><i class="fas fa-plus-circle"></i> Ajouter un forfait</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Nom du forfait</label>
                    <input type="text" name="name" required placeholder="Ex: Internet 3 Go">
                </div>
                <div class="form-group">
                    <label>Type</label>
                    <select name="type" id="add_type" onchange="toggleAddFields()">
                        <option value="internet">Internet</option>
                        <option value="appels">Appels</option>
                        <option value="sms">SMS</option>
                        <option value="combo">Combo</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Prix (FCFA)</label>
                    <input type="number" name="amount" required min="100">
                </div>
                <div id="add_internet_fields">
                    <div class="form-group">
                        <label>Data (Mo)</label>
                        <input type="number" name="data_mb" value="0">
                    </div>
                </div>
                <div id="add_appels_fields" style="display:none;">
                    <div class="form-group">
                        <label>Minutes d'appels</label>
                        <input type="number" name="call_min" value="0">
                    </div>
                </div>
                <div id="add_sms_fields" style="display:none;">
                    <div class="form-group">
                        <label>Nombre de SMS</label>
                        <input type="number" name="sms" value="0">
                    </div>
                </div>
                <div class="form-group">
                    <label>Validité (jours)</label>
                    <input type="number" name="days" value="30" required>
                </div>
                <button type="submit" name="add_forfait" class="btn-save">Ajouter</button>
                <button type="button" onclick="closeModal('addModal')" class="btn-cancel">Annuler</button>
            </form>
        </div>
    </div>

    <!-- MODAL MODIFIER FORFAIT -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <h3><i class="fas fa-edit"></i> Modifier le forfait</h3>
            <form method="POST">
                <input type="hidden" name="id" id="edit_id">
                <div class="form-group">
                    <label>Nom du forfait</label>
                    <input type="text" name="name" id="edit_name" required>
                </div>
                <div class="form-group">
                    <label>Type</label>
                    <select name="type" id="edit_type">
                        <option value="internet">Internet</option>
                        <option value="appels">Appels</option>
                        <option value="sms">SMS</option>
                        <option value="combo">Combo</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Prix (FCFA)</label>
                    <input type="number" name="amount" id="edit_amount" required>
                </div>
                <div class="form-group">
                    <label>Data (Mo)</label>
                    <input type="number" name="data_mb" id="edit_data_mb">
                </div>
                <div class="form-group">
                    <label>Minutes d'appels</label>
                    <input type="number" name="call_min" id="edit_call_min">
                </div>
                <div class="form-group">
                    <label>Nombre de SMS</label>
                    <input type="number" name="sms" id="edit_sms">
                </div>
                <div class="form-group">
                    <label>Validité (jours)</label>
                    <input type="number" name="days" id="edit_days" required>
                </div>
                <button type="submit" name="edit_forfait" class="btn-save">Enregistrer</button>
                <button type="button" onclick="closeModal('editModal')" class="btn-cancel">Annuler</button>
            </form>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script>
        function openAddModal() {
            document.getElementById('addModal').style.display = 'flex';
        }
        
        function openEditModal(forfait) {
            document.getElementById('edit_id').value = forfait.id;
            document.getElementById('edit_name').value = forfait.name;
            document.getElementById('edit_type').value = forfait.type;
            document.getElementById('edit_amount').value = forfait.amount;
            document.getElementById('edit_data_mb').value = forfait.data_mb || 0;
            document.getElementById('edit_call_min').value = forfait.call_min || 0;
            document.getElementById('edit_sms').value = forfait.sms || 0;
            document.getElementById('edit_days').value = forfait.days;
            document.getElementById('editModal').style.display = 'flex';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        function toggleAddFields() {
            var type = document.getElementById('add_type').value;
            document.getElementById('add_internet_fields').style.display = type == 'internet' ? 'block' : 'none';
            document.getElementById('add_appels_fields').style.display = type == 'appels' ? 'block' : 'none';
            document.getElementById('add_sms_fields').style.display = type == 'sms' ? 'block' : 'none';
        }
        
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>