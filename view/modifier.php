<?php
ob_start(); ?>
<?php
if ($erreur != "") {
?>
    <div class="alert alert-danger"><?= $erreur ?></div>
<?php
}
?>
<form action="modifier.php?id=<?= $id ?>" method="post">
    <div class="mb-3">
        <label class="form-label fw-bold">Titre</label>
        <input type="text" name="titre" value="<?= $film->__get('titre') ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Réalisateur</label>
        <input type="text" name="realisateur" value="<?= $film->__get('realisateur') ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Genre</label>
        <select name="genre" class="form-select">
            <option value="Drame" <?php if ($film->__get('genre') == "Drame") { echo "selected"; } ?>>Drame</option>
            <option value="Comédie" <?php if ($film->__get('genre') == "Comédie") { echo "selected"; } ?>>Comédie</option>
            <option value="Action" <?php if ($film->__get('genre') == "Action") { echo "selected"; } ?>>Action</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Durée (min)</label>
        <input type="text" name="duree" value="<?= $film->__get('duree') ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Note (/10)</label>
        <input type="text" name="note" value="<?= $film->__get('note') ?>" class="form-control">
    </div>
    <div class="mb-3">
        <input type="submit" name="ok" value="Enregistrer" class="btn btn-primary">
        <a href="liste.php" class="btn btn-outline-secondary">Annuler</a>
    </div>
</form>

<?php
$titre = "Modifier le film n° $id";
$contenu = ob_get_clean();
include "../view/layout.php";

?>
