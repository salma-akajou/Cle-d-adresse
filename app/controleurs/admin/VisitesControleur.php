<?php

require_once __DIR__ . '/../../modeles/DemandeVisite.php';

/*
 * Contrôleur de la liste des demandes de visite (espace administrateur).
 * La recherche et les filtres sont appliqués côté client en JavaScript,
 * comme dans la maquette : le contrôleur fournit la liste complète.
 */
class VisitesControleur
{
    public function afficher()
    {
        return [
            'visites' => DemandeVisite::listerToutes(),
        ];
    }
}
