<?php

session_start();

require_once __DIR__ . '/../../controleurs/public/AnnoncesControleur.php';
require_once __DIR__ . '/../../modeles/Logement.php';

$controleur = new AnnoncesControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'annonces';

$types = ['APPARTEMENT' => 'Appartement', 'MAISON' => 'Maison', 'STUDIO' => 'Studio'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Les annonces — Clé d’Adresse</title>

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

  <?php require __DIR__ . '/../../layouts/public/navbar.php'; ?>

  <main class="ca-catalog-page">
    <div class="container ca-container">

      <nav class="ca-catalog-breadcrumb" aria-label="Fil d’Ariane">
        <a href="accueil.php">Accueil</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Les annonces</span>
      </nav>

      <!-- INTRODUCTION -->
      <header class="ca-catalog-intro">
        <div>
          <p class="ca-eyebrow">À chaque envie, une adresse</p>

          <h1>Trouvez votre prochain chez-vous.</h1>

          <p class="ca-catalog-description">
            Appartement, maison ou studio : découvrez les logements
            disponibles et affinez votre recherche.
          </p>
        </div>

        <div class="ca-catalog-roofs" aria-hidden="true">
          <span></span>
          <span></span>
        </div>
      </header>

      <!-- FILTRES : la recherche s'applique dès qu'un champ change -->
      <form method="get" action="annonces.php" class="ca-catalog-filters" id="formulaireFiltres" aria-label="Filtrer les annonces">
        <div class="row g-3">

          <div class="col-md-4">
            <label for="commune" class="ca-search-label">Commune</label>

            <select id="commune" name="commune" class="form-select ca-search-input" onchange="this.form.submit()">
              <option value="">Toutes les communes</option>
              <?php foreach (Logement::COMMUNES as $commune): ?>
                <option value="<?= htmlspecialchars($commune) ?>" <?= $donnees['commune'] === $commune ? 'selected' : '' ?>>
                  <?= htmlspecialchars($commune) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-4">
            <label for="type" class="ca-search-label">Type de logement</label>

            <select id="type" name="type" class="form-select ca-search-input" onchange="this.form.submit()">
              <option value="">Tous les types</option>
              <?php foreach ($types as $valeur => $libelle): ?>
                <option value="<?= $valeur ?>" <?= $donnees['type'] === $valeur ? 'selected' : '' ?>><?= $libelle ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-4">
            <label for="budget" class="ca-search-label">Budget maximum</label>

            <input
              type="number"
              id="budget"
              name="budget"
              class="form-control ca-search-input"
              placeholder="Ex. : 700 €"
              min="0"
              step="0.01"
              value="<?= htmlspecialchars($donnees['budget']) ?>"
              aria-label="Budget mensuel maximum, charges comprises, en euros"
              onchange="this.form.submit()"
            >
          </div>

        </div>
      </form>

      <!-- ANNONCES -->
      <section aria-labelledby="titre-logements">

        <div class="ca-catalog-list-heading">
          <h2 id="titre-logements" class="ca-section-title">
            Les logements disponibles
          </h2>

          <span class="ca-catalog-count" role="status">
            <?= $donnees['total'] ?> <?= $donnees['total'] === 1 ? 'annonce' : 'annonces' ?>
          </span>
        </div>

        <?php if (empty($donnees['logements'])): ?>
          <div class="ca-catalog-empty" role="status">
            <i class="bi bi-house-door" aria-hidden="true"></i>

            <h3>Aucun logement trouvé</h3>

            <p>Essayez une autre commune, un autre type ou un budget plus élevé.</p>
          </div>
        <?php else: ?>
          <div class="row g-4">

            <?php foreach ($donnees['logements'] as $logement): ?>
              <div class="col-lg-6">
                <article class="ca-catalog-card">

                  <div class="ca-catalog-photo-wrap">
                    <a href="detail-logement.php?id=<?= (int) $logement['id'] ?>">
                      <img
                        class="ca-catalog-photo"
                        loading="lazy"
                        src="../../assets/images/<?= htmlspecialchars($logement['photo_principale']) ?>"
                        alt="<?= htmlspecialchars($logement['titre']) ?>"
                      >
                    </a>

                    <a
                      href="connexion.php"
                      class="ca-favorite"
                      title="Ajouter aux favoris"
                      aria-label="Se connecter pour ajouter aux favoris : <?= htmlspecialchars($logement['titre']) ?>"
                    >
                      <i class="bi bi-heart" aria-hidden="true"></i>
                    </a>
                  </div>

                  <div class="ca-catalog-card-content">
                    <span class="ca-property-type"><?= $types[$logement['type']] ?></span>

                    <h3>
                      <a class="ca-catalog-title-link" href="detail-logement.php?id=<?= (int) $logement['id'] ?>">
                        <?= htmlspecialchars($logement['titre']) ?>
                      </a>
                    </h3>

                    <p class="ca-property-location">
                      <i class="bi bi-geo-alt" aria-hidden="true"></i>
                      <?= htmlspecialchars($logement['commune']) ?>
                    </p>

                    <div class="ca-property-features">
                      <span>
                        <i class="bi bi-arrows-fullscreen" aria-hidden="true"></i>
                        <?= (float) $logement['surface'] ?> m²
                      </span>

                      <span>
                        <i class="bi bi-door-open" aria-hidden="true"></i>
                        <?= (int) $logement['nb_pieces'] ?> <?= (int) $logement['nb_pieces'] === 1 ? 'pièce' : 'pièces' ?>
                      </span>
                    </div>

                    <div class="ca-catalog-price">
                      <strong><?= number_format($logement['loyer_hors_charges'] + $logement['charges_mensuelles'], 0, ',', ' ') ?> € / mois</strong>
                      <small>Charges comprises</small>
                    </div>

                    <a href="detail-logement.php?id=<?= (int) $logement['id'] ?>" class="ca-catalog-discover">
                      Découvrir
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

  <?php require __DIR__ . '/../../layouts/public/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
