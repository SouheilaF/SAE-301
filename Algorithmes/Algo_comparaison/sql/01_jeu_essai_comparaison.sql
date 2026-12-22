-- Jeu d'essai pour l'algorithme de comparaison

CREATE EXTENSION IF NOT EXISTS pg_trgm;
CREATE EXTENSION IF NOT EXISTS unaccent;

DROP TABLE IF EXISTS PERSONNES,
                     GENRE,
                     TYPE_OEUVRE,
                     OEUVRE,
                     OEUVRE_GENRE,
                     PERSONNE_PROFESSION,
                     PERSONNE_OEUVRE CASCADE;

CREATE TABLE PERSONNES (
    id_personne VARCHAR PRIMARY KEY,
    nom_complet VARCHAR NOT NULL
);

CREATE TABLE TYPE_OEUVRE (
    id_type  INTEGER PRIMARY KEY,
    nom_type VARCHAR UNIQUE NOT NULL
);

CREATE TABLE OEUVRE (
    id_titre       VARCHAR PRIMARY KEY,
    titre_original VARCHAR NOT NULL,
    id_type        INTEGER NOT NULL REFERENCES TYPE_OEUVRE(id_type),
    date_sortie    INTEGER,
    date_fin       INTEGER,
    est_adulte     BOOLEAN,
    duree          INTEGER
);

CREATE TABLE GENRE (
    id_genre  INTEGER PRIMARY KEY,
    nom_genre VARCHAR UNIQUE NOT NULL
);

CREATE TABLE OEUVRE_GENRE (
    id_titre VARCHAR NOT NULL REFERENCES OEUVRE(id_titre),
    id_genre INTEGER NOT NULL REFERENCES GENRE(id_genre),
    PRIMARY KEY (id_titre, id_genre)
);

CREATE TABLE PERSONNE_OEUVRE (
    id_personne VARCHAR NOT NULL REFERENCES PERSONNES(id_personne),
    id_titre    VARCHAR NOT NULL REFERENCES OEUVRE(id_titre),
    PRIMARY KEY (id_personne, id_titre)
);

INSERT INTO TYPE_OEUVRE VALUES
(4, 'Film'),
(2, 'Série télévisée');

INSERT INTO GENRE VALUES
(1, 'Science-fiction'),
(2, 'Action'),
(3, 'Drame'),
(4, 'Thriller'),
(5, 'Comédie'),
(7, 'Aventure'),
(8, 'Fantastique');

INSERT INTO PERSONNES VALUES
('nm0001', 'Christopher Nolan'),
('nm0002', 'Leonardo DiCaprio'),
('nm0003', 'Cillian Murphy'),
('nm0004', 'Hans Zimmer'),
('nm0005', 'Quentin Tarantino'),
('nm0006', 'Samuel L. Jackson'),
('nm0007', 'Keanu Reeves'),
('nm0008', 'Laurence Fishburne'),
('nm0009', 'Peter Jackson'),
('nm0010', 'Elijah Wood'),
('nm0011', 'Robert Downey Jr.'),
('nm0012', 'Chris Evans'),
('nm0013', 'Denis Villeneuve'),
('nm0014', 'Timothée Chalamet'),
('nm0015', 'Zendaya'),
('nm0016', 'David Fincher'),
('nm0017', 'Brad Pitt'),
('nm0018', 'Bryan Cranston'),
('nm0019', 'Aaron Paul');

INSERT INTO OEUVRE VALUES
('tt0001', 'Inception', 4, 2010, NULL, FALSE, 148),
('tt0002', 'Interstellar', 4, 2014, NULL, FALSE, 169),
('tt0003', 'Oppenheimer', 4, 2023, NULL, FALSE, 180),
('tt0004', 'Pulp Fiction', 4, 1994, NULL, TRUE, 154),
('tt0005', 'Django Unchained', 4, 2012, NULL, TRUE, 165),
('tt0006', 'The Matrix', 4, 1999, NULL, FALSE, 136),
('tt0007', 'The Matrix Reloaded', 4, 2003, NULL, FALSE, 138),
('tt0008', 'The Lord of the Rings: The Fellowship of the Ring', 4, 2001, NULL, FALSE, 178),
('tt0009', 'The Lord of the Rings: The Two Towers', 4, 2002, NULL, FALSE, 179),
('tt0010', 'The Avengers', 4, 2012, NULL, FALSE, 143),
('tt0011', 'Avengers: Endgame', 4, 2019, NULL, FALSE, 181),
('tt0012', 'Dune', 4, 2021, NULL, FALSE, 155),
('tt0013', 'Dune: Part Two', 4, 2024, NULL, FALSE, 166),
('tt0014', 'Fight Club', 4, 1999, NULL, TRUE, 139),
('tt0015', 'Breaking Bad', 2, 2008, 2013, TRUE, 47);

INSERT INTO OEUVRE_GENRE VALUES
('tt0001', 1),
('tt0001', 4),
('tt0002', 1),
('tt0002', 3),
('tt0003', 3),
('tt0003', 4),
('tt0004', 2),
('tt0004', 3),
('tt0005', 2),
('tt0005', 3),
('tt0006', 1),
('tt0006', 2),
('tt0007', 1),
('tt0007', 2),
('tt0008', 7),
('tt0008', 8),
('tt0009', 7),
('tt0009', 8),
('tt0010', 1),
('tt0010', 2),
('tt0011', 1),
('tt0011', 2),
('tt0012', 1),
('tt0012', 7),
('tt0012', 8),
('tt0013', 1),
('tt0013', 7),
('tt0013', 8),
('tt0014', 3),
('tt0014', 4),
('tt0015', 3),
('tt0015', 4);

INSERT INTO PERSONNE_OEUVRE VALUES

('nm0001', 'tt0001'),
('nm0001', 'tt0002'),
('nm0001', 'tt0003'),
('nm0002', 'tt0001'),
('nm0004', 'tt0001'),
('nm0004', 'tt0002'),
('nm0003', 'tt0003'),
('nm0005', 'tt0004'),
('nm0005', 'tt0005'),
('nm0006', 'tt0004'),
('nm0006', 'tt0005'),
('nm0007', 'tt0006'),
('nm0007', 'tt0007'),
('nm0008', 'tt0006'),
('nm0008', 'tt0007'),
('nm0009', 'tt0008'),
('nm0009', 'tt0009'),
('nm0010', 'tt0008'),
('nm0010', 'tt0009'),
('nm0011', 'tt0010'),
('nm0011', 'tt0011'),
('nm0012', 'tt0010'),
('nm0012', 'tt0011'),
('nm0013', 'tt0012'),
('nm0013', 'tt0013'),
('nm0014', 'tt0012'),
('nm0014', 'tt0013'),
('nm0015', 'tt0012'),
('nm0015', 'tt0013'),
('nm0016', 'tt0014'),
('nm0017', 'tt0014'),
('nm0018', 'tt0015'),
('nm0019', 'tt0015');

CREATE INDEX idx_oeuvre_genre_id_genre
ON OEUVRE_GENRE(id_genre);

CREATE INDEX idx_personne_oeuvre_id_titre
ON PERSONNE_OEUVRE(id_titre);