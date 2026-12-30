<?php

session_start();

require_once __DIR__ . '/../../controleurs/public/InscriptionControleur.php';

$controleur = new InscriptionControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'inscription';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Inscription — Clé d’Adresse</title>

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

<body class="ca-site ca-auth-page">

  <main class="ca-auth-container ca-register-container">

    <!-- LOGO -->
    <div class="ca-auth-brand-wrap">
      <a class="ca-brand ca-auth-brand" href="accueil.php">
        <span class="ca-brand-icon" aria-hidden="true">
          <i class="bi bi-house-door"></i>
          <i class="bi bi-key"></i>
        </span>

        <span>Clé d’Adresse</span>
      </a>
    </div>

    <!-- CARTE D’INSCRIPTION -->
    <div class="ca-auth-card ca-register-card">

      <!-- PHOTO -->
      <div class="ca-auth-visual">
        <img
          src="../../assets/images/logement-1-salon.png"
          alt="Appartement lumineux ouvert sur un balcon"
        >

        <div class="ca-auth-caption">
          <h2>
            Une nouvelle adresse,
            de nouvelles possibilités.
          </h2>

          <p>
            Enregistrez vos favoris et demandez vos visites
            en quelques clics.
          </p>
        </div>
      </div>

      <!-- FORMULAIRE -->
      <section class="ca-auth-content ca-register-content" aria-labelledby="titreInscription">
        <p class="ca-auth-eyebrow">Bienvenue chez vous</p>

        <h1 id="titreInscription">Créer un compte</h1>

        <p class="ca-auth-intro">
          Commencez votre recherche et trouvez le logement
          qui vous ressemble.
        </p>

        <?php if (isset($donnees['erreurs']['general'])): ?>
          <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($donnees['erreurs']['general']) ?>
          </div>
        <?php endif; ?>

        <form method="post" novalidate>

          <div class="row gx-3">

            <div class="col-sm-6">
              <div class="ca-auth-field">
                <label for="nom">Nom</label>

                <input
                  class="form-control ca-auth-input<?= isset($donnees['erreurs']['nom']) ? ' is-invalid' : '' ?>"
                  type="text"
                  id="nom"
                  name="nom"
                  placeholder="Votre nom"
                  autocomplete="family-name"
                  maxlength="50"
                  value="<?= htmlspecialchars($donnees['valeurs']['nom']) ?>"
                >
                <?php if (isset($donnees['erreurs']['nom'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['nom']) ?></div>
                <?php endif; ?>
              </div>
            </div>

            <div class="col-sm-6">
              <div class="ca-auth-field">
                <label for="prenom">Prénom</label>

                <input
                  class="form-control ca-auth-input<?= isset($donnees['erreurs']['prenom']) ? ' is-invalid' : '' ?>"
                  type="text"
                  id="prenom"
                  name="prenom"
                  placeholder="Votre prénom"
                  autocomplete="given-name"
                  maxlength="50"
                  value="<?= htmlspecialchars($donnees['valeurs']['prenom']) ?>"
                >
                <?php if (isset($donnees['erreurs']['prenom'])): ?>
                  <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['prenom']) ?></div>
                <?php endif; ?>
              </div>
            </div>

          </div>

          <div class="ca-auth-field">
            <label for="email">Adresse e-mail</label>

            <input
              class="form-control ca-auth-input<?= isset($donnees['erreurs']['email']) ? ' is-invalid' : '' ?>"
              type="email"
              id="email"
              name="email"
              placeholder="vous@exemple.fr"
              autocomplete="email"
              maxlength="100"
              value="<?= htmlspecialchars($donnees['valeurs']['email']) ?>"
            >
            <?php if (isset($donnees['erreurs']['email'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['email']) ?></div>
            <?php endif; ?>
          </div>

          <div class="ca-auth-field">
            <label for="telephone">Téléphone</label>

            <input
              class="form-control ca-auth-input<?= isset($donnees['erreurs']['telephone']) ? ' is-invalid' : '' ?>"
              type="tel"
              id="telephone"
              name="telephone"
              placeholder="Votre numéro de téléphone"
              autocomplete="tel"
              maxlength="20"
              value="<?= htmlspecialchars($donnees['valeurs']['telephone']) ?>"
            >
            <?php if (isset($donnees['erreurs']['telephone'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['telephone']) ?></div>
            <?php endif; ?>
          </div>

          <div class="ca-auth-field">
            <label for="motDePasse">Mot de passe</label>

            <div class="ca-auth-password">
              <input
                class="form-control ca-auth-input<?= isset($donnees['erreurs']['mot_de_passe']) ? ' is-invalid' : '' ?>"
                type="password"
                id="motDePasse"
                name="mot_de_passe"
                placeholder="Votre mot de passe"
                autocomplete="new-password"
                aria-describedby="aideMotDePasse"
              >

              <button
                class="ca-auth-eye"
                type="button"
                data-password-target="motDePasse"
                aria-controls="motDePasse"
                aria-label="Afficher le mot de passe"
                aria-pressed="false"
              >
                <i class="bi bi-eye" aria-hidden="true"></i>
              </button>
            </div>
            <?php if (isset($donnees['erreurs']['mot_de_passe'])): ?>
              <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreurs']['mot_de_passe']) ?></div>
            <?php endif; ?>

            <p class="ca-register-hint" id="aideMotDePasse">Au moins 8 caractères.</p>
          </div>

          <div class="ca-auth-field">
            <label for="confirmation">Confirmer le mot de passe</label>

            <div class="ca-auth-password">
              <input
                class="form-control ca-auth-input<?= isset($donnees['erreurs']['confirmation']) ? ' is-invalid' : '' ?>"
                type="password"
                id="confirmation"
                name="confirmation"
                placeholder="Confirmez votre mot de passe"
                autocomplete="new-password"
              >

              <button
                class="ca-auth-eye"
                type="button"
                data-password-target="confirmation"
                aria-controls="confirmation"
                aria-label="Afficher la confirmation du mot de passe"
                aria-pressed="false"
              >
                <i class="bi bi-eye" aria-hidden="true"></i>
              </button>
            </div>
            <?php if (isset($donnees['erreurs']['confirmation'])): ?>
              <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreurs']['confirmation']) ?></div>
            <?php endif; ?>
          </div>

          <button class="ca-auth-submit" type="submit">
            Créer mon compte
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </button>

        </form>

        <p class="ca-auth-register ca-register-login">
          Déjà un compte ?
          <a href="connexion.php">Se connecter</a>
        </p>

      </section>

    </div>

    <!-- RETOUR -->
    <a class="ca-auth-back" href="accueil.php">
      <i class="bi bi-arrow-left" aria-hidden="true"></i>
      Retour à l’accueil
    </a>

  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Afficher ou masquer chaque mot de passe.
    document.querySelectorAll("[data-password-target]").forEach(function (bouton) {
      bouton.addEventListener("click", function () {
        const champ = document.getElementById(bouton.dataset.passwordTarget);
        const afficher = champ.type === "password";
        const estConfirmation = champ.id === "confirmation";

        champ.type = afficher ? "text" : "password";

        bouton.setAttribute("aria-pressed", afficher);

        const nomChamp = estConfirmation ? "la confirmation du mot de passe" : "le mot de passe";
        bouton.setAttribute("aria-label", (afficher ? "Masquer " : "Afficher ") + nomChamp);

        bouton.querySelector("i").className = afficher ? "bi bi-eye-slash" : "bi bi-eye";
      });
    });
  </script>

</body>
</html>
