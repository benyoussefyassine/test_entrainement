<?php
session_start(); // [+] sessions
//appel au modéle
require_once "../model/GestionFilms.php";
if (!isset($_SESSION['nom'])) {
    header('Location:login.php');
    exit;
}
$gestion=new GestionFilms();
$id=htmlspecialchars($_GET['id'] ?? "");
$film=$gestion->obtenirFilm($id);
// Le film n'existe pas : retour à la liste
if ($film === null) {
    header('Location:liste.php');
    exit;
}
$erreur="";
if (isset($_POST['ok'])) {
    $titre=htmlspecialchars($_POST['titre']);
    $realisateur=htmlspecialchars($_POST['realisateur']);
    $genre=htmlspecialchars($_POST['genre']);
    $duree=htmlspecialchars($_POST['duree']);
    $note=htmlspecialchars($_POST['note']);
    // Les valeurs saisies sont réaffichées dans le formulaire si on reste sur la page
    $film=new Film($titre,$realisateur,$genre,$duree,$note);
    // [+] if / else, || et comparaisons < >
    if ($titre == "" || $realisateur == "" || $genre == "" || $duree == "" || $note == "") {
        $erreur="Tous les champs sont obligatoires.";
    } else {
        if ($note < 0 || $note > 10) {
            $erreur="La note doit être comprise entre 0 et 10.";
        } else {
            $gestion->modifierFilm($film,$id);
            $_SESSION['message']="Film modifié avec succès.";
            header('Location:liste.php');
            exit;
        }
    }
}
include "../view/modifier.php";
?>
