<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité FAVORI (association membre ↔ logement).
 */
class Favori
{
    public static function estFavori(int $idMembre, int $idLogement)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT 1 FROM FAVORI WHERE utilisateur_id = ? AND logement_id = ?'
        );
        $stmt->execute([$idMembre, $idLogement]);

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    public static function ajouter(int $idMembre, int $idLogement)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'INSERT IGNORE INTO FAVORI (utilisateur_id, logement_id) VALUES (?, ?)'
        );
        $stmt->execute([$idMembre, $idLogement]);
    }

    public static function retirer(int $idMembre, int $idLogement)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'DELETE FROM FAVORI WHERE utilisateur_id = ? AND logement_id = ?'
        );
        $stmt->execute([$idMembre, $idLogement]);
    }

    // Logements favoris d'un membre, du plus récemment ajouté au plus ancien.
    public static function listerParMembre(int $idMembre)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT l.id, l.titre, l.type, l.commune, l.surface, l.nb_pieces,
                    l.loyer_hors_charges, l.charges_mensuelles,
                    (SELECT chemin FROM PHOTO WHERE logement_id = l.id AND est_principale = 1 LIMIT 1) AS photo_principale
             FROM FAVORI f
             INNER JOIN LOGEMENT l ON l.id = f.logement_id
             WHERE f.utilisateur_id = ?
             ORDER BY f.date_ajout DESC'
        );
        $stmt->execute([$idMembre]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
