<?php

session_start();

if (!isset($_SESSION['utilisateur_id']) || ($_SESSION['utilisateur_role'] ?? '') !== 'MEMBRE') {
    header('Location: ../public/connexion.php');
    exit;
}

require_once __DIR__ . '/../../controleurs/membre/ProfilControleur.php';

$controleur = new ProfilControleur();
$donnees = $controleur->afficher();

$pageActuelle = '';
$utilisateur = $donnees['utilisateur'];
$erreursCoordonnees = $donnees['erreursCoordonnees'];
$erreursMotDePasse = $donnees['erreursMotDePasse'];
$succesCoordonnees = $donnees['succesCoordonnees'];
$succesMotDePasse = $donnees['succesMotDePasse'];

$initiales = mb_strtoupper(mb_substr($utilisateur['prenom'], 0, 1) . mb_substr($utilisateur['nom'], 0, 1));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Mon profil — Clé d’Adresse</title>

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

  <main class="ca-profile-page">
    <div class="container ca-container">

      <!-- FIL D’ARIANE -->
      <nav aria-label="Fil d’Ariane">
        <ol class="breadcrumb ca-profile-breadcrumb">
          <li class="breadcrumb-item"><a href="../public/accueil.php">Accueil</a></li>
          <li class="breadcrumb-item active" aria-current="page">Mon profil</li>
        </ol>
      </nav>

      <!-- TITRE -->
      <div class="ca-profile-heading">
        <p class="ca-eyebrow mb-2">Mon compte</p>
        <h1>Mon profil</h1>
        <p>Mettez à jour vos coordonnées et votre mot de passe.</p>
      </div>

      <!-- CARTE DU PROFIL -->
      <div class="ca-profile-card">

        <!-- IDENTITÉ -->
        <div class="ca-profile-identity">
          <span class="ca-profile-avatar"><?= htmlspecialchars($initiales) ?></span>

          <div>
            <h2><?= htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']) ?></h2>
            <p>Membre</p>
          </div>
        </div>

        <div class="row g-0">

          <!-- COORDONNÉES -->
          <section id="section-coordonnees" class="col-lg-7 ca-profile-section" aria-labelledby="titreCoordonnees">
            <div class="ca-profile-section-heading">
              <span aria-hidden="true">01</span>
              <h2 id="titreCoordonnees">Mes coordonnées</h2>
            </div>

            <form method="post" action="profil.php#section-coordonnees" class="ca-profile-form" novalidate>
              <input type="hidden" name="action" value="coordonnees">

              <?php if ($succesCoordonnees): ?>
                <p class="ca-profile-message" role="status">Vos informations ont été mises à jour.</p>
              <?php endif; ?>

              <div class="row gx-3">
                <div class="col-sm-6">
                  <div class="ca-profile-field">
                    <label for="nom">Nom</label>

                    <input
                      class="form-control ca-profile-input<?= isset($erreursCoordonnees['nom']) ? ' is-invalid' : '' ?>"
                      type="text"
                      id="nom"
                      name="nom"
                      value="<?= htmlspecialchars($utilisateur['nom']) ?>"
                      autocomplete="family-name"
                      maxlength="50"
                    >

                    <?php if (isset($erreursCoordonnees['nom'])): ?>
                      <div class="invalid-feedback d-block"><?= htmlspecialchars($erreursCoordonnees['nom']) ?></div>
                    <?php endif; ?>
                  </div>
                </div>

                <div class="col-sm-6">
                  <div class="ca-profile-field">
                    <label for="prenom">Prénom</label>

                    <input
                      class="form-control ca-profile-input<?= isset($erreursCoordonnees['prenom']) ? ' is-invalid' : '' ?>"
                      type="text"
                      id="prenom"
                      name="prenom"
                      value="<?= htmlspecialchars($utilisateur['prenom']) ?>"
                      autocomplete="given-name"
                      maxlength="50"
                    >

                    <?php if (isset($erreursCoordonnees['prenom'])): ?>
                      <div class="invalid-feedback d-block"><?= htmlspecialchars($erreursCoordonnees['prenom']) ?></div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>

              <div class="ca-profile-field">
                <label for="email">Adresse e-mail</label>

                <input
                  class="form-control ca-profile-input<?= isset($erreursCoordonnees['email']) ? ' is-invalid' : '' ?>"
                  type="email"
                  id="email"
                  name="email"
                  value="<?= htmlspecialchars($utilisateur['email']) ?>"
                  autocomplete="email"
                  maxlength="100"
                >

                <?php if (isset($erreursCoordonnees['email'])): ?>
                  <div class="invalid-feedback d-block"><?= htmlspecialchars($erreursCoordonnees['email']) ?></div>
                <?php endif; ?>
              </div>

              <div class="ca-profile-field">
                <label for="telephone">Téléphone</label>

                <input
                  class="form-control ca-profile-input<?= isset($erreursCoordonnees['telephone']) ? ' is-invalid' : '' ?>"
                  type="tel"
                  id="telephone"
                  name="telephone"
                  value="<?= htmlspecialchars($utilisateur['telephone']) ?>"
                  autocomplete="tel"
                  maxlength="20"
                >

                <?php if (isset($erreursCoordonnees['telephone'])): ?>
                  <div class="invalid-feedback d-block"><?= htmlspecialchars($erreursCoordonnees['telephone']) ?></div>
                <?php endif; ?>
              </div>

              <div class="ca-profile-form-bottom">
                <button class="ca-profile-button ca-profile-button-primary" type="submit">
                  Enregistrer mes informations
                </button>
              </div>

            </form>
          </section>

          <!-- MOT DE PASSE -->
          <section id="section-mot-de-passe" class="col-lg-5 ca-profile-section ca-profile-password-section" aria-labelledby="titreMotDePasse">
            <div class="ca-profile-section-heading">
              <span aria-hidden="true">02</span>
              <h2 id="titreMotDePasse">Mon mot de passe</h2>
            </div>

            <form method="post" action="profil.php#section-mot-de-passe" class="ca-profile-form" novalidate>
              <input type="hidden" name="action" value="mot_de_passe">

              <?php if ($succesMotDePasse): ?>
                <p class="ca-profile-message" role="status">Votre mot de passe a été modifié.</p>
              <?php endif; ?>

              <div class="ca-profile-field">
                <label for="motDePasseActuel">Mot de passe actuel</label>

                <div class="ca-profile-password">
                  <input
                    class="form-control ca-profile-input<?= isset($erreursMotDePasse['mot_de_passe_actuel']) ? ' is-invalid' : '' ?>"
                    type="password"
                    id="motDePasseActuel"
                    name="mot_de_passe_actuel"
                    autocomplete="current-password"
                  >

                  <button
                    class="ca-profile-eye"
                    type="button"
                    data-password-target="motDePasseActuel"
                    aria-controls="motDePasseActuel"
                    aria-label="Afficher le mot de passe actuel"
                    aria-pressed="false"
                  >
                    <i class="bi bi-eye" aria-hidden="true"></i>
                  </button>
                </div>

                <?php if (isset($erreursMotDePasse['mot_de_passe_actuel'])): ?>
                  <div class="invalid-feedback d-block"><?= htmlspecialchars($erreursMotDePasse['mot_de_passe_actuel']) ?></div>
                <?php endif; ?>
              </div>

              <div class="ca-profile-field">
                <label for="nouveauMotDePasse">Nouveau mot de passe</label>

                <div class="ca-profile-password">
                  <input
                    class="form-control ca-profile-input<?= isset($erreursMotDePasse['nouveau_mot_de_passe']) ? ' is-invalid' : '' ?>"
                    type="password"
                    id="nouveauMotDePasse"
                    name="nouveau_mot_de_passe"
                    autocomplete="new-password"
                    aria-describedby="aideNouveauMotDePasse"
                  >

                  <button
                    class="ca-profile-eye"
                    type="button"
                    data-password-target="nouveauMotDePasse"
                    aria-controls="nouveauMotDePasse"
                    aria-label="Afficher le nouveau mot de passe"
                    aria-pressed="false"
                  >
                    <i class="bi bi-eye" aria-hidden="true"></i>
                  </button>
                </div>

                <?php if (isset($erreursMotDePasse['nouveau_mot_de_passe'])): ?>
                  <div class="invalid-feedback d-block"><?= htmlspecialchars($erreursMotDePasse['nouveau_mot_de_passe']) ?></div>
                <?php endif; ?>

                <p class="ca-profile-hint" id="aideNouveauMotDePasse">Au moins 8 caractères.</p>
              </div>

              <div class="ca-profile-field">
                <label for="confirmationMotDePasse">Confirmer le nouveau mot de passe</label>

                <div class="ca-profile-password">
                  <input
                    class="form-control ca-profile-input<?= isset($erreursMotDePasse['confirmation_mot_de_passe']) ? ' is-invalid' : '' ?>"
                    type="password"
                    id="confirmationMotDePasse"
                    name="confirmation_mot_de_passe"
                    autocomplete="new-password"
                  >

                  <button
                    class="ca-profile-eye"
                    type="button"
                    data-password-target="confirmationMotDePasse"
                    aria-controls="confirmationMotDePasse"
                    aria-label="Afficher la confirmation du mot de passe"
                    aria-pressed="false"
                  >
                    <i class="bi bi-eye" aria-hidden="true"></i>
                  </button>
                </div>

                <?php if (isset($erreursMotDePasse['confirmation_mot_de_passe'])): ?>
                  <div class="invalid-feedback d-block"><?= htmlspecialchars($erreursMotDePasse['confirmation_mot_de_passe']) ?></div>
                <?php endif; ?>
              </div>

              <div class="ca-profile-form-bottom">
                <button class="ca-profile-button ca-profile-button-outline" type="submit">
                  Modifier mon mot de passe
                </button>
              </div>

            </form>
          </section>

        </div>
      </div>

    </div>
  </main>

  <?php require __DIR__ . '/../../layouts/membre/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Afficher ou masquer chaque mot de passe.
    document.querySelectorAll("[data-password-target]").forEach(function (bouton) {
      bouton.addEventListener("click", function () {
        const champ = document.getElementById(bouton.dataset.passwordTarget);
        const afficher = champ.type === "password";

        champ.type = afficher ? "text" : "password";
        bouton.setAttribute("aria-pressed", afficher);
        bouton.querySelector("i").className = afficher ? "bi bi-eye-slash" : "bi bi-eye";
      });
    });
  </script>

</body>
</html>
