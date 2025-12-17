<?php
include_once 'database.php';

class HotelManager
{
    private $conn;

    public function __construct(Database $db)
    {
        // Le manager reçoit l'objet de connexion PDO
        $this->conn = $db->getConnection();
    }


    /**
     * Récupère la liste de tous les hôtels.
     * @return array Liste des hôtels sous forme de tableaux associatifs.
     */

    public function insertHotel(string $nom, string $adresse, int $etoiles): bool
    {
        $sql = "INSERT INTO Hotel (nom, adresse, etoiles) VALUES (:nom, :adresse, :etoiles)";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':adresse', $adresse);
            $stmt->bindParam(':etoiles', $etoiles);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Erreur lors de l'insertion de l'hôtel: " . $e->getMessage();
            return false;
        }
    }

    public function getAllHotels(): array
    {
        $sql = "SELECT * FROM Hotel";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Erreur lors de la récupération des hôtels: " . $e->getMessage();
            return [];
        }
    }
}

$db = new Database();
$hotelManager = new HotelManager($db);
$hotels = $hotelManager->getAllHotels();
?>

<!DOCTYPE html>

<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Nos Hôtels - Application Booking</title>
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
            padding: 20px;
        }

        .hotel-card {
            border: 1px solid #ccc;
            margin-bottom: 10px;
            padding: 15px;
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
        <h2>Hôtels Disponibles</h2>

        <?php
        foreach ($hotels as $hotel):
        ?>
            <div class="hotel-card">
                <h3><?php echo htmlspecialchars($hotel['nom']); ?></h3>
                <p><strong>Adresse:</strong> <?php echo htmlspecialchars($hotel['adresse']); ?></p>
                <p><strong>Étoiles:</strong> <?php echo (int)$hotel['etoiles']; ?></p>
                <a href="reservation.php">Réserver</a>
            </div>
        <?php
        endforeach;
        if (empty($hotels)):
        ?>
            <p>Aucun hôtel disponible pour le moment.</p>
    </div>
<?php
        endif;
?>
</body>

</html>