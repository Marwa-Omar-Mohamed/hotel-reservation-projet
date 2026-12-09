
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: acceuil_admin.php");
    exit();
}

$conn = new mysqli(
"localhost", 
    "root", 
    "", 
    "hotel_reservation"
);
if ($conn->connect_error) die("Erreur connexion : " . $conn->connect_error);

$message = "";
$chambre_edit = null;

if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    $conn->query("DELETE FROM chambre WHERE id_chambre = $id");
    header("Location: chambres_admin.php");
    exit();
}

if (isset($_GET['modifier'])) {
    $id = intval($_GET['modifier']);
    $stmt = $conn->prepare("SELECT * FROM chambre WHERE id_chambre = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $chambre_edit = $stmt->get_result()->fetch_assoc();
}

if (isset($_POST['enregistrer'])) {
    $id          = intval($_POST['id_chambre']);
    $numero      = trim($_POST['numero']);
    $type        = trim($_POST['type_chambre']);
    $capacite    = intval($_POST['capacite']);
    $prix        = floatval($_POST['prix_nuit']);
    $etage       = intval($_POST['etage']);
    $statut      = $_POST['statut'];
    $description = trim($_POST['description']);

    $stmt = $conn->prepare("UPDATE chambre SET numero=?, type_chambre=?, capacite=?, prix_nuit=?, etage=?, statut=?, description=? WHERE id_chambre=?");
    $stmt->bind_param("ssidissi", $numero, $type, $capacite, $prix, $etage, $statut, $description, $id);
    if ($stmt->execute()) {
        $message = "✅ Chambre modifiée avec succès !";
        $chambre_edit = null;
    } else {
        $message = "❌ Erreur lors de la modification.";
    }
}

if (isset($_POST['ajouter'])) {
    $numero      = trim($_POST['numero']);
    $type        = trim($_POST['type_chambre']);
    $capacite    = intval($_POST['capacite']);
    $prix        = floatval($_POST['prix_nuit']);
    $etage       = intval($_POST['etage']);
    $statut      = $_POST['statut'];
    $description = trim($_POST['description']);

    $stmt = $conn->prepare("INSERT INTO chambre (numero, type_chambre, capacite, prix_nuit, etage, statut, description) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param("ssidiss", $numero, $type, $capacite, $prix, $etage, $statut, $description);
    if ($stmt->execute()) {
        $message = "✅ Chambre ajoutée avec succès !";
    } else {
        $message = "❌ Erreur lors de l'ajout.";
    }
}

$chambres = $conn->query("SELECT * FROM chambre ORDER BY etage, numero");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mariva Suites — Chambres</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Jost:wght@300;400&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
        :root { --cream:#f5f0e8; --green:#2d4a3e; --gold:#c9a96e; --dark:#1a1a1a; --text:#3d3d3d; }

        body { font-family:'Jost',sans-serif; background:var(--cream); color:var(--text); min-height:100vh; display:flex; flex-direction:column; }

        nav { display:flex; align-items:center; justify-content:space-between; padding:20px 60px; background:var(--dark); border-bottom:2px solid var(--gold); }
        .nav-left { display:flex; align-items:center; gap:16px; }
        .nav-logo { font-family:'Cormorant Garamond',serif; font-size:24px; font-weight:600; color:white; text-decoration:none; }
        .badge { background:var(--gold); color:var(--dark); font-size:11px; font-weight:700; padding:3px 10px; border-radius:20px; letter-spacing:1px; text-transform:uppercase; }
        .nav-right { display:flex; align-items:center; gap:16px; }
        .nav-back { color:white; text-decoration:none; font-size:13px; opacity:.8; }
        .nav-back:hover { opacity:1; color:var(--gold); }
        .btn-logout { background:transparent; border:1px solid var(--gold); color:var(--gold); padding:8px 18px; border-radius:4px; cursor:pointer; font-family:'Jost',sans-serif; font-size:13px; transition:all .3s; }
        .btn-logout:hover { background:var(--gold); color:var(--dark); }

        .page-header { background:var(--dark); color:white; padding:40px 60px 50px; }
        .page-header p { font-size:12px; letter-spacing:2px; text-transform:uppercase; color:var(--gold); margin-bottom:8px; }
        .page-header h1 { font-family:'Cormorant Garamond',serif; font-size:38px; }

        .content { padding:50px 60px; flex-grow:1; display:flex; flex-direction:column; gap:40px; }

        .form-card { background:white; border-radius:10px; padding:36px; box-shadow:0 2px 16px rgba(0,0,0,.07); }
        .form-card h2 { font-family:'Cormorant Garamond',serif; font-size:26px; color:var(--dark); margin-bottom:24px; }

        .form-card.modifier-mode { border-left: 4px solid var(--gold); }
        .form-card.modifier-mode h2 { color: var(--gold); }

        .form-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; }
        .champ { display:flex; flex-direction:column; gap:6px; }
        .champ.full { grid-column:1/-1; }
        .champ label { font-size:12px; text-transform:uppercase; letter-spacing:1px; color:var(--gold); }
        .champ input, .champ select, .champ textarea { padding:10px 14px; border:1px solid #e0d8cc; border-radius:6px; font-family:'Jost',sans-serif; font-size:14px; outline:none; background:#faf7f2; transition:border .3s; }
        .champ input:focus, .champ select:focus, .champ textarea:focus { border-color:var(--green); background:white; }
        .champ textarea { resize:vertical; min-height:80px; }

        .btn-row { display:flex; gap:12px; margin-top:20px; }
        .btn-ajouter { background:var(--green); color:white; border:none; padding:12px 30px; border-radius:6px; font-family:'Jost',sans-serif; font-size:14px; cursor:pointer; transition:background .3s; }
        .btn-ajouter:hover { background:var(--gold); color:var(--dark); }
        .btn-annuler { background:transparent; color:var(--text); border:1px solid #e0d8cc; padding:12px 24px; border-radius:6px; font-family:'Jost',sans-serif; font-size:14px; cursor:pointer; text-decoration:none; transition:all .3s; }
        .btn-annuler:hover { border-color:#999; }

        .message-ok  { background:#e6f4ea; color:#2d6a4f; border:1px solid #b7dfca; border-radius:6px; padding:12px 16px; margin-bottom:20px; font-size:14px; }
        .message-err { background:#fdecea; color:#c0392b; border:1px solid #f5c6cb; border-radius:6px; padding:12px 16px; margin-bottom:20px; font-size:14px; }

        .table-wrapper { background:white; border-radius:10px; box-shadow:0 2px 16px rgba(0,0,0,.07); overflow:hidden; }
        table { width:100%; border-collapse:collapse; }
        thead { background:var(--green); color:white; }
        thead th { padding:16px 20px; text-align:left; font-size:12px; font-weight:400; letter-spacing:1px; text-transform:uppercase; }
        tbody tr { border-bottom:1px solid #f0ebe0; transition:background .2s; }
        tbody tr:last-child { border-bottom:none; }
        tbody tr:hover { background:#faf7f2; }
        tbody td { padding:14px 20px; font-size:14px; }

        .badge-dispo       { background:#e6f4ea; color:#2d6a4f; padding:4px 10px; border-radius:20px; font-size:12px; }
        .badge-occupee     { background:#fdecea; color:#c0392b; padding:4px 10px; border-radius:20px; font-size:12px; }
        .badge-maintenance { background:#fff8e1; color:#b8860b; padding:4px 10px; border-radius:20px; font-size:12px; }

        .actions { display:flex; gap:8px; }
        .btn-modifier  { background:#fff8e1; color:#b8860b; border:1px solid #f0d080; padding:5px 12px; border-radius:4px; font-size:12px; text-decoration:none; transition:all .3s; }
        .btn-modifier:hover  { background:#b8860b; color:white; }
        .btn-supprimer { background:#fdecea; color:#c0392b; border:1px solid #f5c6cb; padding:5px 12px; border-radius:4px; font-size:12px; text-decoration:none; transition:all .3s; }
        .btn-supprimer:hover { background:#c0392b; color:white; }

        footer { background:var(--dark); color:rgba(255,255,255,.4); text-align:center; padding:24px; font-size:13px; }

        @media(max-width:768px) { nav,.page-header,.content { padding-left:20px; padding-right:20px; } .form-grid { grid-template-columns:1fr; } }
    </style>
</head>
<body>

    <nav>
        <div class="nav-left">
            <a href="index.html" class="nav-logo">Mariva Suites</a>
            <span class="badge">Admin</span>
        </div>
        <div class="nav-right">
            <a href="admin_dashboard.php" class="nav-back">← Dashboard</a>
            <form action="logout.php" method="post" style="margin:0;">
                <button type="submit" class="btn-logout">Déconnexion</button>
            </form>
        </div>
    </nav>

    <div class="page-header">
        <p>Administration</p>
        <h1>🛏️ Gestion des Chambres</h1>
    </div>

    <div class="content">

        <?php if (!empty($message)): ?>
            <div class="<?= str_starts_with($message,'✅') ? 'message-ok' : 'message-err' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <!-- Formulaire ajout OU modification -->
        <div class="form-card <?= $chambre_edit ? 'modifier-mode' : '' ?>">
            <h2><?= $chambre_edit ? '✏️ Modifier la chambre #' . $chambre_edit['id_chambre'] : 'Ajouter une chambre' ?></h2>

            <form method="POST">
                <?php if ($chambre_edit): ?>
                    <input type="hidden" name="id_chambre" value="<?= $chambre_edit['id_chambre'] ?>">
                <?php endif; ?>

                <div class="form-grid">
                    <div class="champ">
                        <label>Numéro</label>
                        <input type="text" name="numero" placeholder="101"
                               value="<?= $chambre_edit ? htmlspecialchars($chambre_edit['numero']) : '' ?>" required>
                    </div>
                    <div class="champ">
                        <label>Type</label>
                        <select name="type_chambre" required>
                            <option value="">-- Choisir --</option>
                            <?php foreach(['Simple','Deluxe','Junior Suite','Executive Suite','Penthouse'] as $t): ?>
                                <option <?= ($chambre_edit && $chambre_edit['type_chambre'] === $t) ? 'selected' : '' ?>>
                                    <?= $t ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="champ">
                        <label>Capacité</label>
                        <input type="number" name="capacite" min="1" max="10" placeholder="2"
                               value="<?= $chambre_edit ? $chambre_edit['capacite'] : '' ?>" required>
                    </div>
                    <div class="champ">
                        <label>Prix / nuit (FDJ)</label>
                        <input type="number" name="prix_nuit" step="0.01" placeholder="32000"
                               value="<?= $chambre_edit ? $chambre_edit['prix_nuit'] : '' ?>" required>
                    </div>
                    <div class="champ">
                        <label>Étage</label>
                        <input type="number" name="etage" min="0" placeholder="1"
                               value="<?= $chambre_edit ? $chambre_edit['etage'] : '' ?>" required>
                    </div>
                    <div class="champ">
                        <label>Statut</label>
                        <select name="statut" required>
                            <?php foreach(['disponible','occupée','maintenance'] as $st): ?>
                                <option value="<?= $st ?>" <?= ($chambre_edit && $chambre_edit['statut'] === $st) ? 'selected' : '' ?>>
                                    <?= ucfirst($st) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="champ full">
                        <label>Description</label>
                        <textarea name="description" placeholder="Description de la chambre..."><?= $chambre_edit ? htmlspecialchars($chambre_edit['description']) : '' ?></textarea>
                    </div>
                </div>

                <div class="btn-row">
                    <?php if ($chambre_edit): ?>
                        <button type="submit" name="enregistrer" class="btn-ajouter">💾 Enregistrer</button>
                        <a href="chambres_admin.php" class="btn-annuler">Annuler</a>
                    <?php else: ?>
                        <button type="submit" name="ajouter" class="btn-ajouter">+ Ajouter la chambre</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Tableau -->
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Numéro</th>
                        <th>Type</th>
                        <th>Capacité</th>
                        <th>Prix/nuit</th>
                        <th>Étage</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($ch = $chambres->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= $ch['id_chambre'] ?></td>
                        <td><?= htmlspecialchars($ch['numero']) ?></td>
                        <td><?= htmlspecialchars($ch['type_chambre']) ?></td>
                        <td><?= $ch['capacite'] ?> pers.</td>
                        <td><?= number_format($ch['prix_nuit'] / 178, 2) ?> $</td>
                        <td>Étage <?= $ch['etage'] ?></td>
                        <td>
                            <?php
                                $s  = $ch['statut'];
                                $cl = match($s) {
                                    'disponible'  => 'badge-dispo',
                                    'occupée'     => 'badge-occupee',
                                    'maintenance' => 'badge-maintenance',
                                    default       => 'badge-dispo'
                                };
                            ?>
                            <span class="<?= $cl ?>"><?= htmlspecialchars($s) ?></span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="chambres_admin.php?modifier=<?= $ch['id_chambre'] ?>"
                                   class="btn-modifier">✏️ Modifier</a>
                                <a href="chambres_admin.php?supprimer=<?= $ch['id_chambre'] ?>"
                                   class="btn-supprimer"
                                   onclick="return confirm('Supprimer cette chambre ?')">🗑 Supprimer</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>

    <footer>&copy; 2026 Mariva Suites — Panneau d'administration</footer>

</body>
</html>
<?php $conn->close(); ?>