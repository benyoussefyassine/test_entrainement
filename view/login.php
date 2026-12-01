<?php
ob_start(); ?>
<?php
if ($erreur != "") {
?>
    <div class="alert alert-danger"><?= $erreur ?></div>
<?php
}
?>
<form action="login.php" method="post">
    <div class="mb-3">
        <label class="form-label">Login</label>
        <input type="text" name="login" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Mot de passe</label>
        <input type="password" name="mdp" class="form-control">
    </div>
    <div class="mb-3">
        <input type="submit" name="ok" value="Se connecter" class="btn btn-primary">
    </div>
</form>

<?php
$titre = "Connexion";
$contenu = ob_get_clean();
include "../view/layout.php";

?>
