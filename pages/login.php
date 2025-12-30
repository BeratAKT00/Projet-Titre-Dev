<?php
session_start();

// Inclusion de la config (vérification de l'existence du fichier pour éviter le crash)
if (file_exists('config.php')) {
    include 'config.php';
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // On vérifie que la connexion BDD ($pdo) existe bien (définie dans config.php)
    if (isset($pdo)) {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        // Requête sécurisée
        $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        // Vérification du mot de passe haché
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Redirection vers le tableau de bord
            header('Location: index.php');
            exit();
        } else {
            $error = "❌ Identifiant ou mot de passe incorrect.";
        }
    } else {
        $error = "⚠️ Erreur : Impossible de se connecter à la base de données.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GEST PRO 63 - Connexion</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../css/loginstyles.css">
</head>
<body class="login-page">

<div class="login-card">
    <header class="header">
        <div class="logos">
            <img src="../assets/logo-puy-de-dome.png" alt="SDIS 63" class="logo-sdis">
        </div>

        <h1>🔥 GEST PRO 63</h1>
        <p>Portail de la Caserne de Lempdes</p>
    </header>

    <section class="login-section">

        <?php if (!empty($error)) : ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form class="login-form" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">

            <input type="text" name="username" placeholder="Nom d'utilisateur" required>

            <input type="email" name="email" placeholder="Adresse email" required>

            <input type="password" name="password" placeholder="Mot de passe" required>

            <button type="submit" class="btn btn-connexion">Se connecter</button>
            <button type="button" class="btn btn-inscription" onclick="window.location.href = '../pages/registre.php';">Créer un compte</button>
            <button type="reset" class="btn btn-effacer">Effacer</button>
        </form>

        <a href="#" class="forgot-password">Mot de passe oublié ?</a>
    </section>

    <footer class="footer">
        <p>Service Départemental d'Incendie et de Secours du Puy-de-Dôme</p>
    </footer>
</div>

</body>
</html>