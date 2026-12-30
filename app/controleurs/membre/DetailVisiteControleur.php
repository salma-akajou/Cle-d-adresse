<?php

require_once __DIR__ . '/../../modeles/DemandeVisite.php';

/*
 * Contrôleur du détail d'une demande de visite du membre connecté.
 */
class DetailVisiteControleur
{
    public function afficher()
    {
        $idMembre = (int) $_SESSION['utilisateur_id'];
        $id = (int) ($_GET['id'] ?? 0);

        $visite = DemandeVisite::trouverParId($id);

        if ($visite === null || (int) $visite['utilisateur_id'] !== $idMembre) {
            header('Location: visites.php');
            exit;
        }

        return [
            'visite' => $visite,
        ];
    }
}
