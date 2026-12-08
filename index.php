<?php
session_start();
?>

<!DOCTYPE html>

<html lang="fr">

<head>


<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SAMA PLAN - Votre projet de maison</title>

<link rel="stylesheet" type="text/css" href="/sama-plan/css/style.css?v=4">

</head>

<body>

<!-- NAVBAR -->

<header class="navbar">

    <div class="logo">
        🏠 SAMA PLAN
    </div>

    <nav>

        <a href="index.php">Accueil</a>

        <a href="plans/index.php">Plans</a>

        <a href="estimation/index.php">Estimation</a>

        <a href="professionnels/index.php">
            Professionnels
        </a>

        <?php if (isset($_SESSION["utilisateur_id"])): ?>

            <a href="dashboard.php">
                Mon espace
            </a>

        <?php else: ?>

            <a href="connexion.php">
                Connexion
            </a>

            <a href="inscription.php" class="btn-inscription">
                Inscription
            </a>

        <?php endif; ?>

    </nav>

</header>


<!-- HERO -->

<section class="hero">

    <div class="hero-content">

        <p class="hero-badge">
            🏠 Votre projet, notre accompagnement
        </p>

        <h1>
            Construisez votre projet
            <span>en toute simplicité</span>
        </h1>

        <p class="hero-description">
            SAMA PLAN vous accompagne dans la conception,
            l'estimation et la réalisation de votre projet
            de maison.
        </p>

        <div class="hero-buttons">

            <a href="projet/nouveau.php" class="btn-primary">
                🚀 Commencer mon projet
            </a>

            <a href="plans/index.php" class="btn-secondary">
                📐 Découvrir les plans
            </a>

        </div>

    </div>

</section>


<!-- SERVICES -->

<section class="services">

    <div class="section-header">

        <p class="section-label">
            NOS SERVICES
        </p>

        <h2>
            Tout pour votre projet de maison
        </h2>

        <p class="section-description">
            Une plateforme pensée pour vous accompagner
            à chaque étape de votre projet.
        </p>

    </div>


    <div class="services-container">

        <div class="service-card">

            <div class="service-icon">
                📐
            </div>

            <h3>
                Plans de maison
            </h3>

            <p>
                Découvrez différents modèles de plans
                adaptés à vos besoins et à votre projet.
            </p>

            <a href="plans/index.php">
                Découvrir les plans →
            </a>

        </div>


        <div class="service-card">

            <div class="service-icon">
                💰
            </div>

            <h3>
                Estimation
            </h3>

            <p>
                Obtenez une estimation du coût de
                construction de votre projet.
            </p>

            <a href="estimation/index.php">
                Faire une estimation →
            </a>

        </div>


        <div class="service-card">

            <div class="service-icon">
                👷
            </div>

            <h3>
                Professionnels
            </h3>

            <p>
                Trouvez des professionnels pour
                accompagner votre construction.
            </p>

            <a href="professionnels/index.php">
                Trouver un professionnel →
            </a>

        </div>


        <div class="service-card">

            <div class="service-icon">
                📋
            </div>

            <h3>
                Suivi du projet
            </h3>

            <p>
                Gardez une vue claire sur l'évolution
                de votre projet.
            </p>

            <a href="dashboard.php">
                Suivre mon projet →
            </a>

        </div>

    </div>

</section>


<!-- CTA -->

<section class="cta">

    <div class="cta-content">

        <p class="section-label">
            COMMENCEZ MAINTENANT
        </p>

        <h2>
            Prêt à commencer votre projet ?
        </h2>

        <p>
            Créez gratuitement votre compte et
            commencez à construire votre projet.
        </p>

        <?php if (isset($_SESSION["utilisateur_id"])): ?>

            <a href="projet/nouveau.php" class="btn-primary">
                🚀 Créer mon projet
            </a>

        <?php else: ?>

            <a href="inscription.php" class="btn-primary">
                🚀 Créer mon compte
            </a>

        <?php endif; ?>

    </div>

</section>


<!-- FOOTER -->

<footer>

    <div class="footer-content">

        <div class="footer-logo">
            🏠 SAMA PLAN
        </div>

        <p>
            Votre partenaire pour concevoir,
            estimer et réaliser votre projet de maison.
        </p>

        <p class="copyright">
            © <?php echo date("Y"); ?> SAMA PLAN —
            Tous droits réservés.
        </p>

    </div>

</footer>


</body>

</html>
