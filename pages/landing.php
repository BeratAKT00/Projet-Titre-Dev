<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GEST PRO 63 - Accueil Caserne de Lempdes</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../css/landingstyles.css">
</head>
<body>

<header>
    <div class="container nav-wrapper">
        <div class="logo">
            <img src="../assets/logo-puy-de-dome.png" alt="Logo" style="height:40px; vertical-align:middle; margin-right:10px;">
            GEST PRO <span>63</span>
        </div>

        <nav>
            <ul>
                <li>
                    <a href="login.php" class="btn btn-primary">
                        🔐 Accès Pompier
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="container">
        <h1>Bienvenue sur le portail<br>Caserne de Lempdes</h1>
        <p>Plateforme de gestion opérationnelle et administrative du personnel.<br>Veuillez vous identifier pour accéder aux plannings et à vos dossiers.</p>

        <div class="hero-btns">
            <a href="login.php" class="btn btn-primary">Se connecter</a>
            <a href="../pages/registre.php" class="btn btn-outline">Créer mon compte</a>
        </div>
    </div>
</section>

<section class="features">
    <div class="container">
        <div class="section-title">
            <h2>Outils disponibles</h2>
            <p>Accédez rapidement à vos services.</p>
        </div>

        <div class="grid">
            <div class="card">
                <span class="icon">📅</span>
                <h3>Mes Gardes</h3>
                <p>Consultez le planning opérationnel, posez vos indisponibilités et visualisez l'armement des engins.</p>
            </div>
            <div class="card">
                <span class="icon">👤</span>
                <h3>Mon Dossier</h3>
                <p>Mise à jour de vos coordonnées, suivi des visites médicales et avancement de grade.</p>
            </div>
            <div class="card">
                <span class="icon">🎓</span>
                <h3>Formations</h3>
                <p>Suivi de vos compétences (FDF, SUAP, COD) et inscription aux prochains stages.</p>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="contact">
    <div class="container">
        <div class="section-title">
            <h2>Problème d'accès ?</h2>
            <p>L'accès à cette plateforme est strictement réservé au personnel du centre.</p>
        </div>

        <div class="contact-info-box">
            <h3>Contacter le Chef de Centre</h3>
            <p style="margin-bottom: 20px;">
                Pour toute demande d'activation de compte ou problème technique, veuillez vous rapprocher du secrétariat ou du commandement.
            </p>

            <div class="contact-details">
                <p>📍 <strong>Caserne de Lempdes</strong></p>
                <p>📞 <strong>Téléphone :</strong> 04 73 00 00 00</p>
                <p>📧 <strong>Email :</strong> chef.lempdes@sdis63.fr</p>
            </div>

            <div style="margin-top: 30px;">
                <a href="mailto:chef.lempdes@sdis63.fr" class="btn btn-outline" style="border: 1px solid var(--primary); color: var(--primary);">
                    Envoyer un email
                </a>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <p>&copy; <?php echo date("Y"); ?> SDIS 63 - Caserne de Lempdes.</p>
        <p>Usage interne uniquement | Mentions Légales</p>
    </div>
</footer>

</body>
</html>