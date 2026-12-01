<?php
class Film{
    // L'id est auto-incrémenté par MySQL : il ne fait pas partie de la classe
    private $titre,$realisateur,$genre,$duree,$note;

    function __construct($titre,$realisateur,$genre,$duree,$note)
    {
        $this->titre=$titre;
        $this->realisateur=$realisateur;
        $this->genre=$genre;
        $this->duree=$duree;
        $this->note=$note;
    }
    public function __get($name)
    {
        return $this->$name;
    }
    public function __set($name,$value){
        $this->$name=$value;
        return $this;
    }
}

?>
