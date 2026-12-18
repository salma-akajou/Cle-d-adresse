# Modèle Conceptuel de Données (MCD) — Clé d'Adresse

Notation Merise. Basé sur le [dictionnaire de données](dictionnaire_donnees.md) et sur les besoins décrits dans le README et l'analyse MoSCoW.

## Entités

### UTILISATEUR

| Propriété | Type |
|---|---|
| id (identifiant) | Entier |
| nom | Chaîne de caractères |
| prenom | Chaîne de caractères |
| email | Chaîne de caractères |
| telephone | Chaîne de caractères |
| mot_de_passe_hash | Chaîne de caractères |
| role | Énumération |
| date_inscription | Date et heure |

### LOGEMENT

| Propriété | Type |
|---|---|
| id (identifiant) | Entier |
| titre | Chaîne de caractères |
| description | Texte |
| type | Énumération |
| commune | Chaîne de caractères |
| adresse | Chaîne de caractères |
| surface | Décimal |
| nb_pieces | Entier |
| loyer_hors_charges | Décimal |
| charges_mensuelles | Décimal |
| statut | Énumération |
| date_creation | Date et heure |
| date_modification | Date et heure |

### PHOTO

| Propriété | Type |
|---|---|
| id (identifiant) | Entier |
| chemin | Chaîne de caractères |
| est_principale | Booléen |

### DEMANDE_VISITE

| Propriété | Type |
|---|---|
| id (identifiant) | Entier |
| date_demande | Date et heure |
| date_souhaitee | Date |
| preference | Énumération |
| message | Texte |
| statut | Énumération |
| date_visite | Date |
| heure_visite | Heure |
| motif_refus | Texte |

## Associations et cardinalités

### POSSEDER — entre LOGEMENT et PHOTO

Un logement possède au moins une photo, et peut en posséder plusieurs ; une photo appartient à exactement un logement.

| Entité | Cardinalité | Lecture |
|---|---|---|
| LOGEMENT | 1,n | Un logement possède de 1 à n photos |
| PHOTO | 1,1 | Une photo appartient à exactement 1 logement |

### METTRE_EN_FAVORI — entre UTILISATEUR et LOGEMENT

Un utilisateur peut mettre plusieurs logements en favori ; un logement peut être mis en favori par plusieurs utilisateurs. Un seul favori est autorisé par couple (utilisateur, logement), ce que garantit la clé primaire composée de l'association.

| Entité | Cardinalité | Lecture |
|---|---|---|
| UTILISATEUR | 0,n | Un utilisateur met en favori de 0 à n logements |
| LOGEMENT | 0,n | Un logement est mis en favori par 0 à n utilisateurs |

Association porteuse d'une propriété :

| Propriété | Type |
|---|---|
| date_ajout | Date et heure |

### EFFECTUER — entre UTILISATEUR et DEMANDE_VISITE

Un utilisateur peut effectuer plusieurs demandes de visite ; une demande de visite est effectuée par exactement un utilisateur.

| Entité | Cardinalité | Lecture |
|---|---|---|
| UTILISATEUR | 0,n | Un utilisateur effectue de 0 à n demandes de visite |
| DEMANDE_VISITE | 1,1 | Une demande de visite est effectuée par exactement 1 utilisateur |

### CONCERNER — entre LOGEMENT et DEMANDE_VISITE

Un logement peut être concerné par plusieurs demandes de visite ; une demande de visite concerne exactement un logement.

| Entité | Cardinalité | Lecture |
|---|---|---|
| LOGEMENT | 0,n | Un logement est concerné par 0 à n demandes de visite |
| DEMANDE_VISITE | 1,1 | Une demande de visite concerne exactement 1 logement |

## Règles de gestion non représentées par les cardinalités

- Seul un utilisateur de rôle MEMBRE peut participer aux associations METTRE_EN_FAVORI et EFFECTUER.
- Un logement associé à au moins une occurrence de CONCERNER ne peut pas être supprimé.
- Les contraintes de valeurs (unicité de l'e-mail, positivité du loyer et de la surface, statuts et transitions autorisés, absence de double visite confirmée au même instant) sont détaillées dans le [dictionnaire de données](dictionnaire_donnees.md).
