# Clé d’Adresse

Clé d’Adresse est une application web dédiée à la recherche de logements à louer auprès d’une agence immobilière.

Elle permet de consulter les annonces, de rechercher un logement par commune, type et budget, d’enregistrer des favoris et d’effectuer des demandes de visite.

Un espace d’administration permet de gérer les logements, de traiter les demandes de visite et de consulter les coordonnées des membres.

## Objectifs du projet

- Présenter les logements proposés à la location.
- Faciliter la recherche selon la commune, le type de logement et le budget.
- Afficher les photos et les caractéristiques de chaque logement.
- Permettre aux membres de conserver leurs annonces favorites.
- Centraliser les demandes de visite.
- Permettre à l’agence de confirmer ou de refuser les demandes.
- Donner aux membres accès au suivi de leurs visites.
- Maintenir à jour la disponibilité des logements.

## Technologies prévues

| Technologie | Utilisation |
|---|---|
| HTML5 | Structure des pages |
| CSS3 | Personnalisation des interfaces |
| Bootstrap | Mise en page responsive et composants |
| JavaScript | Recherche, filtres et interactions |
| PHP | Traitements côté serveur |
| MySQL | Stockage des données |
| PDO | Accès à la base de données |

L’application sera organisée selon une architecture **MVC (Modèle - Vue - Contrôleur)**.

## Profils utilisateurs

### Visiteur

Le visiteur peut :

- Consulter la page d’accueil.
- Découvrir la présentation de l’agence.
- Consulter les annonces des logements disponibles.
- Rechercher un logement par commune, type et budget maximal.
- Consulter le détail d’un logement.
- Consulter les coordonnées de l’agence.
- Créer un compte.
- Se connecter.

### Membre connecté

En complément des fonctionnalités publiques, le membre peut :

- Ajouter un logement à ses favoris.
- Retirer un logement de ses favoris.
- Consulter sa liste de favoris.
- Demander une visite pour un logement disponible.
- Indiquer une date souhaitée et une préférence entre le matin et l’après-midi.
- Ajouter un message facultatif à sa demande.
- Consulter ses demandes et leur statut.
- Consulter la date et l’heure confirmées par l’agence.
- Consulter le motif de refus d’une demande.
- Supprimer ses demandes en attente.
- Modifier ses coordonnées et son mot de passe.
- Se déconnecter.

### Administrateur

L’administrateur représente l’agence. Il peut :

- Consulter un tableau de bord.
- Ajouter et modifier les logements.
- Ajouter, remplacer et supprimer les photos d’un logement.
- Indiquer qu’un logement est disponible, loué ou retiré de la publication.
- Supprimer un logement uniquement s’il n’est associé à aucune demande de visite.
- Consulter les demandes de visite et les coordonnées des membres.
- Confirmer une demande en précisant la date et l’heure exactes.
- Refuser une demande avec un motif.
- Supprimer une demande ou une visite qui ne pourra pas avoir lieu.
- Marquer une visite confirmée comme effectuée après le rendez-vous.
- Consulter la liste des membres et leurs coordonnées.
- Se déconnecter.

Les propriétaires ne disposent pas d’espace personnel. Les annonces sont publiées et gérées uniquement par l’agence.

## Fonctionnalités principales

### Présentation de l’agence et navigation

La page d’accueil présente :

- Une présentation principale avec un accès à la recherche.
- Une sélection de logements disponibles.
- Les étapes pour rechercher un logement et demander une visite.
- Une section « À propos » présentant l’agence.
- Une invitation à consulter les annonces.
- Les coordonnées de l’agence.

La navigation publique comprend :

- Accueil.
- Les annonces.
- À propos.
- Connexion.
- Créer un compte.

Le lien « À propos » dirige vers la section correspondante de l’accueil.

Après connexion, un menu utilisateur donne accès à :

- Mes favoris.
- Mes visites.
- Mon profil.
- Déconnexion.

Aucun tableau de bord membre séparé n’est prévu. Le membre conserve l’accès aux pages publiques.

### Recherche des logements

La page des annonces présente les logements disponibles à la location.

La recherche repose sur trois critères :

- La commune.
- Le type de logement : appartement, maison ou studio.
- Le budget maximal mensuel.

Les critères peuvent être utilisés séparément ou ensemble.

Le budget maximal est comparé au montant mensuel total : **loyer hors charges + charges mensuelles**.

Chaque annonce affiche notamment :

- Une photo principale.
- Le titre.
- La commune.
- Le type de logement.
- La surface.
- Le nombre de pièces.
- Le loyer et les charges.
- Le montant mensuel total.
- Un accès au détail.

Un message indique lorsqu’aucun logement ne correspond à la recherche.

### Détail d’un logement

La page détail présente :

- Le titre de l’annonce.
- Les photos du logement.
- La description.
- Le type de logement.
- La commune.
- L’adresse.
- La surface en mètres carrés.
- Le nombre de pièces.
- Le loyer mensuel hors charges.
- Les charges mensuelles.
- Le montant mensuel total.
- La disponibilité.
- Un bouton pour ajouter ou retirer le logement des favoris.
- Un formulaire de demande de visite pour les membres connectés.

Un visiteur souhaitant utiliser les favoris ou demander une visite est invité à se connecter ou à créer un compte.

Chaque logement possède une photo principale et peut comporter des photos supplémentaires.

### Disponibilité des logements

Les statuts prévus sont :

| Statut | Signification |
|---|---|
| Disponible | Le logement est proposé à la location et accepte les demandes de visite. |
| Loué | Le logement a été loué et n’accepte plus de nouvelles demandes. |
| Retiré | L’agence a retiré le logement de la publication. |

Seuls les logements disponibles apparaissent dans le catalogue public.

Le changement de disponibilité ne supprime pas les demandes déjà enregistrées.

L’agence doit traiter les demandes en cours lorsqu’un logement devient loué ou retiré.

Les demandes existantes restent consultables dans les espaces autorisés, avec les informations essentielles du logement concerné.

### Gestion des favoris

Un membre connecté peut ajouter un logement à ses favoris depuis le catalogue ou la page détail.

La page « Mes favoris » permet de retrouver les logements enregistrés et de les retirer de la liste.

Un logement ne peut apparaître qu’une seule fois dans les favoris d’un même membre.

Si un logement devient loué ou retiré, il ne peut plus faire l’objet d’une nouvelle demande. Son indisponibilité est indiquée dans les favoris.

### Demande de visite

Le formulaire est placé dans la page détail du logement.

Le membre renseigne :

- Une date souhaitée.
- Une préférence : matin ou après-midi.
- Un message facultatif.

Ses coordonnées sont reprises depuis son compte.

La demande suit les étapes suivantes :

1. Le membre consulte un logement disponible.
2. Il choisit une date souhaitée et une préférence.
3. Il envoie sa demande.
4. La demande reçoit le statut « En attente ».
5. L’agence examine la demande.
6. L’agence confirme une date et une heure exactes, ou refuse avec un motif.
7. Le membre consulte la réponse dans « Mes visites ».

La date souhaitée constitue une préférence et ne réserve pas automatiquement un créneau.

L’agence peut contacter le membre par téléphone avant de confirmer une autre date ou un autre horaire.

Un membre ne peut pas avoir plusieurs demandes en attente ou confirmées pour le même logement.

### Traitement des demandes

L’administrateur consulte :

- Le logement concerné.
- Le membre et ses coordonnées.
- La date souhaitée.
- La préférence matin ou après-midi.
- Le message éventuel.
- Le statut de la demande.

Pour confirmer une visite, il renseigne une date et une heure exactes à venir.

Pour refuser une demande, il renseigne un motif visible par le membre.

Après le rendez-vous, il peut marquer la visite comme effectuée.

L’organisation des disponibilités reste gérée par l’agence. Aucun calendrier automatique de créneaux n’est prévu.

### Suivi des visites

La page « Mes visites » permet au membre de consulter ses demandes et leur évolution.

Chaque demande affiche :

- Le logement concerné.
- La commune.
- La date souhaitée.
- La préférence matin ou après-midi.
- Le statut.
- La date et l’heure confirmées, le cas échéant.
- Un accès au détail.

Les statuts prévus sont :

| Statut | Signification |
|---|---|
| En attente | La demande a été envoyée et attend une réponse de l’agence. |
| Confirmée | L’agence a fixé la date et l’heure de la visite. |
| Refusée | L’agence n’a pas accepté la demande et a renseigné un motif. |
| Effectuée | La visite a eu lieu et a été clôturée par l’agence. |

Une visite confirmée ne réserve pas le logement et ne garantit pas sa location.

### Suppression d’une demande ou d’une visite

Le statut « Annulée » n’est pas utilisé.

Une action « Supprimer » est prévue :

- Le membre peut supprimer uniquement ses propres demandes en attente. Pour annuler une visite déjà confirmée, il contacte l’agence par téléphone.
- L’administrateur peut supprimer une demande ou une visite qui ne pourra pas avoir lieu.
- Les visites effectuées sont conservées dans l’historique.

Une confirmation est demandée avant la suppression.

Une demande supprimée disparaît des deux espaces et n’est plus conservée dans l’historique.

Lorsque l’agence souhaite expliquer pourquoi elle n’accepte pas une demande, elle utilise le refus avec un motif plutôt que la suppression.

### Gestion du profil

Le membre peut modifier :

- Son nom.
- Son prénom.
- Son adresse e-mail.
- Son téléphone.
- Son mot de passe.

La modification du mot de passe nécessite le mot de passe actuel et la confirmation du nouveau.

L’adresse e-mail doit rester unique parmi les comptes enregistrés.

### Gestion des logements

L’administrateur renseigne :

- Le titre de l’annonce.
- La description.
- Le type de logement.
- La commune.
- L’adresse.
- La surface.
- Le nombre de pièces.
- Le loyer mensuel hors charges.
- Les charges mensuelles.
- Les photos.
- Le statut de disponibilité.

Il peut corriger ces informations et gérer les photos depuis le formulaire de modification.

Un logement associé à des demandes de visite est conservé. L’agence utilise le statut « Loué » ou « Retiré » pour arrêter sa publication.

La suppression d’un logement sans demande associée entraîne également le retrait de ses photos et de ses éventuels favoris.

### Tableau de bord et administration

Le tableau de bord présente notamment :

- Le nombre de logements disponibles.
- Le nombre de logements loués.
- Le nombre de demandes en attente.
- Le nombre de visites confirmées à venir.
- Les dernières demandes.
- Les prochaines visites.

Les listes permettent de rechercher ou de filtrer les logements et les demandes.

L’administrateur peut consulter les coordonnées des membres pour organiser les visites.

### Limites fonctionnelles

Cette version concerne une seule agence et uniquement les logements à louer.

Elle ne prévoit pas :

- De publication d’annonces par les propriétaires ou les membres.
- De vente de logements.
- De paiement en ligne.
- De signature de contrat de location.
- De dépôt de dossier de candidature ou de justificatifs.
- De réservation automatique du logement.
- De calendrier automatique de créneaux.
- De notifications automatiques par e-mail ou SMS.
- De messagerie interne.
- De carte interactive.

Le suivi des décisions se fait dans l’espace membre. Les échanges nécessaires à l’organisation d’une visite peuvent avoir lieu par téléphone.

## Pages de l’application

### Partie publique

| Page | Contenu |
|---|---|
| Accueil | Présentation, recherche, sélection de logements, étapes et section À propos |
| Les annonces | Logements disponibles avec filtres par commune, type et budget |
| Détail d’un logement | Photos, caractéristiques, tarifs, favoris et demande de visite |
| Inscription | Création d’un compte membre |
| Connexion | Authentification des membres et de l’administrateur |

Le lien « À propos » dirige vers une section de l’accueil.

### Espace membre

| Page | Contenu |
|---|---|
| Mes favoris | Liste des logements enregistrés et retrait des favoris |
| Mes visites | Liste des demandes et suivi des statuts |
| Détail d’une demande | Informations de la demande, réponse de l’agence et suppression si autorisée |
| Mon profil | Modification des coordonnées et du mot de passe |

La demande de visite est intégrée au détail du logement.

Le membre conserve la navigation générale du site et accède à ses pages depuis le menu utilisateur.

### Espace administrateur

| Page | Contenu |
|---|---|
| Tableau de bord | Indicateurs, dernières demandes et visites à venir |
| Gestion des logements | Liste, recherche et disponibilité des logements |
| Ajouter / modifier un logement | Informations, photos et statut |
| Gestion des visites | Liste des demandes avec recherche et filtres |
| Détail et traitement d’une demande | Coordonnées, confirmation, refus, passage à effectuée et suppression si autorisée |
| Liste des membres | Recherche et consultation des coordonnées |

Une seule page de connexion est prévue. Après authentification, le membre accède au site avec son menu personnel et l’administrateur à son tableau de bord.

## Règles de fonctionnement

- L’application concerne une seule agence.
- Les comptes possèdent le rôle membre ou administrateur.
- Seul l’administrateur publie et gère les logements.
- Seuls les logements disponibles apparaissent dans le catalogue public.
- Le loyer hors charges et les charges sont exprimés en euros par mois.
- Le loyer doit être strictement positif.
- Les charges doivent être positives ou nulles.
- La surface et le nombre de pièces doivent être strictement positifs.
- Le montant mensuel total correspond au loyer hors charges augmenté des charges.
- Un logement possède au moins une photo et une seule photo principale.
- L’utilisation des favoris et l’envoi d’une demande nécessitent une connexion.
- Un seul favori est autorisé par couple membre-logement.
- Une demande concerne un seul membre et un seul logement.
- Une nouvelle demande concerne uniquement un logement disponible.
- La date souhaitée ne peut pas être dans le passé.
- Une demande est créée avec le statut « En attente ».
- Une seule demande en attente ou confirmée est autorisée par membre et par logement.
- La confirmation nécessite une date et une heure exactes à venir.
- Un logement ne peut pas avoir deux visites confirmées au même instant.
- Un membre ne peut pas avoir deux visites confirmées au même instant.
- Le refus d’une demande nécessite un motif.
- Le membre consulte uniquement ses propres demandes.
- Le membre peut supprimer ses demandes en attente ; pour une visite déjà confirmée, il contacte l’agence par téléphone.
- L’administrateur peut supprimer les demandes ou visites qui ne pourront pas avoir lieu.
- Toute suppression nécessite une confirmation.
- Une demande supprimée disparaît des deux espaces.
- Seul l’administrateur peut marquer une visite confirmée comme effectuée, après l’heure prévue.
- Les visites effectuées sont conservées et ne peuvent plus être modifiées ou supprimées.
- Une demande refusée ne peut pas être confirmée ensuite ; une nouvelle demande est nécessaire.
- Une visite confirmée ne réserve pas le logement.
- Le passage d’un logement à loué ou retiré ne supprime pas automatiquement les demandes existantes.
- Un logement associé à une demande ne peut pas être supprimé.
- Les pages d’administration sont réservées à l’administrateur.

## Interface et sécurité prévues

- Interface responsive adaptée aux ordinateurs, tablettes et téléphones.
- Navigation cohérente entre les pages.
- Recherche et filtres compréhensibles.
- Affichage clair des disponibilités et des statuts.
- Messages de validation et d’erreur explicites.
- Validation des données côté client et côté serveur.
- Vérification de la disponibilité du logement à l’envoi et à la confirmation d’une demande.
- Vérification des doublons et des visites confirmées incompatibles.
- Adresse e-mail unique pour chaque compte.
- Hachage des mots de passe.
- Utilisation de requêtes préparées avec PDO.
- Contrôle des rôles et de la propriété des demandes et favoris.
- Échappement des contenus affichés pour prévenir les injections de scripts (XSS).
- Vérification du type et de la taille des photos envoyées.
- Accès aux demandes existantes limité au membre concerné et à l’administrateur.

## Exemple de parcours utilisateur

1. Un visiteur consulte la page d’accueil.
2. Il recherche un appartement à Mamoudzou avec un budget maximal de 700 € par mois, charges comprises.
3. Il consulte les photos et les caractéristiques d’un logement.
4. Il crée un compte ou se connecte.
5. Il ajoute le logement à ses favoris.
6. Il demande une visite pour une date souhaitée, avec une préférence pour l’après-midi.
7. La demande apparaît dans « Mes visites » avec le statut « En attente ».
8. L’agence examine la demande et confirme une date et une heure.
9. Le membre retrouve ces informations dans le détail de sa demande.
10. Après la visite, l’agence indique qu’elle a été effectuée.

Si l’agence refuse la demande, le membre peut consulter le motif.

Si le membre ne souhaite plus effectuer une visite à venir, il peut supprimer sa demande après confirmation.

## Méthodologie de travail

Le projet est développé en suivant les phases ci-dessous. Chaque phase produit des livrables rangés dans le dossier correspondant.

| Phase | Livrable | Dossier | Statut |
|---|---|---|---|
| 1. Analyse des besoins | Tableau des besoins priorisés selon MoSCoW | `Analyse/` | Fait |
| 2. Conception des données | Dictionnaire des données, MCD et MLD | `Conception/` | Fait |
| 3. Maquettage | Maquettes HTML/CSS/Bootstrap, avec JavaScript si nécessaire | `Conception/maquettes/` | Fait |
| 4. Création de la base de données | Scripts SQL de création et d’insertion | `app/base_de_donnees/` | Fait |
| 5. Développement | Application PHP MVC et accès aux données avec PDO | `app/` | Fait |
| 6. Tests | Scénarios de test manuels et vérification des règles de gestion | `Tests/` | Fait |
| 7. Déploiement | Procédure de mise en ligne et plan de retour arrière | `Deploiement/` | Fait |
| 8. Documentation et soutenance | Support de présentation | `Documentation/` | À faire |

Chaque phase s’appuie sur la précédente :

- Le MLD sert de base aux scripts SQL.
- Le dictionnaire des données encadre les champs et leur validation.
- Les maquettes définissent l’organisation des interfaces.
- Les règles de gestion servent de référence pour les tests.

Les tests porteront notamment sur la recherche, les favoris, les demandes de visite, les changements de statut, les suppressions et les droits d’accès.

## Structure du projet

```text
Cle-d-Adresse/
├── Analyse/
│   └── tableau_besoins_moscow.md
│
├── Maquettes/
│   ├── public/
│   ├── membre/
│   └── admin/
│
├── Conception/
│   ├── dictionnaire_donnees.md
│   ├── MCD.md
│   ├── MLD.md
│   └── maquettes/
│       ├── public/
│       ├── membre/
│       ├── admin/
│       └── assets/
│           ├── css/
│           ├── js/
│           └── images/
│
├── app/
│   ├── base_de_donnees/
│   │   ├── script_creation.sql
│   │   └── script_insertion.sql
│   ├── config/
│   │   └── connexion.php
│   ├── controleurs/
│   ├── modeles/
│   ├── layouts/
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   └── images/
│   ├── vues/
│   │   ├── public/
│   │   ├── membre/
│   │   └── admin/
│   └── index.php
│
├── Tests/
│   └── scenarios_de_test.md
│
├── Deploiement/
│   ├── procedure_deploiement.md
│   └── plan_rollback.md
│
├── Documentation/
│   └── presentation_soutenance.pptx
│
└── README.md
```

Les dossiers sont organisés de la manière suivante :

- `Analyse/` : définition et priorisation des besoins.
- `Maquettes/` : visuels de référence des interfaces.
- `Conception/` : description des données et modèles Merise.
- `Conception/maquettes/` : intégration des maquettes en HTML/CSS/Bootstrap.
- `app/` : application PHP et scripts de base de données.
- `Tests/` : scénarios de vérification.
- `Deploiement/` : procédures de mise en ligne et de retour arrière.
- `Documentation/` : support de présentation du projet.

## État du projet

Les fonctionnalités présentées dans ce document constituent le périmètre prévu de l’application.

L’analyse, la conception des données, les maquettes, la base de données, le développement, les tests et le déploiement sont réalisés. La documentation et la soutenance restent à réaliser.