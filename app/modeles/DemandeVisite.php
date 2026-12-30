<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité DEMANDE_VISITE.
 */
class DemandeVisite
{
    public static function creer(int $idMembre, int $idLogement, string $dateSouhaitee, string $preference, string $message)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'INSERT INTO DEMANDE_VISITE (date_souhaitee, preference, message, utilisateur_id, logement_id)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$dateSouhaitee, $preference, $message !== '' ? $message : null, $idMembre, $idLogement]);

        return (int) $pdo->lastInsertId();
    }

    // Une seule demande en attente ou confirmée est autorisée par membre et par logement.
    public static function aDemandeEnCours(int $idMembre, int $idLogement)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT 1 FROM DEMANDE_VISITE
             WHERE utilisateur_id = ? AND logement_id = ? AND statut IN ('EN_ATTENTE', 'CONFIRMEE')
             LIMIT 1"
        );
        $stmt->execute([$idMembre, $idLogement]);

        return $stmt->fetch() !== false;
    }

    // Demandes d'un membre, les plus récentes en premier.
    public static function listerParMembre(int $idMembre)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT d.id, d.date_demande, d.date_souhaitee, d.preference, d.statut,
                    d.date_visite, d.heure_visite,
                    l.id AS logement_id, l.titre, l.type, l.commune,
                    (SELECT chemin FROM PHOTO WHERE logement_id = l.id AND est_principale = 1 LIMIT 1) AS photo_principale
             FROM DEMANDE_VISITE d
             INNER JOIN LOGEMENT l ON l.id = d.logement_id
             WHERE d.utilisateur_id = ?
             ORDER BY d.date_demande DESC'
        );
        $stmt->execute([$idMembre]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Détail complet d'une demande, avec les informations du logement concerné.
    public static function trouverParId(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT d.*, l.titre, l.type, l.commune, l.adresse, l.surface, l.nb_pieces,
                    l.loyer_hors_charges, l.charges_mensuelles,
                    (SELECT chemin FROM PHOTO WHERE logement_id = l.id AND est_principale = 1 LIMIT 1) AS photo_principale
             FROM DEMANDE_VISITE d
             INNER JOIN LOGEMENT l ON l.id = d.logement_id
             WHERE d.id = ?'
        );
        $stmt->execute([$id]);

        $demande = $stmt->fetch(PDO::FETCH_ASSOC);

        return $demande !== false ? $demande : null;
    }

    // Seule une demande encore en attente peut être supprimée par le membre.
    public static function supprimer(int $id, int $idMembre)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "DELETE FROM DEMANDE_VISITE WHERE id = ? AND utilisateur_id = ? AND statut = 'EN_ATTENTE'"
        );
        $stmt->execute([$id, $idMembre]);

        return $stmt->rowCount() > 0;
    }

    // Toutes les demandes, avec les informations du membre et du logement, pour l'espace administrateur.
    public static function listerToutes()
    {
        global $pdo;

        $stmt = $pdo->query(
            'SELECT d.id, d.date_demande, d.date_souhaitee, d.preference, d.statut, d.date_visite, d.heure_visite,
                    u.nom AS membre_nom, u.prenom AS membre_prenom, u.telephone AS membre_telephone,
                    l.id AS logement_id, l.titre AS logement_titre, l.commune
             FROM DEMANDE_VISITE d
             INNER JOIN UTILISATEUR u ON u.id = d.utilisateur_id
             INNER JOIN LOGEMENT l ON l.id = d.logement_id
             ORDER BY d.date_demande DESC'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Détail complet d'une demande, avec les informations du logement et du membre concernés.
    public static function trouverDetailAdmin(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT d.*,
                    l.titre, l.type, l.commune, l.adresse, l.surface, l.nb_pieces,
                    l.loyer_hors_charges, l.charges_mensuelles, l.statut AS logement_statut,
                    (SELECT chemin FROM PHOTO WHERE logement_id = l.id AND est_principale = 1 LIMIT 1) AS photo_principale,
                    u.nom AS membre_nom, u.prenom AS membre_prenom, u.email AS membre_email, u.telephone AS membre_telephone
             FROM DEMANDE_VISITE d
             INNER JOIN LOGEMENT l ON l.id = d.logement_id
             INNER JOIN UTILISATEUR u ON u.id = d.utilisateur_id
             WHERE d.id = ?'
        );
        $stmt->execute([$id]);

        $demande = $stmt->fetch(PDO::FETCH_ASSOC);

        return $demande !== false ? $demande : null;
    }

    // Un logement ne peut pas avoir deux visites confirmées au même instant,
    // de même pour un membre. On exclut la demande en cours de confirmation.
    public static function aUnConflitDeCreneau(int $idLogement, int $idMembre, string $dateVisite, string $heureVisite, int $idAExclure)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT 1 FROM DEMANDE_VISITE
             WHERE statut = 'CONFIRMEE' AND date_visite = ? AND heure_visite = ? AND id != ?
               AND (logement_id = ? OR utilisateur_id = ?)
             LIMIT 1"
        );
        $stmt->execute([$dateVisite, $heureVisite, $idAExclure, $idLogement, $idMembre]);

        return $stmt->fetch() !== false;
    }

    public static function confirmer(int $id, string $dateVisite, string $heureVisite)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "UPDATE DEMANDE_VISITE
             SET statut = 'CONFIRMEE', date_visite = ?, heure_visite = ?
             WHERE id = ? AND statut = 'EN_ATTENTE'"
        );
        $stmt->execute([$dateVisite, $heureVisite, $id]);

        return $stmt->rowCount() > 0;
    }

    public static function refuser(int $id, string $motif)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "UPDATE DEMANDE_VISITE SET statut = 'REFUSEE', motif_refus = ? WHERE id = ? AND statut = 'EN_ATTENTE'"
        );
        $stmt->execute([$motif, $id]);

        return $stmt->rowCount() > 0;
    }

    // Une visite confirmée ne peut être marquée effectuée qu'après l'heure prévue.
    public static function marquerEffectuee(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "UPDATE DEMANDE_VISITE
             SET statut = 'EFFECTUEE'
             WHERE id = ? AND statut = 'CONFIRMEE' AND TIMESTAMP(date_visite, heure_visite) <= NOW()"
        );
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }

    // L'administrateur ne supprime que les demandes/visites qui ne pourront pas avoir lieu.
    public static function supprimerParAdmin(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "DELETE FROM DEMANDE_VISITE WHERE id = ? AND statut IN ('EN_ATTENTE', 'CONFIRMEE')"
        );
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }

    public static function compterEnAttente()
    {
        global $pdo;

        return (int) $pdo->query("SELECT COUNT(*) FROM DEMANDE_VISITE WHERE statut = 'EN_ATTENTE'")->fetchColumn();
    }

    public static function compterVisitesAVenir()
    {
        global $pdo;

        return (int) $pdo->query(
            "SELECT COUNT(*) FROM DEMANDE_VISITE WHERE statut = 'CONFIRMEE' AND TIMESTAMP(date_visite, heure_visite) > NOW()"
        )->fetchColumn();
    }

    // Les demandes les plus récentes encore en attente, pour le tableau de bord.
    public static function dernieresDemandesEnAttente(int $limite)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT d.id, d.date_souhaitee, d.preference,
                    u.nom AS membre_nom, u.prenom AS membre_prenom,
                    l.titre AS logement_titre, l.commune
             FROM DEMANDE_VISITE d
             INNER JOIN UTILISATEUR u ON u.id = d.utilisateur_id
             INNER JOIN LOGEMENT l ON l.id = d.logement_id
             WHERE d.statut = 'EN_ATTENTE'
             ORDER BY d.date_demande DESC
             LIMIT $limite"
        );
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Les prochaines visites confirmées à venir, pour le tableau de bord.
    public static function prochainesVisitesConfirmees(int $limite)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT d.id, d.date_visite, d.heure_visite,
                    u.nom AS membre_nom, u.prenom AS membre_prenom,
                    l.titre AS logement_titre, l.commune
             FROM DEMANDE_VISITE d
             INNER JOIN UTILISATEUR u ON u.id = d.utilisateur_id
             INNER JOIN LOGEMENT l ON l.id = d.logement_id
             WHERE d.statut = 'CONFIRMEE' AND TIMESTAMP(d.date_visite, d.heure_visite) > NOW()
             ORDER BY d.date_visite ASC, d.heure_visite ASC
             LIMIT $limite"
        );
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
