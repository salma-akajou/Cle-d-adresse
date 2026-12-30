<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité LOGEMENT.
 * Seuls les logements au statut DISPONIBLE apparaissent dans le
 * catalogue public.
 */
class Logement
{
    // Les 17 communes de Mayotte, dans l'ordre du dictionnaire de données.
    public const COMMUNES = [
        'Acoua', 'Bandraboua', 'Bandrélé', 'Boueni', 'Chiconi', 'Chirongui',
        'Dembéni', 'Dzaoudzi', 'Kani-Kéli', 'Koungou', 'Mamoudzou',
        'M\'Tsamboro', 'M\'Tsangamouji', 'Ouangani', 'Pamandzi', 'Sada', 'Tsingoni',
    ];

    // Construit la clause WHERE commune/type/budget, commune aux
    // méthodes de recherche et de comptage, pour rester cohérentes.
    private static function clauseRecherche(string $commune, string $type, string $budgetMax, array &$parametres)
    {
        $clause = "WHERE statut = 'DISPONIBLE'";

        if ($commune !== '') {
            $clause .= ' AND commune = ?';
            $parametres[] = $commune;
        }

        if ($type !== '') {
            $clause .= ' AND type = ?';
            $parametres[] = $type;
        }

        if ($budgetMax !== '') {
            $clause .= ' AND (loyer_hors_charges + charges_mensuelles) <= ?';
            $parametres[] = $budgetMax;
        }

        return $clause;
    }

    public static function rechercherDisponibles(string $commune, string $type, string $budgetMax)
    {
        global $pdo;

        $parametres = [];
        $clause = self::clauseRecherche($commune, $type, $budgetMax, $parametres);

        $sql = "SELECT id, titre, type, commune, surface, nb_pieces, loyer_hors_charges, charges_mensuelles,
                    (SELECT chemin FROM PHOTO WHERE logement_id = LOGEMENT.id AND est_principale = 1 LIMIT 1) AS photo_principale
                FROM LOGEMENT
                $clause
                ORDER BY date_creation DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametres);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Une sélection de logements disponibles pour la page d'accueil.
    public static function selectionPourAccueil(int $nombre)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT id, titre, type, commune, surface, nb_pieces, loyer_hors_charges, charges_mensuelles,
                    (SELECT chemin FROM PHOTO WHERE logement_id = LOGEMENT.id AND est_principale = 1 LIMIT 1) AS photo_principale
             FROM LOGEMENT
             WHERE statut = 'DISPONIBLE'
             ORDER BY date_creation DESC
             LIMIT $nombre"
        );
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouverParId(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT * FROM LOGEMENT WHERE id = ?');
        $stmt->execute([$id]);

        $logement = $stmt->fetch(PDO::FETCH_ASSOC);

        return $logement !== false ? $logement : null;
    }

    // Tous les logements (tous statuts confondus), pour l'espace administrateur.
    public static function listerTous()
    {
        global $pdo;

        $stmt = $pdo->query(
            "SELECT id, titre, type, commune, surface, nb_pieces, loyer_hors_charges, charges_mensuelles, statut,
                    (SELECT chemin FROM PHOTO WHERE logement_id = LOGEMENT.id AND est_principale = 1 LIMIT 1) AS photo_principale,
                    EXISTS (SELECT 1 FROM DEMANDE_VISITE WHERE logement_id = LOGEMENT.id) AS a_des_demandes
             FROM LOGEMENT
             ORDER BY date_creation DESC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function compterParStatut()
    {
        global $pdo;

        $stmt = $pdo->query('SELECT statut, COUNT(*) AS total FROM LOGEMENT GROUP BY statut');
        $resultats = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        return [
            'DISPONIBLE' => (int) ($resultats['DISPONIBLE'] ?? 0),
            'LOUE' => (int) ($resultats['LOUE'] ?? 0),
            'RETIRE' => (int) ($resultats['RETIRE'] ?? 0),
        ];
    }

    public static function aDesDemandes(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT 1 FROM DEMANDE_VISITE WHERE logement_id = ? LIMIT 1');
        $stmt->execute([$id]);

        return $stmt->fetch() !== false;
    }

    public static function ajouter(array $donnees)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'INSERT INTO LOGEMENT (titre, description, type, commune, adresse, surface, nb_pieces, loyer_hors_charges, charges_mensuelles, statut)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $donnees['titre'], $donnees['description'], $donnees['type'], $donnees['commune'], $donnees['adresse'],
            $donnees['surface'], $donnees['nb_pieces'], $donnees['loyer_hors_charges'], $donnees['charges_mensuelles'], $donnees['statut'],
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function modifier(int $id, array $donnees)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'UPDATE LOGEMENT
             SET titre = ?, description = ?, type = ?, commune = ?, adresse = ?, surface = ?, nb_pieces = ?,
                 loyer_hors_charges = ?, charges_mensuelles = ?, statut = ?, date_modification = NOW()
             WHERE id = ?'
        );
        $stmt->execute([
            $donnees['titre'], $donnees['description'], $donnees['type'], $donnees['commune'], $donnees['adresse'],
            $donnees['surface'], $donnees['nb_pieces'], $donnees['loyer_hors_charges'], $donnees['charges_mensuelles'], $donnees['statut'],
            $id,
        ]);
    }

    // Un logement associé à une demande de visite ne peut pas être supprimé (contrainte en base).
    public static function supprimer(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare('DELETE FROM LOGEMENT WHERE id = ?');
        $stmt->execute([$id]);
    }
}
