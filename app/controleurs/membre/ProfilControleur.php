<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur du profil du membre connecté.
 * Deux formulaires indépendants : coordonnées et mot de passe.
 */
class ProfilControleur
{
    public function afficher()
    {
        $idMembre = (int) $_SESSION['utilisateur_id'];
        $utilisateur = Utilisateur::trouverParId($idMembre);

        $erreursCoordonnees = [];
        $erreursMotDePasse = [];
        $succesCoordonnees = false;
        $succesMotDePasse = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'coordonnees') {
                $nom = trim($_POST['nom'] ?? '');
                $prenom = trim($_POST['prenom'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $telephone = trim($_POST['telephone'] ?? '');

                // On réaffiche les valeurs saisies, même en cas d'erreur.
                $utilisateur['nom'] = $nom;
                $utilisateur['prenom'] = $prenom;
                $utilisateur['email'] = $email;
                $utilisateur['telephone'] = $telephone;

                if ($nom === '') {
                    $erreursCoordonnees['nom'] = 'Le nom est obligatoire.';
                }

                if ($prenom === '') {
                    $erreursCoordonnees['prenom'] = 'Le prénom est obligatoire.';
                }

                if ($telephone === '') {
                    $erreursCoordonnees['telephone'] = 'Le téléphone est obligatoire.';
                }

                if ($email === '') {
                    $erreursCoordonnees['email'] = 'L’adresse e-mail est obligatoire.';
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $erreursCoordonnees['email'] = 'L’adresse e-mail n’est pas valide.';
                } elseif (Utilisateur::emailExistePourAutre($email, $idMembre)) {
                    $erreursCoordonnees['email'] = 'Un compte existe déjà avec cette adresse e-mail.';
                }

                if (empty($erreursCoordonnees)) {
                    Utilisateur::mettreAJourCoordonnees($idMembre, $nom, $prenom, $email, $telephone);
                    $_SESSION['utilisateur_nom'] = $nom;
                    $_SESSION['utilisateur_prenom'] = $prenom;
                    $succesCoordonnees = true;
                }
            }

            if ($action === 'mot_de_passe') {
                $actuel = $_POST['mot_de_passe_actuel'] ?? '';
                $nouveau = $_POST['nouveau_mot_de_passe'] ?? '';
                $confirmation = $_POST['confirmation_mot_de_passe'] ?? '';

                if ($actuel === '') {
                    $erreursMotDePasse['mot_de_passe_actuel'] = 'Le mot de passe actuel est obligatoire.';
                } elseif (!password_verify($actuel, $utilisateur['mot_de_passe_hash'])) {
                    $erreursMotDePasse['mot_de_passe_actuel'] = 'Le mot de passe actuel est incorrect.';
                }

                if ($nouveau === '') {
                    $erreursMotDePasse['nouveau_mot_de_passe'] = 'Le nouveau mot de passe est obligatoire.';
                } elseif (strlen($nouveau) < 8) {
                    $erreursMotDePasse['nouveau_mot_de_passe'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
                }

                if ($confirmation === '') {
                    $erreursMotDePasse['confirmation_mot_de_passe'] = 'La confirmation du mot de passe est obligatoire.';
                } elseif ($nouveau !== '' && $nouveau !== $confirmation) {
                    $erreursMotDePasse['confirmation_mot_de_passe'] = 'Les mots de passe ne correspondent pas.';
                }

                if (empty($erreursMotDePasse)) {
                    Utilisateur::changerMotDePasse($idMembre, $nouveau);
                    $succesMotDePasse = true;
                }
            }
        }

        return [
            'utilisateur' => $utilisateur,
            'erreursCoordonnees' => $erreursCoordonnees,
            'erreursMotDePasse' => $erreursMotDePasse,
            'succesCoordonnees' => $succesCoordonnees,
            'succesMotDePasse' => $succesMotDePasse,
        ];
    }
}
