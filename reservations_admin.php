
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

// ── Changer le statut ──
if (isset($_POST['changer_statut'])) {
    $id     = intval($_POST['id_reservation']);
    $statut = $_POST['nouveau_statut'];
    $stmt   = $conn->prepare("UPDATE reservation SET statut=? WHERE id_reservation=?");
    $stmt->bind_param("si", $statut, $id);
    $stmt->execute();
    header("Location: reservations_admin.php");
    exit();
}

// ── Suppression ──
if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    $conn->query("DELETE FROM reservation WHERE id_reservation = $id");
    header("Location: reservations_admin.php");
    exit();
}

$reservations = $conn->query("
    SELECT r.*, 
           c.nom, c.prenom, c.email,
           ch.numero, ch.type_chambre, ch.prix_nuit
    FROM reservation r
    JOIN client c ON r.id_client = c.id_client
    JOIN chambre ch ON r.id_chambre = ch.id_chambre
    ORDER BY r.date_reservation DESC
");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mariva Suites — Réservations</title>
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

        .content { padding:50px 60px; flex-grow:1; }

        .table-wrapper { background:white; border-radius:10px; box-shadow:0 2px 16px rgba(0,0,0,.07); overflow:auto; }
        table { width:100%; border-collapse:collapse; min-width:900px; }
        thead { background:var(--green); color:white; }
        thead th { padding:16px 20px; text-align:left; font-size:12px; font-weight:400; letter-spacing:1px; text-transform:uppercase; }
        tbody tr { border-bottom:1px solid #f0ebe0; transition:background .2s; }
        tbody tr:last-child { border-bottom:none; }
        tbody tr:hover { background:#faf7f2; }
        tbody td { padding:14px 20px; font-size:13px; vertical-align:middle; }

        .badge-statut { display:inline-block; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600; }
        .badge-confirmee  { background:#e6f4ea; color:#2d6a4f; }
        .badge-en_attente { background:#fff8e1; color:#b8860b; }
        .badge-annulee    { background:#fdecea; color:#c0392b; }

        .form-statut { display:flex; gap:6px; align-items:center; }
        .form-statut select { padding:5px 8px; border:1px solid #e0d8cc; border-radius:4px; font-family:'Jost',sans-serif; font-size:12px; background:#faf7f2; outline:none; }
        .btn-changer { background:var(--green); color:white; border:none; padding:5px 10px; border-radius:4px; font-size:12px; cursor:pointer; transition:background .3s; }
        .btn-changer:hover { background:var(--gold); color:var(--dark); }

        .btn-supprimer { background:#fdecea; color:#c0392b; border:1px solid #f5c6cb; padding:5px 12px; border-radius:4px; font-size:12px; text-decoration:none; transition:all .3s; }
        .btn-supprimer:hover { background:#c0392b; color:white; }

        footer { background:var(--dark); color:rgba(255,255,255,.4); text-align:center; padding:24px; font-size:13px; }

        @media(max-width:768px) { nav,.page-header,.content { padding-left:20px; padding-right:20px; } }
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
        <h1>📋 Gestion des Réservations</h1>
    </div>

    <div class="content">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Chambre</th>
                        <th>Arrivée</th>
                        <th>Départ</th>
                        <th>Pers.</th>
                        <th>Prix/nuit</th>
                        <th>Statut</th>
                        <th>Changer statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($r = $reservations->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= $r['id_reservation'] ?></td>
                        <td>
                            <?= htmlspecialchars($r['prenom'] . ' ' . $r['nom']) ?><br>
                            <small style="opacity:.6"><?= htmlspecialchars($r['email']) ?></small>
                        </td>
                        <td>
                            N°<?= htmlspecialchars($r['numero']) ?><br>
                            <small style="opacity:.6"><?= htmlspecialchars($r['type_chambre']) ?></small>
                        </td>
                        <td><?= date('d/m/Y', strtotime($r['date_arrivee'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($r['date_depart'])) ?></td>
                        <td><?= $r['nb_personnes'] ?></td>
                        <td><?= number_format($r['prix_nuit'] / 178, 2) ?> $</td>
                        <td>
                            <?php
                                $s  = $r['statut'];
                                $cl = match($s) {
                                    'confirmée'  => 'badge-confirmee',
                                    'en attente' => 'badge-en_attente',
                                    'annulée'    => 'badge-annulee',
                                    default      => 'badge-en_attente'
                                };
                            ?>
                            <span class="badge-statut <?= $cl ?>"><?= htmlspecialchars($s) ?></span>
                        </td>
                        <td>
                            <form method="POST" class="form-statut">
                                <input type="hidden" name="id_reservation" value="<?= $r['id_reservation'] ?>">
                                <select name="nouveau_statut">
                                    <option value="en attente"  <?= $s=='en attente'  ? 'selected':'' ?>>En attente</option>
                                    <option value="confirmée"   <?= $s=='confirmée'   ? 'selected':'' ?>>Confirmée</option>
                                    <option value="annulée"     <?= $s=='annulée'     ? 'selected':'' ?>>Annulée</option>
                                </select>
                                <button type="submit" name="changer_statut" class="btn-changer">✓</button>
                            </form>
                        </td>
                        <td>
                            <a href="reservations_admin.php?supprimer=<?= $r['id_reservation'] ?>"
                               class="btn-supprimer"
                               onclick="return confirm('Supprimer cette réservation ?')">
                                🗑
                            </a>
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
