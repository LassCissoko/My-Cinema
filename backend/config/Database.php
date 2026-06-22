<?php


class Database {
    private $host = 'localhost';
    private $dbname = 'my_cinema';
    private $username = 'root';
    private $password = '';
    private $connect;

public function getConnection() {
    // Création du nom de la BDD
    $host = "mysql:host=" .$this->host . ";dbname=" .$this->dbname;

    try {
        $this->connect = new PDO($host, $this->username, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    } catch (PDOException $exception) {
        echo json_encode(["Erreur de connexion :"]). $exception->getMessage();
        exit;
    }
    return $this->connect;
    }
};
?>