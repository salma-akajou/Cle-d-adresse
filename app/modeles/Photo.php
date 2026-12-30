<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité PHOTO.
 * Un logement possède au moins une photo et une seule photo principale.
 */
class Photo
{
    // La photo principale est toujours en premier.
    public static function listerParLogement(int $logementId)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT id, chemin, est_principale
             FROM PHOTO
             WHERE logement_id = ?
             ORDER BY est_principale DESC, id ASC'
        );
        $stmt->execute([$logementId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouverParId(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT id, chemin, est_principale, logement_id FROM PHOTO WHERE id = ?');
        $stmt->execute([$id]);

        $photo = $stmt->fetch(PDO::FETCH_ASSOC);

        return $photo !== false ? $photo : null;
    }

    public static function ajouter(int $logementId, string $chemin, bool $principale)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'INSERT INTO PHOTO (chemin, est_principale, logement_id) VALUES (?, ?, ?)'
        );
        $stmt->execute([$chemin, $principale ? 1 : 0, $logementId]);

        return (int) $pdo->lastInsertId();
    }

    public static function definirPrincipale(int $logementId, int $photoId)
    {
        global $pdo;

        $pdo->prepare('UPDATE PHOTO SET est_principale = 0 WHERE logement_id = ?')->execute([$logementId]);
        $pdo->prepare('UPDATE PHOTO SET est_principale = 1 WHERE id = ? AND logement_id = ?')->execute([$photoId, $logementId]);
    }

    public static function supprimer(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare('DELETE FROM PHOTO WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function compterParLogement(int $logementId)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM PHOTO WHERE logement_id = ?');
        $stmt->execute([$logementId]);

        return (int) $stmt->fetchColumn();
    }
}
