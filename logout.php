<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="3; url=index.html">
    <title>Mariva Suites — Au revoir</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Jost:wght@300;400&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
        :root { --cream:#f5f0e8; --green:#2d4a3e; --gold:#c9a96e; --dark:#1a1a1a; }

        body {
            font-family:'Jost',sans-serif;
            background: url('https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=1800&q=85') center/cover no-repeat;
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            position:relative;
        }

        body::after {
            content:"";
            position:absolute;
            inset:0;
            background:rgba(0,0,0,.55);
        }

        .card {
            position:relative;
            z-index:1;
            background:rgba(255,255,255,.07);
            border:1px solid rgba(201,169,110,.3);
            border-radius:16px;
            padding:60px 50px;
            text-align:center;
            color:white;
            max-width:460px;
            width:90%;
            backdrop-filter:blur(10px);
        }

        .emoji { font-size:52px; margin-bottom:20px; }

        h1 {
            font-family:'Cormorant Garamond',serif;
            font-size:36px;
            margin-bottom:12px;
        }

        p {
            font-size:15px;
            opacity:.8;
            line-height:1.7;
            margin-bottom:28px;
        }

        .gold { color:var(--gold); }

        .btn {
            display:inline-block;
            background:var(--gold);
            color:var(--dark);
            padding:12px 28px;
            border-radius:6px;
            text-decoration:none;
            font-weight:600;
            font-size:14px;
            transition:background .3s;
        }
        .btn:hover { background:white; }

        .redirect-info {
            margin-top:20px;
            font-size:12px;
            opacity:.5;
        }
    </style>
</head>
<body>

    <div class="card">
        <div class="emoji">🌟</div>
        <h1>Au revoir !</h1>
        <p>Merci de votre visite chez <span class="gold">Mariva Suites</span>.<br>Nous espérons vous revoir très bientôt.</p>
        <a href="index.html" class="btn">Retour à l'accueil</a>
        <p class="redirect-info">Redirection automatique dans 3 secondes...</p>
    </div>

</body>
</html>