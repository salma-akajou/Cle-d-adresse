<?php

require_once __DIR__ . '/../../modeles/DemandeVisite.php';

$demandesEnAttenteBadge = DemandeVisite::compterEnAttente();

$initiales = mb_strtoupper(
    mb_substr($_SESSION['utilisateur_prenom'] ?? '', 0, 1)
    . mb_substr($_SESSION['utilisateur_nom'] ?? '', 0, 1)
);
?>
<!-- SIDEBAR -->
<aside
  class="ca-admin-sidebar offcanvas-lg offcanvas-start"
  tabindex="-1"
  id="sidebarAdmin"
  aria-labelledby="titreSidebar"
>
  <div class="ca-admin-sidebar-heading">
    <a class="ca-admin-brand" href="tableau-de-bord.php">
      <span class="ca-admin-brand-icon" aria-hidden="true">
        <i class="bi bi-house-door"></i>
        <i class="bi bi-key"></i>
      </span>

      <span>
        <strong id="titreSidebar">Clé d’Adresse</strong>
        <small>Administration</small>
      </span>
    </a>

    <button
      class="btn-close d-lg-none"
      type="button"
      data-bs-dismiss="offcanvas"
      data-bs-target="#sidebarAdmin"
      aria-label="Fermer le menu"
    ></button>
  </div>

  <nav class="ca-admin-nav" aria-label="Navigation administration">

    <a
      class="ca-admin-nav-link<?= $pageActuelle === 'tableau-de-bord' ? ' active' : '' ?>"
      href="tableau-de-bord.php"
      <?= $pageActuelle === 'tableau-de-bord' ? 'aria-current="page"' : '' ?>
    >
      <i class="bi bi-house-door" aria-hidden="true"></i>
      <span>Tableau de bord</span>
    </a>

    <a
      class="ca-admin-nav-link<?= $pageActuelle === 'logements' ? ' active' : '' ?>"
      href="logements.php"
      <?= $pageActuelle === 'logements' ? 'aria-current="page"' : '' ?>
    >
      <i class="bi bi-buildings" aria-hidden="true"></i>
      <span>Logements</span>
    </a>

    <a
      class="ca-admin-nav-link<?= $pageActuelle === 'visites' ? ' active' : '' ?>"
      href="visites.php"
      <?= $pageActuelle === 'visites' ? 'aria-current="page"' : '' ?>
    >
      <i class="bi bi-calendar2-week" aria-hidden="true"></i>
      <span>Visites</span>
      <?php if ($demandesEnAttenteBadge > 0): ?>
        <span class="ca-admin-nav-badge"><?= $demandesEnAttenteBadge ?></span>
      <?php endif; ?>
    </a>

    <a
      class="ca-admin-nav-link<?= $pageActuelle === 'membres' ? ' active' : '' ?>"
      href="membres.php"
      <?= $pageActuelle === 'membres' ? 'aria-current="page"' : '' ?>
    >
      <i class="bi bi-people" aria-hidden="true"></i>
      <span>Membres</span>
    </a>

  </nav>

  <div class="ca-admin-sidebar-bottom">
    <a class="ca-admin-nav-link" href="../public/accueil.php">
      <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
      <span>Voir le site</span>
    </a>

    <a class="ca-admin-nav-link" href="../public/deconnexion.php">
      <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
      <span>Déconnexion</span>
    </a>
  </div>
</aside>

<!-- BARRE SUPÉRIEURE -->
<header class="ca-admin-topbar">
  <div class="ca-admin-topbar-left">
    <button
      class="ca-admin-menu-button d-lg-none"
      type="button"
      data-bs-toggle="offcanvas"
      data-bs-target="#sidebarAdmin"
      aria-controls="sidebarAdmin"
      aria-label="Ouvrir le menu"
    >
      <i class="bi bi-list" aria-hidden="true"></i>
    </button>

    <span>Administration</span>
  </div>

  <div class="ca-admin-user">
    <span class="ca-admin-avatar" aria-hidden="true"><?= htmlspecialchars($initiales) ?></span>

    <div>
      <strong><?= htmlspecialchars(($_SESSION['utilisateur_prenom'] ?? '') . ' ' . ($_SESSION['utilisateur_nom'] ?? '')) ?></strong>
      <span>Administratrice</span>
    </div>
  </div>
</header>
