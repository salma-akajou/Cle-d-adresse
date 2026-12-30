<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || ($_SESSION['utilisateur_role'] ?? '') !== 'ADMINISTRATEUR') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/LogementFormControleur.php';
require_once __DIR__ . '/../../modeles/Logement.php';

$controleur = new LogementFormControleur();
$donnees = $controleur->afficher();

if ($donnees['logement'] === null) {
    header('Location: logements.php');
    exit;
}

$pageActuelle = 'logements';
$id = (int) $donnees['logement']['id'];
$valeurs = $donnees['valeurs'];
$erreurs = $donnees['erreurs'];
$photos = $donnees['photos'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Modifier un logement — Clé d’Adresse</title>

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

<body class="ca-admin">

  <?php require __DIR__ . '/../../layouts/admin/sidebar.php'; ?>

  <div class="ca-admin-main">

    <main class="ca-admin-content">

      <a class="ca-housing-form-back" href="logements.php">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        Retour aux logements
      </a>

      <div class="ca-admin-page-heading">
        <div>
          <h1>Modifier le logement</h1>

          <p>
            Mettez à jour les informations du bien et gérez ses photos.
          </p>
        </div>
      </div>

      <form class="ca-housing-form" method="post" action="modifier-logement.php?id=<?= $id ?>" enctype="multipart/form-data" novalidate>

        <!-- INFORMATIONS -->
        <section class="ca-housing-form-section" aria-labelledby="titreInformations">
          <div class="ca-housing-form-heading">
            <span aria-hidden="true">01</span>
            <h2 id="titreInformations">Informations du logement</h2>
          </div>

          <div class="row g-3">

            <div class="col-12">
              <label class="ca-housing-label" for="titre">
                Titre de l’annonce <span>*</span>
              </label>

              <input
                class="form-control ca-housing-control<?= isset($erreurs['titre']) ? ' is-invalid' : '' ?>"
                type="text"
                id="titre"
                name="titre"
                value="<?= htmlspecialchars($valeurs['titre']) ?>"
              >
              <?php if (isset($erreurs['titre'])): ?>
                <p class="invalid-feedback d-block"><?= htmlspecialchars($erreurs['titre']) ?></p>
              <?php endif; ?>
            </div>

            <div class="col-md-6">
              <label class="ca-housing-label" for="type">
                Type de logement <span>*</span>
              </label>

              <select class="form-select ca-housing-control<?= isset($erreurs['type']) ? ' is-invalid' : '' ?>" id="type" name="type">
                <option value="">Choisir un type</option>
                <option value="APPARTEMENT" <?= $valeurs['type'] === 'APPARTEMENT' ? 'selected' : '' ?>>Appartement</option>
                <option value="MAISON" <?= $valeurs['type'] === 'MAISON' ? 'selected' : '' ?>>Maison</option>
                <option value="STUDIO" <?= $valeurs['type'] === 'STUDIO' ? 'selected' : '' ?>>Studio</option>
              </select>
              <?php if (isset($erreurs['type'])): ?>
                <p class="invalid-feedback d-block"><?= htmlspecialchars($erreurs['type']) ?></p>
              <?php endif; ?>
            </div>

            <div class="col-md-6">
              <label class="ca-housing-label" for="commune">
                Commune <span>*</span>
              </label>

              <select class="form-select ca-housing-control<?= isset($erreurs['commune']) ? ' is-invalid' : '' ?>" id="commune" name="commune">
                <option value="">Choisir une commune</option>
                <?php foreach (Logement::COMMUNES as $commune): ?>
                  <option value="<?= htmlspecialchars($commune) ?>" <?= $valeurs['commune'] === $commune ? 'selected' : '' ?>>
                    <?= htmlspecialchars($commune) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <?php if (isset($erreurs['commune'])): ?>
                <p class="invalid-feedback d-block"><?= htmlspecialchars($erreurs['commune']) ?></p>
              <?php endif; ?>
            </div>

            <div class="col-12">
              <label class="ca-housing-label" for="adresse">
                Adresse <span>*</span>
              </label>

              <input
                class="form-control ca-housing-control<?= isset($erreurs['adresse']) ? ' is-invalid' : '' ?>"
                type="text"
                id="adresse"
                name="adresse"
                value="<?= htmlspecialchars($valeurs['adresse']) ?>"
              >
              <?php if (isset($erreurs['adresse'])): ?>
                <p class="invalid-feedback d-block"><?= htmlspecialchars($erreurs['adresse']) ?></p>
              <?php endif; ?>
            </div>

            <div class="col-md-4">
              <label class="ca-housing-label" for="surface">
                Surface (m²) <span>*</span>
              </label>

              <input
                class="form-control ca-housing-control<?= isset($erreurs['surface']) ? ' is-invalid' : '' ?>"
                type="number"
                id="surface"
                name="surface"
                min="0.01"
                step="0.01"
                value="<?= htmlspecialchars($valeurs['surface']) ?>"
              >
              <?php if (isset($erreurs['surface'])): ?>
                <p class="invalid-feedback d-block"><?= htmlspecialchars($erreurs['surface']) ?></p>
              <?php endif; ?>
            </div>

            <div class="col-md-4">
              <label class="ca-housing-label" for="nbPieces">
                Nombre de pièces <span>*</span>
              </label>

              <input
                class="form-control ca-housing-control<?= isset($erreurs['nb_pieces']) ? ' is-invalid' : '' ?>"
                type="number"
                id="nbPieces"
                name="nb_pieces"
                min="1"
                step="1"
                value="<?= htmlspecialchars($valeurs['nb_pieces']) ?>"
              >
              <?php if (isset($erreurs['nb_pieces'])): ?>
                <p class="invalid-feedback d-block"><?= htmlspecialchars($erreurs['nb_pieces']) ?></p>
              <?php endif; ?>
            </div>

            <div class="col-md-4">
              <label class="ca-housing-label" for="statut">
                Statut <span>*</span>
              </label>

              <select class="form-select ca-housing-control" id="statut" name="statut">
                <option value="DISPONIBLE" <?= $valeurs['statut'] === 'DISPONIBLE' ? 'selected' : '' ?>>Disponible</option>
                <option value="LOUE" <?= $valeurs['statut'] === 'LOUE' ? 'selected' : '' ?>>Loué</option>
                <option value="RETIRE" <?= $valeurs['statut'] === 'RETIRE' ? 'selected' : '' ?>>Retiré</option>
              </select>
            </div>

            <div class="col-12">
              <label class="ca-housing-label" for="description">
                Description <span>*</span>
              </label>

              <textarea
                class="form-control ca-housing-control<?= isset($erreurs['description']) ? ' is-invalid' : '' ?>"
                id="description"
                name="description"
                rows="4"
              ><?= htmlspecialchars($valeurs['description']) ?></textarea>
              <?php if (isset($erreurs['description'])): ?>
                <p class="invalid-feedback d-block"><?= htmlspecialchars($erreurs['description']) ?></p>
              <?php endif; ?>
            </div>

          </div>
        </section>

        <!-- LOYER -->
        <section class="ca-housing-form-section" aria-labelledby="titreLoyer">
          <div class="ca-housing-form-heading">
            <span aria-hidden="true">02</span>
            <h2 id="titreLoyer">Loyer et charges</h2>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="ca-housing-label" for="loyer">
                Loyer hors charges (€ / mois) <span>*</span>
              </label>

              <input
                class="form-control ca-housing-control<?= isset($erreurs['loyer_hors_charges']) ? ' is-invalid' : '' ?>"
                type="number"
                id="loyer"
                name="loyer_hors_charges"
                min="0.01"
                step="0.01"
                value="<?= htmlspecialchars($valeurs['loyer_hors_charges']) ?>"
              >
              <?php if (isset($erreurs['loyer_hors_charges'])): ?>
                <p class="invalid-feedback d-block"><?= htmlspecialchars($erreurs['loyer_hors_charges']) ?></p>
              <?php endif; ?>
            </div>

            <div class="col-md-6">
              <label class="ca-housing-label" for="charges">
                Charges mensuelles (€ / mois) <span>*</span>
              </label>

              <input
                class="form-control ca-housing-control<?= isset($erreurs['charges_mensuelles']) ? ' is-invalid' : '' ?>"
                type="number"
                id="charges"
                name="charges_mensuelles"
                min="0"
                step="0.01"
                value="<?= htmlspecialchars($valeurs['charges_mensuelles']) ?>"
              >
              <?php if (isset($erreurs['charges_mensuelles'])): ?>
                <p class="invalid-feedback d-block"><?= htmlspecialchars($erreurs['charges_mensuelles']) ?></p>
              <?php endif; ?>
            </div>
          </div>

          <div class="ca-housing-total">
            <span>Montant mensuel charges comprises</span>

            <output id="montantTotal" for="loyer charges" aria-live="polite">0 € / mois</output>
          </div>
        </section>

        <!-- PHOTOS -->
        <section class="ca-housing-form-section" aria-labelledby="titrePhotos">
          <div class="ca-housing-form-heading">
            <span aria-hidden="true">03</span>
            <h2 id="titrePhotos">Photos du logement</h2>
          </div>

          <?php if (isset($erreurs['photos'])): ?>
            <p class="invalid-feedback d-block"><?= htmlspecialchars($erreurs['photos']) ?></p>
          <?php endif; ?>

          <?php $photoPrincipaleActuelle = null; $autresPhotos = []; ?>
          <?php foreach ($photos as $photo): ?>
            <?php if ($photo['est_principale']) { $photoPrincipaleActuelle = $photo; } else { $autresPhotos[] = $photo; } ?>
          <?php endforeach; ?>

          <div class="mb-4">
            <label class="ca-housing-label" for="photoPrincipale">
              Photo principale <span>*</span>
            </label>

            <?php if ($photoPrincipaleActuelle !== null): ?>
              <img
                class="ca-housing-main-preview"
                src="../../assets/images/<?= htmlspecialchars($photoPrincipaleActuelle['chemin']) ?>"
                alt="Photo principale actuelle"
              >
            <?php endif; ?>

            <input
              class="form-control ca-housing-control<?= isset($erreurs['photo_principale']) ? ' is-invalid' : '' ?>"
              type="file"
              id="photoPrincipale"
              name="photo_principale"
              accept="image/jpeg,image/png,image/webp"
              aria-describedby="aidePhotoPrincipale"
            >

            <p class="ca-housing-help" id="aidePhotoPrincipale">
              Choisissez une photo uniquement pour remplacer la photo principale. Formats JPG, PNG ou WebP, 5 Mo maximum.
            </p>

            <?php if (isset($erreurs['photo_principale'])): ?>
              <p class="invalid-feedback d-block"><?= htmlspecialchars($erreurs['photo_principale']) ?></p>
            <?php endif; ?>

            <img class="ca-housing-main-preview" id="apercuPrincipal" alt="Aperçu de la nouvelle photo principale" hidden>
          </div>

          <?php if (!empty($autresPhotos)): ?>
            <div class="mb-4">
              <label class="ca-housing-label">Autres photos</label>

              <div class="ca-housing-photo-previews">
                <?php foreach ($autresPhotos as $photo): ?>
                  <div class="ca-housing-photo-preview">
                    <img src="../../assets/images/<?= htmlspecialchars($photo['chemin']) ?>" alt="Photo du logement">

                    <label class="ca-housing-label">
                      <input type="checkbox" name="photos_supprimer[]" value="<?= (int) $photo['id'] ?>">
                      Retirer
                    </label>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>

          <div>
            <label class="ca-housing-label" for="photosSupplementaires">
              Ajouter des photos
              <small>(facultatif)</small>
            </label>

            <input
              class="form-control ca-housing-control"
              type="file"
              id="photosSupplementaires"
              name="photos[]"
              accept="image/jpeg,image/png,image/webp"
              aria-describedby="aidePhotosSupplementaires"
              multiple
            >

            <p class="ca-housing-help" id="aidePhotosSupplementaires">
              Vous pouvez sélectionner plusieurs photos. Formats JPG, PNG ou WebP, 5 Mo maximum chacune.
            </p>

            <div class="ca-housing-photo-previews" id="apercusSupplementaires"></div>
          </div>

        </section>

        <!-- ACTIONS -->
        <div class="ca-housing-form-actions">
          <a class="ca-admin-button ca-housing-cancel" href="logements.php">
            Annuler
          </a>

          <button class="ca-admin-button ca-admin-button-primary" type="submit">
            Enregistrer les modifications
          </button>
        </div>

      </form>

      <footer class="ca-admin-footer">
        Clé d’Adresse · Administration
      </footer>

    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // CALCUL DU MONTANT MENSUEL
    const loyer = document.getElementById("loyer");
    const charges = document.getElementById("charges");
    const montantTotal = document.getElementById("montantTotal");

    function calculerTotal() {
      const montantLoyer = Number(loyer.value) || 0;
      const montantCharges = Number(charges.value) || 0;

      const total = montantLoyer + montantCharges;

      montantTotal.textContent =
        total.toLocaleString("fr-FR", {
          style: "currency",
          currency: "EUR",
          maximumFractionDigits: 2
        }) + " / mois";
    }

    loyer.addEventListener("input", calculerTotal);
    charges.addEventListener("input", calculerTotal);

    calculerTotal();

    // FORMATS ACCEPTÉS POUR LES APERÇUS
    const formatsImages = ["image/jpeg", "image/png", "image/webp"];

    // PHOTO PRINCIPALE
    const photoPrincipale = document.getElementById("photoPrincipale");
    const apercuPrincipal = document.getElementById("apercuPrincipal");

    let urlPrincipale = null;

    photoPrincipale.addEventListener("change", function () {
      if (urlPrincipale) {
        URL.revokeObjectURL(urlPrincipale);
        urlPrincipale = null;
      }

      apercuPrincipal.hidden = true;
      apercuPrincipal.removeAttribute("src");

      photoPrincipale.setCustomValidity("");

      const fichier = photoPrincipale.files[0];

      if (!fichier) {
        return;
      }

      if (!formatsImages.includes(fichier.type)) {
        photoPrincipale.setCustomValidity("Choisissez une image JPG, PNG ou WebP.");
        photoPrincipale.reportValidity();
        return;
      }

      urlPrincipale = URL.createObjectURL(fichier);
      apercuPrincipal.src = urlPrincipale;
      apercuPrincipal.hidden = false;
    });

    // PHOTOS SUPPLÉMENTAIRES
    const photosSupplementaires = document.getElementById("photosSupplementaires");
    const apercusSupplementaires = document.getElementById("apercusSupplementaires");

    let fichiersSupplementaires = [];
    let urlsSupplementaires = [];

    function afficherPhotosSupplementaires() {
      urlsSupplementaires.forEach(function (url) {
        URL.revokeObjectURL(url);
      });

      urlsSupplementaires = [];
      apercusSupplementaires.replaceChildren();

      fichiersSupplementaires.forEach(function (fichier, index) {
        const cadre = document.createElement("div");
        cadre.className = "ca-housing-photo-preview";

        const image = document.createElement("img");
        const url = URL.createObjectURL(fichier);

        urlsSupplementaires.push(url);

        image.src = url;
        image.alt = "Aperçu : " + fichier.name;

        const bouton = document.createElement("button");
        bouton.type = "button";
        bouton.className = "ca-housing-remove-photo";
        bouton.setAttribute("aria-label", "Retirer la photo " + fichier.name);

        const icone = document.createElement("i");
        icone.className = "bi bi-x-lg";
        icone.setAttribute("aria-hidden", "true");

        bouton.appendChild(icone);

        bouton.addEventListener("click", function () {
          fichiersSupplementaires.splice(index, 1);

          const selection = new DataTransfer();

          fichiersSupplementaires.forEach(function (photo) {
            selection.items.add(photo);
          });

          photosSupplementaires.files = selection.files;

          afficherPhotosSupplementaires();
          photosSupplementaires.focus();
        });

        cadre.append(image, bouton);
        apercusSupplementaires.appendChild(cadre);
      });
    }

    photosSupplementaires.addEventListener("change", function () {
      photosSupplementaires.setCustomValidity("");

      const nouveauxFichiers = Array.from(photosSupplementaires.files);

      const formatInvalide = nouveauxFichiers.some(function (fichier) {
        return !formatsImages.includes(fichier.type);
      });

      if (formatInvalide) {
        photosSupplementaires.setCustomValidity("Sélectionnez uniquement des images JPG, PNG ou WebP.");
        photosSupplementaires.reportValidity();
      } else {
        fichiersSupplementaires = fichiersSupplementaires.concat(nouveauxFichiers);
      }

      const selection = new DataTransfer();

      fichiersSupplementaires.forEach(function (photo) {
        selection.items.add(photo);
      });

      photosSupplementaires.files = selection.files;

      afficherPhotosSupplementaires();
    });
  </script>

</body>
</html>
