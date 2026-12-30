<?php

require_once __DIR__ . '/../../modeles/Logement.php';
require_once __DIR__ . '/../../modeles/DemandeVisite.php';

/*
 * Contrôleur du tableau de bord administrateur.
 */
class TableauDeBordControleur
{
    public function afficher()
    {
        $logementsParStatut = Logement::compterParStatut();

        return [
            'logementsDisponibles' => $logementsParStatut['DISPONIBLE'],
            'logementsLoues' => $logementsParStatut['LOUE'],
            'demandesEnAttente' => DemandeVisite::compterEnAttente(),
            'visitesAVenir' => DemandeVisite::compterVisitesAVenir(),
            'dernieresDemandes' => DemandeVisite::dernieresDemandesEnAttente(5),
            'prochainesVisites' => DemandeVisite::prochainesVisitesConfirmees(5),
            'logementsRecents' => array_slice(Logement::listerTous(), 0, 3),
        ];
    }
}
