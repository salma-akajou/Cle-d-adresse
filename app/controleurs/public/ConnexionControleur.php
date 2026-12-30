<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur de la connexion (membres et administrateur).
 */
class ConnexionControleur
{
    public function afficher()
    {
        $erreurs = [];
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $motDePasse = $_POST['mot_de_passe'] ?? '';

            if ($email === '') {
                $erreurs['email'] = 'L’adresse e-mail est obligatoire.';
            }

            if ($motDePasse === '') {
                $erreurs['mot_de_passe'] = 'Le mot de passe est obligatoire.';
            }

            if (empty($erreurs)) {
                $utilisateur = Utilisateur::trouverParEmail($email);

                if ($utilisateur !== null && password_verify($motDePasse, $utilisateur['mot_de_passe_hash'])) {
                    $_SESSION['utilisateur_id'] = $utilisateur['id'];
                    $_SESSION['utilisateur_nom'] = $utilisateur['nom'];
                    $_SESSION['utilisateur_prenom'] = $utilisateur['prenom'];
                    $_SESSION['utilisateur_role'] = $utilisateur['role'];

                    // Nouvel identifiant de session après la connexion
                    // (empêche la réutilisation d'un ancien identifiant).
                    session_regenerate_id(true);

                    if ($utilisateur['role'] === 'ADMINISTRATEUR') {
                        header('Location: ../admin/tableau-de-bord.php');
                    } else {
                        header('Location: accueil.php');
                    }

                    exit;
                }

                $erreurs['general'] = 'Adresse e-mail ou mot de passe incorrect.';
            }
        }

        return [
            'erreurs' => $erreurs,
            'email' => $email,
        ];
    }
}
