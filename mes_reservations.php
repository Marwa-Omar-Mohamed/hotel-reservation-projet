
<?php
session_start();

if (!isset($_SESSION['id_client'])) {
    header("Location: acceuil.html");
    exit();
}

$conn = new mysqli(
    "localhost", 
    "root", 
    "", 
    "hotel_reservation"
);
if ($conn->connect_error) die("Erreur connexion : " . $conn->connect_error);

define('TAUX_FDJ_USD', 178);

$id_client = $_SESSION['id_client'];

$stmt = $conn->prepare("
    SELECT r.id_reservation, r.date_arrivee, r.date_depart, r.nb_personnes,
           r.statut, r.observations, r.date_reservation,
           c.numero, c.type_chambre, c.prix_nuit
    FROM reservation r
    JOIN chambre c ON r.id_chambre = c.id_chambre
    WHERE r.id_client = ?
    ORDER BY r.date_reservation DESC
");
$stmt->bind_param("i", $id_client);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mariva Suites — Mes Réservations</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Jost:wght@300;400&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --cream: #f5f0e8;
            --green: #2d4a3e;
            --gold:  #c9a96e;
            --dark:  #1a1a1a;
            --text:  #3d3d3d;
        }

        body {
            font-family: 'Jost', sans-serif;
            background: var(--cream);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 60px;
            background: var(--green);
            color: white;
        }

        .nav-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 24px;
            font-weight: 600;
            color: white;
            text-decoration: none;
        }

        .nav-right { display: flex; align-items: center; gap: 20px; }

        .nav-back {
            color: white;
            text-decoration: none;
            font-size: 13px;
            opacity: .8;
            transition: opacity .3s;
        }
        .nav-back:hover { opacity: 1; color: var(--gold); }

        .btn-logout {
            background: transparent;
            border: 1px solid var(--gold);
            color: var(--gold);
            padding: 8px 18px;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Jost', sans-serif;
            font-size: 13px;
            transition: all .3s;
        }
        .btn-logout:hover { background: var(--gold); color: var(--dark); }

        .page-header {
            background: var(--green);
            color: white;
            padding: 40px 60px 50px;
        }

        .page-header p {
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 8px;
        }

        .page-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 38px;
        }

        .content {
            padding: 50px 60px;
            flex-grow: 1;
        }

        .table-wrapper {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 16px rgba(0,0,0,.07);
            overflow: hidden;
        }

        table { width: 100%; border-collapse: collapse; }

        thead { background: var(--green); color: white; }

        thead th {
            padding: 16px 20px;
            text-align: left;
            font-size: 13px;
            font-weight: 400;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        tbody tr { border-bottom: 1px solid #f0ebe0; transition: background .2s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #faf7f2; }
        tbody td { padding: 16px 20px; font-size: 14px; }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-confirmee  { background: #e6f4ea; color: #2d6a4f; }
        .badge-en_attente { background: #fff8e1; color: #b8860b; }
        .badge-annulee    { background: #fdecea; color: #c0392b; }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text);
            opacity: .6;
        }

        .empty-state .emoji { font-size: 48px; margin-bottom: 16px; }
        .empty-state p { font-size: 15px; }

        .btn-reserver {
            display: inline-block;
            margin-top: 20px;
            background: var(--green);
            color: white;
            padding: 12px 28px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            transition: background .3s;
        }
        .btn-reserver:hover { background: var(--gold); color: var(--dark); }

        footer {
            background: var(--dark);
            color: white;
            text-align: center;
            padding: 24px;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            nav, .page-header, .content { padding-left: 20px; padding-right: 20px; }
            table { font-size: 12px; }
            thead th, tbody td { padding: 12px 10px; }
        }
    </style>
</head>
<body>

    <nav>
        <a href="index.html" class="nav-logo">Mariva Suites</a>
        <div class="nav-right">
            <a href="dashboard.php" class="nav-back">← Retour au dashboard</a>
            <form action="logout.php" method="post" style="margin:0;">
                <button type="submit" class="btn-logout">Déconnexion</button>
            </form>
        </div>
    </nav>

    <div class="page-header">
        <p>Espace client</p>
        <h1>📋 Mes Réservations</h1>
    </div>

    <div class="content">

        <?php if ($result->num_rows > 0): ?>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Chambre</th>
                        <th>Type</th>
                        <th>Arrivée</th>
                        <th>Départ</th>
                        <th>Personnes</th>
                        <th>Prix/nuit</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= $row['id_reservation'] ?></td>
                        <td>Chambre <?= htmlspecialchars($row['numero']) ?></td>
                        <td><?= htmlspecialchars($row['type_chambre']) ?></td>
                        <td><?= date('d/m/Y', strtotime($row['date_arrivee'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($row['date_depart'])) ?></td>
                        <td><?= $row['nb_personnes'] ?> pers.</td>
                        <td><?= number_format($row['prix_nuit'] / TAUX_FDJ_USD, 2) ?> $</td>
                        <td>
                            <?php
                                $statut = $row['statut'];
                                $classe = match($statut) {
                                    'confirmée'  => 'badge-confirmee',
                                    'en attente' => 'badge-en_attente',
                                    'annulée'    => 'badge-annulee',
                                    default      => 'badge-en_attente'
                                };
                            ?>
                            <span class="badge <?= $classe ?>"><?= htmlspecialchars($statut) ?></span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <?php else: ?>

        <div class="empty-state">
            <div class="emoji">🛎️</div>
            <p>Vous n'avez aucune réservation pour le moment.</p>
            <a href="chambres.php" class="btn-reserver">Réserver une chambre</a>
        </div>

        <?php endif; ?>

    </div>

    <footer>
        &copy; 2026 Mariva Suites — Tous droits réservés.
    </footer>

</body>
</html>
<?php $conn->close(); ?>