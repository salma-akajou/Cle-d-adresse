<?php

session_start();

require_once __DIR__ . '/../../controleurs/public/DetailLogementControleur.php';

$controleur = new DetailLogementControleur();
$donnees = $controleur->afficher();

$pageActuelle = '';

$logement = $donnees['logement'];
$photos = $donnees['photos'];
$estMembre = $donnees['estMembre'];
$estFavori = $donnees['estFavori'];
$erreurs = $donnees['erreurs'];

$types = ['APPARTEMENT' => 'Appartement', 'MAISON' => 'Maison', 'STUDIO' => 'Studio'];
$statuts = ['DISPONIBLE' => 'Disponible', 'LOUE' => 'Loué', 'RETIRE' => 'Retiré'];

$montantTotal = $logement['loyer_hors_charges'] + $logement['charges_mensuelles'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title><?= htmlspecialchars($logement['titre']) ?> — Clé d’Adresse</title>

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

  <main class="ca-detail-page">
    <div class="container ca-container">

      <!-- FIL D’ARIANE -->
      <nav aria-label="Fil d’Ariane">
        <ol class="breadcrumb ca-detail-breadcrumb">
          <li class="breadcrumb-item"><a href="accueil.php">Accueil</a></li>
          <li class="breadcrumb-item"><a href="annonces.php">Les annonces</a></li>
          <li class="breadcrumb-item active" aria-current="page">Détail du logement</li>
        </ol>
      </nav>

      <!-- TITRE -->
      <section class="ca-detail-heading" aria-labelledby="titreLogement">
        <div>
          <p class="ca-eyebrow mb-2">Votre prochaine adresse</p>

          <h1 id="titreLogement"><?= htmlspecialchars($logement['titre']) ?></h1>

          <div class="ca-detail-heading-meta">
            <span class="ca-detail-location">
              <i class="bi bi-geo-alt" aria-hidden="true"></i>
              <?= htmlspecialchars($logement['commune']) ?>
            </span>

            <span class="ca-detail-available">
              <span aria-hidden="true"></span>
              <?= $statuts[$logement['statut']] ?>
            </span>
          </div>
        </div>

        <?php if ($estMembre): ?>
          <form method="post" action="detail-logement.php?id=<?= (int) $logement['id'] ?>">
            <input type="hidden" name="action" value="favori">

            <button
              class="ca-detail-favorite"
              type="submit"
              aria-pressed="<?= $estFavori ? 'true' : 'false' ?>"
              aria-label="<?= $estFavori ? 'Retirer des favoris' : 'Ajouter aux favoris' ?>"
            >
              <i class="bi <?= $estFavori ? 'bi-heart-fill' : 'bi-heart' ?>" aria-hidden="true"></i>
              <span><?= $estFavori ? 'Dans mes favoris' : 'Ajouter aux favoris' ?></span>
            </button>
          </form>
        <?php else: ?>
          <a href="connexion.php" class="ca-detail-favorite" aria-label="Se connecter pour ajouter aux favoris">
            <i class="bi bi-heart" aria-hidden="true"></i>
            <span>Ajouter aux favoris</span>
          </a>
        <?php endif; ?>
      </section>

      <!-- GALERIE : QUATRE PHOTOS MAXIMUM À LA FOIS -->
      <section class="ca-detail-gallery" aria-label="Photos du logement">
        <div class="ca-detail-photo-grid<?= count($photos) === 1 ? ' ca-detail-photo-grid-unique' : '' ?>" id="galerieLogement">

          <?php foreach ($photos as $index => $photo): ?>
            <figure class="ca-detail-photo" <?= $index >= 4 ? 'hidden' : '' ?>>
              <img
                src="../../assets/images/<?= htmlspecialchars($photo['chemin']) ?>"
                alt="<?= htmlspecialchars($logement['titre']) ?>"
                <?= $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>
              >
            </figure>
          <?php endforeach; ?>

        </div>

        <button
          class="ca-detail-gallery-arrow ca-detail-gallery-prev"
          id="photosPrecedentes"
          type="button"
          aria-label="Afficher les photos précédentes"
          aria-controls="galerieLogement"
          disabled
          <?= count($photos) <= 4 ? 'hidden' : '' ?>
        >
          <i class="bi bi-chevron-left" aria-hidden="true"></i>
        </button>

        <button
          class="ca-detail-gallery-arrow ca-detail-gallery-next"
          id="photosSuivantes"
          type="button"
          aria-label="Afficher les photos suivantes"
          aria-controls="galerieLogement"
          <?= count($photos) <= 4 ? 'hidden' : '' ?>
        >
          <i class="bi bi-chevron-right" aria-hidden="true"></i>
        </button>

        <?php if (count($photos) > 4): ?>
          <div class="ca-detail-gallery-counter" id="compteurPhotos" aria-live="polite" aria-atomic="true">
            1–4 / <?= count($photos) ?> photos
          </div>
        <?php endif; ?>
      </section>

      <!-- INFORMATIONS ET FORMULAIRE -->
      <div class="row g-4 g-xl-5 ca-detail-columns">

        <!-- COLONNE GAUCHE -->
        <div class="col-lg-7">

          <section aria-labelledby="titrePresentation">
            <span class="ca-property-type mb-3"><?= $types[$logement['type']] ?></span>

            <h2 id="titrePresentation" class="ca-detail-section-title">
              Un intérieur où il fait bon vivre
            </h2>

            <div class="ca-detail-features">
              <div>
                <i class="bi bi-house-door" aria-hidden="true"></i>
                <span>
                  <small>Type de logement</small>
                  <strong><?= $types[$logement['type']] ?></strong>
                </span>
              </div>

              <div>
                <i class="bi bi-arrows-fullscreen" aria-hidden="true"></i>
                <span>
                  <small>Surface</small>
                  <strong><?= (float) $logement['surface'] ?> m²</strong>
                </span>
              </div>

              <div>
                <i class="bi bi-door-open" aria-hidden="true"></i>
                <span>
                  <small>Pièces</small>
                  <strong><?= (int) $logement['nb_pieces'] ?> <?= (int) $logement['nb_pieces'] === 1 ? 'pièce' : 'pièces' ?></strong>
                </span>
              </div>
            </div>

            <div class="ca-detail-description">
              <h3>Description du logement</h3>
              <p><?= nl2br(htmlspecialchars($logement['description'])) ?></p>
            </div>

            <div class="ca-detail-address">
              <i class="bi bi-geo-alt" aria-hidden="true"></i>
              <div>
                <h3>Adresse du logement</h3>
                <p><?= htmlspecialchars($logement['adresse']) ?> — <?= htmlspecialchars($logement['commune']) ?></p>
              </div>
            </div>
          </section>

          <!-- BUDGET SOUS L’ADRESSE -->
          <section class="ca-detail-budget" aria-labelledby="titreBudget">
            <div class="ca-detail-budget-heading">
              <div>
                <p class="ca-eyebrow mb-2">Votre budget location</p>
                <h2 id="titreBudget">Le loyer en toute clarté</h2>
              </div>

              <span class="ca-detail-budget-icon" aria-hidden="true">
                <i class="bi bi-wallet2"></i>
              </span>
            </div>

            <p class="ca-detail-price">
              <?= number_format($montantTotal, 0, ',', ' ') ?> € <span>/ mois</span>
            </p>

            <p class="ca-detail-charges">Charges comprises</p>

            <dl class="ca-detail-price-list">
              <div>
                <dt>Loyer hors charges</dt>
                <dd><?= number_format($logement['loyer_hors_charges'], 0, ',', ' ') ?> €</dd>
              </div>

              <div>
                <dt>Charges mensuelles</dt>
                <dd><?= number_format($logement['charges_mensuelles'], 0, ',', ' ') ?> €</dd>
              </div>

              <div class="ca-detail-price-total">
                <dt>Montant mensuel total</dt>
                <dd><?= number_format($montantTotal, 0, ',', ' ') ?> €</dd>
              </div>
            </dl>
          </section>

        </div>

        <!-- COLONNE DROITE -->
        <div class="col-lg-5">

          <section id="section-visite" class="ca-detail-visit-card" aria-labelledby="titreVisite">
            <span class="ca-detail-visit-icon" aria-hidden="true">
              <i class="bi bi-calendar2-week"></i>
            </span>

            <h2 id="titreVisite">Demander une visite</h2>

            <?php if ($logement['statut'] !== 'DISPONIBLE'): ?>
              <p class="ca-detail-visit-intro">
                Ce logement n’est plus disponible et n’accepte plus de nouvelle demande de visite.
              </p>
            <?php elseif ($estMembre && isset($_GET['demande'])): ?>
              <p class="ca-detail-visit-intro">
                Votre demande de visite a bien été envoyée. Notre équipe
                vous contactera pour confirmer la date et l’heure.
              </p>

              <a href="../membre/visites.php" class="ca-button ca-button-primary w-100 justify-content-center">
                Voir mes visites
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
              </a>
            <?php else: ?>
              <p class="ca-detail-visit-intro">
                Ce logement vous plaît ? Indiquez vos préférences.
                Notre équipe vous contactera pour confirmer
                la date et l’heure de votre visite.
              </p>

              <form method="post" action="detail-logement.php?id=<?= (int) $logement['id'] ?>#section-visite" novalidate>
                <input type="hidden" name="action" value="demande_visite">

                <?php if (isset($erreurs['general'])): ?>
                  <div class="invalid-feedback d-block mb-3"><?= htmlspecialchars($erreurs['general']) ?></div>
                <?php endif; ?>

                <div class="mb-4">
                  <label class="ca-detail-label" for="dateSouhaitee">
                    Date souhaitée <span>*</span>
                  </label>

                  <input
                    class="form-control ca-detail-control<?= isset($erreurs['date_souhaitee']) ? ' is-invalid' : '' ?>"
                    type="date"
                    id="dateSouhaitee"
                    name="date_souhaitee"
                    min="<?= date('Y-m-d') ?>"
                    value="<?= htmlspecialchars($_POST['date_souhaitee'] ?? '') ?>"
                  >

                  <?php if (isset($erreurs['date_souhaitee'])): ?>
                    <div class="invalid-feedback d-block"><?= htmlspecialchars($erreurs['date_souhaitee']) ?></div>
                  <?php endif; ?>
                </div>

                <div class="mb-4">
                  <label class="ca-detail-label" for="preference">
                    Préférence de visite <span>*</span>
                  </label>

                  <?php $preferenceSaisie = $_POST['preference'] ?? ''; ?>
                  <select
                    class="form-select ca-detail-control<?= isset($erreurs['preference']) ? ' is-invalid' : '' ?>"
                    id="preference"
                    name="preference"
                  >
                    <option value="">Choisir une demi-journée</option>
                    <option value="MATIN" <?= $preferenceSaisie === 'MATIN' ? 'selected' : '' ?>>Matin</option>
                    <option value="APRES_MIDI" <?= $preferenceSaisie === 'APRES_MIDI' ? 'selected' : '' ?>>Après-midi</option>
                  </select>

                  <?php if (isset($erreurs['preference'])): ?>
                    <div class="invalid-feedback d-block"><?= htmlspecialchars($erreurs['preference']) ?></div>
                  <?php endif; ?>
                </div>

                <div class="mb-4">
                  <label class="ca-detail-label" for="message">
                    Votre message
                    <small>(facultatif)</small>
                  </label>

                  <textarea
                    class="form-control ca-detail-control"
                    id="message"
                    name="message"
                    rows="4"
                    placeholder="Précisez vos disponibilités ou posez une question..."
                  ><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                </div>

                <button class="ca-button ca-button-primary w-100 justify-content-center" type="submit">
                  Envoyer ma demande
                  <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </button>
              </form>

              <p class="ca-detail-visit-note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                La visite sera confirmée par notre équipe.
              </p>
            <?php endif; ?>
          </section>

        </div>
      </div>

      <a class="ca-detail-back" href="annonces.php">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        Retour aux annonces
      </a>

    </div>
  </main>

  <?php require __DIR__ . '/../../layouts/public/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <?php if (count($photos) > 4): ?>
    <script>
      // GALERIE : affichage par groupes de quatre photos.
      const photos = document.querySelectorAll(".ca-detail-photo");
      const boutonPrecedent = document.getElementById("photosPrecedentes");
      const boutonSuivant = document.getElementById("photosSuivantes");
      const compteur = document.getElementById("compteurPhotos");

      const photosParPage = 4;
      let premierePhoto = 0;

      function afficherPhotos() {
        photos.forEach(function (photo, index) {
          photo.hidden = index < premierePhoto || index >= premierePhoto + photosParPage;
        });

        const dernierePhoto = Math.min(premierePhoto + photosParPage, photos.length);

        compteur.textContent = (premierePhoto + 1) + "–" + dernierePhoto + " / " + photos.length + " photos";

        boutonPrecedent.disabled = premierePhoto === 0;
        boutonSuivant.disabled = dernierePhoto >= photos.length;
      }

      boutonPrecedent.addEventListener("click", function () {
        premierePhoto = Math.max(0, premierePhoto - photosParPage);
        afficherPhotos();
      });

      boutonSuivant.addEventListener("click", function () {
        if (premierePhoto + photosParPage < photos.length) {
          premierePhoto += photosParPage;
          afficherPhotos();
        }
      });

      afficherPhotos();
    </script>
  <?php endif; ?>

</body>
</html>
