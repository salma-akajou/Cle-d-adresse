<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || ($_SESSION['utilisateur_role'] ?? '') !== 'MEMBRE') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/membre/VisitesControleur.php';

$controleur = new VisitesControleur();
$donnees = $controleur->afficher();

$pageActuelle = '';
$visites = $donnees['visites'];

$types = ['APPARTEMENT' => 'Appartement', 'MAISON' => 'Maison', 'STUDIO' => 'Studio'];

$statutsLibelles = [
    'EN_ATTENTE' => 'En attente',
    'CONFIRMEE' => 'Confirmée',
    'REFUSEE' => 'Refusée',
    'EFFECTUEE' => 'Effectuée',
];

$statutsClasses = [
    'EN_ATTENTE' => 'ca-visit-status-pending',
    'CONFIRMEE' => 'ca-visit-status-confirmed',
    'REFUSEE' => 'ca-visit-status-refused',
    'EFFECTUEE' => 'ca-visit-status-completed',
];

$preferencesLibelles = ['MATIN' => 'Matin', 'APRES_MIDI' => 'Après-midi'];

$joursSemaine = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
$mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

function formaterDateLongue(string $date, array $mois)
{
    $horodatage = strtotime($date);

    return date('j', $horodatage) . ' ' . $mois[(int) date('n', $horodatage)] . ' ' . date('Y', $horodatage);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Mes visites — Clé d’Adresse</title>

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

  <main class="ca-visits-page">
    <div class="container ca-container">

      <!-- FIL D’ARIANE -->
      <nav aria-label="Fil d’Ariane">
        <ol class="breadcrumb ca-visits-breadcrumb">
          <li class="breadcrumb-item"><a href="../public/accueil.php">Accueil</a></li>
          <li class="breadcrumb-item active" aria-current="page">Mes visites</li>
        </ol>
      </nav>

      <!-- EN-TÊTE ET FILTRE -->
      <section class="ca-visits-heading" aria-labelledby="titreVisites">
        <div>
          <p class="ca-eyebrow mb-2">Mes rendez-vous</p>

          <h1 id="titreVisites">Mes visites</h1>

          <p class="ca-visits-intro">
            Suivez vos demandes et retrouvez les visites
            confirmées par notre équipe.
          </p>
        </div>

        <div class="ca-visits-filter">
          <label for="filtreStatut">Statut</label>

          <select class="form-select" id="filtreStatut">
            <option value="TOUS">Tous les statuts</option>
            <option value="EN_ATTENTE">En attente</option>
            <option value="CONFIRMEE">Confirmée</option>
            <option value="REFUSEE">Refusée</option>
            <option value="EFFECTUEE">Effectuée</option>
          </select>
        </div>
      </section>

      <!-- LISTE -->
      <section id="listeVisites" aria-label="Mes demandes de visite">

        <?php foreach ($visites as $visite): ?>
          <article class="ca-visit-card" data-statut="<?= $visite['statut'] ?>">

            <img
              class="ca-visit-photo"
              src="../../assets/images/<?= htmlspecialchars($visite['photo_principale']) ?>"
              alt="<?= htmlspecialchars($visite['titre']) ?>"
              loading="lazy"
            >

            <div class="ca-visit-content">
              <h2><?= htmlspecialchars($visite['titre']) ?></h2>

              <p class="ca-visit-location">
                <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                <?= htmlspecialchars($visite['commune']) ?>
              </p>

              <div class="ca-visit-information<?= $visite['statut'] === 'EFFECTUEE' ? ' ca-visit-information-single' : '' ?>">

                <?php if ($visite['statut'] === 'CONFIRMEE'): ?>
                  <div>
                    <span class="ca-visit-label">Votre souhait</span>
                    <p>
                      <?= formaterDateLongue($visite['date_souhaitee'], $mois) ?>
                      · <?= $preferencesLibelles[$visite['preference']] ?>
                    </p>
                  </div>

                  <div>
                    <span class="ca-visit-label">Visite confirmée</span>
                    <p class="ca-visit-date">
                      <?= formaterDateLongue($visite['date_visite'], $mois) ?>
                      à <?= substr($visite['heure_visite'], 0, 5) ?>
                    </p>
                  </div>
                <?php elseif ($visite['statut'] === 'EN_ATTENTE'): ?>
                  <div>
                    <span class="ca-visit-label">Votre souhait</span>
                    <p>
                      <?= formaterDateLongue($visite['date_souhaitee'], $mois) ?>
                      · <?= $preferencesLibelles[$visite['preference']] ?>
                    </p>
                  </div>

                  <div class="ca-visit-response">
                    <p>En attente de réponse de l’agence.</p>
                  </div>
                <?php elseif ($visite['statut'] === 'REFUSEE'): ?>
                  <div>
                    <span class="ca-visit-label">Votre souhait</span>
                    <p>
                      <?= formaterDateLongue($visite['date_souhaitee'], $mois) ?>
                      · <?= $preferencesLibelles[$visite['preference']] ?>
                    </p>
                  </div>

                  <div class="ca-visit-response">
                    <p>Consultez le détail pour connaître le motif du refus.</p>
                  </div>
                <?php else: ?>
                  <div>
                    <span class="ca-visit-label">Visite réalisée</span>
                    <p class="ca-visit-date">
                      <?= formaterDateLongue($visite['date_visite'], $mois) ?>
                      à <?= substr($visite['heure_visite'], 0, 5) ?>
                    </p>
                  </div>
                <?php endif; ?>

              </div>
            </div>

            <div class="ca-visit-side">
              <span class="ca-visit-status <?= $statutsClasses[$visite['statut']] ?>">
                <?= $statutsLibelles[$visite['statut']] ?>
              </span>

              <div class="ca-visit-actions">
                <a
                  class="ca-visit-action"
                  href="detail-visite.php?id=<?= (int) $visite['id'] ?>"
                  aria-label="Consulter la visite de <?= htmlspecialchars($visite['titre']) ?>"
                  title="Consulter"
                >
                  <i class="bi bi-eye" aria-hidden="true"></i>
                </a>

                <?php if ($visite['statut'] === 'EN_ATTENTE'): ?>
                  <form
                    method="post"
                    action="visites.php"
                    onsubmit="return confirm('Voulez-vous supprimer cette demande de visite ?');"
                  >
                    <input type="hidden" name="action" value="supprimer">
                    <input type="hidden" name="id" value="<?= (int) $visite['id'] ?>">

                    <button
                      class="ca-visit-action ca-visit-delete"
                      type="submit"
                      aria-label="Supprimer la demande pour <?= htmlspecialchars($visite['titre']) ?>"
                      title="Supprimer"
                    >
                      <i class="bi bi-trash3" aria-hidden="true"></i>
                    </button>
                  </form>
                <?php endif; ?>
              </div>
            </div>

          </article>
        <?php endforeach; ?>

      </section>

      <!-- AUCUNE DEMANDE -->
      <?php if (empty($visites)): ?>
        <div class="ca-visits-empty" role="status">
          <i class="bi bi-calendar2-week" aria-hidden="true"></i>
          <h2>Aucune visite à afficher</h2>
          <p>Vous n’avez pas encore de demande de visite. Explorez les annonces pour en programmer une.</p>
        </div>
      <?php endif; ?>

      <!-- AUCUN RÉSULTAT POUR LE FILTRE CHOISI -->
      <div class="ca-visits-empty" id="visitesVides" role="status" hidden>
        <i class="bi bi-calendar2-week" aria-hidden="true"></i>
        <h2>Aucune visite à afficher</h2>
        <p>Aucune demande ne correspond au statut sélectionné.</p>
      </div>

    </div>
  </main>

  <?php require __DIR__ . '/../../layouts/membre/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Filtrage affiché/masqué uniquement : aucune donnée n'est rechargée.
    const filtreStatut = document.getElementById("filtreStatut");
    const listeVisites = document.getElementById("listeVisites");
    const visitesVides = document.getElementById("visitesVides");

    function filtrerVisites() {
      const statutChoisi = filtreStatut.value;
      const cartes = listeVisites.querySelectorAll(".ca-visit-card");

      let nombreVisible = 0;

      cartes.forEach(function (carte) {
        const afficher = statutChoisi === "TOUS" || carte.dataset.statut === statutChoisi;
        carte.hidden = !afficher;

        if (afficher) {
          nombreVisible++;
        }
      });

      visitesVides.hidden = nombreVisible > 0 || cartes.length === 0;
    }

    filtreStatut.addEventListener("change", filtrerVisites);
  </script>

</body>
</html>
