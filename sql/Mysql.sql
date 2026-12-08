CREATE TABLE UTILISATEUR(
   IdUser INT AUTO_INCREMENT,
   Pseudo VARCHAR(50) NOT NULL,
   Email VARCHAR(50) NOT NULL,
   Mdp VARCHAR(255) NOT NULL,
   PRIMARY KEY(IdUser),
   UNIQUE(Email)
);

CREATE TABLE MUSIQUE(
   IdMusic INT AUTO_INCREMENT,
   Titre VARCHAR(100) NOT NULL,
   Auteur VARCHAR(100) NOT NULL,
   Duree INT NOT NULL,
   PRIMARY KEY(IdMusic)
);

CREATE TABLE ALBUM(
   IdAlbum INT AUTO_INCREMENT,
   Nom VARCHAR(100) NOT NULL,
   Auteur VARCHAR(100) NOT NULL,
   PRIMARY KEY(IdAlbum)
);

CREATE TABLE CATALOGUE(
   IdCatalogue INT AUTO_INCREMENT,
   Nom VARCHAR(100) NOT NULL,
   PRIMARY KEY(IdCatalogue),
   UNIQUE(Nom)
);

CREATE TABLE COLLECTION(
   IdCollection INT AUTO_INCREMENT,
   IdUser INT NOT NULL,
   PRIMARY KEY(IdCollection),
   UNIQUE(IdUser),
   FOREIGN KEY(IdUser) REFERENCES UTILISATEUR(IdUser)
);

CREATE TABLE NOTE(
   IdNote INT AUTO_INCREMENT,
   Date_ DATE NOT NULL,
   Valeur INT NOT NULL,
   IdUser INT NOT NULL,
   IdMusic INT NOT NULL,
   PRIMARY KEY(IdNote),
   FOREIGN KEY(IdUser) REFERENCES UTILISATEUR(IdUser),
   FOREIGN KEY(IdMusic) REFERENCES MUSIQUE(IdMusic)
);

CREATE TABLE CONSERVER(
   IdMusic INT,
   IdCollection INT,
   PRIMARY KEY(IdMusic, IdCollection),
   FOREIGN KEY(IdMusic) REFERENCES MUSIQUE(IdMusic),
   FOREIGN KEY(IdCollection) REFERENCES COLLECTION(IdCollection)
);

CREATE TABLE REPERTORIER(
   IdMusic INT,
   IdCatalogue INT,
   PRIMARY KEY(IdMusic, IdCatalogue),
   FOREIGN KEY(IdMusic) REFERENCES MUSIQUE(IdMusic),
   FOREIGN KEY(IdCatalogue) REFERENCES CATALOGUE(IdCatalogue)
);

CREATE TABLE RASSEMBLER(
   IdMusic INT,
   IdAlbum INT,
   PRIMARY KEY(IdMusic, IdAlbum),
   FOREIGN KEY(IdMusic) REFERENCES MUSIQUE(IdMusic),
   FOREIGN KEY(IdAlbum) REFERENCES ALBUM(IdAlbum)
);

CREATE TABLE REFERENCER(
   IdAlbum INT,
   IdCatalogue INT,
   PRIMARY KEY(IdAlbum, IdCatalogue),
   FOREIGN KEY(IdAlbum) REFERENCES ALBUM(IdAlbum),
   FOREIGN KEY(IdCatalogue) REFERENCES CATALOGUE(IdCatalogue)
);

SET FOREIGN_KEY_CHECKS = 0;
DELETE FROM NOTE; DELETE FROM CONSERVER; DELETE FROM REPERTORIER; DELETE FROM RASSEMBLER; DELETE FROM REFERENCER;
DELETE FROM COLLECTION; DELETE FROM UTILISATEUR; DELETE FROM MUSIQUE; DELETE FROM ALBUM; DELETE FROM CATALOGUE;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO UTILISATEUR (IdUser, Pseudo, Email, Mdp) VALUES
(1, 'Marine72', 'marine.martin@mail.fr', '$2y$10$ZPU9pTEdKMWqA/3NtHdLR.hCD7m5R5e7Ei2iC7W0uRMRdz5/PY7Bq'),
(2, 'Fabien_lm', 'fabien.bernard@mail.fr', '$2y$10$7HAYldktVYEBAAyT08JDn.FNkg0sPPMY7P2DxzUJm1KokA.52MBPS'),
(3, 'Juliedj', 'julie.dubois@mail.fr', '$2y$10$T8l7QtscLlsK1NuGsI4z6ufn61vxsDiWTzXlvwvMdSyFGNXFw3gsi'),
(4, 'Lucaswave', 'lucas.thomas@mail.fr', '$2y$10$SG8xR30qwvmSaEm0gLdbF.QJdZM7aw4Z0s.vHv2rXJUPuC.3HWUvK'),
(5, 'Emmabeat', 'emma.robert@mail.fr', '$2y$10$RCTLQfgZxQJjIOuuIlqP2eacKbDHL4MXgVVswvxZBYRHYtgnqCV7.'),
(6, 'Hugofan', 'hugo.richard@mail.fr', '$2y$10$7fcSADe36QEsrIlnqHGvc.sMznUKxGk./m4d6QfMHJlUpXe8JvHKG'),
(7, 'Chloésound', 'chloe.petit@mail.fr', '$2y$10$O1FpU1J2ALnt15mMExHyJ.TmJKQ4VCnpIZ9SGyvWM1W7Cphy1ygQK'),
(8, 'Nathan42', 'nathan.durand@mail.fr', '$2y$10$CpUM27tyhBAzZAtXe4M5E.0sL5AUXFs7e87qj4JNg2GNt4UvRX6ru'),
(9, 'Léarock', 'lea.leroy@mail.fr', '$2y$10$6gia5P8HgAyooEroZC6q8.DmjFvzjUrWHJg5dQiq0XcajT98QjZLe'),
(10, 'Théomusic', 'theo.moreau@mail.fr', '$2y$10$igJ3lqx6eijfHwlaONjKe.xeugbbs91VpX5PSj4NajV1aMWJagML6'),
(11, 'Manon72', 'manon.simon@mail.fr', '$2y$10$/g9KoVWFf7IXIMrHhEaX1eulfC4VMl7MGXR/QD2HkZnE.hBATg8N.'),
(12, 'Louis_lm', 'louis.laurent@mail.fr', '$2y$10$jGO7uBOkDzdbYdCmqJ6hL.psK3j4qWXEOT6poG1ecNmg7mmJMRWCS'),
(13, 'Camilledj', 'camille.lefebvre@mail.fr', '$2y$10$yvv.syTn7V2LFBjGVk0Jkem/4am6a1qor93bfO7r2rxV1RvfVVASq'),
(14, 'Arthurwave', 'arthur.michel@mail.fr', '$2y$10$dARdpMalwVBfPThiM0qJW.Ukc8o9/ieNLVJnR7YG3Cj5d76yoJm6.'),
(15, 'Inèsbeat', 'ines.garcia@mail.fr', '$2y$10$9qECwZF.uN7v6kylYV4ZG.GHYhiO1EluiwhieD7XwdVk.uMpzWX86'),
(16, 'Julesfan', 'jules.david@mail.fr', '$2y$10$kq2zhFzlPCdOqWRAQi.WjeGzpyVamxQx/tZOIYI8OP3Z9r6rM0.uy'),
(17, 'Sarahsound', 'sarah.bertrand@mail.fr', '$2y$10$Ny8caKXdSItTVWzsayTIhOggO6WmdcJcSEqdhGk4JFB4mO8/0qxWa'),
(18, 'Gabriel42', 'gabriel.roux@mail.fr', '$2y$10$I/J4Q6jpsxDqPa.1UjSRNOIjXch9iGTEG11SL/UnEWAEGubTATr5e'),
(19, 'Zoérock', 'zoe.vincent@mail.fr', '$2y$10$bnYqDoDyPoitdM4tJhEVw.1UPGPiDTkFyuSKMRWvGjYxXnXHOTkpi'),
(20, 'Raphaëlmusic', 'raphael.fournier@mail.fr', '$2y$10$scC2nCzWWb4K2I3H5nERueSMO3tjvsfGidROUAHe5GQTLjeDZuglu'),
(21, 'Lina72', 'lina.morel@mail.fr', '$2y$10$QuVAEzeDaqzNmpHA/xlQ1eJIAgtvZ8PAd1UE9Uxm2VUnuwuby89QC'),
(22, 'Adam_lm', 'adam.girard@mail.fr', '$2y$10$ez7a987JgpFG7GTUCPCRhOStALRuK9EIS7OlUq9bWQ/8FDraMJVFW'),
(23, 'Jadedj', 'jade.andre@mail.fr', '$2y$10$rgNpHBl3MrYO3wVt3gEYdey91zqhOFgZ4jzPx1w0eI81IWiGHKUzm'),
(24, 'Paulwave', 'paul.mercier@mail.fr', '$2y$10$nWV3lOttr8GNROtCzSGkb.uGZZBnI9aE/UkRSw6CRf2dZuoK9SExK'),
(25, 'Clarabeat', 'clara.dupont@mail.fr', '$2y$10$GdkBbyH9XlYIrs7H7ghlw.QaNO26DP2nIpTd6XkZX/OFY8I..WZnK'),
(26, 'Enzofan', 'enzo.lambert@mail.fr', '$2y$10$2puQvsaXxKU2huN.Qs6Z0u3dY9zz3r.ndvrX6uT51OGTG.C1Jb8/.'),
(27, 'Alicesound', 'alice.bonnet@mail.fr', '$2y$10$X7HHoQsO/43PvIndL3k9JOZIfrzwipektQ86g.0ds1QAlATp1ihpa'),
(28, 'Tom42', 'tom.francois@mail.fr', '$2y$10$cUJOyfYH85L7rLKfN7RUIeoVhEOzdNPkdupKbyY8Xxk2NvPRErIsa'),
(29, 'Louiserock', 'louise.martinez@mail.fr', '$2y$10$Ms6oMVJAOFUHV1XGS1IKC.7yMm.ScZmjsO47QquvfQc0peyXE4Sti'),
(30, 'Maximemusic', 'maxime.legrand@mail.fr', '$2y$10$KLVO0foNms0h7bfkvEBrOuW4uXOCzchD5IC70qpSlH0kOTs0TmRb.'),
(31, 'Anaïs72', 'anais.garnier@mail.fr', '$2y$10$UwLT8xhKqqI9AomCdr.qN.bCuqgN3KTDZ2Ll77Kd2uQO5wdhxmjjS'),
(32, 'Noah_lm', 'noah.faure@mail.fr', '$2y$10$N/OQnaRYnIxSUm87IgMopeJD/hobcphd89mMKq2qWTLJRKoqL4GSS'),
(33, 'Evadj', 'eva.rousseau@mail.fr', '$2y$10$CSIcxNCNsFHzCkEKmMp0h.hP13ieA.eTlFkNAUpIhWLL1TIEMLItW'),
(34, 'Yaniswave', 'yanis.blanc@mail.fr', '$2y$10$YoUJxgi4ZTcZjRylDxRTo.W0re8jJ9xkKJ9NJW77M9/SzAt0YjvZa'),
(35, 'Margauxbeat', 'margaux.guerin@mail.fr', '$2y$10$x/N.zOgPu5grQd.aQDFQn.VTSjPgcC6tTLXHjFK70o.Gmf9gjpPrm');

INSERT INTO MUSIQUE (IdMusic, Titre, Auteur, Duree) VALUES
(1, 'Billie Jean', 'Michael Jackson', 294), (2, 'Beat It', 'Michael Jackson', 258), (3, 'Thriller', 'Michael Jackson', 357),
(4, 'Back in Black', 'AC/DC', 255), (5, 'Hells Bells', 'AC/DC', 312),
(6, 'Smells Like Teen Spirit', 'Nirvana', 301), (7, 'Come as You Are', 'Nirvana', 219),
(8, 'Get Lucky', 'Daft Punk', 369), (9, 'Instant Crush', 'Daft Punk', 337),
(10, 'Rolling in the Deep', 'Adele', 228), (11, 'Someone Like You', 'Adele', 285),
(12, 'Bohemian Rhapsody', 'Queen', 355), (13, 'Love of My Life', 'Queen', 219),
(14, 'Come Together', 'The Beatles', 259), (15, 'Here Comes the Sun', 'The Beatles', 185),
(16, 'Money', 'Pink Floyd', 382), (17, 'Time', 'Pink Floyd', 413),
(18, 'Papaoutai', 'Stromae', 232), (19, 'Formidable', 'Stromae', 213), (20, 'Tous les mêmes', 'Stromae', 213),
(21, 'Santé', 'Stromae', 184), (22, 'L''enfer', 'Stromae', 189),
(23, 'L''odeur de l''essence', 'Orelsan', 314), (24, 'La quête', 'Orelsan', 236),
(25, 'Macarena', 'Damso', 210), (26, 'Feu de bois', 'Damso', 192),
(27, 'So What', 'Miles Davis', 562), (28, 'Blue in Green', 'Miles Davis', 337),
(29, 'Dreams', 'Fleetwood Mac', 254), (30, 'Go Your Own Way', 'Fleetwood Mac', 223),
(31, 'One More Time', 'Daft Punk', 320), (32, 'Harder, Better, Faster, Stronger', 'Daft Punk', 224),
(33, 'Levitating', 'Dua Lipa', 203), (34, 'Don''t Start Now', 'Dua Lipa', 183),
(35, 'Blinding Lights', 'The Weeknd', 200), (36, 'Save Your Tears', 'The Weeknd', 215),
(37, 'Shape of You', 'Ed Sheeran', 233), (38, 'Perfect', 'Ed Sheeran', 263),
(39, 'Shake It Off', 'Taylor Swift', 219), (40, 'Blank Space', 'Taylor Swift', 231),
(41, 'Paranoid Android', 'Radiohead', 387), (42, 'Karma Police', 'Radiohead', 264),
(43, 'In the End', 'Linkin Park', 216), (44, 'Crawling', 'Linkin Park', 209),
(45, 'Tilted', 'Christine and the Queens', 226), (46, 'Christine', 'Christine and the Queens', 241),
(47, 'Paradise', 'Coldplay', 278), (48, 'Charlie Brown', 'Coldplay', 285),
(49, 'The Scientist', 'Coldplay', 309), (50, 'Clocks', 'Coldplay', 307),
(51, 'Formation', 'Beyoncé', 206), (52, 'Hold Up', 'Beyoncé', 221),
(53, 'Humble.', 'Kendrick Lamar', 177), (54, 'DNA.', 'Kendrick Lamar', 185),
(55, 'Naha', 'PNL', 232), (56, 'Onizuka', 'PNL', 219),
(57, 'Balance ton quoi', 'Angèle', 188), (58, 'Tout oublier', 'Angèle', 208),
(59, 'Astronomy Domine', 'Pink Floyd', 509),
(60, 'Sweet Child o'' Mine', 'Guns N'' Roses', 356), (61, 'Welcome to the Jungle', 'Guns N'' Roses', 274),
(62, 'Love Story', 'Taylor Swift', 235), (63, 'You Belong with Me', 'Taylor Swift', 232),
(64, 'Royals', 'Lorde', 190), (65, 'Team', 'Lorde', 193),
(66, 'Alors on danse', 'Stromae', 206), (67, 'Dernière danse', 'Indila', 215), (68, 'Je veux', 'Zaz', 217),
(69, 'Bad Guy', 'Billie Eilish', 194), (70, 'Hey Jude', 'The Beatles', 431);

INSERT INTO ALBUM (IdAlbum, Nom, Auteur) VALUES
(1, 'Thriller', 'Michael Jackson'), (2, 'Back in Black', 'AC/DC'), (3, 'Nevermind', 'Nirvana'),
(4, 'Random Access Memories', 'Daft Punk'), (5, '21', 'Adele'), (6, 'A Night at the Opera', 'Queen'),
(7, 'Abbey Road', 'The Beatles'), (8, 'The Dark Side of the Moon', 'Pink Floyd'), (9, 'Racine Carrée', 'Stromae'),
(10, 'Multitude', 'Stromae'), (11, 'Civilisation', 'Orelsan'), (12, 'Ipséité', 'Damso'),
(13, 'Kind of Blue', 'Miles Davis'), (14, 'Rumours', 'Fleetwood Mac'), (15, 'Discovery', 'Daft Punk'),
(16, 'Future Nostalgia', 'Dua Lipa'), (17, 'After Hours', 'The Weeknd'), (18, '÷ (Divide)', 'Ed Sheeran'),
(19, '1989', 'Taylor Swift'), (20, 'OK Computer', 'Radiohead'), (21, 'Hybrid Theory', 'Linkin Park'),
(22, 'Chaleur Humaine', 'Christine and the Queens'), (23, 'Mylo Xyloto', 'Coldplay'),
(24, 'A Rush of Blood to the Head', 'Coldplay'), (25, 'Lemonade', 'Beyoncé'), (26, 'Damn.', 'Kendrick Lamar'),
(27, 'Dans la légende', 'PNL'), (28, 'Brol', 'Angèle'), (29, 'Ummagumma Live', 'Pink Floyd'),
(30, 'Appetite for Destruction', 'Guns N'' Roses'), (31, 'Fearless', 'Taylor Swift'), (32, 'Pure Heroine', 'Lorde');

INSERT INTO CATALOGUE (IdCatalogue, Nom) VALUES
(1, 'Rock'), (2, 'Pop'), (3, 'Rap FR'), (4, 'Rap US'), (5, 'Jazz'), (6, 'Électro'), (7, 'R&B'), (8, 'Variété française'),
(9, 'Rock alternatif'), (10, 'Metal'), (11, 'Années 70'), (12, 'Années 80'), (13, 'Années 90'), (14, 'Années 2000'),
(15, 'Années 2010'), (16, 'Années 2020'), (17, 'Classiques intemporels'), (18, 'Ballades'), (19, 'Musique de soirée'),
(20, 'Chill'), (21, 'Workout'), (22, 'Road trip'), (23, 'Concentration'), (24, 'Indé'), (25, 'Soul'), (26, 'Funk'),
(27, 'Disco'), (28, 'Chanson belge'), (29, 'Hits mondiaux'), (30, 'Coups de cœur de la rédaction'), (31, 'Grunge'), (32, 'Live');

INSERT INTO COLLECTION (IdCollection, IdUser) VALUES
(1, 1), (2, 2), (3, 3), (4, 4), (5, 5), (6, 6), (7, 7), (8, 8),
(9, 9), (10, 10), (11, 11), (12, 12), (13, 13), (14, 14), (15, 15), (16, 16),
(17, 17), (18, 18), (19, 19), (20, 20), (21, 21), (22, 22), (23, 23), (24, 24),
(25, 25), (26, 26), (27, 27), (28, 28), (29, 29), (30, 30), (31, 31), (32, 32),
(33, 33), (34, 34), (35, 35);

INSERT INTO RASSEMBLER (IdMusic, IdAlbum) VALUES
(1, 1), (2, 1), (3, 1), (4, 2), (5, 2), (6, 3), (7, 3), (8, 4),
(9, 4), (10, 5), (11, 5), (12, 6), (13, 6), (14, 7), (15, 7), (16, 8),
(17, 8), (18, 9), (19, 9), (20, 9), (21, 10), (22, 10), (23, 11), (24, 11),
(25, 12), (26, 12), (27, 13), (28, 13), (29, 14), (30, 14), (31, 15), (32, 15),
(33, 16), (34, 16), (35, 17), (36, 17), (37, 18), (38, 18), (39, 19), (40, 19),
(41, 20), (42, 20), (43, 21), (44, 21), (45, 22), (46, 22), (47, 23), (48, 23),
(49, 24), (50, 24), (51, 25), (52, 25), (53, 26), (54, 26), (55, 27), (56, 27),
(57, 28), (58, 28), (59, 29), (60, 30), (61, 30), (62, 31), (63, 31), (64, 32),
(65, 32);

INSERT INTO REFERENCER (IdAlbum, IdCatalogue) VALUES
(1, 2), (1, 12), (1, 17), (1, 29), (1, 27), (1, 19), (2, 1), (2, 10),
(2, 9), (2, 12), (2, 21), (3, 1), (3, 9), (3, 13), (3, 31), (3, 23),
(4, 6), (4, 27), (4, 19), (4, 15), (4, 26), (5, 2), (5, 18), (5, 15),
(5, 29), (6, 1), (6, 11), (6, 10), (6, 17), (7, 1), (7, 11), (7, 17),
(8, 1), (8, 11), (8, 17), (8, 23), (9, 2), (9, 6), (9, 8), (9, 15),
(9, 28), (10, 2), (10, 8), (10, 16), (11, 3), (11, 15), (12, 3), (12, 15),
(13, 5), (13, 11), (13, 17), (13, 20), (13, 23), (14, 1), (14, 10), (14, 11),
(14, 22), (15, 6), (15, 19), (15, 14), (15, 26), (16, 2), (16, 19), (16, 16),
(16, 27), (17, 2), (17, 7), (17, 16), (17, 29), (18, 2), (18, 15), (18, 18),
(18, 29), (19, 2), (19, 15), (19, 29), (20, 9), (20, 13), (20, 24), (21, 9),
(21, 10), (21, 14), (21, 21), (22, 2), (22, 8), (22, 15), (22, 24), (23, 2),
(23, 15), (23, 19), (24, 2), (24, 14), (24, 18), (25, 7), (25, 15), (25, 25),
(26, 4), (26, 15), (26, 29), (27, 3), (27, 15), (28, 2), (28, 8), (28, 15),
(28, 28), (29, 1), (29, 11), (29, 32), (30, 1), (30, 12), (30, 22), (30, 21),
(31, 2), (31, 14), (31, 18), (32, 2), (32, 15), (32, 24), (32, 20);

INSERT INTO REPERTORIER (IdMusic, IdCatalogue) VALUES
(1, 12), (1, 19), (1, 27), (1, 29), (2, 2), (2, 17), (2, 19), (2, 27),
(2, 29), (3, 2), (3, 17), (3, 19), (3, 29), (4, 9), (4, 21), (5, 1),
(5, 9), (5, 12), (5, 21), (6, 13), (6, 31), (7, 31), (8, 15), (8, 19),
(8, 26), (9, 6), (9, 15), (9, 19), (9, 26), (9, 27), (10, 15), (10, 18),
(11, 2), (11, 18), (12, 1), (12, 11), (12, 17), (13, 11), (14, 11), (14, 17),
(15, 11), (15, 17), (16, 1), (17, 11), (17, 17), (17, 23), (18, 2), (18, 6),
(18, 8), (18, 15), (18, 28), (19, 2), (19, 6), (19, 8), (19, 15), (20, 2),
(20, 15), (21, 2), (21, 8), (21, 16), (22, 2), (24, 3), (25, 3), (26, 3),
(26, 15), (27, 5), (27, 17), (27, 20), (28, 5), (28, 17), (28, 23), (29, 10),
(29, 11), (29, 22), (30, 22), (31, 6), (31, 26), (32, 6), (32, 14), (33, 19),
(33, 27), (34, 2), (34, 19), (34, 27), (35, 2), (35, 16), (36, 2), (36, 7),
(36, 16), (36, 29), (37, 2), (37, 18), (37, 29), (38, 15), (38, 18), (38, 29),
(39, 2), (39, 15), (40, 2), (40, 15), (40, 29), (41, 13), (42, 13), (42, 24),
(43, 9), (43, 10), (43, 21), (44, 10), (44, 21), (45, 2), (45, 8), (45, 24),
(46, 2), (46, 24), (47, 2), (47, 15), (47, 19), (48, 15), (48, 19), (49, 2),
(50, 2), (50, 14), (50, 18), (51, 7), (53, 4), (53, 15), (53, 29), (54, 4),
(54, 15), (54, 29), (56, 3), (56, 15), (57, 2), (57, 28), (58, 8), (58, 15),
(59, 1), (59, 11), (60, 1), (60, 12), (60, 21), (60, 22), (61, 1), (61, 21),
(62, 2), (62, 14), (63, 14), (63, 18), (64, 2), (64, 15), (64, 20), (64, 24),
(65, 15), (66, 2), (66, 6), (66, 8), (66, 18), (66, 28), (67, 2), (67, 8),
(67, 15), (68, 2), (68, 8), (68, 15), (69, 2), (69, 15), (69, 29), (70, 1),
(70, 10), (70, 17);

INSERT INTO CONSERVER (IdMusic, IdCollection) VALUES
(17, 1), (34, 1), (39, 1), (51, 1), (2, 2), (10, 2), (13, 2), (41, 2),
(59, 2), (69, 2), (9, 3), (17, 3), (28, 3), (32, 3), (34, 3), (45, 3),
(65, 3), (21, 4), (37, 4), (39, 4), (57, 4), (70, 4), (2, 5), (14, 5),
(15, 5), (18, 5), (34, 5), (39, 5), (68, 5), (20, 6), (35, 6), (37, 6),
(27, 7), (33, 7), (34, 7), (44, 7), (63, 7), (65, 7), (70, 7), (12, 8),
(36, 8), (55, 8), (1, 9), (17, 9), (43, 9), (2, 10), (10, 10), (15, 10),
(21, 10), (34, 10), (55, 10), (57, 10), (61, 10), (5, 11), (6, 11), (17, 11),
(19, 11), (20, 11), (48, 11), (56, 11), (70, 11), (6, 12), (14, 12), (27, 12),
(32, 12), (46, 12), (20, 13), (21, 13), (23, 13), (31, 13), (53, 13), (4, 14),
(23, 14), (32, 14), (35, 14), (43, 14), (53, 14), (5, 15), (14, 15), (49, 15),
(61, 15), (26, 16), (40, 16), (45, 16), (59, 16), (4, 17), (25, 17), (29, 17),
(52, 17), (9, 18), (36, 18), (45, 18), (52, 18), (66, 18), (3, 19), (4, 19),
(15, 19), (23, 19), (34, 19), (43, 19), (66, 19), (69, 19), (41, 20), (45, 20),
(56, 20), (6, 21), (15, 21), (25, 21), (33, 21), (50, 21), (66, 21), (1, 22),
(9, 22), (26, 22), (47, 22), (56, 22), (61, 22), (67, 22), (70, 22), (16, 23),
(21, 23), (39, 23), (40, 23), (41, 23), (43, 23), (53, 23), (65, 23), (17, 24),
(23, 24), (25, 24), (38, 24), (49, 24), (54, 24), (1, 25), (27, 25), (37, 25),
(39, 25), (52, 25), (56, 25), (70, 25), (22, 26), (28, 26), (42, 26), (57, 26),
(60, 26), (61, 26), (68, 26), (11, 27), (12, 27), (15, 27), (31, 27), (37, 27),
(40, 27), (43, 27), (66, 27), (4, 28), (6, 28), (19, 28), (32, 28), (10, 29),
(25, 29), (50, 29), (54, 29), (59, 29), (64, 29), (1, 30), (14, 30), (19, 30),
(29, 30), (32, 30), (55, 30), (7, 31), (32, 31), (60, 31), (67, 31), (18, 32),
(59, 32), (60, 32), (21, 33), (41, 33), (48, 33), (55, 33), (57, 33), (58, 33),
(65, 33), (68, 33), (31, 34), (32, 34), (34, 34), (36, 34), (58, 34), (63, 34),
(10, 35), (31, 35), (35, 35), (37, 35), (57, 35);

INSERT INTO NOTE (IdNote, Date_, Valeur, IdUser, IdMusic) VALUES
(1, '2026-07-08', 2, 22, 41), (2, '2026-01-28', 4, 10, 30), (3, '2026-03-01', 4, 14, 9), (4, '2026-03-02', 2, 35, 60),
(5, '2026-08-22', 5, 27, 50), (6, '2026-05-04', 1, 2, 49), (7, '2026-02-04', 5, 23, 39), (8, '2026-07-14', 5, 27, 69),
(9, '2025-08-13', 3, 15, 63), (10, '2026-02-03', 3, 32, 4), (11, '2026-04-24', 5, 26, 22), (12, '2026-02-08', 4, 35, 4),
(13, '2026-10-21', 4, 2, 11), (14, '2025-02-21', 3, 30, 24), (15, '2026-04-11', 3, 21, 28), (16, '2026-03-08', 3, 25, 36),
(17, '2025-01-20', 5, 6, 61), (18, '2025-08-18', 4, 4, 45), (19, '2025-09-11', 3, 3, 4), (20, '2025-09-02', 2, 2, 20),
(21, '2026-04-22', 4, 8, 28), (22, '2026-09-13', 4, 24, 22), (23, '2025-11-15', 2, 8, 21), (24, '2026-08-13', 4, 2, 40),
(25, '2025-07-23', 2, 25, 51), (26, '2025-11-05', 5, 16, 14), (27, '2025-12-22', 4, 8, 6), (28, '2026-06-03', 4, 24, 9),
(29, '2026-05-17', 2, 1, 54), (30, '2025-06-06', 4, 24, 59), (31, '2026-09-23', 5, 34, 35), (32, '2026-04-22', 4, 35, 62),
(33, '2025-09-09', 5, 18, 42), (34, '2026-04-07', 3, 6, 36), (35, '2025-12-11', 1, 30, 49), (36, '2026-05-15', 3, 21, 24),
(37, '2025-10-14', 5, 17, 44), (38, '2026-06-14', 5, 18, 2), (39, '2026-02-21', 4, 6, 31), (40, '2026-10-24', 4, 16, 61),
(41, '2025-04-06', 3, 29, 3), (42, '2025-11-10', 4, 26, 32), (43, '2026-07-21', 4, 24, 61), (44, '2025-12-27', 4, 28, 43),
(45, '2025-09-15', 3, 18, 40), (46, '2025-05-03', 5, 13, 41), (47, '2025-08-10', 5, 12, 25), (48, '2026-09-04', 3, 18, 68),
(49, '2025-10-31', 3, 7, 25), (50, '2025-01-15', 4, 12, 39), (51, '2025-02-16', 5, 9, 36), (52, '2026-10-16', 5, 19, 17),
(53, '2025-01-13', 4, 32, 14), (54, '2026-03-28', 3, 31, 62), (55, '2026-05-05', 2, 4, 33), (56, '2026-05-19', 2, 5, 52),
(57, '2025-06-02', 5, 4, 20), (58, '2025-09-12', 2, 20, 11), (59, '2026-06-20', 3, 27, 29), (60, '2026-08-26', 5, 29, 39),
(61, '2026-09-17', 5, 20, 8), (62, '2026-10-03', 3, 7, 27), (63, '2025-09-03', 3, 6, 21), (64, '2025-01-03', 4, 5, 21),
(65, '2025-02-03', 3, 31, 38), (66, '2025-03-14', 4, 19, 59), (67, '2026-03-12', 2, 17, 26), (68, '2025-09-30', 5, 15, 20),
(69, '2025-06-19', 5, 5, 8), (70, '2025-05-08', 4, 19, 57), (71, '2025-10-06', 4, 20, 52), (72, '2025-03-24', 4, 32, 57),
(73, '2026-09-11', 3, 28, 42), (74, '2026-11-22', 5, 6, 30), (75, '2026-08-14', 1, 2, 35), (76, '2026-06-16', 4, 12, 61),
(77, '2026-08-23', 4, 18, 24), (78, '2026-04-27', 3, 32, 12), (79, '2026-11-18', 2, 22, 42), (80, '2026-02-26', 4, 11, 43),
(81, '2026-07-18', 1, 19, 52), (82, '2025-09-16', 3, 6, 41), (83, '2025-01-02', 4, 26, 66), (84, '2025-07-12', 4, 27, 7),
(85, '2025-10-01', 4, 4, 27), (86, '2025-01-30', 5, 32, 16), (87, '2025-11-15', 4, 16, 21), (88, '2025-08-19', 5, 27, 12),
(89, '2025-05-01', 4, 8, 60), (90, '2025-10-26', 4, 10, 64), (91, '2026-05-10', 5, 18, 54), (92, '2026-07-19', 2, 16, 59),
(93, '2025-05-20', 5, 13, 66), (94, '2025-10-01', 5, 22, 65), (95, '2026-08-25', 4, 19, 39), (96, '2026-04-03', 4, 32, 20),
(97, '2026-07-20', 5, 23, 43), (98, '2025-11-26', 5, 25, 59), (99, '2025-08-28', 5, 16, 50), (100, '2025-11-22', 5, 27, 6),
(101, '2026-11-11', 5, 25, 50), (102, '2026-05-30', 5, 3, 17), (103, '2026-03-27', 2, 22, 13), (104, '2025-05-28', 4, 30, 2),
(105, '2026-04-26', 5, 10, 10), (106, '2025-12-03', 5, 26, 11), (107, '2025-11-21', 4, 35, 49), (108, '2025-02-06', 4, 32, 70),
(109, '2025-08-21', 5, 16, 37), (110, '2026-10-11', 4, 28, 13), (111, '2025-06-20', 4, 7, 57), (112, '2025-11-29', 5, 2, 6),
(113, '2026-01-19', 4, 19, 46), (114, '2026-02-26', 4, 16, 68), (115, '2025-06-29', 2, 12, 22), (116, '2026-05-25', 5, 25, 31),
(117, '2026-04-16', 3, 30, 33), (118, '2025-10-22', 4, 1, 60), (119, '2026-03-29', 5, 11, 10), (120, '2025-09-14', 4, 20, 55);
