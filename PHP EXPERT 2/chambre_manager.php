<?php

class ChambreManager
{
    private $conn;

    public function __construct(Database $db)
    {
        $this->conn = $db->getConnection();
    }

    /**
     * Insère une nouvelle chambre.
     * @param int 
     * @param string 
     * @return bool
     */
    public function insertChambre(int $hotelId, string $numero): bool
    {
        $sql = "INSERT INTO Chambre (hotel_id, numero) VALUES (:hotel_id, :numero)";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':hotel_id', $hotelId);
            $stmt->bindParam(':numero', $numero);

            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Erreur lors de l'insertion de la chambre : " . $e->getMessage();
            return false;
        }
    }
}
