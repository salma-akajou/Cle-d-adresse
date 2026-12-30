<?php

// Doit être tout en haut, avant le moindre affichage : nécessaire pour
// savoir si un membre est connecté (utilisé par la navbar partagée).
session_start();

require_once __DIR__ . '/../../controleurs/public/AccueilControleur.php';

$controleur = new AccueilControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'accueil';

// Vient de InscriptionControleur, juste après la création du compte.
$bienvenue = isset($_GET['bienvenue']);

$types = ['APPARTEMENT' => 'Appartement', 'MAISON' => 'Maison', 'STUDIO' => 'Studio'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Clé d’Adresse — Votre prochain logement</title>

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

  <main>

    <?php if ($bienvenue): ?>
      <div class="container ca-container">
        <div class="alert alert-success mt-3" role="alert">
          Bienvenue <?= htmlspecialchars($_SESSION['utilisateur_prenom']) ?> ! Votre compte a bien été créé, vous êtes maintenant connecté(e).
        </div>
      </div>
    <?php endif; ?>

    <!-- HERO -->
    <section class="ca-hero" aria-labelledby="titre-accueil">
      <div class="container ca-container">

        <div class="ca-hero-content">
          <h1 id="titre-accueil">
            Votre prochaine<br>
            adresse commence ici.
          </h1>

          <p>
            Découvrez des logements à louer et trouvez
            celui qui vous ressemble.
          </p>
        </div>

        <!-- RECHERCHE -->
        <form action="annonces.php" method="get" class="ca-search-panel">
          <div class="row g-3 align-items-end">

            <div class="col-md-6 col-lg-3">
              <label for="commune" class="ca-search-label">Commune</label>

              <select id="commune" name="commune" class="form-select ca-search-input">
                <option value="">Toutes les communes</option>
                <?php foreach (Logement::COMMUNES as $commune): ?>
                  <option value="<?= htmlspecialchars($commune) ?>"><?= htmlspecialchars($commune) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-6 col-lg-3">
              <label for="type" class="ca-search-label">Type de logement</label>

              <select id="type" name="type" class="form-select ca-search-input">
                <option value="">Tous les types</option>
                <?php foreach ($types as $valeur => $libelle): ?>
                  <option value="<?= $valeur ?>"><?= $libelle ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-6 col-lg-3">
              <label for="budget" class="ca-search-label">Budget maximum</label>

              <input
                type="number"
                id="budget"
                name="budget"
                class="form-control ca-search-input"
                placeholder="Ex. : 700 €"
                min="0"
                step="0.01"
                aria-label="Budget mensuel maximum, charges comprises, en euros"
              >
            </div>

            <div class="col-md-6 col-lg-3">
              <button type="submit" class="ca-button ca-button-primary ca-search-button">
                <i class="bi bi-search" aria-hidden="true"></i>
                Rechercher
              </button>
            </div>

          </div>
        </form>

      </div>
    </section>

    <!-- À PROPOS -->
    <section id="apropos" class="ca-about">
      <div class="container ca-container">
        <div class="row g-4 align-items-center">

          <div class="col-lg-6">
            <img
              src="../../assets/images/agence-accompagnement.png"
              alt="Une conseillère de l’agence accompagne une cliente"
              class="ca-about-photo"
              loading="lazy"
            >
          </div>

          <div class="col-lg-6">
            <div class="ca-about-content">

              <p class="ca-eyebrow">Votre agence de proximité</p>

              <h2 class="ca-section-title">
                Un nouveau départ,<br>
                une adresse qui vous correspond.
              </h2>

              <p class="ca-about-description">
                Clé d’Adresse vous accompagne dans votre recherche
                de logement. Des annonces claires, des informations
                utiles et une équipe à votre écoute pour organiser
                vos visites.
              </p>

              <div class="ca-about-benefits">

                <div>
                  <i class="bi bi-house-door" aria-hidden="true"></i>
                  <span>
                    Des logements<br>
                    présentés en détail
                  </span>
                </div>

                <div>
                  <i class="bi bi-calendar3" aria-hidden="true"></i>
                  <span>
                    Des visites organisées<br>
                    avec l’agence
                  </span>
                </div>

              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ANNONCES -->
    <section class="ca-listings" aria-labelledby="titre-annonces">
      <div class="container ca-container">

        <div class="ca-section-heading">
          <div>
            <p class="ca-eyebrow">À découvrir</p>

            <h2 id="titre-annonces" class="ca-section-title">
              Des logements où se projeter
            </h2>
          </div>

          <a href="annonces.php" class="ca-text-link">
            Toutes les annonces
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </a>
        </div>

        <?php if (empty($donnees['logements'])): ?>
          <p>Aucun logement disponible pour le moment.</p>
        <?php else: ?>
          <div class="row g-4">

            <?php foreach ($donnees['logements'] as $logement): ?>
              <div class="col-md-6">
                <article class="ca-property-card">

                  <div class="ca-property-photo-wrap">
                    <a href="detail-logement.php?id=<?= (int) $logement['id'] ?>">
                      <img
                        src="../../assets/images/<?= htmlspecialchars($logement['photo_principale']) ?>"
                        alt="<?= htmlspecialchars($logement['titre']) ?>"
                        class="ca-property-photo"
                        loading="lazy"
                      >
                    </a>

                    <a
                      href="connexion.php"
                      class="ca-favorite"
                      aria-label="Se connecter pour ajouter aux favoris : <?= htmlspecialchars($logement['titre']) ?>"
                      title="Ajouter aux favoris"
                    >
                      <i class="bi bi-heart" aria-hidden="true"></i>
                    </a>
                  </div>

                  <div class="ca-property-content">
                    <span class="ca-property-type"><?= $types[$logement['type']] ?></span>

                    <h3>
                      <a href="detail-logement.php?id=<?= (int) $logement['id'] ?>">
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

                    <div class="ca-property-bottom">
                      <div class="ca-property-price">
                        <strong><?= number_format($logement['loyer_hors_charges'] + $logement['charges_mensuelles'], 0, ',', ' ') ?> € <span>/ mois</span></strong>
                        <small>Charges comprises</small>
                      </div>

                      <a
                        href="detail-logement.php?id=<?= (int) $logement['id'] ?>"
                        class="ca-button ca-button-primary ca-button-small"
                      >
                        Découvrir
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                      </a>
                    </div>

                  </div>
                </article>
              </div>
            <?php endforeach; ?>

          </div>
        <?php endif; ?>

      </div>
    </section>

    <!-- ÉTAPES -->
    <section class="ca-steps" aria-labelledby="titre-etapes">
      <div class="container ca-container">

        <h2 id="titre-etapes" class="ca-section-title text-center">
          Du premier regard à la première visite
        </h2>

        <div class="row g-4 ca-steps-row">

          <div class="col-md-4">
            <article class="ca-step">
              <span class="ca-step-number">01</span>
              <h3>Recherchez</h3>
              <p>
                Affinez votre recherche par commune,
                type de logement et budget.
              </p>
            </article>
          </div>

          <div class="col-md-4">
            <article class="ca-step">
              <span class="ca-step-number">02</span>
              <h3>Demandez une visite</h3>
              <p>
                Proposez une date souhaitée depuis
                votre compte membre.
              </p>
            </article>
          </div>

          <div class="col-md-4">
            <article class="ca-step">
              <span class="ca-step-number">03</span>
              <h3>Venez découvrir</h3>
              <p>
                Retrouvez la date et l’heure confirmées
                par l’agence dans Mes visites.
              </p>
            </article>
          </div>

        </div>
      </div>
    </section>

    <!-- INVITATION -->
    <section class="ca-cta">
      <div class="container ca-container ca-cta-content">
        <div>
          <h2>Votre futur chez-vous vous attend.</h2>
          <p>
            Explorez les annonces et préparez votre prochaine visite.
          </p>
        </div>

        <a href="annonces.php" class="ca-button ca-button-light">
          Voir les logements
          <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
      </div>
    </section>

  </main>

  <?php require __DIR__ . '/../../layouts/public/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
