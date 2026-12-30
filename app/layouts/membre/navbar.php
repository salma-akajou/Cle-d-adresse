<?php
/*
 * Navigation partagée par les pages de l'espace membre.
 * Variable attendue avant l'inclusion :
 * - $pageActuelle : 'favoris', 'visites' ou '' (aucun lien actif)
 */
?>
<header class="ca-header">
  <nav class="navbar navbar-expand-lg">
    <div class="container ca-container">

      <a class="navbar-brand ca-brand" href="../public/accueil.php">
        <span class="ca-brand-icon" aria-hidden="true">
          <i class="bi bi-house-door"></i>
          <i class="bi bi-key"></i>
        </span>

        <span>Clé d’Adresse</span>
      </a>

      <button
        class="navbar-toggler ca-menu-toggle"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navigation"
        aria-controls="navigation"
        aria-expanded="false"
        aria-label="Afficher le menu"
      >
        <i class="bi bi-list" aria-hidden="true"></i>
      </button>

      <div class="collapse navbar-collapse" id="navigation">

        <ul class="navbar-nav mx-auto ca-nav-links">
          <li class="nav-item">
            <a class="nav-link" href="../public/accueil.php">Accueil</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="../public/accueil.php#apropos">À propos</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="../public/annonces.php">Les annonces</a>
          </li>

          <li class="nav-item">
            <a
              class="nav-link<?= $pageActuelle === 'favoris' ? ' active' : '' ?>"
              href="favoris.php"
              <?= $pageActuelle === 'favoris' ? 'aria-current="page"' : '' ?>
            >
              Mes favoris
            </a>
          </li>
        </ul>

        <div class="dropdown ca-member-menu">
          <button
            class="ca-member-menu-toggle dropdown-toggle"
            type="button"
            data-bs-toggle="dropdown"
            aria-expanded="false"
            aria-label="Ouvrir le menu de mon profil"
          >
            <i class="bi bi-person-circle" aria-hidden="true"></i>
          </button>

          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="visites.php">Mes visites</a></li>
            <li><a class="dropdown-item" href="profil.php">Mon profil</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="../public/deconnexion.php">Déconnexion</a></li>
          </ul>
        </div>

      </div>
    </div>
  </nav>
</header>
