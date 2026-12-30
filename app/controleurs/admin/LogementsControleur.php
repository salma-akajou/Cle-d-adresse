<?php

require_once __DIR__ . '/../../modeles/Logement.php';

/*
 * Contrôleur de la liste des logements (espace administrateur).
 * La recherche et les filtres sont appliqués côté client en JavaScript,
 * comme dans la maquette : le contrôleur fournit la liste complète.
 */
class LogementsControleur
{
    public function afficher()
    {
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
            $id = (int) ($_POST['id'] ?? 0);

            if (Logement::aDesDemandes($id)) {
                $erreur = 'Ce logement possède des demandes de visite : il ne peut pas être supprimé.';
            } else {
                Logement::supprimer($id);

                header('Location: logements.php?supprime=1');
                exit;
            }
        }

        return [
            'logements' => Logement::listerTous(),
            'erreur' => $erreur,
        ];
    }
}
