<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || ($_SESSION['utilisateur_role'] ?? '') !== 'ADMINISTRATEUR') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/VisitesControleur.php';
require_once __DIR__ . '/../../modeles/Logement.php';

$controleur = new VisitesControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'visites';
$visites = $donnees['visites'];

$statutsLibelles = ['EN_ATTENTE' => 'En attente', 'CONFIRMEE' => 'Confirmée', 'REFUSEE' => 'Refusée', 'EFFECTUEE' => 'Effectuée'];
$statutsClasses = ['EN_ATTENTE' => 'ca-av-pending', 'CONFIRMEE' => 'ca-av-confirmed', 'REFUSEE' => 'ca-av-refused', 'EFFECTUEE' => 'ca-av-completed'];
$preferencesLibelles = ['MATIN' => 'Matin', 'APRES_MIDI' => 'Après-midi'];

$joursAbreges = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];

function formaterDateAbregeeVisite(string $date, array $jours)
{
    $horodatage = strtotime($date);

    return date('j', $horodatage) . ' ' . $jours[(int) date('n', $horodatage) - 1] . ' ' . date('Y', $horodatage);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Gestion des visites — Clé d’Adresse</title>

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
          <h1>Gestion des visites</h1>

          <p>
            Consultez les demandes et organisez les rendez-vous.
          </p>
        </div>
      </div>

      <?php if (isset($_GET['supprime'])): ?>
        <div class="alert alert-success ca-admin-alert" role="alert">La demande a été supprimée.</div>
      <?php endif; ?>

      <!-- RECHERCHE ET FILTRES -->
      <section class="ca-admin-visits-filters" aria-label="Rechercher et filtrer les visites">
        <div class="row g-3 align-items-end">

          <div class="col-lg-6">
            <label class="ca-admin-visits-label" for="rechercheVisite">Recherche</label>

            <div class="ca-admin-visits-search">
              <i class="bi bi-search" aria-hidden="true"></i>

              <input
                class="form-control ca-admin-visits-control"
                type="search"
                id="rechercheVisite"
                placeholder="Rechercher un membre ou un logement..."
                aria-controls="tableauVisites"
              >
            </div>
          </div>

          <div class="col-lg-3 col-sm-6">
            <label class="ca-admin-visits-label" for="filtreStatut">Statut</label>

            <select class="form-select ca-admin-visits-control" id="filtreStatut" aria-controls="tableauVisites">
              <option value="">Tous les statuts</option>
              <option value="EN_ATTENTE">En attente</option>
              <option value="CONFIRMEE">Confirmée</option>
              <option value="REFUSEE">Refusée</option>
              <option value="EFFECTUEE">Effectuée</option>
            </select>
          </div>

          <div class="col-lg-3 col-sm-6">
            <label class="ca-admin-visits-label" for="filtreCommune">Commune</label>

            <select class="form-select ca-admin-visits-control" id="filtreCommune" aria-controls="tableauVisites">
              <option value="">Toutes les communes</option>
              <?php foreach (Logement::COMMUNES as $commune): ?>
                <option value="<?= htmlspecialchars($commune) ?>"><?= htmlspecialchars($commune) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

        </div>
      </section>

      <!-- COMPTEUR -->
      <p class="ca-admin-visits-count" id="compteurVisites" role="status" aria-atomic="true">
        <?= count($visites) ?> <?= count($visites) === 1 ? 'demande' : 'demandes' ?>
      </p>

      <!-- TABLEAU -->
      <div class="ca-admin-visits-table-wrap">
        <div class="table-responsive">
          <table class="table ca-admin-visits-table align-middle mb-0" id="tableauVisites">
            <thead>
              <tr>
                <th scope="col">Membre</th>
                <th scope="col">Logement</th>
                <th scope="col">Souhait du membre</th>
                <th scope="col">Rendez-vous fixé</th>
                <th scope="col" class="text-center">Statut</th>
                <th scope="col" class="text-center">Actions</th>
              </tr>
            </thead>

            <tbody id="listeVisites">

              <?php foreach ($visites as $visite): ?>
                <tr
                  class="ca-admin-visit-row"
                  data-statut="<?= $visite['statut'] ?>"
                  data-commune="<?= htmlspecialchars($visite['commune']) ?>"
                  data-logement-id="<?= (int) $visite['logement_id'] ?>"
                >
                  <td>
                    <span class="ca-admin-visit-member">
                      <?= htmlspecialchars($visite['membre_prenom'] . ' ' . $visite['membre_nom']) ?>
                    </span>

                    <a class="ca-admin-visit-phone" href="tel:<?= htmlspecialchars($visite['membre_telephone']) ?>">
                      <i class="bi bi-telephone" aria-hidden="true"></i>
                      <?= htmlspecialchars($visite['membre_telephone']) ?>
                    </a>
                  </td>

                  <td>
                    <span class="ca-admin-visit-property"><?= htmlspecialchars($visite['logement_titre']) ?></span>
                    <small><?= htmlspecialchars($visite['commune']) ?></small>
                  </td>

                  <td>
                    <time datetime="<?= $visite['date_souhaitee'] ?>">
                      <?= formaterDateAbregeeVisite($visite['date_souhaitee'], $joursAbreges) ?>
                    </time>
                    <small><?= $preferencesLibelles[$visite['preference']] ?></small>
                  </td>

                  <td>
                    <?php if ($visite['date_visite'] !== null): ?>
                      <time datetime="<?= $visite['date_visite'] ?>T<?= substr($visite['heure_visite'], 0, 5) ?>">
                        <?= formaterDateAbregeeVisite($visite['date_visite'], $joursAbreges) ?>
                        <small><?= substr($visite['heure_visite'], 0, 5) ?> h</small>
                      </time>
                    <?php else: ?>
                      <span aria-label="Aucun rendez-vous fixé">—</span>
                    <?php endif; ?>
                  </td>

                  <td class="text-center">
                    <span class="ca-admin-visit-status <?= $statutsClasses[$visite['statut']] ?>">
                      <?= $statutsLibelles[$visite['statut']] ?>
                    </span>
                  </td>

                  <td class="text-center">
                    <a
                      class="ca-admin-visit-eye"
                      href="detail-visite.php?id=<?= (int) $visite['id'] ?>"
                      aria-label="Consulter la demande de <?= htmlspecialchars($visite['membre_prenom'] . ' ' . $visite['membre_nom']) ?>"
                      title="Consulter"
                    >
                      <i class="bi bi-eye" aria-hidden="true"></i>
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>

              <!-- AUCUN RÉSULTAT -->
              <tr id="aucuneVisite" hidden>
                <td colspan="6" class="ca-admin-visits-empty">
                  <i class="bi bi-search" aria-hidden="true"></i>
                  <p>Aucune demande ne correspond à votre recherche.</p>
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
    const recherche = document.getElementById("rechercheVisite");
    const filtreStatut = document.getElementById("filtreStatut");
    const filtreCommune = document.getElementById("filtreCommune");

    const lignes = document.querySelectorAll(".ca-admin-visit-row");
    const compteur = document.getElementById("compteurVisites");
    const aucuneVisite = document.getElementById("aucuneVisite");

    // Paramètre éventuel provenant d'une autre page (ex. visites.php?statut=EN_ATTENTE).
    const parametres = new URLSearchParams(window.location.search);
    const statutInitial = parametres.get("statut");

    const statutsAutorises = ["EN_ATTENTE", "CONFIRMEE", "REFUSEE", "EFFECTUEE"];

    if (statutsAutorises.includes(statutInitial)) {
      filtreStatut.value = statutInitial;
    }

    // Rechercher sans tenir compte des accents ou des majuscules.
    function normaliser(texte) {
      return texte
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .toLowerCase()
        .trim();
    }

    function filtrerVisites() {
      const texteRecherche = normaliser(recherche.value);
      let nombreVisible = 0;

      lignes.forEach(function (ligne) {
        const membre = ligne.querySelector(".ca-admin-visit-member").textContent;
        const logement = ligne.querySelector(".ca-admin-visit-property").textContent;

        const texteLigne = normaliser(membre + " " + logement);

        const correspondRecherche = texteLigne.includes(texteRecherche);

        const correspondStatut =
          filtreStatut.value === "" || ligne.dataset.statut === filtreStatut.value;

        const correspondCommune =
          filtreCommune.value === "" || ligne.dataset.commune === filtreCommune.value;

        const afficher = correspondRecherche && correspondStatut && correspondCommune;

        ligne.hidden = !afficher;

        if (afficher) {
          nombreVisible++;
        }
      });

      compteur.textContent = nombreVisible + (nombreVisible === 1 ? " demande" : " demandes");

      aucuneVisite.hidden = nombreVisible > 0;
    }

    recherche.addEventListener("input", filtrerVisites);
    filtreStatut.addEventListener("change", filtrerVisites);
    filtreCommune.addEventListener("change", filtrerVisites);

    filtrerVisites();
  </script>

</body>
</html>
