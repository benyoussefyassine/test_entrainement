<?php
require_once "../config.php";
class GestionUtilisateurs{
    private $pdo;
    function __construct()
    {
        $obj = new config();
        $this->pdo = $obj->getConnexion(); // objet de la classe PDO
    }

    // Retourne le nom de l'utilisateur si login et mot de passe existent, sinon null
    public function verifier($login,$mdp){
        $sql = "SELECT nom FROM utilisateur WHERE login='$login' AND mdp='$mdp'";
        $res = $this->pdo->query($sql);
        $l = $res->fetch(PDO::FETCH_NUM);
        if (!$l) {
            return null;
        }
        return $l[0];
    }
}
?>
