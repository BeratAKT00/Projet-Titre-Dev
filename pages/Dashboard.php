<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GEST PRO 63 Dashboard</title>
    <link rel="stylesheet" href="/css/dashboardstyles.css">
</head>
<body>
<div class="container">
    <!-- Header with logo and user info -->
    <header class="header">
        <div class="logo">
            <img src="/assets/logo.png" alt="Flame Icon" class="icon"> <!-- Replace with actual flame icon -->
            <h1>GEST PRO 63</h1>
        </div>
        <div class="user-section">
            <span class="username">JEAN DU PONT</span>
            <button class="logout-btn">Déconnexion</button>
        </div>
    </header>

    <!-- Main content -->
    <main class="main">
        <h2 class="welcome">Bonjour Jean DUPONT !</h2>
        <p class="subtitle">Vous pouvez gérer les disponibilités du 15/02/2023 au 18/02/2023</p> <!-- Adjusted based on OCR interpretation -->

        <div class="buttons-grid">
            <!-- Button 1: Consult availability -->
            <button class="dashboard-btn">
                <img src="/assets/form.png" alt="Calendar" class="btn-icon">
                <span>Saisir mes disponibilités</span>
            </button>

            <!-- Button 2: View agendas -->
            <button class="dashboard-btn">
                <img src="/assets/images.png" alt="List" class="btn-icon">
                <span>Visualiser mes disponibilités</span>
            </button>

            <!-- Button 3: Global planning -->
            <button class="dashboard-btn">
                <img src="/assets/calendar.jpg" alt="Globe" class="btn-icon">
                <span>Consulter Planning Global</span>
            </button>

            <!-- Button 4: Manage my availabilities -->
                <button class="dashboard-btn">
                    <img src="/assets/subadmin1.jpg" alt="Gear" class="btn-icon">
                    <span>Sous-Admin</span>
                </button>
        </div>
    </main>
</div>
</body>
</html>