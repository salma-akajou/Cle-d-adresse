<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || ($_SESSION['utilisateur_role'] ?? '') !== 'MEMBRE') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/membre/DetailVisiteControleur.php';

$controleur = new DetailVisiteControleur();
$donnees = $controleur->afficher();

$pageActuelle = '';
$visite = $donnees['visite'];

$types = ['APPARTEMENT' => 'Appartement', 'MAISON' => 'Maison', 'STUDIO' => 'Studio'];

$statutsLibelles = [
    'EN_ATTENTE' => 'En attente',
    'CONFIRMEE' => 'Confirmée',
    'REFUSEE' => 'Refusée',
    'EFFECTUEE' => 'Effectuée',
];

$preferencesLibelles = ['MATIN' => 'Matin', 'APRES_MIDI' => 'Après-midi'];

$mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

function formaterDateLongue2(string $date, array $mois)
{
    $horodatage = strtotime($date);

    return date('j', $horodatage) . ' ' . $mois[(int) date('n', $horodatage)] . ' ' . date('Y', $horodatage);
}

$montantTotal = $visite['loyer_hors_charges'] + $visite['charges_mensuelles'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Détail de la visite — Clé d’Adresse</title>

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

  <main class="ca-visit-detail-page">
    <div class="container ca-container">

      <!-- FIL D’ARIANE -->
      <nav aria-label="Fil d’Ariane">
        <ol class="breadcrumb ca-visit-detail-breadcrumb">
          <li class="breadcrumb-item"><a href="../public/accueil.php">Accueil</a></li>
          <li class="breadcrumb-item"><a href="visites.php">Mes visites</a></li>
          <li class="breadcrumb-item active" aria-current="page">Détail de la visite</li>
        </ol>
      </nav>

      <a class="ca-visit-detail-back" href="visites.php">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        Retour à mes visites
      </a>

      <!-- TITRE -->
      <div class="ca-visit-detail-heading">
        <h1>Ma visite</h1>
        <p>Retrouvez les informations de votre rendez-vous.</p>
      </div>

      <div class="row g-4 align-items-start">

        <!-- LOGEMENT -->
        <div class="col-lg-5">
          <article class="ca-vd-property" aria-labelledby="titreLogement">
            <img
              class="ca-vd-property-photo"
              src="../../assets/images/<?= htmlspecialchars($visite['photo_principale']) ?>"
              alt="<?= htmlspecialchars($visite['titre']) ?>"
            >

            <div class="ca-vd-property-content">
              <span class="ca-vd-property-type"><?= $types[$visite['type']] ?></span>

              <h2 id="titreLogement"><?= htmlspecialchars($visite['titre']) ?></h2>

              <p class="ca-vd-location">
                <i class="bi bi-geo-alt" aria-hidden="true"></i>
                <?= htmlspecialchars($visite['commune']) ?>
              </p>

              <div class="ca-vd-features">
                <span>
                  <i class="bi bi-arrows-fullscreen" aria-hidden="true"></i>
                  <?= (float) $visite['surface'] ?> m²
                </span>

                <span>
                  <i class="bi bi-door-open" aria-hidden="true"></i>
                  <?= (int) $visite['nb_pieces'] ?> <?= (int) $visite['nb_pieces'] === 1 ? 'pièce' : 'pièces' ?>
                </span>
              </div>

              <div class="ca-vd-price">
                <strong><?= number_format($montantTotal, 0, ',', ' ') ?> € <span>/ mois</span></strong>
                <small>charges comprises</small>
              </div>

              <a class="ca-vd-property-link" href="../public/detail-logement.php?id=<?= (int) $visite['logement_id'] ?>">
                Voir le logement
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
              </a>
            </div>
          </article>
        </div>

        <!-- RENDEZ-VOUS ET DEMANDE -->
        <div class="col-lg-7">

          <!-- RENDEZ-VOUS -->
          <section class="ca-vd-panel" aria-labelledby="titreRendezVous">
            <?php
            $classeEntete = [
                'EN_ATTENTE' => 'ca-vd-panel-header-pending',
                'CONFIRMEE' => 'ca-vd-panel-header-confirmed',
                'REFUSEE' => 'ca-vd-panel-header-refused',
                'EFFECTUEE' => 'ca-vd-panel-header-completed',
            ][$visite['statut']];

            $classeStatut = [
                'EN_ATTENTE' => 'ca-vd-status-pending',
                'CONFIRMEE' => '',
                'REFUSEE' => 'ca-vd-status-refused',
                'EFFECTUEE' => 'ca-vd-status-completed',
            ][$visite['statut']];
            ?>
            <div class="ca-vd-panel-header <?= $classeEntete ?>">
              <h2 id="titreRendezVous">Votre rendez-vous</h2>
              <span class="ca-vd-status <?= $classeStatut ?>"><?= $statutsLibelles[$visite['statut']] ?></span>
            </div>

            <div class="ca-vd-panel-body">

              <?php if ($visite['statut'] === 'CONFIRMEE' || $visite['statut'] === 'EFFECTUEE'): ?>
                <div class="ca-vd-appointment">
                  <span class="ca-vd-calendar-icon" aria-hidden="true">
                    <i class="bi bi-calendar2-week"></i>
                  </span>

                  <div>
                    <p class="ca-vd-appointment-date">
                      <?= formaterDateLongue2($visite['date_visite'], $mois) ?>
                    </p>

                    <p class="ca-vd-appointment-time">
                      À <?= substr($visite['heure_visite'], 0, 5) ?>
                    </p>
                  </div>
                </div>

                <div class="ca-vd-address">
                  <i class="bi bi-geo-alt" aria-hidden="true"></i>
                  <div>
                    <h3>Adresse du logement</h3>
                    <p><?= htmlspecialchars($visite['adresse']) ?> — <?= htmlspecialchars($visite['commune']) ?></p>
                  </div>
                </div>

                <div class="ca-vd-confirmation">
                  <i class="bi bi-check-circle" aria-hidden="true"></i>
                  <p>
                    <?= $visite['statut'] === 'CONFIRMEE'
                      ? 'Votre visite a été confirmée par notre équipe.'
                      : 'Cette visite a été réalisée.' ?>
                  </p>
                </div>
              <?php elseif ($visite['statut'] === 'EN_ATTENTE'): ?>
                <div class="ca-vd-confirmation ca-vd-confirmation-pending">
                  <i class="bi bi-hourglass-split" aria-hidden="true"></i>
                  <p>Votre demande est en attente de réponse de l’agence.</p>
                </div>
              <?php else: ?>
                <div class="ca-vd-confirmation ca-vd-confirmation-refused">
                  <i class="bi bi-x-circle" aria-hidden="true"></i>
                  <p>
                    <?= $visite['motif_refus'] !== null && $visite['motif_refus'] !== ''
                      ? htmlspecialchars($visite['motif_refus'])
                      : 'Votre demande de visite a été refusée par l’agence.' ?>
                  </p>
                </div>
              <?php endif; ?>

            </div>
          </section>

          <!-- DEMANDE INITIALE -->
          <section class="ca-vd-panel ca-vd-request" aria-labelledby="titreDemande">
            <div class="ca-vd-panel-header">
              <h2 id="titreDemande">Votre demande</h2>
            </div>

            <div class="ca-vd-panel-body">
              <dl class="ca-vd-request-information">
                <div>
                  <dt>Date de la demande</dt>
                  <dd><?= formaterDateLongue2(substr($visite['date_demande'], 0, 10), $mois) ?></dd>
                </div>

                <div>
                  <dt>Date souhaitée</dt>
                  <dd><?= formaterDateLongue2($visite['date_souhaitee'], $mois) ?></dd>
                </div>

                <div>
                  <dt>Préférence</dt>
                  <dd><?= $preferencesLibelles[$visite['preference']] ?></dd>
                </div>
              </dl>

              <?php if ($visite['message'] !== null && $visite['message'] !== ''): ?>
                <div class="ca-vd-message">
                  <h3>Votre message</h3>
                  <p><?= nl2br(htmlspecialchars($visite['message'])) ?></p>
                </div>
              <?php endif; ?>
            </div>
          </section>

        </div>
      </div>

    </div>
  </main>

  <?php require __DIR__ . '/../../layouts/membre/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
