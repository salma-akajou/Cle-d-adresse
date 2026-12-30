<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || ($_SESSION['utilisateur_role'] ?? '') !== 'MEMBRE') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/membre/FavorisControleur.php';

$controleur = new FavorisControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'favoris';
$favoris = $donnees['favoris'];

$types = ['APPARTEMENT' => 'Appartement', 'MAISON' => 'Maison', 'STUDIO' => 'Studio'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Mes favoris — Clé d’Adresse</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap"
    rel="stylesheet"
  >

  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
  >
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
  >
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="ca-site">

  <?php require __DIR__ . '/../../layouts/membre/navbar.php'; ?>

  <main class="ca-favorites-page">
    <div class="container ca-container">

      <!-- FIL D’ARIANE -->
      <nav aria-label="Fil d’Ariane">
        <ol class="breadcrumb ca-favorites-breadcrumb">
          <li class="breadcrumb-item"><a href="../public/accueil.php">Accueil</a></li>
          <li class="breadcrumb-item active" aria-current="page">Mes favoris</li>
        </ol>
      </nav>

      <!-- EN-TÊTE -->
      <section class="ca-favorites-heading" aria-labelledby="titreFavoris">
        <div>
          <p class="ca-eyebrow mb-2">Ma sélection</p>

          <div class="ca-favorites-title-row">
            <h1 id="titreFavoris">Mes favoris</h1>

            <span class="ca-favorites-count">
              <?= count($favoris) ?> <?= count($favoris) === 1 ? 'logement' : 'logements' ?>
            </span>
          </div>

          <p class="ca-favorites-intro">
            Retrouvez les logements qui vous plaisent
            et préparez votre prochaine visite.
          </p>
        </div>

        <a class="ca-favorites-explore" href="../public/annonces.php">
          Explorer les annonces
          <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
      </section>

      <!-- LISTE DES FAVORIS -->
      <section aria-label="Logements favoris">

        <?php if (empty($favoris)): ?>
          <div class="ca-favorites-empty">
            <span class="ca-favorites-empty-icon" aria-hidden="true">
              <i class="bi bi-heart"></i>
            </span>

            <h2>Votre sélection commence ici</h2>

            <p>
              Vous n’avez pas encore de logement favori.
              Explorez les annonces et conservez celles qui vous plaisent.
            </p>

            <a class="ca-button ca-button-primary" href="../public/annonces.php">
              Découvrir les logements
              <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
          </div>
        <?php else: ?>
          <div class="row g-4">

            <?php foreach ($favoris as $favori): ?>
              <?php $montantTotal = $favori['loyer_hors_charges'] + $favori['charges_mensuelles']; ?>

              <div class="col-lg-6 ca-favorite-item">
                <article class="ca-fav-card">

                  <a
                    class="ca-fav-photo"
                    href="../public/detail-logement.php?id=<?= (int) $favori['id'] ?>"
                    aria-label="Voir <?= htmlspecialchars($favori['titre']) ?>"
                  >
                    <img
                      src="../../assets/images/<?= htmlspecialchars($favori['photo_principale']) ?>"
                      alt="<?= htmlspecialchars($favori['titre']) ?>"
                      loading="lazy"
                    >
                  </a>

                  <div class="ca-fav-content">

                    <div class="ca-fav-top">
                      <span class="ca-fav-type"><?= $types[$favori['type']] ?></span>

                      <form method="post" action="favoris.php">
                        <input type="hidden" name="action" value="retirer">
                        <input type="hidden" name="id_logement" value="<?= (int) $favori['id'] ?>">

                        <button
                          class="ca-fav-remove"
                          type="submit"
                          aria-label="Retirer <?= htmlspecialchars($favori['titre']) ?> des favoris"
                        >
                          <i class="bi bi-heart-fill" aria-hidden="true"></i>
                        </button>
                      </form>
                    </div>

                    <h2>
                      <a href="../public/detail-logement.php?id=<?= (int) $favori['id'] ?>">
                        <?= htmlspecialchars($favori['titre']) ?>
                      </a>
                    </h2>

                    <p class="ca-fav-location">
                      <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                      <?= htmlspecialchars($favori['commune']) ?>
                    </p>

                    <div class="ca-fav-features">
                      <span>
                        <i class="bi bi-arrows-fullscreen" aria-hidden="true"></i>
                        <?= (float) $favori['surface'] ?> m²
                      </span>

                      <span>
                        <i class="bi bi-door-open" aria-hidden="true"></i>
                        <?= (int) $favori['nb_pieces'] ?> <?= (int) $favori['nb_pieces'] === 1 ? 'pièce' : 'pièces' ?>
                      </span>
                    </div>

                    <div class="ca-fav-price">
                      <strong><?= number_format($montantTotal, 0, ',', ' ') ?> € <span>/ mois</span></strong>
                      <small>charges comprises</small>
                    </div>

                    <a class="ca-fav-details" href="../public/detail-logement.php?id=<?= (int) $favori['id'] ?>">
                      Voir le logement
                      <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>

                  </div>
                </article>
              </div>
            <?php endforeach; ?>

          </div>
        <?php endif; ?>

      </section>

    </div>
  </main>

  <?php require __DIR__ . '/../../layouts/membre/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
