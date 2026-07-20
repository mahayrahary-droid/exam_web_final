<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile Money</title>
    <link href="<?= base_url('vendor/bootstrap-icons/css/bootstrap-icons.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('css/style.css') ?>" rel="stylesheet">
    <style>
        .home-hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1B2A4A 0%, #253d6b 100%);
            color: #fff;
            padding: 2rem 1rem;
        }
        .home-brand {
            font-size: 1.1rem;
            font-weight: 700;
            opacity: 0.7;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 0.75rem;
        }
        .home-title {
            font-size: 2.4rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            text-align: center;
        }
        .home-subtitle {
            font-size: 1rem;
            opacity: 0.75;
            margin-bottom: 3rem;
            text-align: center;
        }
        .home-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            max-width: 560px;
            width: 100%;
        }
        @media (max-width: 480px) {
            .home-cards {
                grid-template-columns: 1fr;
                max-width: 320px;
            }
            .home-title {
                font-size: 1.8rem;
            }
        }
        .home-card {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            padding: 2.5rem 1.5rem;
            text-align: center;
            text-decoration: none;
            color: #fff;
            transition: all 0.25s ease;
            backdrop-filter: blur(8px);
        }
        .home-card:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.35);
            transform: translateY(-6px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.25);
            color: #fff;
        }
        .home-card-icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 1.25rem;
        }
        .home-card-icon.operator {
            background: rgba(255, 107, 53, 0.85);
        }
        .home-card-icon.client {
            background: rgba(46, 204, 113, 0.85);
        }
        .home-card-title {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 0.4rem;
        }
        .home-card-desc {
            font-size: 0.82rem;
            opacity: 0.7;
            line-height: 1.4;
        }
        .home-footer {
            margin-top: 3rem;
            font-size: 0.75rem;
            opacity: 0.4;
        }
    </style>
</head>
<body>
<div class="home-hero">
    <div class="home-brand"><i class="bi bi-phone"></i> Mobile Money</div>
    <h1 class="home-title">Bienvenue</h1>
    <p class="home-subtitle">Choisissez votre espace pour commencer</p>

    <div class="home-cards">
        <a href="<?= base_url('operator/dashboard') ?>" class="home-card">
            <div class="home-card-icon operator"><i class="bi bi-speedometer2"></i></div>
            <div class="home-card-title">Opérateur</div>
            <div class="home-card-desc">Gérer les comptes, barèmes et gains</div>
        </a>
        <a href="<?= base_url('client/login') ?>" class="home-card">
            <div class="home-card-icon client"><i class="bi bi-wallet2"></i></div>
            <div class="home-card-title">Client</div>
            <div class="home-card-desc">Déposer, retirer et transférer</div>
        </a>
    </div>

    <div class="home-footer">Mobile Money &mdash; ETU003923 &amp; ETU004128</div>
</div>
</body>
</html>
