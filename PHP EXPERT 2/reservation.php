<?php
require_once 'database.php';
include_once 'booking.php';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation d'Hôtel</title>
    <style>
        nav {
            background-color: #333;
            padding: 10px;
        }

        nav a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
        }

        .container {
            width: 80%;
            margin: auto;
            padding: 20px;
            text-align: center;
        }

        form label {
            display: inline-block;
            width: 150px;
        }

        form input {
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <nav>
        <a href="index.php">Accueil</a>
        <a href="hotels.php">Liste des Hôtels</a>
        <a href="reservation.php">Réserver</a>
    </nav>

    <div class="container">
        <h2>Effectuer une Réservation</h2>

        <form action="process_booking.php" method="POST">

            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required><br><br>

            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required><br><br>

            <label for="date_debut">Date d'arrivée :</label>
            <input type="date" id="date_debut" name="date_debut" required><br><br>

            <label for="date_fin">Date de départ :</label>
            <input type="date" id="date_fin" name="date_fin" required><br><br>

            <button type="submit">Valider la Réservation</button>

        </form>
    </div>
</body>

</html>