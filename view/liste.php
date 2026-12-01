<?php
ob_start();
?>
<?php
if ($message != "") {
?>
    <div class="alert alert-success"><?= $message ?></div>
<?php
}
?>
<form action="liste.php" method="get" class="mb-3">
    <label class="fw-bold">Titre contient :</label>
    <input type="text" name="motcle" value="<?= $motcle ?>">
    <input type="submit" name="ok" value="Rechercher" class="btn btn-primary">
</form>
<p class="fw-bold">Note moyenne des films affichés : <?= $note ?> / 10</p>
<table class="table table-striped table-responsive">
    <thead>
        <tr>
            <th>Titre</th>
            <th>Réalisateur</th>
            <th>Genre</th>
            <th>Durée</th>
            <th>Note</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
       <?php foreach ($films as $film) { ?>
    <tr>
        <td><?= $film[1] ?></td>   <!-- titre -->
        <td><?= $film[2] ?></td>   <!-- réalisateur -->
        <td><?= $film[3] ?></td>   <!-- genre -->
        <td><?= $film[4] ?> min</td> <!-- durée -->
        <td><?= $film[5] ?></td>   <!-- note -->
        <td>
            <a href="modifier.php?id=<?= $film[0] ?>">Modifier</a>
            <a href="supprimer.php?id=<?= $film[0] ?>">Supprimer</a>
        </td>
    </tr>
<?php } ?>
    </tbody>
</table>
<?php
$contenu = ob_get_clean();
$titre = "Catalogue des films";
include "../view/layout.php";
?>
