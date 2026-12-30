<?php

require_once __DIR__ . '/../../modeles/Logement.php';

/*
 * Contrôleur du catalogue public. La recherche (commune, type, budget)
 * est transmise en GET, pour pouvoir être reprise depuis l'accueil et
 * partagée par lien.
 */
class AnnoncesControleur
{
    public function afficher()
    {
        $commune = trim($_GET['commune'] ?? '');
        $type = trim($_GET['type'] ?? '');
        $budget = trim($_GET['budget'] ?? '');

        // Un budget mal formé est ignoré plutôt que de provoquer une erreur.
        if ($budget !== '' && (!is_numeric($budget) || (float) $budget < 0)) {
            $budget = '';
        }

        $logements = Logement::rechercherDisponibles($commune, $type, $budget);

        return [
            'logements' => $logements,
            'total' => count($logements),
            'commune' => $commune,
            'type' => $type,
            'budget' => $budget,
        ];
    }
}
