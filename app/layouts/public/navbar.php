<?php
/*
 * Navigation partagée par toutes les pages publiques.
 * Variable attendue avant l'inclusion :
 * - $pageActuelle : 'accueil', 'annonces' ou '' (aucun lien actif)
 * Le menu change selon la connexion : liens Connexion/Créer un compte
 * pour un visiteur, lien "Mes favoris" et menu profil pour un membre.
 */
$estConnecte = isset($_SESSION['utilisateur_id']) && ($_SESSION['utilisateur_role'] ?? '') === 'MEMBRE';
?>
<header class="ca-header">
  <nav class="navbar navbar-expand-lg">
    <div class="container ca-container">

      <a class="navbar-brand ca-brand" href="accueil.php">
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
            <a
              class="nav-link<?= $pageActuelle === 'accueil' ? ' active' : '' ?>"
              href="accueil.php"
              <?= $pageActuelle === 'accueil' ? 'aria-current="page"' : '' ?>
            >
              Accueil
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="accueil.php#apropos">À propos</a>
          </li>

          <li class="nav-item">
            <a
              class="nav-link<?= $pageActuelle === 'annonces' ? ' active' : '' ?>"
              href="annonces.php"
              <?= $pageActuelle === 'annonces' ? 'aria-current="page"' : '' ?>
            >
              Les annonces
            </a>
          </li>

          <?php if ($estConnecte): ?>
            <li class="nav-item">
              <a
                class="nav-link<?= $pageActuelle === 'favoris' ? ' active' : '' ?>"
                href="../membre/favoris.php"
                <?= $pageActuelle === 'favoris' ? 'aria-current="page"' : '' ?>
              >
                Mes favoris
              </a>
            </li>
          <?php endif; ?>
        </ul>

        <?php if ($estConnecte): ?>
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
              <li><a class="dropdown-item" href="../membre/visites.php">Mes visites</a></li>
              <li><a class="dropdown-item" href="../membre/profil.php">Mon profil</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="deconnexion.php">Déconnexion</a></li>
            </ul>
          </div>
        <?php else: ?>
          <div class="ca-nav-actions">
            <a href="connexion.php" class="ca-login-link">Connexion</a>

            <a href="inscription.php" class="ca-button ca-button-primary ca-button-small">
              Créer un compte
            </a>
          </div>
        <?php endif; ?>

      </div>
    </div>
  </nav>
</header>
