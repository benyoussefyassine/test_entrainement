<nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="liste.php">CinéClub</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarColor03" aria-controls="navbarColor03" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarColor03">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="liste.php">Films</a>
        </li>
      </ul>
      <?php
      if (isset($_SESSION['nom'])) {
      ?>
        <span class="navbar-text">
          Bonjour <?= $_SESSION['nom'] ?> | Visites : <?= $_SESSION['visites'] ?> |
          <a href="logout.php" class="link-light">Déconnexion</a>
        </span>
      <?php
      }
      ?>
    </div>
  </div>
</nav>
