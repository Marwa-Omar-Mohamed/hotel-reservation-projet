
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

// ── Suppression ──
if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    $conn->query("DELETE FROM client WHERE id_client = $id");
    header("Location: clients_admin.php");
    exit();
}

// ── Liste des clients ──
$clients = $conn->query("SELECT * FROM client ORDER BY date_inscription DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mariva Suites — Clients</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Jost:wght@300;400&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --cream:#f5f0e8; --green:#2d4a3e; --gold:#c9a96e; --dark:#1a1a1a; --text:#3d3d3d; }

        body { font-family:'Jost',sans-serif; background:var(--cream); color:var(--text); min-height:100vh; display:flex; flex-direction:column; }

        nav { display:flex; align-items:center; justify-content:space-between; padding:20px 60px; background:var(--dark); border-bottom:2px solid var(--gold); }
        .nav-left { display:flex; align-items:center; gap:16px; }
        .nav-logo { font-family:'Cormorant Garamond',serif; font-size:24px; font-weight:600; color:white; text-decoration:none; }
        .badge { background:var(--gold); color:var(--dark); font-size:11px; font-weight:700; padding:3px 10px; border-radius:20px; letter-spacing:1px; text-transform:uppercase; }
        .nav-right { display:flex; align-items:center; gap:16px; }
        .nav-back { color:white; text-decoration:none; font-size:13px; opacity:.8; transition:opacity .3s; }
        .nav-back:hover { opacity:1; color:var(--gold); }
        .btn-logout { background:transparent; border:1px solid var(--gold); color:var(--gold); padding:8px 18px; border-radius:4px; cursor:pointer; font-family:'Jost',sans-serif; font-size:13px; transition:all .3s; }
        .btn-logout:hover { background:var(--gold); color:var(--dark); }

        .page-header { background:var(--dark); color:white; padding:40px 60px 50px; }
        .page-header p { font-size:12px; letter-spacing:2px; text-transform:uppercase; color:var(--gold); margin-bottom:8px; }
        .page-header h1 { font-family:'Cormorant Garamond',serif; font-size:38px; }

        .content { padding:50px 60px; flex-grow:1; }

        .table-wrapper { background:white; border-radius:10px; box-shadow:0 2px 16px rgba(0,0,0,.07); overflow:hidden; }

        table { width:100%; border-collapse:collapse; }
        thead { background:var(--green); color:white; }
        thead th { padding:16px 20px; text-align:left; font-size:12px; font-weight:400; letter-spacing:1px; text-transform:uppercase; }
        tbody tr { border-bottom:1px solid #f0ebe0; transition:background .2s; }
        tbody tr:last-child { border-bottom:none; }
        tbody tr:hover { background:#faf7f2; }
        tbody td { padding:14px 20px; font-size:14px; }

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
        <h1>👥 Gestion des Clients</h1>
    </div>

    <div class="content">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom complet</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Adresse</th>
                        <th>Inscription</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($c = $clients->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= $c['id_client'] ?></td>
                        <td><?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?></td>
                        <td><?= htmlspecialchars($c['email']) ?></td>
                        <td><?= htmlspecialchars($c['telephone']) ?></td>
                        <td><?= htmlspecialchars($c['adresse']) ?></td>
                        <td><?= date('d/m/Y', strtotime($c['date_inscription'])) ?></td>
                        <td>
                            <a href="clients_admin.php?supprimer=<?= $c['id_client'] ?>"
                               class="btn-supprimer"
                               onclick="return confirm('Supprimer ce client ?')">
                                🗑 Supprimer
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