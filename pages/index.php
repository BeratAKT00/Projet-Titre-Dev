<?php
session_start();
// Vérifie le chemin de ta config. Si dashboard.php est dans un dossier 'pages', utilise ../config.php
if (file_exists('../config.php')) {
    include '../config.php';
} else {
    include 'config.php';
}

// 1. Vérification de sécurité : L'utilisateur est-il connecté ?
if (!isset($_SESSION['user_id'])) {
    header("Location:login.php"); // Redirection vers le login
    exit();
}

$user_id = $_SESSION['user_id'];

// 2. Récupération des infos utilisateur
// On récupère aussi le 'role' pour la condition du bouton Sous-Admin
$stmt = $pdo->prepare("SELECT first_name, last_name, role FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location:login.php");
    exit();
}

$full_name = strtoupper($user['first_name'] . " " . $user['last_name']);
$role = $user['role'];

// 3. Vérification du rôle Sous-Admin
// On regarde si la chaîne de caractères du rôle contient "sub_administrator"
// (car ton rôle est souvent "sub_administrator & firefighter")
$is_sub_admin = (strpos($role, 'sub_administrator') !== false);

// 4. Logique de déconnexion
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location:login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GEST PRO 63 - Tableau de Bord</title>
    <link rel="stylesheet" href="../css/dashboardstyles.css">
</head>
<body>

<div class="container">

    <header class="header">
        <div class="logo">
            <img src="../assets/logo.png" alt="Logo" class="icon">
            <h1>GEST PRO 63</h1>
        </div>

        <div class="user-section">
            <span class="username"><?php echo htmlspecialchars($full_name); ?></span>
            <form method="post" style="display:inline;">
                <button type="submit" name="logout" class="logout-btn">Déconnexion</button>
            </form>
        </div>
    </header>

    <main class="main">
        <h2 class="welcome">Bonjour <?php echo htmlspecialchars($user['first_name']) ?> !</h2>
        <p class="subtitle">Gestion opérationnelle du <?= date("d/m/Y"); ?></p>

        <div class="buttons-grid">

            <a href="EnterYourAvailability.php" class="dashboard-btn">
                <img src="../assets/form.png" alt="Calendrier" class="btn-icon">
                <span>Saisir mes disponibilités</span>
            </a>

            <a href="ViewMyAvailability.php" class="dashboard-btn">
                <img src="../assets/images.png" alt="Liste" class="btn-icon">
                <span>Visualiser mes disponibilités</span>
            </a>

            <a href="GlobalPlanning.php" class="dashboard-btn">
                <img src="../assets/calendar.jpg" alt="Planning" class="btn-icon">
                <span>Consulter Planning Global</span>
            </a>

            <?php if ($is_sub_admin): ?>
                <a href="Sub-Admin.php" class="dashboard-btn" style="border-top-color: var(--accent);">
                    <img src="../assets/subadmin1.jpg" alt="Admin" class="btn-icon">
                    <span>Gestion Sous-Admin</span>
                </a>
            <?php endif; ?>

        </div>
    </main>
</div>

</body>
</html>