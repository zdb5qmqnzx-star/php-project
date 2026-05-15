-- Seed data for VoyagePlan - MySQL

-- Admin password: admin123
INSERT INTO admins (username, email, password) VALUES
('admin', 'admin@voyageplan.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Users password: password123
INSERT INTO users (name, email, password, phone) VALUES
('Ahmed Benali', 'ahmed@email.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+212600000001'),
('Fatima Zahra', 'fatima@email.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+212600000002'),
('Youssef Idrissi', 'youssef@email.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+212600000003');

-- Destinations
INSERT INTO destinations (name, country, city, description, image, climate, currency, avg_price, rating) VALUES
('Marrakech', 'Maroc', 'Marrakech', 'La ville ocre célèbre pour ses souks colorés, ses riads traditionnels et sa célèbre place Jemaa el-Fna.', 'marrakech.jpg', 'Méditerranéen', 'MAD', 1500.00, 4.8),
('Essaouira', 'Maroc', 'Essaouira', 'Ville côtière pittoresque connue pour ses vagues parfaites, son art coloré et son architecture portugaise.', 'essaouira.jpg', 'Océanique', 'MAD', 800.00, 4.6),
('Casablanca', 'Maroc', 'Casablanca', 'Capitale économique du Maroc avec la majestueuse Mosquée Hassan II.', 'casablanca.jpg', 'Atlantique', 'MAD', 1200.00, 4.5),
('Fès', 'Maroc', 'Fès', 'Capitale spirituelle du pays, home à la plus ancienne université du monde. Sa médina est un site UNESCO.', 'fes.jpg', 'Méditerranéen', 'MAD', 900.00, 4.7),
('Agadir', 'Maroc', 'Agadir', 'Station balnéaire moderne avec de longues plages de sable doré.', 'agadir.jpg', 'Semi-aride', 'MAD', 1000.00, 4.4),
('Ouarzazate', 'Maroc', 'Ouarzazate', 'Porte du désert du Sahara, célèbre pour ses studios de cinéma.', 'ouarzazate.jpg', 'Désertique', 'MAD', 700.00, 4.3);

-- Hotels (Marrakech)
INSERT INTO hotels (destination_id, name, address, price_per_night, stars, image, description, services, availability) VALUES
(1, 'La Mamounia', 'Avenue Bab Jdid, Marrakech', 2500.00, 5, 'mamounia.jpg', 'Palace legendaire aux jardins luxuriants', '["wifi","pool","spa","restaurant"]', 20),
(1, 'Riad Yasmine', 'Derb Cherkaoui, Médina', 800.00, 4, 'riad-yasmine.jpg', 'Riad de charme au cœur de la médina', '["wifi","breakfast"]', 8),
(1, 'Hotel Farah', 'Avenue Hassan II', 400.00, 3, 'farah.jpg', 'Hôtel confortable proche du centre', '["wifi","parking"]', 30);

-- Hotels (Essaouira)
INSERT INTO hotels (destination_id, name, address, price_per_night, stars, image, description, services, availability) VALUES
(2, 'Heure Bleue', 'Rue de la Skala, Essaouira', 1200.00, 4, 'heurebleue.jpg', 'Boutique-hôtel avec vue sur l océan', '["wifi","spa","restaurant"]', 15),
(2, 'Hotel Les Princières', '2 rue Sidi M B Med, Essaouira', 600.00, 3, 'princieres.jpg', 'Charme ancien et hospitalité traditionnelle', '["wifi","breakfast"]', 12);

-- Hotels (Casablanca)
INSERT INTO hotels (destination_id, name, address, price_per_night, stars, image, description, services, availability) VALUES
(3, 'Four Seasons', 'Boulevard de la Corniche, Casablanca', 3000.00, 5, 'fourseasons.jpg', 'Luxe contemporain en front de mer', '["wifi","pool","spa","gym"]', 25),
(3, 'Hotel Anfa', 'Rue Maarouif, Casablanca', 500.00, 4, 'anfa.jpg', 'Élégance classique au cœur du quartier', '["wifi","restaurant","parking"]', 20);

-- Hotels (Fès)
INSERT INTO hotels (destination_id, name, address, price_per_night, stars, image, description, services, availability) VALUES
(4, 'Riad Fès', 'Derb Ben Slimane, Fès', 900.00, 5, 'riadfes.jpg', 'Palace converti dans un palais andalou', '["wifi","pool","spa","restaurant"]', 18),
(4, 'Hotel Batha', 'Place Batha, Fès', 350.00, 3, 'batha.jpg', 'Proche des sites historiques', '["wifi","breakfast"]', 22);

-- Hotels (Agadir)
INSERT INTO hotels (destination_id, name, address, price_per_night, stars, image, description, services, availability) VALUES
(5, 'Sofitel Agadir', 'Boulevard 20 Août, Agadir', 1500.00, 5, 'sofitel.jpg', 'Resort en front de plage', '["wifi","pool","spa","gym"]', 35),
(5, 'Hotel Riu Tikida', 'Boulevard 20 Août, Agadir', 800.00, 4, 'riu.jpg', 'All-inclusive face à la mer', '["wifi","pool","restaurant"]', 40);

-- Hotels (Ouarzazate)
INSERT INTO hotels (destination_id, name, address, price_per_night, stars, image, description, services, availability) VALUES
(6, 'Le Berbere', 'Kasbah de Telouet, Ouarzazate', 400.00, 3, 'berbere.jpg', 'Auberge traditionnelle avec vue sur l Atlas', '["wifi","breakfast","parking"]', 15),
(6, 'Dar Hammou', 'Centre ville, Ouarzazate', 250.00, 2, 'darhammou.jpg', 'Accueil chaleureux et authentique', '["wifi"]', 10);

-- Restaurants
INSERT INTO restaurants (destination_id, name, specialty, avg_price, location, hours, image, rating) VALUES
(1, 'Le Jardin', 'Marocaine', 300.00, 'Rahba Kedima, Marrakech', '12h-23h', 'lejardin.jpg', 4.5),
(1, 'Nomad', 'Fusion', 250.00, '1 Rue des Libraires, Marrakech', '11h-23h', 'nomad.jpg', 4.6),
(2, 'La Sqala', 'Poisson', 200.00, 'Port de pêche, Essaouira', '12h-22h', 'lasqala.jpg', 4.4),
(2, 'Taros', 'Internationale', 180.00, 'Place Moulay Hassan, Essaouira', '10h-23h', 'taros.jpg', 4.3),
(3, 'Rick''s Café', 'Américaine', 350.00, 'Boulevard Mohammed V, Casablanca', '12h-23h', 'ricks.jpg', 4.2),
(3, 'Le Palais Dari', 'Marocaine', 280.00, 'Avenue Hassan II, Casablanca', '12h-22h', 'palaisdari.jpg', 4.5),
(4, 'Ruined Garden', 'Marocaine', 180.00, 'Médina, Fès', '11h-21h', 'ruinedgarden.jpg', 4.6),
(4, 'Darori', 'Fusion', 220.00, 'Place R''cif, Fès', '12h-22h', 'darori.jpg', 4.4),
(5, 'La Blanche', 'Méditerranéenne', 250.00, 'Front de mer, Agadir', '12h-23h', 'lablanche.jpg', 4.3),
(5, 'Le Chalet', 'Française', 200.00, 'Avenue du Roi, Agadir', '12h-22h', 'lechalet.jpg', 4.2),
(6, 'Kasbah', 'Marocaine', 150.00, 'Centre ville, Ouarzazate', '12h-21h', 'kasbah.jpg', 4.0),
(6, 'Le Festival', 'Berbère', 120.00, 'Près du cinéma, Ouarzazate', '11h-20h', 'lefestival.jpg', 3.9);

-- Transports
INSERT INTO transports (destination_id, type, price, departure_city, arrival_city, company, availability) VALUES
(1, 'avion', 1500.00, 'Paris CDG', 'Marrakech', 'Air France', 100),
(1, 'avion', 1800.00, 'Paris ORY', 'Marrakech', 'Royal Air Maroc', 100),
(1, 'train', 200.00, 'Casablanca', 'Marrakech', 'ONCF', 150),
(1, 'bus', 150.00, 'Casablanca', 'Marrakech', 'CTM', 200),
(2, 'avion', 1200.00, 'Paris CDG', 'Essaouira', 'Ryanair', 80),
(2, 'bus', 250.00, 'Marrakech', 'Essaouira', 'Supratours', 100),
(3, 'avion', 800.00, 'Paris CDG', 'Casablanca', 'Air France', 150),
(3, 'train', 100.00, 'Rabat', 'Casablanca', 'ONCF', 200),
(4, 'train', 120.00, 'Casablanca', 'Fès', 'ONCF', 150),
(4, 'bus', 180.00, 'Marrakech', 'Fès', 'CTM', 100),
(5, 'avion', 1100.00, 'Paris CDG', 'Agadir', 'EasyJet', 90),
(5, 'bus', 300.00, 'Marrakech', 'Agadir', 'CTM', 120),
(6, 'bus', 200.00, 'Marrakech', 'Ouarzazate', 'CTM', 80),
(6, 'voiture', 350.00, 'Marrakech', 'Ouarzazate', 'Hertz', 50);

-- Activities (Marrakech)
INSERT INTO activities (destination_id, name, category, price, duration, location, image, description) VALUES
(1, 'Visite Médina et Souks', 'Culturelle', 0.00, '3h', 'Médina, Marrakech', 'marche.jpg', 'Exploration gratuite des ruelles et souks'),
(1, 'Jardin Majorelle', 'Musée', 70.00, '2h', 'Guéliz, Marrakech', 'majorelle.jpg', 'Jardins sublimes créés par Yves Saint Laurent'),
(1, 'Excursion Atlas', 'Aventure', 400.00, '8h', 'Haut Atlas, Marrakech', 'atlas.jpg', 'Randonnée dans les montagnes de l Atlas'),
(1, 'Cours Cuisine Marocaine', 'Gastronomie', 300.00, '3h', 'Médina, Marrakech', 'cuisine.jpg', 'Apprenez à faire un tajine authentique'),
(1, 'Balade en quad', 'Aventure', 250.00, '2h', 'Désert d''Agafay, Marrakech', 'quad.jpg', 'Aventure dans le désert'),
(1, 'Hammam et Spa', 'Bien-être', 200.00, '2h', 'Riad Zitoun, Marrakech', 'hammam.jpg', 'Relaxation dans un hammam traditionnel');

-- Activities (Essaouira)
INSERT INTO activities (destination_id, name, category, price, duration, location, image, description) VALUES
(2, 'Cours de surf', 'Sport', 150.00, '2h', 'Plage, Essaouira', 'surf.jpg', 'Apprenez à surfer'),
(2, 'Balade en bateau', 'Aventure', 200.00, '3h', 'Port, Essaouira', 'bateau.jpg', 'Excursion en bateau'),
(2, 'Visite medina', 'Culturelle', 0.00, '2h', 'Médina, Essaouira', 'medina.jpg', 'Découverte de la medina portugaise'),
(2, 'Atelier artisanat', 'Atelier', 100.00, '2h', 'Mellah, Essaouira', 'artisanat.jpg', 'Découvrez la marqueterie');

-- Activities (Casablanca)
INSERT INTO activities (destination_id, name, category, price, duration, location, image, description) VALUES
(3, 'Mosquée Hassan II', 'Culturelle', 120.00, '2h', 'Quartier Habbous, Casablanca', 'hassan2.jpg', 'Visite de la plus grande mosquée'),
(3, 'Marché Central', 'Culturelle', 0.00, '1h', 'Marché Central, Casablanca', 'marchecentral.jpg', 'Découvrez les produits frais');

-- Activities (Fès)
INSERT INTO activities (destination_id, name, category, price, duration, location, image, description) VALUES
(4, 'Tanneries de Chouara', 'Culturelle', 0.00, '1h', 'Médina, Fès', 'tanneries.jpg', 'Vue sur les célèbres tanneries'),
(4, 'Université Al Quaraouiyine', 'Culturelle', 0.00, '2h', 'Médina, Fès', 'karaouine.jpg', 'La plus ancienne université'),
(4, 'Atelier calligraphie', 'Atelier', 150.00, '2h', 'Médina, Fès', 'calligraphie.jpg', 'Apprenez la calligraphie arabe');

-- Activities (Agadir)
INSERT INTO activities (destination_id, name, category, price, duration, location, image, description) VALUES
(5, 'Journées quad', 'Sport', 180.00, '3h', 'Banlieue, Agadir', 'quadagadir.jpg', 'Évasion dans les collines'),
(5, 'Pêche en mer', 'Sport', 250.00, '4h', 'Port, Agadir', 'peche.jpg', 'Sortie de pêche'),
(5, 'Parc Hassan II', 'Loisir', 0.00, '1h', 'Centre, Agadir', 'hassan2agadir.jpg', 'Promenade dans le grand parc');

-- Activities (Ouarzazate)
INSERT INTO activities (destination_id, name, category, price, duration, location, image, description) VALUES
(6, 'Kasbah Taourirt', 'Culturelle', 20.00, '1h', 'Centre, Ouarzazate', 'taourirt.jpg', 'Visite de la kasbah historique'),
(6, 'Studios Atlas', 'Culturelle', 50.00, '2h', 'Ouarzazate', 'studios.jpg', 'Découvrez les studios de cinéma'),
(6, 'Excursion Dadès', 'Aventure', 350.00, '8h', 'Vallée du Dadès, Ouarzazate', 'dades.jpg', 'Road trip dans la vallée des roses');
