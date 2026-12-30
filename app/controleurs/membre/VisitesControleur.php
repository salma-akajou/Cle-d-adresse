<?php

require_once __DIR__ . '/../../modeles/DemandeVisite.php';

/*
 * Contrôleur de la liste des demandes de visite du membre connecté.
 * Seule une demande encore en attente peut être supprimée.
 */
class VisitesControleur
{
    public function afficher()
    {
        $idMembre = (int) $_SESSION['utilisateur_id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
            $id = (int) ($_POST['id'] ?? 0);
            DemandeVisite::supprimer($id, $idMembre);

            header('Location: visites.php');
            exit;
        }

        return [
            'visites' => DemandeVisite::listerParMembre($idMembre),
        ];
    }
}
