<?php
// -------------------------------------------
// 🔥 GEST PRO 63 - Fichier de configuration
// -------------------------------------------

// Informations de connexion à la base de données
$host = 'localhost';
$dbname = 'gest_pro_63';
$dbuser = 'root';
$dbpass = '';

try {
    // Connexion à MySQL via PDO
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8;port=3306",
        $dbuser,
        $dbpass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Mode exception
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Résultats en tableau associatif
            PDO::ATTR_EMULATE_PREPARES => false // Meilleure sécurité pour les requêtes préparées
        ]
    );

    // ✅ Optionnel : message de test (à désactiver en production)
    // echo "Connexion réussie à la base de données.";

} catch (PDOException $e) {
    // ❌ En cas d'erreur de connexion
    die("Erreur de connexion à la base de données : " . htmlspecialchars($e->getMessage()));
}
?>
