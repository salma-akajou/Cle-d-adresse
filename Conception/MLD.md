# Modèle Logique de Données (MLD) — Clé d'Adresse

Traduction relationnelle du [MCD](MCD.md), en notation Merise : `TABLE(clé_primaire, attribut, ..., #clé_étrangère)`.

## Règles de passage appliquées

- Chaque entité devient une table ; son identifiant devient la clé primaire.
- L'association POSSEDER (1,n – 1,1) entre LOGEMENT et PHOTO se traduit par une clé étrangère `logement_id`, non nulle, dans la table PHOTO, côté cardinalité maximale 1.
- Les associations EFFECTUER (0,n – 1,1) et CONCERNER (0,n – 1,1), toutes deux centrées sur DEMANDE_VISITE, se traduisent chacune par une clé étrangère dans la table DEMANDE_VISITE.
- L'association plusieurs-à-plusieurs METTRE_EN_FAVORI (0,n – 0,n) entre UTILISATEUR et LOGEMENT devient une table associative portant les deux clés étrangères et la propriété `date_ajout`.

## Tables

```text
UTILISATEUR (id, nom, prenom, email, telephone, mot_de_passe_hash, role, date_inscription)

LOGEMENT (id, titre, description, type, commune, adresse, surface, nb_pieces,
          loyer_hors_charges, charges_mensuelles, statut, date_creation, date_modification)

PHOTO (id, chemin, est_principale, #logement_id)

FAVORI (#utilisateur_id, #logement_id, date_ajout)

DEMANDE_VISITE (id, date_demande, date_souhaitee, preference, message, statut,
                 date_visite, heure_visite, motif_refus, #utilisateur_id, #logement_id)
```

## Détail des clés

| Table | Clé primaire | Clés étrangères |
|---|---|---|
| UTILISATEUR | id | — |
| LOGEMENT | id | — |
| PHOTO | id | logement_id → LOGEMENT(id) |
| FAVORI | (utilisateur_id, logement_id) | utilisateur_id → UTILISATEUR(id) ; logement_id → LOGEMENT(id) |
| DEMANDE_VISITE | id | utilisateur_id → UTILISATEUR(id) ; logement_id → LOGEMENT(id) |

## Contraintes complémentaires à prévoir en base

- `UTILISATEUR.email` : contrainte `UNIQUE`.
- `UTILISATEUR.role` : contrainte `CHECK` ou énumération (`MEMBRE`, `ADMINISTRATEUR`).
- `LOGEMENT.type` : contrainte `CHECK` ou énumération (`APPARTEMENT`, `MAISON`, `STUDIO`).
- `LOGEMENT.statut` : contrainte `CHECK` ou énumération (`DISPONIBLE`, `LOUE`, `RETIRE`), valeur par défaut `DISPONIBLE`.
- `LOGEMENT.loyer_hors_charges` : contrainte `CHECK > 0`.
- `LOGEMENT.charges_mensuelles` : contrainte `CHECK >= 0`.
- `LOGEMENT.surface` et `LOGEMENT.nb_pieces` : contrainte `CHECK > 0`.
- `PHOTO.logement_id` : contrainte `NOT NULL`, clé étrangère vers `LOGEMENT`.
- `DEMANDE_VISITE.preference` : contrainte `CHECK` ou énumération (`MATIN`, `APRES_MIDI`).
- `DEMANDE_VISITE.statut` : contrainte `CHECK` ou énumération (`EN_ATTENTE`, `CONFIRMEE`, `REFUSEE`, `EFFECTUEE`), valeur par défaut `EN_ATTENTE`.
- `DEMANDE_VISITE.utilisateur_id` et `DEMANDE_VISITE.logement_id` : contrainte `NOT NULL`.
- Suppression de LOGEMENT interdite si des lignes existent dans DEMANDE_VISITE (`ON DELETE RESTRICT`), conformément à la règle « un logement associé à une demande ne peut pas être supprimé ».
- Suppression d'un LOGEMENT supprimable entraîne la suppression de ses photos et de ses favoris (`ON DELETE CASCADE` sur PHOTO et FAVORI).
- Index unique partiel conseillé sur `DEMANDE_VISITE (utilisateur_id, logement_id)`, limité aux statuts `EN_ATTENTE` et `CONFIRMEE`, pour empêcher plus d'une demande active par couple (membre, logement) au niveau base de données, en complément du contrôle applicatif.
- Index unique partiel conseillé sur `DEMANDE_VISITE (logement_id, date_visite, heure_visite)` et `DEMANDE_VISITE (utilisateur_id, date_visite, heure_visite)`, limité au statut `CONFIRMEE`, pour empêcher deux visites confirmées au même instant.

Les règles qui ne peuvent pas être exprimées par le schéma relationnel seul (unicité de la photo principale par logement, transitions de statut autorisées, rôle MEMBRE requis pour les favoris et les demandes, etc.) restent listées dans le [dictionnaire de données](dictionnaire_donnees.md) et seront vérifiées par l'application.
