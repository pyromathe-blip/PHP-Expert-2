<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Booking POO</title>
    <style>
        /* CSS de base pour le menu */
        nav {
            background-color: #333;
            padding: 10px;
            margin-bottom: 20px;

        }

        nav a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
        }

        .container h1 {
            width: 80%;
            margin: auto;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>

<body>
    <nav>
        <a href="index.php">Accueil</a>
        <a href="hotels.php">Liste des Hôtels</a>
        <a href="reservation.php">Réserver</a>
    </nav>
</body>

</html>
<?php
// Inclure les classes nécessaires
require_once 'Database.php';
require_once 'booking.php';

$clientNom = $_POST['nom'] ?? '';
$clientEmail = $_POST['email'] ?? '';
$dateDebut = $_POST['date_debut'] ?? ''; // Date de début souhaitée
$dateFin = $_POST['date_fin'] ?? '';   // Date de fin souhaitée

// Vérification minimale que le formulaire a bien été soumis
if (empty($clientNom) || empty($clientEmail) || empty($dateDebut) || empty($dateFin)) {
    die("Erreur: Tous les champs du formulaire doivent être remplis.");
}

// Initialiser les objets
$db = new Database();
$clientManager = new ClientManager($db);
$bookingManager = new BookingManager($db);
$createBooking = new createBooking($db);

try {
    // Un client qui valide une réservation est enregistré (s'il n'existe pas déjà)
    $clientId = $clientManager->getOrCreateClient($clientNom, $clientEmail);
} catch (Exception $e) {
    // Gestion des erreurs de connexion/requête client
    die("Impossible de gérer le client. Opération annulée.");
}

// La première chambre disponible sera attribuée
$chambreId = $bookingManager->getAvailableRoomId($dateDebut, $dateFin);


if ($chambreId) {
    // Créer la réservation
    $success = $createBooking->createBooking($clientId, $chambreId, $dateDebut, $dateFin);

    if ($success) {
        echo "✅ Réservation réussie ! La chambre ID $chambreId a été attribuée à $clientNom.";
    } else {
        echo "❌ Échec de la réservation: Aucune chambre n'est disponible entre le $dateDebut et le $dateFin.";
    }
}
