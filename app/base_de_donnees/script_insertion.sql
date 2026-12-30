-- ==================================================
-- CLÉ D'ADRESSE — SCRIPT D'INSERTION DE DONNÉES DE TEST
-- ==================================================

USE cle_d_adresse;

-- --------------------------------------------------
-- UTILISATEUR
-- Mot de passe pour tous les comptes : motdepasse123
-- --------------------------------------------------

INSERT INTO UTILISATEUR (nom, prenom, email, telephone, mot_de_passe_hash, role) VALUES
('Said', 'Nadia', 'nadia.said@cle-adresse.fr', '0639000001',
 '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'ADMINISTRATEUR'),
('Moindjie', 'Fatima', 'fatima.moindjie@example.com', '0639000010',
 '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'MEMBRE'),
('Ali', 'Yacine', 'yacine.ali@example.com', '0639000011',
 '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'MEMBRE'),
('Abdou', 'Lina', 'lina.abdou@example.com', '0639000012',
 '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'MEMBRE');

-- --------------------------------------------------
-- LOGEMENT
-- --------------------------------------------------

INSERT INTO LOGEMENT (titre, description, type, commune, adresse, surface, nb_pieces, loyer_hors_charges, charges_mensuelles, statut) VALUES
('Appartement lumineux avec balcon',
 'Découvrez cet appartement lumineux de 65 m², situé à Mamoudzou. Sa pièce de vie agréable s’ouvre sur un balcon, idéal pour profiter d’un moment de détente. Le logement comprend un séjour, deux chambres, une cuisine et une salle de bain.',
 'APPARTEMENT', 'Mamoudzou', '12, rue des Jardins', 65, 3, 640, 50, 'DISPONIBLE'),

('Maison au calme avec terrasse',
 'Maison familiale de 90 m² au calme, avec une terrasse couverte et un jardin, idéale pour une famille recherchant de l’espace à Tsingoni. Ses quatre pièces lumineuses offrent un cadre confortable pour le quotidien, à deux pas des commerces de proximité.',
 'MAISON', 'Tsingoni', '4, chemin des Manguiers', 90, 4, 900, 50, 'DISPONIBLE'),

('Studio cosy proche du centre',
 'Studio de 28 m² proche du centre de Mamoudzou, fonctionnel et bien agencé, parfait pour une personne seule. Son espace optimisé comprend un coin nuit, une kitchenette équipée et une salle d’eau, à quelques minutes à pied des commerces et transports.',
 'STUDIO', 'Mamoudzou', '7, avenue de la Mairie', 28, 1, 450, 30, 'DISPONIBLE'),

('Appartement avec vue dégagée',
 'Appartement de 54 m² à Koungou offrant une vue dégagée, avec deux pièces lumineuses et un séjour accueillant. Son emplacement calme et sa luminosité en font un logement agréable pour un couple ou une petite famille.',
 'APPARTEMENT', 'Koungou', '2, rue de la Corniche', 54, 2, 580, 40, 'DISPONIBLE'),

('Maison avec jardin',
 'Grande maison familiale de 100 m² à Dembéni, avec un jardin arboré et quatre pièces spacieuses. Son séjour lumineux et ses extérieurs généreux en font un cadre idéal pour accueillir toute la famille.',
 'MAISON', 'Dembéni', '9, lotissement des Cocotiers', 100, 4, 1000, 50, 'LOUE'),

('Studio lumineux et fonctionnel',
 'Studio de 32 m² à Chirongui, lumineux et fonctionnel, idéal pour un premier logement. Il dispose d’un coin nuit séparé et d’une kitchenette bien agencée, dans un quartier calme et résidentiel.',
 'STUDIO', 'Chirongui', '15, rue du Marché', 32, 1, 420, 30, 'DISPONIBLE'),

('Appartement au cœur de la commune',
 'Appartement de 60 m² à Tsingoni, situé au cœur de la commune, à proximité des commerces. Ses trois pièces bien réparties et son séjour lumineux conviennent parfaitement à une famille recherchant la proximité des services du quotidien.',
 'APPARTEMENT', 'Tsingoni', '3, place du Village', 60, 3, 650, 40, 'DISPONIBLE'),

('Maison avec terrasse couverte',
 'Maison de 85 m² à Bandrélé avec une terrasse couverte, quatre pièces et un extérieur agréable. Son jardin arboré et son calme en font un lieu de vie reposant, à quelques minutes du lagon.',
 'MAISON', 'Bandrélé', '21, chemin du Lagon', 85, 4, 850, 40, 'RETIRE'),

('Studio pratique et chaleureux',
 'Studio de 25 m² à Koungou, pratique et chaleureux, pour un budget maîtrisé. Idéalement agencé, il comprend un coin nuit, un espace de vie et une kitchenette fonctionnelle.',
 'STUDIO', 'Koungou', '6, rue des Acacias', 25, 1, 390, 30, 'DISPONIBLE'),

('Appartement dans un cadre verdoyant',
 'Appartement de 58 m² à Dembéni, dans un cadre verdoyant et calme, avec deux pièces lumineuses. Son séjour ouvert et son environnement paisible en font un logement agréable au quotidien.',
 'APPARTEMENT', 'Dembéni', '11, résidence des Flamboyants', 58, 2, 600, 40, 'DISPONIBLE');

-- --------------------------------------------------
-- PHOTO
-- Le logement n°1 reprend les six photos de la maquette détail.
-- Les autres logements ont une photo principale unique.
-- --------------------------------------------------

INSERT INTO PHOTO (chemin, est_principale, logement_id) VALUES
('logement-1-salon.png', 1, 1),
('logement-1-chambre.png', 0, 1),
('logement-1-cuisine.png', 0, 1),
('logement-1-salle-bain.png', 0, 1),
('logement-1-balcon.png', 0, 1),
('logement-1-exterieur.png', 0, 1),

('maison-terrasse.png', 1, 2),
('studio-centre.png', 1, 3),
('appartement-vue.png', 1, 4),
('maison-jardin.png', 1, 5),
('studio-lumineux.png', 1, 6),
('appartement-balcon.png', 1, 7),
('maison-terrasse.png', 1, 8),
('studio-centre.png', 1, 9),
('appartement-vue.png', 1, 10);

-- --------------------------------------------------
-- FAVORI
-- --------------------------------------------------

INSERT INTO FAVORI (utilisateur_id, logement_id) VALUES
(2, 1),
(2, 3),
(3, 2);

-- --------------------------------------------------
-- DEMANDE_VISITE
-- --------------------------------------------------

-- La date de la demande est toujours antérieure à la date souhaitée.
-- Une visite CONFIRMEE ou une demande EN_ATTENTE porte sur une date à venir ;
-- seule une visite EFFECTUEE (ou une demande REFUSEE) appartient au passé.
INSERT INTO DEMANDE_VISITE (date_demande, date_souhaitee, preference, message, statut, date_visite, heure_visite, motif_refus, utilisateur_id, logement_id) VALUES
('2026-12-20', '2027-01-14', 'MATIN', 'Je suis disponible toute la matinée.', 'CONFIRMEE', '2027-01-14', '09:30:00', NULL, 2, 1),
('2026-12-26', '2027-01-20', 'APRES_MIDI', NULL, 'EN_ATTENTE', NULL, NULL, NULL, 3, 4),
('2026-09-13', '2026-09-20', 'MATIN', 'Je souhaite visiter rapidement.', 'REFUSEE', NULL, NULL, 'Le logement n’est plus disponible à la date souhaitée.', 4, 2),
('2026-07-25', '2026-08-01', 'APRES_MIDI', NULL, 'EFFECTUEE', '2026-08-03', '14:00:00', NULL, 2, 7);
