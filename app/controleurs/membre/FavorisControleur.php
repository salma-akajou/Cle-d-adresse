<?php

require_once __DIR__ . '/../../modeles/Favori.php';

/*
 * Contrôleur de la liste des favoris du membre connecté.
 */
class FavorisControleur
{
    public function afficher()
    {
        $idMembre = (int) $_SESSION['utilisateur_id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'retirer') {
            $idLogement = (int) ($_POST['id_logement'] ?? 0);
            Favori::retirer($idMembre, $idLogement);

            header('Location: favoris.php');
            exit;
        }

        return [
            'favoris' => Favori::listerParMembre($idMembre),
        ];
    }
}
