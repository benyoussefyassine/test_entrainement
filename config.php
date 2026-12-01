<?php

class config
{
    private $connexion;
    public function __construct()
    {
        $dsn="mysql:host=localhost;dbname=db_club;";
        $username="root";
        $pw="";
        try {
            $this->connexion = new PDO($dsn, $username, $pw);
        }catch (PDOException $e) {
            exit("Erreur de connexion :".$e->getMessage());
        }
    }

    public function getConnexion()
    {
        return $this->connexion;
    }

}

?>
