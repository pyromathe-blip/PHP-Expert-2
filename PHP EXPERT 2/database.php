<?php

class Database
{
    private $host = 'localhost';
    private $db_name = 'devoir_hotel_php';
    private $user = 'root';
    private $password = '';
    private $conn;


    /** Obtenir la connexion à la base de données.
     * @return PDO
     */
    public function getConnection()
    {
        $this->conn = null;

        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->user, $this->password);
            $this->conn->exec("set names utf8");
            // Configure PDO pour qu'il lève des exceptions en cas d'erreur SQL
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exception) {
            echo "Erreur de connexion : " . $exception->getMessage();
        }

        return $this->conn;
    }
}
