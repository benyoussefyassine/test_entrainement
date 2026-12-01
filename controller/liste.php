<?php
session_start(); // [+] sessions
//appel au modéle
require_once "../model/GestionFilms.php";
// Protection : il faut être connecté
if (!isset($_SESSION['nom'])) {
    header('Location:login.php');
    exit;
}
// Compteur de visites : +1 à chaque affichage de la liste
$_SESSION['visites']=$_SESSION['visites']+1;

$gestion=new GestionFilms();
$motcle=htmlspecialchars($_GET['motcle'] ?? "");
$films=$gestion->listerFilms($motcle);
$note=$gestion->noteMoyenne($motcle);
// On récupère le message puis on le supprime
$message=$_SESSION['message'] ?? "";
unset($_SESSION['message']);
include "../view/liste.php";
?>
