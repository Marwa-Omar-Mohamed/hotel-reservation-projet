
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

$result = $conn->query("SELECT * FROM chambre ORDER BY prix_nuit ASC");

$images = [
    1 => 'télécharger.webp',
    2 => 'ch1.webp',
    3 => 'ch2.webp',
    4 => 'ch3.webp'
];

$image_defaut = 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80';

define('TAUX_FDJ_USD', 178);
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mariva Suites — Nos Chambres</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Jost:wght@300;400&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
        :root { --cream:#f5f0e8; --green:#2d4a3e; --gold:#c9a96e; --dark:#1a1a1a; --text:#3d3d3d; }

        body { font-family:'Jost',sans-serif; background:var(--cream); color:var(--text); min-height:100vh; display:flex; flex-direction:column; }

        nav { display:flex; align-items:center; justify-content:space-between; padding:20px 60px; background:var(--green); }
        .nav-logo { font-family:'Cormorant Garamond',serif; font-size:24px; font-weight:600; color:white; text-decoration:none; }
        .nav-right { display:flex; align-items:center; gap:20px; }
        .nav-user { font-size:14px; color:rgba(255,255,255,.8); }
        .nav-user span { color:var(--gold); font-weight:600; }
        .nav-back { color:white; text-decoration:none; font-size:13px; opacity:.8; transition:opacity .3s; }
        .nav-back:hover { opacity:1; color:var(--gold); }
        .btn-logout { background:transparent; border:1px solid var(--gold); color:var(--gold); padding:8px 18px; border-radius:4px; cursor:pointer; font-family:'Jost',sans-serif; font-size:13px; transition:all .3s; }
        .btn-logout:hover { background:var(--gold); color:var(--dark); }

        .page-header {
            background: url('https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=1800&q=85') center/cover no-repeat;
            position:relative;
            padding:70px 60px;
            color:white;
        }
        .page-header::after { content:""; position:absolute; inset:0; background:rgba(0,0,0,.55); }
        .page-header-content { position:relative; z-index:1; }
        .page-header-content p { font-size:12px; letter-spacing:2px; text-transform:uppercase; color:var(--gold); margin-bottom:8px; }
        .page-header-content h1 { font-family:'Cormorant Garamond',serif; font-size:42px; }

        .content { padding:60px; flex-grow:1; }

        .section-label { font-size:12px; letter-spacing:2px; text-transform:uppercase; color:var(--gold); margin-bottom:8px; }
        .section-title { font-family:'Cormorant Garamond',serif; font-size:32px; color:var(--dark); margin-bottom:36px; }

        .chambres-grid {
            display:grid;
            grid-template-columns:repeat(auto-fill, minmax(300px, 1fr));
            gap:28px;
        }

        .chambre-card {
            background:white;
            border-radius:10px;
            overflow:hidden;
            box-shadow:0 2px 16px rgba(0,0,0,.07);
            transition:transform .3s, box-shadow .3s;
            display:flex;
            flex-direction:column;
        }
        .chambre-card:hover { transform:translateY(-4px); box-shadow:0 8px 28px rgba(0,0,0,.12); }

        .chambre-img {
            width:100%;
            height:200px;
            object-fit:cover;
            border-bottom:3px solid var(--green);
        }

        .chambre-body { padding:24px; flex-grow:1; display:flex; flex-direction:column; gap:10px; }

        .chambre-type {
            font-size:11px;
            text-transform:uppercase;
            letter-spacing:1px;
            color:var(--gold);
        }

        .chambre-titre {
            font-family:'Cormorant Garamond',serif;
            font-size:22px;
            color:var(--dark);
        }

        .chambre-infos { display:flex; gap:16px; font-size:13px; opacity:.7; margin-top:4px; }

        .chambre-prix {
            font-family:'Cormorant Garamond',serif;
            font-size:26px;
            color:var(--green);
            margin-top:auto;
            padding-top:12px;
            border-top:1px solid #f0ebe0;
        }

        .chambre-prix span { font-size:13px; font-family:'Jost',sans-serif; opacity:.6; }

        .btn-reserver {
            width:100%;
            padding:12px;
            background:var(--green);
            color:white;
            border:none;
            border-radius:6px;
            font-family:'Jost',sans-serif;
            font-size:14px;
            cursor:pointer;
            transition:background .3s;
            margin-top:12px;
        }
        .btn-reserver:hover { background:var(--gold); color:var(--dark); }

        .badge-indispo {
            width:100%;
            padding:12px;
            background:#f0ebe0;
            color:#999;
            border-radius:6px;
            font-size:14px;
            text-align:center;
            margin-top:12px;
        }

        footer { background:var(--dark); color:rgba(255,255,255,.4); text-align:center; padding:24px; font-size:13px; }

        @media(max-width:768px) {
            nav { padding:16px 20px; }
            .page-header { padding:50px 20px; }
            .content { padding:40px 20px; }
        }
    </style>
</head>
<body>

    <nav>
        <a href="index.html" class="nav-logo">Mariva Suites</a>
        <div class="nav-right">
            <span class="nav-user">Bonjour, <span><?= htmlspecialchars($_SESSION['nom']) ?></span></span>
            <a href="dashboard.php" class="nav-back">← Dashboard</a>
            <form action="logout.php" method="post" style="margin:0;">
                <button type="submit" class="btn-logout">Déconnexion</button>
            </form>
        </div>
    </nav>

    <div class="page-header">
        <div class="page-header-content">
            <p>Espace client</p>
            <h1>Nos Chambres & <em>Suites</em></h1>
        </div>
    </div>

    <div class="content">
        <p class="section-label">Disponibilités</p>
        <h2 class="section-title">Choisissez votre chambre</h2>

        <div class="chambres-grid">
            <?php while ($row = $result->fetch_assoc()): ?>
            <div class="chambre-card">

                <img class="chambre-img"
                     src="<?= isset($images[$row['id_chambre']]) ? htmlspecialchars($images[$row['id_chambre']]) : $image_defaut ?>"
                     alt="Chambre <?= htmlspecialchars($row['numero']) ?>">

                <div class="chambre-body">
                    <div class="chambre-type"><?= htmlspecialchars($row['type_chambre']) ?></div>
                    <div class="chambre-titre">Chambre <?= htmlspecialchars($row['numero']) ?></div>
                    <div class="chambre-infos">
                        <span>👥 <?= $row['capacite'] ?> pers.</span>
                        <span>🏢 Étage <?= $row['etage'] ?></span>
                    </div>

                    <?php if (!empty($row['description'])): ?>
                        <p style="font-size:13px; opacity:.65; line-height:1.6;">
                            <?= htmlspecialchars($row['description']) ?>
                        </p>
                    <?php endif; ?>

                    <div class="chambre-prix">
                        <?= number_format($row['prix_nuit'] / TAUX_FDJ_USD, 2) ?> $ <span>/ nuit</span>
                    </div>

                    <?php if ($row['statut'] === 'disponible'): ?>
                        <form action="reservation.php" method="POST">
                            <input type="hidden" name="id_chambre" value="<?= $row['id_chambre'] ?>">
                            <button type="submit" class="btn-reserver">Réserver cette chambre →</button>
                        </form>
                    <?php else: ?>
                        <div class="badge-indispo">🚫 Indisponible</div>
                    <?php endif; ?>

                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <footer>&copy; 2026 Mariva Suites — Tous droits réservés.</footer>

</body>
</html>
<?php $conn->close(); ?>