# Dictionnaire de données — Clé d'Adresse

Ce dictionnaire liste l'ensemble des données manipulées par l'application, à partir des besoins décrits dans le README et dans l'analyse MoSCoW. Il sert de base au MCD, au MLD et aux scripts SQL.

## UTILISATEUR

Compte de connexion, membre ou administrateur.

| Champ | Type | Taille / format | Contraintes | Description |
|---|---|---|---|---|
| id | Entier | — | Clé primaire, auto-incrément | Identifiant unique de l'utilisateur |
| nom | Chaîne de caractères | 50 | Obligatoire | Nom de famille |
| prenom | Chaîne de caractères | 50 | Obligatoire | Prénom |
| email | Chaîne de caractères | 100 | Obligatoire, unique | Adresse e-mail, utilisée pour la connexion |
| telephone | Chaîne de caractères | 20 | Obligatoire | Numéro de téléphone |
| mot_de_passe_hash | Chaîne de caractères | 255 | Obligatoire | Mot de passe haché (jamais stocké en clair) |
| role | Énumération | MEMBRE, ADMINISTRATEUR | Obligatoire | Rôle du compte, détermine les droits d'accès |
| date_inscription | Date et heure | — | Obligatoire, valeur par défaut à la création | Date de création du compte |

## LOGEMENT

Annonce d'un logement proposé à la location par l'agence.

| Champ | Type | Taille / format | Contraintes | Description |
|---|---|---|---|---|
| id | Entier | — | Clé primaire, auto-incrément | Identifiant unique du logement |
| titre | Chaîne de caractères | 150 | Obligatoire | Titre de l'annonce |
| description | Texte | — | Obligatoire | Description détaillée du logement |
| type | Énumération | APPARTEMENT, MAISON, STUDIO | Obligatoire | Type de logement |
| commune | Énumération | liste des 17 communes de Mayotte | Obligatoire | Commune où se situe le logement |
| adresse | Chaîne de caractères | 255 | Obligatoire | Adresse complète du logement |
| surface | Décimal | 6,2 | Obligatoire, strictement positive | Surface en mètres carrés |
| nb_pieces | Entier | — | Obligatoire, strictement positif | Nombre de pièces |
| loyer_hors_charges | Décimal | 8,2 | Obligatoire, strictement positif | Loyer mensuel hors charges, en euros |
| charges_mensuelles | Décimal | 8,2 | Obligatoire, positive ou nulle | Charges mensuelles, en euros |
| statut | Énumération | DISPONIBLE, LOUE, RETIRE | Obligatoire, valeur par défaut DISPONIBLE | Disponibilité du logement à la location |
| date_creation | Date et heure | — | Obligatoire, valeur par défaut à la création | Date de publication de l'annonce |
| date_modification | Date et heure | — | Facultatif | Date de la dernière modification de l'annonce |

Le montant mensuel total (loyer hors charges + charges mensuelles) est une donnée calculée à l'affichage, non stockée en base.

## PHOTO

Photo associée à un logement. Un logement possède au moins une photo et une seule photo principale.

| Champ | Type | Taille / format | Contraintes | Description |
|---|---|---|---|---|
| id | Entier | — | Clé primaire, auto-incrément | Identifiant unique de la photo |
| chemin | Chaîne de caractères | 255 | Obligatoire | Chemin ou nom du fichier de la photo |
| est_principale | Booléen | — | Obligatoire, valeur par défaut faux | Indique si la photo est la photo principale du logement |
| logement_id | Entier | — | Obligatoire, clé étrangère vers LOGEMENT | Logement auquel appartient la photo |

## FAVORI (association UTILISATEUR ↔ LOGEMENT)

Association indiquant qu'un membre a enregistré un logement dans ses favoris. Un seul favori est autorisé par couple (utilisateur, logement).

| Champ | Type | Taille / format | Contraintes | Description |
|---|---|---|---|---|
| utilisateur_id | Entier | — | Clé primaire (composée), clé étrangère vers UTILISATEUR | Membre ayant ajouté le favori |
| logement_id | Entier | — | Clé primaire (composée), clé étrangère vers LOGEMENT | Logement mis en favori |
| date_ajout | Date et heure | — | Obligatoire, valeur par défaut à la création | Date d'ajout aux favoris |

## DEMANDE_VISITE

Demande de visite d'un logement, déposée par un membre et traitée par l'administrateur.

| Champ | Type | Taille / format | Contraintes | Description |
|---|---|---|---|---|
| id | Entier | — | Clé primaire, auto-incrément | Identifiant unique de la demande |
| date_demande | Date et heure | — | Obligatoire, valeur par défaut à la création | Date d'envoi de la demande |
| date_souhaitee | Date | — | Obligatoire, non passée à l'envoi | Date de visite souhaitée par le membre, à titre de préférence |
| preference | Énumération | MATIN, APRES_MIDI | Obligatoire | Préférence horaire du membre |
| message | Texte | — | Facultatif | Message facultatif du membre |
| statut | Énumération | EN_ATTENTE, CONFIRMEE, REFUSEE, EFFECTUEE | Obligatoire, valeur par défaut EN_ATTENTE | Statut de la demande |
| date_visite | Date | — | Obligatoire si statut CONFIRMEE ou EFFECTUEE, absent sinon | Date exacte de la visite fixée par l'administrateur |
| heure_visite | Heure | — | Obligatoire si statut CONFIRMEE ou EFFECTUEE, absent sinon | Heure exacte de la visite fixée par l'administrateur |
| motif_refus | Texte | — | Obligatoire si statut REFUSEE, absent sinon | Motif du refus, visible par le membre |
| utilisateur_id | Entier | — | Obligatoire, clé étrangère vers UTILISATEUR | Membre ayant déposé la demande |
| logement_id | Entier | — | Obligatoire, clé étrangère vers LOGEMENT | Logement concerné par la demande |

## Règles de gestion complémentaires

Ces règles ne peuvent pas toutes être exprimées directement dans le schéma relationnel ; elles seront contrôlées par l'application.

- L'adresse e-mail d'un utilisateur est unique.
- Seul un utilisateur de rôle MEMBRE peut effectuer une demande de visite ou enregistrer un favori.
- Le catalogue public n'affiche que les logements au statut DISPONIBLE.
- Une nouvelle demande de visite ne peut concerner qu'un logement DISPONIBLE, avec une date souhaitée non passée.
- Le statut d'une demande est EN_ATTENTE à sa création.
- Un même couple (membre, logement) ne peut avoir qu'une seule demande EN_ATTENTE ou CONFIRMEE à la fois.
- Un logement ne peut pas avoir deux visites CONFIRMEE au même instant ; un membre non plus.
- Le passage au statut REFUSEE nécessite un motif, et une demande REFUSEE ne peut plus être confirmée.
- Le passage au statut EFFECTUEE est réservé à l'administrateur, après l'heure prévue de la visite ; une demande EFFECTUEE n'est plus modifiable.
- Un membre peut supprimer ses demandes EN_ATTENTE ; pour une visite déjà CONFIRMEE, il contacte l'agence par téléphone. L'administrateur peut supprimer toute demande ou visite qui ne pourra pas avoir lieu.
- Un logement associé à au moins une demande de visite ne peut pas être supprimé ; seul un changement de statut (LOUE, RETIRE) est possible.
- La commune d'un logement est choisie parmi les 17 communes de Mayotte (Acoua, Bandraboua, Bandrélé, Boueni, Chiconi, Chirongui, Dembéni, Dzaoudzi, Kani-Kéli, Koungou, Mamoudzou, M'Tsamboro, M'Tsangamouji, Ouangani, Pamandzi, Sada, Tsingoni).
- La suppression d'un logement supprimable entraîne la suppression de ses photos et de ses favoris.
- Le passage d'un logement à LOUE ou RETIRE conserve les demandes de visite déjà enregistrées.
