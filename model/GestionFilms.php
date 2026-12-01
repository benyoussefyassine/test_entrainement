<?php
require_once "../config.php";
require_once "../model/Film.php";
class GestionFilms{
    private $pdo;
    function __construct()
    {
        $obj = new config();
        $this->pdo = $obj->getConnexion(); // objet de la classe PDO
    }

    // Retourne un tableau d'objets Film dont le titre CONTIENT $motCle, triés par titre.
    // Si $motCle est vide, LIKE '%%' retourne tous les films.
    // [+] La clé du tableau est l'id du film (Film n'a pas d'id, mais la vue en a besoin pour ses liens).
     public function listerFilms($motCle){
        $sql = "SELECT * FROM film WHERE titre LIKE '%$motCle%' ORDER BY titre";
        $res = $this->pdo->query($sql);
        $lignes = $res->fetchAll(PDO::FETCH_NUM);//tableau numérique
    return $lignes;
}

    // Retourne l'objet Film correspondant, ou null s'il n'existe pas
    public function obtenirFilm($id){
        $sql = "SELECT * FROM film WHERE id='$id'";
        $res = $this->pdo->query($sql);
        $l = $res->fetch(PDO::FETCH_NUM);
        if (!$l) {
            return null;
        }
        return new Film($l[1], $l[2], $l[3], $l[4], $l[5]);
    }
    

    // Met à jour toutes les colonnes du film dont l'identifiant est $id
    public function modifierFilm(Film $film,$id){
        $sql= "UPDATE film SET
           titre='{$film->__get('titre')}',
           realisateur='{$film->__get('realisateur')}',
           genre='{$film->__get('genre')}',
           duree='{$film->__get('duree')}',
           note='{$film->__get('note')}'
           WHERE id='$id'
           ";
        $res = $this->pdo->exec($sql); //execute la requête
        return $res;
    }

    public function supprimerFilm($id){
        $sql = "DELETE FROM film WHERE id='$id'";
        return $this->pdo->exec($sql);
    }

    // Moyenne des notes (AVG) des films filtrés comme listerFilms, arrondie à 2 décimales ; 0 s'il n'y a aucun film
    public function noteMoyenne($motCle){
        $sql = "SELECT ROUND(AVG(note), 2) FROM film WHERE titre LIKE '%$motCle%'";
        $res = $this->pdo->query($sql);
        $l = $res->fetch(PDO::FETCH_NUM);
        if (empty($l[0])) {
            return 0;
        }
        return $l[0];
    }
}
?>
