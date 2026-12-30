<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || ($_SESSION['utilisateur_role'] ?? '') !== 'ADMINISTRATEUR') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/LogementsControleur.php';

$controleur = new LogementsControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'logements';
$logements = $donnees['logements'];
$erreur = $donnees['erreur'];

$typesLibelles = ['APPARTEMENT' => 'Appartement', 'MAISON' => 'Maison', 'STUDIO' => 'Studio'];
$statutsLibelles = ['DISPONIBLE' => 'Disponible', 'LOUE' => 'Loué', 'RETIRE' => 'Retiré'];
$statutsClasses = ['DISPONIBLE' => 'ca-housing-available', 'LOUE' => 'ca-housing-rented', 'RETIRE' => 'ca-housing-withdrawn'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Gestion des logements — Clé d’Adresse</title>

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

      <!-- TITRE -->
      <div class="ca-admin-page-heading">
        <div>
          <h1>Gestion des logements</h1>

          <p>
            Retrouvez vos biens et mettez à jour leurs informations.
          </p>
        </div>

        <a
          class="ca-admin-button ca-admin-button-primary"
          href="ajouter-logement.php"
        >
          <i class="bi bi-plus-lg" aria-hidden="true"></i>
          Ajouter un logement
        </a>
      </div>

      <?php if ($erreur !== ''): ?>
        <div class="alert alert-danger ca-admin-alert" role="alert"><?= htmlspecialchars($erreur) ?></div>
      <?php endif; ?>

      <?php if (isset($_GET['supprime'])): ?>
        <div class="alert alert-success ca-admin-alert" role="alert">Le logement a été supprimé.</div>
      <?php endif; ?>

      <?php if (isset($_GET['ajoute'])): ?>
        <div class="alert alert-success ca-admin-alert" role="alert">Le logement a été ajouté.</div>
      <?php endif; ?>

      <?php if (isset($_GET['modifie'])): ?>
        <div class="alert alert-success ca-admin-alert" role="alert">Le logement a été modifié.</div>
      <?php endif; ?>

      <!-- RECHERCHE ET FILTRES -->
      <section
        class="ca-housing-filters"
        aria-label="Rechercher et filtrer les logements"
      >
        <div class="row g-3 align-items-end">

          <div class="col-lg-4 col-sm-6">
            <label class="ca-housing-filter-label" for="rechercheLogement">
              Recherche
            </label>

            <div class="ca-housing-search">
              <i class="bi bi-search" aria-hidden="true"></i>

              <input
                class="form-control ca-housing-filter-control"
                type="search"
                id="rechercheLogement"
                placeholder="Rechercher un logement..."
                aria-controls="tableauLogements"
              >
            </div>
          </div>

          <div class="col-lg-3 col-sm-6">
            <label class="ca-housing-filter-label" for="filtreCommune">
              Commune
            </label>

            <select
              class="form-select ca-housing-filter-control"
              id="filtreCommune"
              aria-controls="tableauLogements"
            >
              <option value="">Toutes les communes</option>
              <?php foreach (Logement::COMMUNES as $commune): ?>
                <option value="<?= htmlspecialchars($commune) ?>"><?= htmlspecialchars($commune) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-lg-2 col-sm-6">
            <label class="ca-housing-filter-label" for="filtreType">
              Type
            </label>

            <select
              class="form-select ca-housing-filter-control"
              id="filtreType"
              aria-controls="tableauLogements"
            >
              <option value="">Tous les types</option>
              <?php foreach ($typesLibelles as $valeur => $libelle): ?>
                <option value="<?= $valeur ?>"><?= $libelle ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-lg-3 col-sm-6">
            <label class="ca-housing-filter-label" for="filtreStatut">
              Statut
            </label>

            <select
              class="form-select ca-housing-filter-control"
              id="filtreStatut"
              aria-controls="tableauLogements"
            >
              <option value="">Tous les statuts</option>
              <?php foreach ($statutsLibelles as $valeur => $libelle): ?>
                <option value="<?= $valeur ?>"><?= $libelle ?></option>
              <?php endforeach; ?>
            </select>
          </div>

        </div>
      </section>

      <p
        class="ca-housing-count"
        id="compteurLogements"
        role="status"
        aria-atomic="true"
      >
        <?= count($logements) ?> <?= count($logements) === 1 ? 'logement' : 'logements' ?>
      </p>

      <!-- TABLEAU -->
      <div class="ca-housing-table-wrap">
        <div class="table-responsive">
          <table
            class="table ca-housing-table align-middle mb-0"
            id="tableauLogements"
          >
            <thead>
              <tr>
                <th scope="col">Logement</th>
                <th scope="col">Commune</th>
                <th scope="col">Type</th>

                <th scope="col">
                  Loyer / mois
                  <small>charges comprises</small>
                </th>

                <th scope="col" class="text-center">Statut</th>
                <th scope="col" class="text-center">Actions</th>
              </tr>
            </thead>

            <tbody id="listeLogements">

              <?php foreach ($logements as $logement): ?>
                <?php $montantTotal = $logement['loyer_hors_charges'] + $logement['charges_mensuelles']; ?>

                <tr
                  class="ca-housing-row"
                  data-titre="<?= htmlspecialchars($logement['titre']) ?>"
                  data-commune="<?= htmlspecialchars($logement['commune']) ?>"
                  data-type="<?= $logement['type'] ?>"
                  data-statut="<?= $logement['statut'] ?>"
                  data-supprimable="<?= $logement['a_des_demandes'] ? 'false' : 'true' ?>"
                >
                  <td>
                    <div class="ca-housing-property">
                      <img
                        src="../../assets/images/<?= htmlspecialchars($logement['photo_principale']) ?>"
                        alt="<?= htmlspecialchars($logement['titre']) ?>"
                      >

                      <div>
                        <h2><?= htmlspecialchars($logement['titre']) ?></h2>
                        <p><?= (float) $logement['surface'] ?> m² · <?= (int) $logement['nb_pieces'] ?> <?= (int) $logement['nb_pieces'] === 1 ? 'pièce' : 'pièces' ?></p>
                      </div>
                    </div>
                  </td>

                  <td><?= htmlspecialchars($logement['commune']) ?></td>
                  <td><?= $typesLibelles[$logement['type']] ?></td>
                  <td class="ca-housing-price"><?= number_format($montantTotal, 0, ',', ' ') ?> €</td>

                  <td class="text-center">
                    <span class="ca-housing-status <?= $statutsClasses[$logement['statut']] ?>">
                      <?= $statutsLibelles[$logement['statut']] ?>
                    </span>
                  </td>

                  <td>
                    <div class="ca-housing-actions">
                      <a
                        class="ca-housing-action"
                        href="modifier-logement.php?id=<?= (int) $logement['id'] ?>"
                        aria-label="Modifier <?= htmlspecialchars($logement['titre']) ?>"
                        title="Modifier"
                      >
                        <i class="bi bi-pencil" aria-hidden="true"></i>
                      </a>

                      <?php if ($logement['a_des_demandes']): ?>
                        <button
                          class="ca-housing-action"
                          type="button"
                          disabled
                          aria-label="Suppression indisponible : ce logement possède des demandes de visite"
                          title="Ce logement possède des demandes de visite"
                        >
                          <i class="bi bi-trash3" aria-hidden="true"></i>
                        </button>
                      <?php else: ?>
                        <form method="post" action="logements.php" onsubmit="return confirm('Supprimer ce logement ?');">
                          <input type="hidden" name="action" value="supprimer">
                          <input type="hidden" name="id" value="<?= (int) $logement['id'] ?>">

                          <button
                            class="ca-housing-action ca-housing-delete"
                            type="submit"
                            aria-label="Supprimer <?= htmlspecialchars($logement['titre']) ?>"
                            title="Supprimer"
                          >
                            <i class="bi bi-trash3" aria-hidden="true"></i>
                          </button>
                        </form>
                      <?php endif; ?>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>

              <!-- AUCUN RÉSULTAT -->
              <tr id="aucunLogement" hidden>
                <td colspan="6" class="ca-housing-empty">
                  <i class="bi bi-search" aria-hidden="true"></i>
                  <p>Aucun logement ne correspond à votre recherche.</p>
                </td>
              </tr>

            </tbody>
          </table>
        </div>
      </div>

      <footer class="ca-admin-footer">
        Clé d’Adresse · Administration
      </footer>

    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const recherche = document.getElementById("rechercheLogement");
    const filtreCommune = document.getElementById("filtreCommune");
    const filtreType = document.getElementById("filtreType");
    const filtreStatut = document.getElementById("filtreStatut");

    const listeLogements = document.getElementById("listeLogements");
    const compteur = document.getElementById("compteurLogements");
    const aucunLogement = document.getElementById("aucunLogement");

    // Permet de rechercher sans tenir compte des accents.
    function normaliser(texte) {
      return texte
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .toLowerCase()
        .trim();
    }

    function filtrerLogements() {
      const texteRecherche = normaliser(recherche.value);

      const lignes = listeLogements.querySelectorAll(".ca-housing-row");

      let nombreVisible = 0;

      lignes.forEach(function (ligne) {
        const texteLogement = normaliser(
          ligne.dataset.titre + " " + ligne.dataset.commune
        );

        const correspondRecherche = texteLogement.includes(texteRecherche);

        const correspondCommune =
          filtreCommune.value === "" || ligne.dataset.commune === filtreCommune.value;

        const correspondType =
          filtreType.value === "" || ligne.dataset.type === filtreType.value;

        const correspondStatut =
          filtreStatut.value === "" || ligne.dataset.statut === filtreStatut.value;

        const afficher =
          correspondRecherche && correspondCommune && correspondType && correspondStatut;

        ligne.hidden = !afficher;

        if (afficher) {
          nombreVisible++;
        }
      });

      compteur.textContent =
        nombreVisible + (nombreVisible === 1 ? " logement" : " logements");

      aucunLogement.hidden = nombreVisible > 0;
    }

    recherche.addEventListener("input", filtrerLogements);
    filtreCommune.addEventListener("change", filtrerLogements);
    filtreType.addEventListener("change", filtrerLogements);
    filtreStatut.addEventListener("change", filtrerLogements);
  </script>

</body>
</html>
