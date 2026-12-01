<?php
session_start(); // [+] sessions (demandées par l'énoncé)
//appel au modéle
require_once "../model/GestionUtilisateurs.php";
$gestion=new GestionUtilisateurs();
$erreur="";
if (isset($_POST['ok'])) {
    $login=htmlspecialchars($_POST['login']);
    $mdp=htmlspecialchars($_POST['mdp']);
    $nom=$gestion->verifier($login,$mdp);
    if ($nom !== null) {
        $_SESSION['nom']=$nom;
        $_SESSION['visites']=0;
        header('Location:liste.php');
        exit;
    }
    $erreur="Identifiants invalides.";
}
include "../view/login.php";
?>
