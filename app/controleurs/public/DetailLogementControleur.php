<?php

require_once __DIR__ . '/../../modeles/Logement.php';
require_once __DIR__ . '/../../modeles/Photo.php';
require_once __DIR__ . '/../../modeles/Favori.php';
require_once __DIR__ . '/../../modeles/DemandeVisite.php';

/*
 * Contrôleur de la fiche détail d'un logement.
 * Le formulaire de demande de visite est visible par tous, mais son envoi
 * nécessite d'être connecté en tant que membre : un visiteur non connecté
 * qui l'envoie est redirigé vers la page de connexion.
 */
class DetailLogementControleur
{
    public function afficher()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $logement = Logement::trouverParId($id);

        if ($logement === null) {
            header('Location: annonces.php');
            exit;
        }

        $estMembre = isset($_SESSION['utilisateur_id']) && ($_SESSION['utilisateur_role'] ?? '') === 'MEMBRE';
        $idMembre = $estMembre ? (int) $_SESSION['utilisateur_id'] : 0;

        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if (!$estMembre && ($action === 'favori' || $action === 'demande_visite')) {
                header('Location: connexion.php');
                exit;
            }

            if ($action === 'favori') {
                if (Favori::estFavori($idMembre, $id)) {
                    Favori::retirer($idMembre, $id);
                } else {
                    Favori::ajouter($idMembre, $id);
                }

                header('Location: detail-logement.php?id=' . $id);
                exit;
            }

            if ($action === 'demande_visite' && $logement['statut'] === 'DISPONIBLE') {
                $dateSouhaitee = $_POST['date_souhaitee'] ?? '';
                $preference = $_POST['preference'] ?? '';
                $message = trim($_POST['message'] ?? '');

                if ($dateSouhaitee === '') {
                    $erreurs['date_souhaitee'] = 'La date souhaitée est obligatoire.';
                } elseif ($dateSouhaitee < date('Y-m-d')) {
                    $erreurs['date_souhaitee'] = 'La date souhaitée ne peut pas être dans le passé.';
                }

                if (!in_array($preference, ['MATIN', 'APRES_MIDI'], true)) {
                    $erreurs['preference'] = 'La préférence de visite est obligatoire.';
                }

                if (empty($erreurs) && DemandeVisite::aDemandeEnCours($idMembre, $id)) {
                    $erreurs['general'] = 'Vous avez déjà une demande en cours pour ce logement.';
                }

                if (empty($erreurs)) {
                    DemandeVisite::creer($idMembre, $id, $dateSouhaitee, $preference, $message);
                    header('Location: detail-logement.php?id=' . $id . '&demande=1');
                    exit;
                }
            }
        }

        return [
            'logement' => $logement,
            'photos' => Photo::listerParLogement($id),
            'estMembre' => $estMembre,
            'estFavori' => $estMembre ? Favori::estFavori($idMembre, $id) : false,
            'erreurs' => $erreurs,
        ];
    }
}
