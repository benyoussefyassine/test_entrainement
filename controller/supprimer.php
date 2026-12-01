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
if ($film !== null) {
    $gestion->supprimerFilm($id);
    $_SESSION['message']="Le film « {$film->__get('titre')} » a été supprimé.";
}
header('Location:liste.php');
exit;
?>
