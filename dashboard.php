<?php
session_start();

if (!isset($_SESSION['id_client'])) {
    header("Location: acceuil.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mariva Suites — Mon Espace</title>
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

        /* ── NAV ── */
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

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-user {
            font-size: 14px;
            opacity: .85;
        }

        .nav-user span {
            color: var(--gold);
            font-weight: 600;
        }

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
            text-decoration: none;
        }

        .btn-logout:hover {
            background: var(--gold);
            color: var(--dark);
        }

        /* ── HERO BANNER ── */
        .hero-banner {
            background: url('https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=1800&q=85') center/cover no-repeat;
            position: relative;
            padding: 70px 60px;
            color: white;
        }

        .hero-banner::after {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,.55);
        }

        .hero-banner-content {
            position: relative;
            z-index: 1;
        }

        .hero-banner-content p {
            font-size: 14px;
            opacity: .8;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .hero-banner-content h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 42px;
            font-weight: 600;
        }

        .hero-banner-content h1 span {
            color: var(--gold);
        }

        /* ── CARDS ACTIONS ── */
        .actions-section {
            padding: 60px;
            flex-grow: 1;
        }

        .section-label {
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 8px;
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            color: var(--dark);
            margin-bottom: 36px;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 24px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 32px 28px;
            box-shadow: 0 2px 16px rgba(0,0,0,.07);
            transition: transform .3s, box-shadow .3s;
            text-decoration: none;
            color: var(--text);
            display: flex;
            flex-direction: column;
            gap: 12px;
            border-bottom: 3px solid transparent;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 28px rgba(0,0,0,.12);
            border-bottom-color: var(--gold);
        }

        .card-icon {
            font-size: 32px;
        }

        .card h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px;
            color: var(--dark);
        }

        .card p {
            font-size: 13px;
            opacity: .7;
            line-height: 1.6;
        }

        .card-arrow {
            margin-top: auto;
            font-size: 13px;
            color: var(--gold);
            font-weight: 600;
        }

        /* ── FOOTER ── */
        footer {
            background: var(--dark);
            color: white;
            text-align: center;
            padding: 24px;
            font-size: 13px;
            opacity: .9;
        }

        @media (max-width: 640px) {
            nav { padding: 16px 20px; }
            .hero-banner { padding: 50px 24px; }
            .actions-section { padding: 40px 20px; }
        }
    </style>
</head>
<body>

    <!-- NAV -->
    <nav>
        <a href="index.html" class="nav-logo">Mariva Suites</a>
        <div class="nav-right">
            <span class="nav-user">Bonjour, <span><?php echo htmlspecialchars($_SESSION['nom']); ?></span> 👋</span>
            <form action="logout.php" method="post" style="margin:0;">
                <button type="submit" class="btn-logout">Déconnexion</button>
            </form>
        </div>
    </nav>

    <!-- HERO BANNER -->
    <div class="hero-banner">
        <div class="hero-banner-content">
            <p>Espace client</p>
            <h1>Bienvenue, <span><?php echo htmlspecialchars($_SESSION['nom']); ?></span> ✦</h1>
        </div>
    </div>

    <!-- ACTIONS -->
    <section class="actions-section">
        <p class="section-label">Que souhaitez-vous faire ?</p>
        <h2 class="section-title">Votre Espace Personnel</h2>

        <div class="cards-grid">

            <a href="chambres.php" class="card">
                <div class="card-icon">🛏️</div>
                <h3>Nos Chambres</h3>
                <p>Parcourez notre sélection de suites et chambres de luxe disponibles.</p>
                <div class="card-arrow">Voir les chambres →</div>
            </a>

            <a href="reservation.php" class="card">
                <div class="card-icon">📅</div>
                <h3>Réserver</h3>
                <p>Effectuez une nouvelle réservation en quelques clics.</p>
                <div class="card-arrow">Réserver maintenant →</div>
            </a>

            <a href="mes_reservations.php" class="card">
                <div class="card-icon">📋</div>
                <h3>Mes Réservations</h3>
                <p>Consultez, modifiez ou annulez vos réservations en cours.</p>
                <div class="card-arrow">Voir mes réservations →</div>
            </a>

            <a href="mon_profil.php" class="card">
                <div class="card-icon">👤</div>
                <h3>Mon Profil</h3>
                <p>Mettez à jour vos informations personnelles et préférences.</p>
                <div class="card-arrow">Gérer mon profil →</div>
            </a>

        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        &copy; 2026 Mariva Suites — Tous droits réservés.
    </footer>

</body>
</html>