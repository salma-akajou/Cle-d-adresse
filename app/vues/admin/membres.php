<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || ($_SESSION['utilisateur_role'] ?? '') !== 'ADMINISTRATEUR') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/admin/MembresControleur.php';

$controleur = new MembresControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'membres';
$membres = $donnees['membres'];

$mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

function formaterDateLongueMembre(string $date, array $mois)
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

  <title>Liste des membres — Clé d’Adresse</title>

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
          <h1 class="ca-members-title">
            <i class="bi bi-people" aria-hidden="true"></i>
            Liste des membres
          </h1>

          <p>
            Retrouvez les coordonnées des membres inscrits sur la plateforme.
          </p>
        </div>
      </div>

      <!-- RECHERCHE -->
      <div class="ca-members-search">
        <label class="visually-hidden" for="rechercheMembre">
          Rechercher par nom, prénom ou e-mail
        </label>

        <i class="bi bi-search" aria-hidden="true"></i>

        <input
          class="form-control"
          type="search"
          id="rechercheMembre"
          placeholder="Rechercher par nom, prénom ou e-mail..."
          aria-controls="tableauMembres"
        >
      </div>

      <!-- COMPTEUR -->
      <p
        class="ca-members-count"
        id="compteurMembres"
        role="status"
        aria-atomic="true"
      >
        <?= count($membres) ?> <?= count($membres) === 1 ? 'membre' : 'membres' ?>
      </p>

      <!-- TABLEAU -->
      <div class="ca-members-table-wrap">
        <div class="table-responsive">
          <table
            class="table ca-members-table align-middle mb-0"
            id="tableauMembres"
          >
            <thead>
              <tr>
                <th scope="col">Membre</th>
                <th scope="col">Adresse e-mail</th>
                <th scope="col">Téléphone</th>
                <th scope="col">Date d’inscription</th>
              </tr>
            </thead>

            <tbody>

              <?php foreach ($membres as $membre): ?>
                <?php $initiales = mb_strtoupper(mb_substr($membre['prenom'], 0, 1) . mb_substr($membre['nom'], 0, 1)); ?>

                <tr class="ca-member-row">
                  <td>
                    <div class="ca-member-identity">
                      <span class="ca-member-initials" aria-hidden="true"><?= htmlspecialchars($initiales) ?></span>
                      <span class="ca-member-name"><?= htmlspecialchars($membre['prenom'] . ' ' . $membre['nom']) ?></span>
                    </div>
                  </td>

                  <td>
                    <a class="ca-member-email" href="mailto:<?= htmlspecialchars($membre['email']) ?>">
                      <i class="bi bi-envelope" aria-hidden="true"></i>
                      <span><?= htmlspecialchars($membre['email']) ?></span>
                    </a>
                  </td>

                  <td>
                    <a class="ca-member-phone" href="tel:<?= htmlspecialchars($membre['telephone']) ?>">
                      <?= htmlspecialchars($membre['telephone']) ?>
                    </a>
                  </td>

                  <td>
                    <time datetime="<?= substr($membre['date_inscription'], 0, 10) ?>">
                      <?= formaterDateLongueMembre(substr($membre['date_inscription'], 0, 10), $mois) ?>
                    </time>
                  </td>
                </tr>
              <?php endforeach; ?>

              <!-- AUCUN RÉSULTAT -->
              <tr id="aucunMembre" hidden>
                <td colspan="4" class="ca-members-empty">
                  <i class="bi bi-search" aria-hidden="true"></i>
                  <p>Aucun membre ne correspond à votre recherche.</p>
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
    const recherche = document.getElementById("rechercheMembre");
    const lignes = document.querySelectorAll(".ca-member-row");
    const compteur = document.getElementById("compteurMembres");
    const aucunMembre = document.getElementById("aucunMembre");

    // Recherche sans distinction de majuscules ou d'accents.
    function normaliser(texte) {
      return texte
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .toLowerCase()
        .trim();
    }

    function filtrerMembres() {
      const texteRecherche = normaliser(recherche.value);
      let nombreVisible = 0;

      lignes.forEach(function (ligne) {
        const nom = ligne.querySelector(".ca-member-name").textContent;
        const email = ligne.querySelector(".ca-member-email span").textContent;

        const correspond = normaliser(nom + " " + email).includes(texteRecherche);

        ligne.hidden = !correspond;

        if (correspond) {
          nombreVisible++;
        }
      });

      compteur.textContent = nombreVisible + (nombreVisible === 1 ? " membre" : " membres");

      aucunMembre.hidden = nombreVisible > 0;
    }

    recherche.addEventListener("input", filtrerMembres);
  </script>

</body>
</html>
