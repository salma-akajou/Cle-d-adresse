<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité UTILISATEUR (membres et administrateur).
 */
class Utilisateur
{
    public static function trouverParEmail(string $email)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT id, nom, prenom, email, telephone, mot_de_passe_hash, role, date_inscription
             FROM UTILISATEUR
             WHERE email = ?'
        );
        $stmt->execute([$email]);

        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        return $utilisateur !== false ? $utilisateur : null;
    }

    public static function trouverParId(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'SELECT id, nom, prenom, email, telephone, mot_de_passe_hash, role, date_inscription
             FROM UTILISATEUR
             WHERE id = ?'
        );
        $stmt->execute([$id]);

        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        return $utilisateur !== false ? $utilisateur : null;
    }

    public static function emailExiste(string $email)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT id FROM UTILISATEUR WHERE email = ?');
        $stmt->execute([$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    // Vérifie l'unicité de l'e-mail en excluant le membre en cours de modification.
    public static function emailExistePourAutre(string $email, int $idAExclure)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT id FROM UTILISATEUR WHERE email = ? AND id != ?');
        $stmt->execute([$email, $idAExclure]);

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    public static function mettreAJourCoordonnees(int $id, string $nom, string $prenom, string $email, string $telephone)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'UPDATE UTILISATEUR SET nom = ?, prenom = ?, email = ?, telephone = ? WHERE id = ?'
        );
        $stmt->execute([$nom, $prenom, $email, $telephone, $id]);
    }

    public static function changerMotDePasse(int $id, string $nouveauMotDePasse)
    {
        global $pdo;

        $motDePasseHache = password_hash($nouveauMotDePasse, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare('UPDATE UTILISATEUR SET mot_de_passe_hash = ? WHERE id = ?');
        $stmt->execute([$motDePasseHache, $id]);
    }

    // Liste des membres (hors administrateur), pour l'espace administrateur.
    public static function listerMembres()
    {
        global $pdo;

        $stmt = $pdo->query(
            "SELECT id, nom, prenom, email, telephone, date_inscription
             FROM UTILISATEUR
             WHERE role = 'MEMBRE'
             ORDER BY date_inscription DESC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Création d'un compte membre lors de l'inscription publique.
    public static function creer(string $nom, string $prenom, string $email, string $telephone, string $motDePasse)
    {
        global $pdo;

        $motDePasseHache = password_hash($motDePasse, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "INSERT INTO UTILISATEUR (nom, prenom, email, telephone, mot_de_passe_hash, role)
             VALUES (?, ?, ?, ?, ?, 'MEMBRE')"
        );
        $stmt->execute([$nom, $prenom, $email, $telephone, $motDePasseHache]);

        return (int) $pdo->lastInsertId();
    }
}
