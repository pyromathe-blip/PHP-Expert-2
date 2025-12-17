<?php

class BookingManager
{
    private $conn;

    public function __construct(Database $db)
    {
        // Le manager reçoit l'objet de connexion PDO
        $this->conn = $db->getConnection();
    }

    /**
     * Trouve l'ID de la première chambre disponible pour une période donnée.
     * @param string $dateDebut
     * @param string $dateFin
     * @return int|null L'ID de la chambre ou null si aucune n'est disponible.*/
    public function getAvailableRoomId(string $dateDebut, string $dateFin): ?int
    {

        // Requête SQL pour trouver l'ID des chambres INDISPONIBLES
        $sqlIndisponible = "
            SELECT DISTINCT B.chambre_id
            FROM Booking B
            WHERE 
                :date_fin_nouvelle > B.date_debut 
                AND 
                :date_debut_nouvelle < B.date_fin
        ";

        // Requête finale pour trouver la première chambre qui n'est PAS dans la liste des chambres indisponibles.
        $sqlAvailable = "
            SELECT C.id 
            FROM Chambre C
            WHERE C.id NOT IN ($sqlIndisponible)
            LIMIT 1
        ";

        try {
            $stmt = $this->conn->prepare($sqlAvailable);

            $stmt->bindParam(':date_fin_nouvelle', $dateFin);
            $stmt->bindParam(':date_debut_nouvelle', $dateDebut);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            // Retourne l'ID de la chambre s'il existe, sinon null
            return $result ? (int) $result['id'] : null;
        } catch (PDOException $e) {
            echo "Erreur lors de la recherche de chambre." . $e->getMessage();
            return null;
        }
    }
}

class ClientManager
{
    private $conn;

    public function __construct(Database $db)
    {
        $this->conn = $db->getConnection();
    }

    /**
     * Vérifie si un client existe. S'il existe, retourne son ID.
     * Sinon, l'insère et retourne le nouvel ID.
     * @param string $nom Le nom du client
     * @param string $email L'email du client (unique)
     * @return int L'ID du client (existant ou nouveau)
     */
    public function getOrCreateClient(string $nom, string $email): int
    {
        try {
            // Vérifier si le client existe déjà
            $sqlCheck = "SELECT id FROM Client WHERE email = :email";
            $stmt = $this->conn->prepare($sqlCheck);
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result) {
                // Le client existe, retourner son ID
                return (int) $result['id'];
            } else {
                // Le client n'existe pas, l'insérer
                $sqlInsert = "INSERT INTO Client (nom, email) VALUES (:nom, :email)";
                $stmt = $this->conn->prepare($sqlInsert);
                $stmt->bindParam(':nom', $nom);
                $stmt->bindParam(':email', $email);
                $stmt->execute();

                // Retourner le nouvel ID du client
                return (int) $this->conn->lastInsertId();
            }
        } catch (PDOException $e) {
            echo "Erreur lors de la gestion du client : " . $e->getMessage();
            throw $e; // Rejeter l'exception pour une gestion ultérieure
        }
    }
}

class createBooking
{
    private $conn;

    public function __construct(Database $db)
    {
        $this->conn = $db->getConnection();
    }

    /**
     * Crée une nouvelle réservation.
     * @param int $clientId L'ID du client
     * @param int $chambreId L'ID de la chambre
     * @param string $dateDebut La date de début de la réservation
     * @param string $dateFin La date de fin de la réservation
     * @return bool Vrai si la réservation a été créée avec succès, sinon faux
     */
    public function createBooking(int $clientId, int $chambreId, string $dateDebut, string $dateFin): bool
    {
        try {
            $sqlInsert = "
                INSERT INTO Booking (client_id, chambre_id, date_debut, date_fin)
                VALUES (:client_id, :chambre_id, :date_debut, :date_fin)
            ";
            $stmt = $this->conn->prepare($sqlInsert);
            $stmt->bindParam(':client_id', $clientId);
            $stmt->bindParam(':chambre_id', $chambreId);
            $stmt->bindParam(':date_debut', $dateDebut);
            $stmt->bindParam(':date_fin', $dateFin);

            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Erreur lors de la création de la réservation : " . $e->getMessage();
            return false;
        }
    }
}
