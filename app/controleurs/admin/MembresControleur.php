<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur de la liste des membres (espace administrateur).
 * La recherche est appliquée côté client en JavaScript, comme dans la
 * maquette : le contrôleur fournit la liste complète.
 */
class MembresControleur
{
    public function afficher()
    {
        return [
            'membres' => Utilisateur::listerMembres(),
        ];
    }
}
