# Analyse des besoins — Méthode MoSCoW

Ce tableau priorise les besoins fonctionnels de Clé d'Adresse selon la méthode **MoSCoW** :

- **Must have** : indispensable, sans quoi l'application n'a pas de sens.
- **Should have** : important, mais l'application peut fonctionner en mode dégradé sans lui dans un premier temps.
- **Could have** : confort, apporte de la valeur mais peut être reporté sans bloquer le projet.
- **Won't have** : explicitement hors périmètre de cette version.

## Must have

| N° | Besoin | Justification |
|---|---|---|
| M01 | Création de compte et connexion membre | La gestion des favoris et des demandes de visite nécessite un compte ; sans authentification, aucune fonctionnalité métier n'est accessible. |
| M02 | Connexion de l'administrateur avec rôle dédié | L'espace d'administration doit être protégé et distinct de l'espace membre. |
| M03 | Catalogue des logements disponibles (photo principale, titre, commune, type, surface, pièces, loyer, charges, montant total) | Cœur de la vitrine : sans logements visibles, aucune demande de visite n'est possible. |
| M04 | Recherche par commune, type de logement et budget maximal | Besoin explicite, critères combinables ; fonctionnalité centrale de la partie publique. |
| M05 | Page détail d'un logement (photos, description, caractéristiques, tarifs, disponibilité) | Nécessaire pour permettre au visiteur ou au membre de décider d'une demande de visite. |
| M06 | Gestion des favoris (ajout, retrait, consultation, un seul favori par couple membre-logement) | Besoin explicite de l'espace membre. |
| M07 | Demande de visite (date souhaitée, préférence matin/après-midi, message facultatif) depuis la page détail | Fonctionnalité centrale de l'application. |
| M08 | Suivi des demandes dans « Mes visites » (statut, date/heure confirmées, motif de refus) | Permet au membre de suivre l'évolution de sa demande sans contacter l'agence. |
| M09 | Traitement des demandes par l'administrateur (confirmer avec date et heure exactes, ou refuser avec motif) | Fonctionnalité centrale de l'espace administrateur. |
| M10 | Vérifications à l'envoi et à la confirmation d'une demande (logement disponible, pas de doublon, pas de double visite confirmée au même instant pour le logement ou le membre) | Exigences explicites ; garantissent des demandes et visites cohérentes. |
| M11 | Gestion des logements par l'administrateur (ajout, modification, photos, statut disponible/loué/retiré) | L'agence doit pouvoir faire évoluer son offre sans intervention technique. |
| M12 | Suppression d'un logement uniquement si aucune demande de visite associée | Exigence explicite ; protège l'historique des demandes. |
| M13 | Suppression d'une demande ou d'une visite (par le membre si en attente/confirmée à venir, par l'administrateur si elle ne pourra pas avoir lieu), avec confirmation | Besoin explicite ; une demande supprimée disparaît des deux espaces. |
| M14 | Marquer une visite confirmée comme effectuée après le rendez-vous | Nécessaire pour clôturer l'historique des visites. |
| M15 | Modification du profil membre (nom, prénom, e-mail, téléphone, mot de passe) | Besoin explicite ; garantit des coordonnées à jour pour organiser les visites. |
| M16 | Liste des membres consultable par l'administrateur (coordonnées) | Nécessaire pour que l'agence puisse contacter les membres par téléphone. |
| M17 | Email unique par compte | Exigence explicite de non-doublon des comptes. |
| M18 | Sécurité de base : requêtes préparées (PDO), hachage des mots de passe, contrôle des rôles, protection CSRF et XSS | Exigences non négociables pour une application manipulant des comptes et des données personnelles. |

## Should have

| N° | Besoin | Justification |
|---|---|---|
| S01 | Tableau de bord administrateur (logements disponibles/loués, demandes en attente, visites à venir, dernières demandes) | Facilite le pilotage quotidien, mais l'administrateur peut temporairement s'appuyer sur les listes seules. |
| S02 | Page d'accueil complète (présentation, sélection de logements, étapes, section « À propos », coordonnées de l'agence) | Valorise la vitrine, mais une version simplifiée de l'accueil n'empêche pas la recherche. |
| S03 | Recherche et filtres sur les listes d'administration (logements, demandes) | Facilite la gestion d'un volume important, sans être indispensable au traitement d'une demande. |
| S04 | Interface responsive (ordinateur, tablette, téléphone) | Important pour l'usage réel, mais le parcours fonctionne d'abord sur ordinateur. |
| S05 | Indication de l'indisponibilité d'un logement dans les favoris lorsqu'il devient loué ou retiré | Évite une confusion pour le membre, mais la liste des favoris reste utilisable sans cette indication. |

## Could have

| N° | Besoin | Justification |
|---|---|---|
| C01 | Message explicite lorsqu'aucun logement ne correspond à la recherche | Confort d'usage, contournable par un simple affichage vide. |
| C02 | Plusieurs photos supplémentaires en plus de la photo principale d'un logement | Élément de confort, une seule photo principale suffit au fonctionnement de base. |
| C03 | Invitation à se connecter ou créer un compte affichée au visiteur sur les actions réservées (favoris, demande de visite) | Améliore l'expérience, mais le blocage de l'action suffit fonctionnellement. |

## Won't have (hors périmètre de cette version)

| N° | Besoin exclu | Justification |
|---|---|---|
| W01 | Publication d'annonces par les propriétaires ou les membres | Seule l'agence publie et gère les logements. |
| W02 | Vente de logements | L'application concerne uniquement la location. |
| W03 | Paiement en ligne | Aucune transaction financière n'est prévue dans cette version. |
| W04 | Signature de contrat de location | Hors périmètre fonctionnel défini pour cette version. |
| W05 | Dépôt de dossier de candidature ou de justificatifs | Hors périmètre fonctionnel défini pour cette version. |
| W06 | Réservation automatique du logement | Une visite confirmée ne réserve pas le logement. |
| W07 | Calendrier automatique de créneaux | L'organisation des disponibilités reste gérée par l'agence, par téléphone si nécessaire. |
| W08 | Notifications automatiques par e-mail ou SMS | Non prévues dans cette version. |
| W09 | Messagerie interne | Les échanges nécessaires passent par téléphone. |
| W10 | Carte interactive | Non prévue dans cette version. |
| W11 | Statut « Annulée » pour les demandes ou visites | Remplacé par la suppression de la demande ou de la visite. |
