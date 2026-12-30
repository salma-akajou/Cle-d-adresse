<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || ($_SESSION['utilisateur_role'] ?? '') !== 'ADMINISTRATEUR') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/DetailVisiteControleur.php';

$controleur = new DetailVisiteControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'visites';
$demande = $donnees['demande'];
$erreursConfirmation = $donnees['erreursConfirmation'];
$erreursRefus = $donnees['erreursRefus'];

$types = ['APPARTEMENT' => 'Appartement', 'MAISON' => 'Maison', 'STUDIO' => 'Studio'];

$statutsLibelles = ['EN_ATTENTE' => 'En attente', 'CONFIRMEE' => 'Confirmée', 'REFUSEE' => 'Refusée', 'EFFECTUEE' => 'Effectuée'];
$statutsClasses = ['EN_ATTENTE' => '', 'CONFIRMEE' => 'ca-request-status-confirmed', 'REFUSEE' => 'ca-request-status-refused', 'EFFECTUEE' => 'ca-request-status-completed'];
$preferencesLibelles = ['MATIN' => 'Matin', 'APRES_MIDI' => 'Après-midi'];

$mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

function formaterDateLongueVisite(string $date, array $mois)
{
    $horodatage = strtotime($date);

    return date('j', $horodatage) . ' ' . $mois[(int) date('n', $horodatage)] . ' ' . date('Y', $horodatage);
}

$montantTotal = $demande['loyer_hors_charges'] + $demande['charges_mensuelles'];
$peutMarquerEffectuee = $demande['statut'] === 'CONFIRMEE' && strtotime($demande['date_visite'] . ' ' . $demande['heure_visite']) <= time();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Détail de la demande — Clé d’Adresse</title>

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

      <a class="ca-request-back" href="visites.php">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        Retour aux visites
      </a>

      <!-- TITRE -->
      <div class="ca-admin-page-heading">
        <div>
          <div class="ca-request-title-row">
            <h1>Détail de la demande</h1>

            <span class="ca-request-status <?= $statutsClasses[$demande['statut']] ?>">
              <?= $statutsLibelles[$demande['statut']] ?>
            </span>
          </div>

          <p>
            Consultez la demande et apportez une réponse au membre.
          </p>
        </div>
      </div>

      <?php if (isset($_GET['confirme'])): ?>
        <div class="alert alert-success ca-admin-alert" role="alert">La visite a été confirmée.</div>
      <?php elseif (isset($_GET['refuse'])): ?>
        <div class="alert alert-success ca-admin-alert" role="alert">La demande a été refusée.</div>
      <?php elseif (isset($_GET['effectue'])): ?>
        <div class="alert alert-success ca-admin-alert" role="alert">La visite a été marquée comme effectuée.</div>
      <?php endif; ?>

      <div class="row g-4 align-items-start">

        <!-- COLONNE GAUCHE -->
        <div class="col-lg-5">

          <!-- LOGEMENT -->
          <section class="ca-request-card" aria-labelledby="titreLogement">
            <img
              class="ca-request-property-photo"
              src="../../assets/images/<?= htmlspecialchars($demande['photo_principale'] ?? '') ?>"
              alt="<?= htmlspecialchars($demande['titre']) ?>"
            >

            <span class="ca-request-property-type"><?= $types[$demande['type']] ?></span>

            <h2 id="titreLogement"><?= htmlspecialchars($demande['titre']) ?></h2>

            <p class="ca-request-location">
              <i class="bi bi-geo-alt" aria-hidden="true"></i>
              <?= htmlspecialchars($demande['commune']) ?>
            </p>

            <p class="ca-request-address">
              <?= htmlspecialchars($demande['adresse']) ?> — <?= htmlspecialchars($demande['commune']) ?>
            </p>

            <div class="ca-request-property-bottom">

              <div class="ca-request-features">
                <span>
                  <i class="bi bi-arrows-fullscreen" aria-hidden="true"></i>
                  <?= (float) $demande['surface'] ?> m²
                </span>

                <span>
                  <i class="bi bi-door-open" aria-hidden="true"></i>
                  <?= (int) $demande['nb_pieces'] ?> <?= (int) $demande['nb_pieces'] === 1 ? 'pièce' : 'pièces' ?>
                </span>
              </div>

              <div class="ca-request-price">
                <strong><?= number_format($montantTotal, 0, ',', ' ') ?> € <span>/ mois</span></strong>
                <small>charges comprises</small>
              </div>

            </div>
          </section>

          <!-- MEMBRE -->
          <section class="ca-request-card mt-4" aria-labelledby="titreMembre">
            <h2 id="titreMembre">Le membre</h2>

            <ul class="ca-request-member">
              <li>
                <i class="bi bi-person" aria-hidden="true"></i>
                <strong><?= htmlspecialchars($demande['membre_prenom'] . ' ' . $demande['membre_nom']) ?></strong>
              </li>

              <li>
                <i class="bi bi-envelope" aria-hidden="true"></i>
                <a href="mailto:<?= htmlspecialchars($demande['membre_email']) ?>">
                  <?= htmlspecialchars($demande['membre_email']) ?>
                </a>
              </li>

              <li>
                <i class="bi bi-telephone" aria-hidden="true"></i>
                <a href="tel:<?= htmlspecialchars($demande['membre_telephone']) ?>">
                  <?= htmlspecialchars($demande['membre_telephone']) ?>
                </a>
              </li>
            </ul>
          </section>

        </div>

        <!-- COLONNE DROITE -->
        <div class="col-lg-7">

          <!-- DEMANDE INITIALE -->
          <section class="ca-request-card" aria-labelledby="titreDemande">
            <h2 id="titreDemande">La demande</h2>

            <dl class="ca-request-information">
              <div>
                <dt>Reçue le</dt>
                <dd>
                  <time datetime="<?= substr($demande['date_demande'], 0, 10) ?>">
                    <?= formaterDateLongueVisite(substr($demande['date_demande'], 0, 10), $mois) ?>
                  </time>
                </dd>
              </div>

              <div>
                <dt>Date souhaitée</dt>
                <dd>
                  <time datetime="<?= $demande['date_souhaitee'] ?>">
                    <?= formaterDateLongueVisite($demande['date_souhaitee'], $mois) ?>
                  </time>
                </dd>
              </div>

              <div>
                <dt>Préférence</dt>
                <dd><?= $preferencesLibelles[$demande['preference']] ?></dd>
              </div>
            </dl>

            <?php if ($demande['message'] !== null && $demande['message'] !== ''): ?>
              <div class="ca-request-member-message">
                <h3>Message du membre</h3>
                <p><?= nl2br(htmlspecialchars($demande['message'])) ?></p>
              </div>
            <?php endif; ?>
          </section>

          <!-- RÉPONSE -->
          <section id="section-reponse" class="ca-request-card mt-4" aria-labelledby="titreReponse">
            <h2 id="titreReponse"><?= $demande['statut'] === 'EN_ATTENTE' ? 'Répondre à la demande' : 'Réponse de l’agence' ?></h2>

            <?php if ($demande['statut'] === 'EN_ATTENTE'): ?>

              <!-- CONFIRMATION -->
              <form method="post" action="detail-visite.php?id=<?= (int) $demande['id'] ?>#section-reponse" novalidate>
                <input type="hidden" name="action" value="confirmer">

                <h3 class="ca-request-action-title">
                  <i class="bi bi-calendar2-week" aria-hidden="true"></i>
                  Confirmer un rendez-vous
                </h3>

                <?php if (isset($erreursConfirmation['general'])): ?>
                  <p class="invalid-feedback d-block"><?= htmlspecialchars($erreursConfirmation['general']) ?></p>
                <?php else: ?>
                  <p class="ca-request-help">Fixez la date et l’heure de la visite.</p>
                <?php endif; ?>

                <div class="row g-3">
                  <div class="col-sm-6">
                    <label class="ca-request-label" for="dateVisite">Date de visite</label>

                    <input
                      class="form-control ca-request-control"
                      type="date"
                      id="dateVisite"
                      name="date_visite"
                      value="<?= htmlspecialchars($_POST['date_visite'] ?? $demande['date_souhaitee']) ?>"
                      required
                    >
                  </div>

                  <div class="col-sm-6">
                    <label class="ca-request-label" for="heureVisite">Heure</label>

                    <input
                      class="form-control ca-request-control"
                      type="time"
                      id="heureVisite"
                      name="heure_visite"
                      value="<?= htmlspecialchars($_POST['heure_visite'] ?? '10:00') ?>"
                      required
                    >
                  </div>
                </div>

                <button class="ca-admin-button ca-admin-button-primary ca-request-submit" type="submit">
                  Confirmer la visite
                </button>
              </form>

              <div class="ca-request-separator" aria-hidden="true">
                <span>ou</span>
              </div>

              <!-- REFUS -->
              <form method="post" action="detail-visite.php?id=<?= (int) $demande['id'] ?>#section-reponse" novalidate>
                <input type="hidden" name="action" value="refuser">

                <h3 class="ca-request-action-title ca-request-refusal-title">
                  <i class="bi bi-x-circle" aria-hidden="true"></i>
                  Refuser la demande
                </h3>

                <label class="ca-request-label" for="motifRefus">
                  Motif du refus <span>*</span>
                </label>

                <textarea
                  class="form-control ca-request-control<?= isset($erreursRefus['motif_refus']) ? ' is-invalid' : '' ?>"
                  id="motifRefus"
                  name="motif_refus"
                  rows="3"
                  placeholder="Expliquez le motif du refus..."
                  required
                ><?= htmlspecialchars($_POST['motif_refus'] ?? '') ?></textarea>

                <?php if (isset($erreursRefus['motif_refus'])): ?>
                  <p class="invalid-feedback d-block"><?= htmlspecialchars($erreursRefus['motif_refus']) ?></p>
                <?php endif; ?>

                <button class="ca-admin-button ca-request-refuse-button ca-request-submit" type="submit">
                  Refuser la demande
                </button>
              </form>

            <?php elseif ($demande['statut'] === 'CONFIRMEE'): ?>

              <div class="ca-request-appointment">
                <span class="ca-request-calendar-icon" aria-hidden="true">
                  <i class="bi bi-calendar2-week"></i>
                </span>

                <div>
                  <p class="ca-request-appointment-date">
                    <?= formaterDateLongueVisite($demande['date_visite'], $mois) ?>
                  </p>

                  <p class="ca-request-appointment-time">
                    À <?= substr($demande['heure_visite'], 0, 5) ?>
                  </p>
                </div>
              </div>

              <div class="ca-request-confirmed-notice">
                <i class="bi bi-check-circle" aria-hidden="true"></i>
                <p>Cette visite a été confirmée au membre.</p>
              </div>

              <?php if ($peutMarquerEffectuee): ?>
                <form method="post" action="detail-visite.php?id=<?= (int) $demande['id'] ?>">
                  <input type="hidden" name="action" value="marquer_effectuee">

                  <button class="ca-admin-button ca-admin-button-primary ca-request-submit" type="submit">
                    Marquer comme effectuée
                  </button>
                </form>
              <?php else: ?>
                <p class="ca-request-response-note">
                  La visite pourra être marquée comme effectuée après l’heure prévue du rendez-vous.
                </p>
              <?php endif; ?>

              <form
                method="post"
                action="detail-visite.php?id=<?= (int) $demande['id'] ?>"
                class="ca-request-delete-form"
                onsubmit="return confirm('Supprimer cette visite confirmée ?');"
              >
                <input type="hidden" name="action" value="supprimer">

                <button class="ca-admin-button ca-request-delete-button" type="submit">
                  Supprimer cette visite
                </button>
              </form>

            <?php elseif ($demande['statut'] === 'REFUSEE'): ?>

              <div class="ca-request-refused-notice">
                <i class="bi bi-x-circle" aria-hidden="true"></i>
                <p>Cette demande de visite a été refusée.</p>
              </div>

              <div class="ca-request-refusal-reason">
                <h3>Motif du refus</h3>
                <p><?= nl2br(htmlspecialchars($demande['motif_refus'] ?? '')) ?></p>
              </div>

            <?php else: ?>

              <div class="ca-request-appointment">
                <span class="ca-request-calendar-icon" aria-hidden="true">
                  <i class="bi bi-calendar2-week"></i>
                </span>

                <div>
                  <p class="ca-request-appointment-date">
                    <?= formaterDateLongueVisite($demande['date_visite'], $mois) ?>
                  </p>

                  <p class="ca-request-appointment-time">
                    À <?= substr($demande['heure_visite'], 0, 5) ?>
                  </p>
                </div>
              </div>

              <div class="ca-request-completed-notice">
                <i class="bi bi-check-circle" aria-hidden="true"></i>
                <p>Cette visite a été réalisée.</p>
              </div>

              <p class="ca-request-response-note">
                Les visites effectuées sont conservées et ne peuvent plus être modifiées ou supprimées.
              </p>

            <?php endif; ?>

          </section>

        </div>
      </div>

      <footer class="ca-admin-footer">
        Clé d’Adresse · Administration
      </footer>

    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
