<?php
session_start();

// 1. Connexion BDD
if (file_exists('config.php')) {
    include 'config.php';
} else {
    include 'config.php';
}

// 2. Sécurité
if (!isset($_SESSION['user_id'])) {
    header("Location:login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$msgType = "";

// 3. Récupération info header
$stmt = $pdo->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
$full_name = strtoupper($user['first_name'] . " " . $user['last_name']);

// 4. Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_dispo'])) {

    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $creneau = $_POST['creneau']; // 'jour', 'nuit', '24h'
    $statut = $_POST['statut'];   // 'disponible', 'indisponible'

    if (!empty($date_debut) && !empty($date_fin) && !empty($creneau)) {

        // --- SQL D'INSERTION (À décommenter quand la table existe) ---
        /*
        $sql = "INSERT INTO disponibilites (user_id, date_debut, date_fin, creneau, statut) VALUES (?, ?, ?, ?, ?)";
        $stmt_insert = $pdo->prepare($sql);
        $stmt_insert->execute([$user_id, $date_debut, $date_fin, $creneau, $statut]);
        */

        // Simulation de succès
        $message = "✅ Vos disponibilités du <strong>" . date("d/m", strtotime($date_debut)) . "</strong> au <strong>" . date("d/m", strtotime($date_fin)) . "</strong> ont été enregistrées.";
        $msgType = "success";
    } else {
        $message = "⚠️ Veuillez remplir tous les champs.";
        $msgType = "error";
    }
}

// Déconnexion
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
    <title>GEST PRO 63 - Saisie Disponibilités</title>
    <link rel="stylesheet" href="../css/formulaire.css">
</head>
<body>

<div class="container">

    <header class="header">
        <div class="logo">
            <img src="../assets/logo.png" alt="Logo" class="icon">
            <h1 onclick="window.location.href='dashboard.php'" style="cursor:pointer;">GEST PRO 63</h1>
        </div>
        <div class="user-section">
            <span class="username"><?php echo htmlspecialchars($full_name); ?></span>
            <form method="post" style="display:inline;">
                <button type="submit" name="logout" class="logout-btn">Déconnexion</button>
            </form>
        </div>
    </header>

    <main class="main">

        <div style="text-align: left; max-width: 600px; margin: 0 auto;">
            <a href="index.php" class="btn-back">&larr; Retour au tableau de bord</a>
        </div>

        <div class="form-card">
            <h2 style="color:var(--primary); margin-bottom:20px; text-align:center;">Saisir mes disponibilités</h2>
            <p style="text-align:center; color:var(--gray); margin-bottom:30px;">Indiquez vos périodes de garde ou d'indisponibilité.</p>

            <?php if (!empty($message)): ?>
                <div class="alert <?php echo ($msgType === 'success') ? 'alert-success' : 'alert-error'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <div class="form-group">
                    <label for="date_debut">Date de début</label>
                    <input type="date" id="date_debut" name="date_debut" required value="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="form-group">
                    <label for="date_fin">Date de fin (inclus)</label>
                    <input type="date" id="date_fin" name="date_fin" required value="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="form-group">
                    <label for="creneau">Type de créneau</label>
                    <select id="creneau" name="creneau">
                        <option value="jour">☀️ Garde Jour (07h - 19h)</option>
                        <option value="nuit">🌙 Garde Nuit (19h - 07h)</option>
                        <option value="24h">🚒 Garde 24h</option>
                        <option value="autre">Autre / Astreinte</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="statut">Statut</label>
                    <select id="statut" name="statut">
                        <option value="disponible" style="color:green; font-weight:bold;">✅ Disponible</option>
                        <option value="indisponible" style="color:red; font-weight:bold;">❌ Indisponible</option>
                    </select>
                </div>

                <button type="submit" name="submit_dispo" class="btn-submit">Enregistrer</button>
            </form>
        </div>
    </main>
</div>

</body>
</html>