# Scénarios de test manuels

Ce document liste les scénarios de test de l'application Clé d'Adresse, organisés par acteur et par fonctionnalité, ainsi que les règles de gestion définies dans le README.

Chaque ligne se teste à la main dans le navigateur : on suit les étapes, on compare avec le résultat attendu, et on note OK ou KO dans la colonne Statut.

- **OK** : testé, fonctionne comme attendu.
- **KO** : testé et problème constaté.

---

## 1. Visiteur (non connecté)

| ID | Scénario | Étapes | Résultat attendu | Statut |
|---|---|---|---|---|
| V1 | Consulter le catalogue des annonces | Aller sur `accueil.php` puis `annonces.php` | Seuls les logements disponibles apparaissent | OK |
| V2 | Filtrer les annonces | Choisir une commune, un type ou un budget | Seuls les logements correspondants s'affichent | OK |
| V3 | Consulter le détail d'un logement | Ouvrir une annonce depuis le catalogue | Photos, description, loyer et charges s'affichent | OK |
| V4 | Voir le formulaire de demande de visite sans être connecté | Ouvrir le détail d'un logement disponible | Le formulaire est visible | OK |
| V5 | Envoyer une demande de visite sans être connecté | Remplir et envoyer le formulaire de demande de visite | Redirection vers `connexion.php` | OK |
| V6 | Ajouter un favori sans être connecté | Cliquer sur le cœur d'une annonce | Redirection vers `connexion.php` | OK |
| V7 | Accès refusé aux pages réservées | Essayer d'ouvrir une URL `membre/...` ou `admin/...` sans être connecté | Redirection vers `connexion.php` | OK |
| V8 | Créer un compte | Remplir le formulaire d'inscription | Compte créé, connexion automatique ensuite | OK |
| V9 | Créer un compte avec un e-mail déjà utilisé | Reprendre l'e-mail d'un compte existant | Message d'erreur, aucun compte créé | OK |
| V10 | Se connecter | E-mail + mot de passe corrects | Connexion réussie, redirigé selon le rôle (membre ou administrateur) | OK |
| V11 | Se connecter avec un mauvais mot de passe | E-mail correct, mot de passe faux | Message d'erreur, pas de connexion | OK |

## 2. Membre connecté

| ID | Scénario | Étapes | Résultat attendu | Statut |
|---|---|---|---|---|
| M1 | Ajouter un favori | Depuis le détail d'un logement, cliquer sur le cœur | Logement ajouté aux favoris | OK |
| M2 | Retirer un favori | Cliquer à nouveau sur le cœur d'un logement déjà en favori | Logement retiré des favoris | OK |
| M3 | Ajouter un favori déjà ajouté | Essayer d'ajouter deux fois le même logement en favori | Un seul favori enregistré pour ce couple membre-logement | OK |
| M4 | Consulter mes favoris | Aller sur « Mes favoris » | Liste des logements mis en favori par ce membre uniquement | OK |
| M5 | Envoyer une demande de visite | Depuis un logement disponible, choisir une date souhaitée et une préférence, envoyer | Demande créée avec le statut **En attente** | OK |
| M6 | Envoyer une demande avec une date dans le passé | Choisir une date souhaitée déjà passée | Message d'erreur, aucune demande créée | OK |
| M7 | Envoyer une deuxième demande pour le même logement | Avoir déjà une demande en attente ou confirmée pour ce logement, en envoyer une nouvelle | Message d'erreur, aucune demande créée | OK |
| M8 | Envoyer une demande sur un logement loué ou retiré | Essayer d'envoyer une demande sur un logement non disponible | Demande refusée (formulaire non proposé ou action bloquée) | OK |
| M9 | Consulter mes demandes de visite | Aller sur « Mes visites » | Liste des demandes de ce membre uniquement, avec leur statut | OK |
| M10 | Consulter le détail d'une visite | Ouvrir une demande depuis la liste | Logement, date demandée, statut et, si confirmée, date et heure du rendez-vous s'affichent | OK |
| M11 | Supprimer une demande en attente | Depuis le détail, supprimer la demande | Demande supprimée de la liste | OK |
| M12 | Supprimer une visite confirmée à venir | Depuis le détail d'une visite confirmée non encore passée, supprimer | Visite supprimée | OK |
| M13 | Supprimer une visite déjà effectuée | Essayer de supprimer une visite au statut « Effectuée » | Action non proposée, refusée aussi côté serveur | OK |
| M14 | Consulter la demande d'un autre membre | Modifier l'URL pour viser l'id d'une demande qui n'est pas la sienne | Demande introuvable ou accès refusé | OK |
| M15 | Modifier mes informations | Changer nom, prénom, e-mail ou téléphone, enregistrer | Informations mises à jour | OK |
| M16 | Changer mon mot de passe | Saisir l'ancien mot de passe et un nouveau, enregistrer | Mot de passe modifié, reconnexion possible avec le nouveau | OK |
| M17 | Changer mon mot de passe avec le mauvais mot de passe actuel | Saisir un mauvais mot de passe actuel | Message d'erreur, mot de passe inchangé | OK |
| M18 | Accès admin refusé à un membre | Un membre (non administrateur) essaie d'ouvrir une page `admin/...` | Redirection, accès refusé | OK |

## 3. Administrateur

| ID | Scénario | Étapes | Résultat attendu | Statut |
|---|---|---|---|---|
| A1 | Tableau de bord | Se connecter en administrateur | Affiche le nombre de logements disponibles/loués, de demandes en attente, de visites à venir, les dernières demandes et les prochaines visites | OK |
| A2 | Ajouter un logement | « Logements » puis « Ajouter un logement », remplir le formulaire avec une photo principale, enregistrer | Logement créé, visible dans le catalogue public s'il est disponible | OK |
| A3 | Ajouter un logement sans photo principale | Laisser le champ photo principale vide | Message d'erreur, logement non créé | OK |
| A4 | Modifier un logement | Depuis la liste, modifier le titre, le loyer ou le statut, enregistrer | Informations mises à jour | OK |
| A5 | Remplacer la photo principale d'un logement | Depuis la modification, envoyer une nouvelle photo principale | Nouvelle photo affichée comme photo principale | OK |
| A6 | Retirer une photo supplémentaire | Depuis la modification, cocher « Retirer » sur une photo non principale, enregistrer | Photo retirée du logement | OK |
| A7 | Ajouter des photos supplémentaires | Depuis la modification, envoyer une ou plusieurs photos | Photos ajoutées au logement | OK |
| A8 | Supprimer un logement sans demande de visite | « Logements », cliquer sur supprimer, confirmer | Logement supprimé de la liste | OK |
| A9 | Supprimer un logement avec au moins une demande de visite | Essayer de supprimer un logement ayant des demandes | Bouton désactivé ; suppression bloquée aussi côté serveur | OK |
| A10 | Rechercher et filtrer les logements | « Logements », rechercher et filtrer par commune, type ou statut | Seuls les logements correspondants s'affichent | OK |
| A11 | Consulter la liste des visites | « Visites » | Liste de toutes les demandes avec recherche et filtres par statut et commune | OK |
| A12 | Consulter le détail d'une demande en attente | Depuis la liste, ouvrir une demande « En attente » | Logement, membre et demande initiale s'affichent, avec le formulaire de confirmation et de refus | OK |
| A13 | Confirmer une demande | Depuis le détail, saisir une date et une heure à venir, confirmer | Statut passe à **Confirmée** | OK |
| A14 | Confirmer une demande avec une date/heure dans le passé | Saisir une date et une heure déjà passées | Message d'erreur, demande non confirmée | OK |
| A15 | Confirmer une demande sur un créneau déjà pris pour ce logement | Choisir une date et une heure déjà confirmées pour ce logement | Message d'erreur, demande non confirmée | OK |
| A16 | Confirmer une demande sur un créneau déjà pris pour ce membre | Choisir une date et une heure où ce membre a déjà une visite confirmée ailleurs | Message d'erreur, demande non confirmée | OK |
| A17 | Refuser une demande sans motif | Essayer de refuser une demande sans saisir de motif | Message d'erreur, demande non refusée | OK |
| A18 | Refuser une demande avec un motif | Saisir un motif, refuser | Statut passe à **Refusée**, motif visible par le membre | OK |
| A19 | Reconfirmer une demande refusée | Essayer de confirmer une demande déjà refusée | Action non proposée, refusée aussi côté serveur | OK |
| A20 | Marquer une visite confirmée comme effectuée avant l'heure prévue | Essayer de marquer comme effectuée une visite dont l'heure n'est pas encore passée | Action non proposée (ou refusée côté serveur) | OK |
| A21 | Marquer une visite confirmée comme effectuée après l'heure prévue | Depuis le détail d'une visite confirmée dont l'heure est passée, marquer comme effectuée | Statut passe à **Effectuée** | OK |
| A22 | Supprimer une demande en attente ou une visite confirmée | Depuis le détail, supprimer | Demande ou visite supprimée | OK |
| A23 | Supprimer une demande refusée ou une visite effectuée | Essayer de supprimer une demande « Refusée » ou « Effectuée » | Action non proposée, refusée aussi côté serveur | OK |
| A24 | Consulter la liste des membres | « Membres » | Liste de tous les membres avec recherche par nom, prénom ou e-mail | OK |
| A25 | Accès membre refusé à l'administrateur hors de son espace | Vérifier que les pages `membre/...` restent réservées aux comptes membres | Accès cohérent avec le rôle du compte | OK |

## 4. Règles de gestion transversales

| ID | Règle | Vérification | Statut |
|---|---|---|---|
| R1 | Seuls les logements disponibles apparaissent dans le catalogue public | Voir V1 | OK |
| R2 | Un logement possède au moins une photo et une seule photo principale | Voir A2, A3, A5, A6 | OK |
| R3 | L'utilisation des favoris et l'envoi d'une demande nécessitent une connexion | Voir V5, V6 | OK |
| R4 | Un seul favori est autorisé par couple membre-logement | Voir M3 | OK |
| R5 | Une nouvelle demande concerne uniquement un logement disponible | Voir M8 | OK |
| R6 | La date souhaitée ne peut pas être dans le passé | Voir M6 | OK |
| R7 | Une seule demande en attente ou confirmée est autorisée par membre et par logement | Voir M7 | OK |
| R8 | La confirmation nécessite une date et une heure exactes à venir | Voir A14 | OK |
| R9 | Un logement ou un membre ne peut pas avoir deux visites confirmées au même instant | Voir A15, A16 | OK |
| R10 | Le refus d'une demande nécessite un motif | Voir A17, A18 | OK |
| R11 | Le membre consulte uniquement ses propres demandes et favoris | Voir M4, M14 | OK |
| R12 | Le membre peut supprimer ses demandes en attente ou ses visites confirmées avant leur début | Voir M11, M12, M13 | OK |
| R13 | L'administrateur peut supprimer les demandes ou visites qui ne pourront pas avoir lieu | Voir A22, A23 | OK |
| R14 | Seul l'administrateur peut marquer une visite confirmée comme effectuée, après l'heure prévue | Voir A20, A21 | OK |
| R15 | Les visites effectuées sont conservées et ne peuvent plus être modifiées ou supprimées | Voir M13, A23 | OK |
| R16 | Une demande refusée ne peut pas être confirmée ensuite | Voir A19 | OK |
| R17 | Un logement associé à une demande ne peut pas être supprimé | Voir A9 | OK |
| R18 | Les pages d'administration sont réservées à l'administrateur | Voir V7, M18 | OK |
