<?php

require_once __DIR__ . '/../../modeles/Logement.php';

class AccueilControleur
{
    public function afficher()
    {
        return [
            'logements' => Logement::selectionPourAccueil(2),
        ];
    }
}
