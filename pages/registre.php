<?php
session_start();

// Inclusion de la config
// On cherche d'abord dans le dossier parent (si on est dans /pages)
if (file_exists('../config.php')) {
    include '../config.php';
} elseif (file_exists('config.php')) {
    include 'config.php';
}

$message = "";
$msgType = ""; // 'success' ou 'error'

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérification de la connexion BDD
    if (isset($pdo)) {
        $username   = trim($_POST['username'] ?? '');
        $password   = trim($_POST['password'] ?? '');
        $email      = trim($_POST['email'] ?? '');
        $last_name  = trim($_POST['last_name'] ?? '');
        $first_name = trim($_POST['first_name'] ?? '');
        $role       = trim($_POST['role'] ?? '');

        if (empty($username) || empty($password) || empty($email) || empty($last_name) || empty($first_name) || empty($role)) {
            $message = "⚠️ Veuillez remplir tous les champs.";
            $msgType = "error";
        } else {
            // Vérification doublon
            $check = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
            $check->execute(['username' => $username, 'email' => $email]);

            if ($check->rowCount() > 0) {
                $message = "❌ Ce nom d'utilisateur ou cet email est déjà utilisé.";
                $msgType = "error";
            } else {
                // Création utilisateur
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $insert = $pdo->prepare("
                    INSERT INTO users (username, password, email, role, last_name, first_name)
                    VALUES (:username, :password, :email, :role, :last_name, :first_name)
                ");
                $insert->execute([
                    'username'   => $username,
                    'password'   => $hashedPassword,
                    'email'      => $email,
                    'role'       => $role,
                    'last_name'  => $last_name,
                    'first_name' => $first_name
                ]);

                $message = "✅ Inscription réussie ! Redirection...";
                $msgType = "success";

                // Redirection
                header("refresh:2;url=login.php");
            }
        }
    } else {
        $message = "⚠️ Erreur technique : Connexion BDD introuvable.";
        $msgType = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GEST PRO 63 - Inscription</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../css/registrestyles.css">
</head>
<body class="login-page">

<div class="login-card">

    <header class="header">
        <div class="logos">
            <img src="../assets/logo-puy-de-dome.png" alt="SDIS 63" class="logo-sdis">
        </div>
        <h1>🔥 GEST PRO 63</h1>
        <p>Création de nouveau compte</p>
    </header>

    <section class="login-section">

        <?php if (!empty($message)): ?>
            <div class="<?php echo ($msgType === 'success') ? 'alert-success' : 'error-msg'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="" class="login-form">

            <div class="form-row">
                <input type="text" name="last_name" placeholder="Nom de famille" required>
                <input type="text" name="first_name" placeholder="Prénom" required>
            </div>

            <input type="text" name="username" placeholder="Nom d'utilisateur" required>
            <input type="email" name="email" placeholder="Adresse email" required>
            <input type="password" name="password" placeholder="Mot de passe" required>

            <select name="role" required>
                <option value="" disabled selected>-- Sélectionnez un grade/rôle --</option>
                <option value="firefighter">👨‍🚒 Pompier</option>
                <option value="sub_administrator & firefighter">🧑‍💻 Sous-administrateur & Pompier</option>
            </select>

            <button type="submit" class="btn btn-connexion">S'inscrire</button>
        </form>

        <a href="login.php" class="forgot-password" style="margin-top: 20px;">
            Déjà inscrit ? <strong>Connectez-vous ici</strong>
        </a>
    </section>

    <footer class="footer">
        <p>Service Départemental d'Incendie et de Secours du Puy-de-Dôme</p>
    </footer>
</div>

</body>
</html>