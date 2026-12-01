<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CinéClub</title>
    <link rel="stylesheet" href="../bootstrap.css">
</head>
<body>
 <?php
    include "../view/navbar.php"; ?>
    <div class="container mt-3">
        <h1><?= $titre ?></h1>
        <?= $contenu ?>

    </div>
    <!-- Uniquement pour le bouton "burger" de la barre de navigation sur mobile -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
