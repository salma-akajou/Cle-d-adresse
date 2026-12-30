<?php

session_start();

require_once __DIR__ . '/../../controleurs/public/ConnexionControleur.php';

$controleur = new ConnexionControleur();
$donnees = $controleur->afficher();

$pageActuelle = 'connexion';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Connexion — Clé d’Adresse</title>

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

  <main class="ca-auth-container">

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

    <!-- CARTE DE CONNEXION -->
    <div class="ca-auth-card">

      <!-- PHOTO -->
      <div class="ca-auth-visual">
        <img
          src="../../assets/images/logement-1-salon.png"
          alt="Salon lumineux avec un balcon ouvert sur la végétation"
        >

        <div class="ca-auth-caption">
          <h2>Votre prochaine adresse commence ici.</h2>
          <p>Retrouvez vos favoris et organisez vos visites.</p>
        </div>
      </div>

      <!-- FORMULAIRE -->
      <section class="ca-auth-content" aria-labelledby="titreConnexion">
        <p class="ca-auth-eyebrow">Heureux de vous revoir</p>

        <h1 id="titreConnexion">Se connecter</h1>

        <p class="ca-auth-intro">
          Accédez à votre espace et poursuivez votre
          recherche de logement.
        </p>

        <?php if (isset($donnees['erreurs']['general'])): ?>
          <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($donnees['erreurs']['general']) ?>
          </div>
        <?php endif; ?>

        <form method="post" novalidate>

          <div class="ca-auth-field">
            <label for="email">Adresse e-mail</label>

            <input
              class="form-control ca-auth-input<?= isset($donnees['erreurs']['email']) ? ' is-invalid' : '' ?>"
              type="email"
              id="email"
              name="email"
              placeholder="vous@exemple.fr"
              autocomplete="username"
              value="<?= htmlspecialchars($donnees['email']) ?>"
            >
            <?php if (isset($donnees['erreurs']['email'])): ?>
              <div class="invalid-feedback"><?= htmlspecialchars($donnees['erreurs']['email']) ?></div>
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
                autocomplete="current-password"
              >

              <button
                class="ca-auth-eye"
                id="afficherMotDePasse"
                type="button"
                aria-label="Afficher le mot de passe"
                aria-controls="motDePasse"
                aria-pressed="false"
              >
                <i class="bi bi-eye" aria-hidden="true"></i>
              </button>
            </div>
            <?php if (isset($donnees['erreurs']['mot_de_passe'])): ?>
              <div class="invalid-feedback d-block"><?= htmlspecialchars($donnees['erreurs']['mot_de_passe']) ?></div>
            <?php endif; ?>
          </div>

          <button class="ca-auth-submit" type="submit">
            Se connecter
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </button>

        </form>

        <p class="ca-auth-register">
          Pas encore de compte ?
          <a href="inscription.php">Créer un compte</a>
        </p>

      </section>

    </div>

    <!-- RETOUR -->
    <a class="ca-auth-back" href="accueil.php">
      <i class="bi bi-arrow-left" aria-hidden="true"></i>
      Retour à l’accueil
    </a>

  </main>

  <script>
    // Afficher ou masquer le mot de passe.
    const champMotDePasse = document.getElementById("motDePasse");
    const boutonAfficher = document.getElementById("afficherMotDePasse");

    boutonAfficher.addEventListener("click", function () {
      const afficher = champMotDePasse.type === "password";

      champMotDePasse.type = afficher ? "text" : "password";

      boutonAfficher.setAttribute("aria-pressed", afficher);
      boutonAfficher.setAttribute("aria-label", afficher ? "Masquer le mot de passe" : "Afficher le mot de passe");

      boutonAfficher.querySelector("i").className = afficher ? "bi bi-eye-slash" : "bi bi-eye";
    });
  </script>

</body>
</html>
