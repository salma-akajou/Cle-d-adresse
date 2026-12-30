<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || ($_SESSION['utilisateur_role'] ?? '') !== 'ADMINISTRATEUR') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/TableauDeBordControleur.php';

$controleur = new TableauDeBordControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'tableau-de-bord';
$nombreEnAttente = $donnees['demandesEnAttente'];

$types = ['APPARTEMENT' => 'Appartement', 'MAISON' => 'Maison', 'STUDIO' => 'Studio'];
$preferencesLibelles = ['MATIN' => 'Matin', 'APRES_MIDI' => 'Après-midi'];

$joursAbreges = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];

function formaterDateAbregee(string $date, array $jours)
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

  <title>Administration — Clé d’Adresse</title>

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
        <h1>Tableau de bord</h1>

        <p>
          Un aperçu de vos logements et des visites à organiser.
        </p>
      </div>

      <a class="ca-admin-button ca-admin-button-primary" href="ajouter-logement.php">
        <i class="bi bi-plus-lg" aria-hidden="true"></i>
        Ajouter un logement
      </a>
    </div>

    <!-- STATISTIQUES -->
    <section class="row g-3 mb-4" aria-label="Statistiques">

      <div class="col-sm-6 col-xl-3">
        <div class="ca-admin-stat">
          <span class="ca-admin-stat-icon" aria-hidden="true">
            <i class="bi bi-house-door"></i>
          </span>

          <div>
            <strong><?= $donnees['logementsDisponibles'] ?></strong>
            <h2>Logements disponibles</h2>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3">
        <div class="ca-admin-stat">
          <span class="ca-admin-stat-icon" aria-hidden="true">
            <i class="bi bi-key"></i>
          </span>

          <div>
            <strong><?= $donnees['logementsLoues'] ?></strong>
            <h2>Logements loués</h2>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3">
        <div class="ca-admin-stat">
          <span class="ca-admin-stat-icon" aria-hidden="true">
            <i class="bi bi-card-list"></i>
          </span>

          <div>
            <strong><?= $donnees['demandesEnAttente'] ?></strong>
            <h2>Demandes en attente</h2>
          </div>
        </div>
      </div>

      <div class="col-sm-6 col-xl-3">
        <div class="ca-admin-stat">
          <span class="ca-admin-stat-icon" aria-hidden="true">
            <i class="bi bi-calendar2-week"></i>
          </span>

          <div>
            <strong><?= $donnees['visitesAVenir'] ?></strong>
            <h2>Visites à venir</h2>
          </div>
        </div>
      </div>

    </section>

    <div class="row g-4 mb-4">

      <!-- DEMANDES EN ATTENTE -->
      <div class="col-xl-8">
        <section class="ca-admin-panel h-100" aria-labelledby="titreDemandes">
          <div class="ca-admin-panel-heading">
            <h2 id="titreDemandes">Demandes à traiter</h2>

            <a class="ca-admin-text-link" href="visites.php?statut=EN_ATTENTE">
              Toutes les demandes
              <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
          </div>

          <?php if (empty($donnees['dernieresDemandes'])): ?>
            <p class="ca-admin-empty-text">Aucune demande en attente pour le moment.</p>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table ca-admin-table align-middle mb-0">
                <thead>
                  <tr>
                    <th scope="col">Membre</th>
                    <th scope="col">Logement</th>
                    <th scope="col">Date souhaitée</th>
                    <th scope="col" class="text-center"><span class="visually-hidden">Consulter</span></th>
                  </tr>
                </thead>

                <tbody>
                  <?php foreach ($donnees['dernieresDemandes'] as $demande): ?>
                    <tr>
                      <td>
                        <span class="ca-admin-table-name">
                          <?= htmlspecialchars($demande['membre_prenom'] . ' ' . $demande['membre_nom']) ?>
                        </span>
                      </td>

                      <td>
                        <span class="ca-admin-table-title"><?= htmlspecialchars($demande['logement_titre']) ?></span>
                        <small><?= htmlspecialchars($demande['commune']) ?></small>
                      </td>

                      <td>
                        <time datetime="<?= $demande['date_souhaitee'] ?>">
                          <?= formaterDateAbregee($demande['date_souhaitee'], $joursAbreges) ?>
                        </time>
                        <small><?= $preferencesLibelles[$demande['preference']] ?></small>
                      </td>

                      <td class="text-center">
                        <a
                          class="ca-admin-eye"
                          href="detail-visite.php?id=<?= (int) $demande['id'] ?>"
                          aria-label="Consulter la demande"
                          title="Consulter"
                        >
                          <i class="bi bi-eye" aria-hidden="true"></i>
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </section>
      </div>

      <!-- PROCHAINES VISITES -->
      <div class="col-xl-4">
        <section class="ca-admin-panel h-100" aria-labelledby="titreProchainesVisites">
          <div class="ca-admin-panel-heading">
            <h2 id="titreProchainesVisites">
              <i class="bi bi-calendar2-week" aria-hidden="true"></i>
              Prochaines visites
            </h2>
          </div>

          <?php if (empty($donnees['prochainesVisites'])): ?>
            <p class="ca-admin-empty-text">Aucune visite confirmée à venir.</p>
          <?php else: ?>
            <div class="ca-admin-appointments">
              <?php foreach ($donnees['prochainesVisites'] as $visite): ?>
                <a class="ca-admin-appointment" href="detail-visite.php?id=<?= (int) $visite['id'] ?>">
                  <time class="ca-admin-date-block" datetime="<?= $visite['date_visite'] ?>T<?= substr($visite['heure_visite'], 0, 5) ?>">
                    <strong><?= date('j', strtotime($visite['date_visite'])) ?></strong>
                    <span><?= $joursAbreges[(int) date('n', strtotime($visite['date_visite'])) - 1] ?></span>
                  </time>

                  <div class="ca-admin-appointment-content">
                    <h3><?= substr($visite['heure_visite'], 0, 5) ?> h · <?= htmlspecialchars($visite['membre_prenom'] . ' ' . $visite['membre_nom']) ?></h3>
                    <p><?= htmlspecialchars($visite['logement_titre']) ?></p>

                    <small>
                      <i class="bi bi-geo-alt" aria-hidden="true"></i>
                      <?= htmlspecialchars($visite['commune']) ?>
                    </small>
                  </div>
                </a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </section>
      </div>

    </div>

    <!-- LOGEMENTS RÉCENTS -->
    <section class="ca-admin-panel" aria-labelledby="titreLogementsRecents">
      <div class="ca-admin-panel-heading">
        <h2 id="titreLogementsRecents">
          <i class="bi bi-house-door" aria-hidden="true"></i>
          Logements récents
        </h2>

        <a class="ca-admin-text-link" href="logements.php">
          Voir les logements
          <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
      </div>

      <div class="row g-3">
        <?php foreach ($donnees['logementsRecents'] as $logement): ?>
          <div class="col-md-6 col-xl-4">
            <a class="ca-admin-property" href="modifier-logement.php?id=<?= (int) $logement['id'] ?>">
              <img
                src="../../assets/images/<?= htmlspecialchars($logement['photo_principale'] ?? '') ?>"
                alt="<?= htmlspecialchars($logement['titre']) ?>"
                loading="lazy"
              >

              <div class="ca-admin-property-content">
                <h3><?= htmlspecialchars($logement['titre']) ?></h3>

                <p>
                  <i class="bi bi-geo-alt" aria-hidden="true"></i>
                  <?= htmlspecialchars($logement['commune']) ?>
                </p>

                <span class="ca-admin-property-status">
                  <?= $logement['statut'] === 'DISPONIBLE' ? 'Disponible' : ($logement['statut'] === 'LOUE' ? 'Loué' : 'Retiré') ?>
                </span>

                <strong><?= number_format((float) $logement['loyer_hors_charges'] + (float) $logement['charges_mensuelles'], 0, ',', ' ') ?> € <small>/ mois</small></strong>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <?php require __DIR__ . '/../../layouts/admin/footer.php'; ?>

  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
