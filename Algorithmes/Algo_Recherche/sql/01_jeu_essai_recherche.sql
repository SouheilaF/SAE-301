-- Jeu d'essai autonome pour l'algorithme de recherche approximative CineTrackers

CREATE EXTENSION IF NOT EXISTS pg_trgm;
CREATE EXTENSION IF NOT EXISTS unaccent;

DROP TABLE IF EXISTS ADAPTATION_INTERNATIONALE CASCADE;
DROP TABLE IF EXISTS OEUVRE CASCADE;
DROP TABLE IF EXISTS PERSONNES CASCADE;
DROP TABLE IF EXISTS TYPE_OEUVRE CASCADE;
DROP TABLE IF EXISTS PAYS CASCADE;
DROP TABLE IF EXISTS LANGUES CASCADE;

CREATE TABLE PERSONNES (
    id_personne VARCHAR PRIMARY KEY,
    nom_complet VARCHAR NOT NULL,
    naissance   INTEGER,
    deces       INTEGER
);

CREATE TABLE TYPE_OEUVRE (
    id_type  INTEGER PRIMARY KEY,
    nom_type VARCHAR UNIQUE NOT NULL
);

CREATE TABLE OEUVRE (
    id_titre        VARCHAR PRIMARY KEY,
    titre_original  VARCHAR NOT NULL,
    id_type         INTEGER NOT NULL REFERENCES TYPE_OEUVRE(id_type),
    date_sortie     INTEGER,
    date_fin        INTEGER,
    est_adulte      BOOLEAN,
    duree           INTEGER
);

CREATE TABLE PAYS (
    id_pays  VARCHAR PRIMARY KEY,
    nom_pays VARCHAR NOT NULL
);

CREATE TABLE LANGUES (
    id_langue  VARCHAR PRIMARY KEY,
    nom_langue VARCHAR NOT NULL
);

CREATE TABLE ADAPTATION_INTERNATIONALE (
    id_adaptation   SERIAL PRIMARY KEY,
    id_titre        VARCHAR NOT NULL REFERENCES OEUVRE(id_titre),
    titre_adapte    VARCHAR NOT NULL,
    id_pays         VARCHAR REFERENCES PAYS(id_pays),
    id_langue       VARCHAR REFERENCES LANGUES(id_langue)
);

INSERT INTO TYPE_OEUVRE VALUES
(1, 'Film'), 
(2, 'Série télévisée'), 
(3, 'Mini-série'), 
(4, 'Téléfilm');

INSERT INTO PAYS VALUES
('US','États-Unis'), 
('FR','France'), 
('ES','Espagne'), 
('DE','Allemagne'),
('IT','Italie'), 
('GB','Royaume-Uni'), 
('JP','Japon'), 
('BR','Brésil'),
('CA','Canada'), 
('KR','Corée du Sud');

INSERT INTO LANGUES VALUES
('en','Anglais'), 
('fr','Français'),
 ('es','Espagnol'), 
 ('de','Allemand'),
('it','Italien'), 
('ja','Japonais'), 
('pt','Portugais'), ('ko','Coréen');

-- 36 personnes pour tester les noms exacts, incomplets et mal orthographiés.
INSERT INTO PERSONNES VALUES
('nm0001','Christopher Nolan',1970,NULL),
('nm0002','Leonardo DiCaprio',1974,NULL),
('nm0003','Cillian Murphy',1976,NULL),
('nm0004','Marion Cotillard',1975,NULL),
('nm0005','Emma Stone',1988,NULL),
('nm0006','Hans Zimmer',1957,NULL),
('nm0007','Heath Ledger',1979,2008),
('nm0008','Florence Pugh',1996,NULL),
('nm0009','Steven Spielberg',1946,NULL),
('nm0010','Tom Hanks',1956,NULL),
('nm0011','Meryl Streep',1949,NULL),
('nm0012','Quentin Tarantino',1963,NULL),
('nm0013','Samuel L. Jackson',1948,NULL),
('nm0014','Uma Thurman',1970,NULL),
('nm0015','Greta Gerwig',1983,NULL),
('nm0016','Ryan Gosling',1980,NULL),
('nm0017','Margot Robbie',1990,NULL),
('nm0018','Denis Villeneuve',1967,NULL),
('nm0019','Timothée Chalamet',1995,NULL),
('nm0020','Zendaya',1996,NULL),
('nm0021','James Cameron',1954,NULL),
('nm0022','Kate Winslet',1975,NULL),
('nm0023','Sigourney Weaver',1949,NULL),
('nm0024','Peter Jackson',1961,NULL),
('nm0025','Elijah Wood',1981,NULL),
('nm0026','Ian McKellen',1939,NULL),
('nm0027','Bong Joon-ho',1969,NULL),
('nm0028','Song Kang-ho',1967,NULL),
('nm0029','Hayao Miyazaki',1941,NULL),
('nm0030','Joe Hisaishi',1950,NULL),
('nm0031','David Fincher',1962,NULL),
('nm0032','Brad Pitt',1963,NULL),
('nm0033','Edward Norton',1969,NULL),
('nm0034','Sofia Coppola',1971,NULL),
('nm0035','Bill Murray',1950,NULL),
('nm0036','Wes Anderson',1969,NULL);

-- 30 œuvres : films, séries et mini-séries.
INSERT INTO OEUVRE VALUES
('tt0001','Inception',1,2010,NULL,FALSE,148),
('tt0002','Interstellar',1,2014,NULL,FALSE,169),
('tt0003','The Dark Knight',1,2008,NULL,FALSE,152),
('tt0004','Oppenheimer',1,2023,NULL,FALSE,180),
('tt0005','La La Land',1,2016,NULL,FALSE,128),
('tt0006','Peaky Blinders',2,2013,2022,FALSE,NULL),
('tt0007','Jurassic Park',1,1993,NULL,FALSE,127),
('tt0008','Saving Private Ryan',1,1998,NULL,FALSE,169),
('tt0009','Forrest Gump',1,1994,NULL,FALSE,142),
('tt0010','The Terminal',1,2004,NULL,FALSE,128),
('tt0011','Pulp Fiction',1,1994,NULL,TRUE,154),
('tt0012','Kill Bill: Volume 1',1,2003,NULL,TRUE,111),
('tt0013','Kill Bill: Volume 2',1,2004,NULL,TRUE,137),
('tt0014','Barbie',1,2023,NULL,FALSE,114),
('tt0015','Dune',1,2021,NULL,FALSE,155),
('tt0016','Dune: Part Two',1,2024,NULL,FALSE,166),
('tt0017','Titanic',1,1997,NULL,FALSE,194),
('tt0018','Avatar',1,2009,NULL,FALSE,162),
('tt0019','The Lord of the Rings: The Fellowship of the Ring',1,2001,NULL,FALSE,178),
('tt0020','The Lord of the Rings: The Two Towers',1,2002,NULL,FALSE,179),
('tt0021','The Lord of the Rings: The Return of the King',1,2003,NULL,FALSE,201),
('tt0022','Parasite',1,2019,NULL,FALSE,132),
('tt0023','Spirited Away',1,2001,NULL,FALSE,125),
('tt0024','Fight Club',1,1999,NULL,TRUE,139),
('tt0025','The Social Network',1,2010,NULL,FALSE,120),
('tt0026','Lost in Translation',1,2003,NULL,FALSE,102),
('tt0027','The Grand Budapest Hotel',1,2014,NULL,FALSE,99),
('tt0028','The Shawshank Redemption',1,1994,NULL,TRUE,142),
('tt0029','Breaking Bad',2,2008,2013,TRUE,NULL),
('tt0030','Chernobyl',3,2019,2019,TRUE,NULL);

-- 52 adaptations pour varier les titres, langues et pays.
INSERT INTO ADAPTATION_INTERNATIONALE (id_titre,titre_adapte,id_pays,id_langue) VALUES
('tt0001','Origen','ES','es'), 
('tt0001','Inception','FR','en'), 
('tt0001','Le commencement','FR','fr'),

('tt0002','Interstellar','FR','en'), 
('tt0002','Interstellaire','FR','fr'), 
('tt0002','Interestelar','ES','es'),

('tt0003','El caballero oscuro','ES','es'), 
('tt0003','The Dark Knight','DE','en'), 
('tt0003','Batman: The Dark Knight','BR','pt'),

('tt0004','Oppenheimer','FR','en'), 
('tt0004','Oppenheimer','DE','de'),

('tt0005','La La Land','FR','en'), 
('tt0005','La La Land, ciudad de sueños','ES','es'),

('tt0006','Peaky Blinders','FR','en'), 
('tt0006','Peaky Blinders','DE','de'),

('tt0007','Jurassic Park','FR','fr'), 
('tt0007','Parque Jurásico','ES','es'), 
('tt0007','Jurassic Park','DE','de'),

('tt0008','Il faut sauver le soldat Ryan','FR','fr'), 
('tt0008','Saving Private Ryan','DE','en'),

('tt0009','Forrest Gump','FR','en'), 
('tt0009','Forrest Gump','IT','it'),

('tt0010','Le Terminal','FR','fr'), 
('tt0010','The Terminal','ES','en'),

('tt0011','Pulp Fiction','FR','en'), 
('tt0011','Pulp Fiction','DE','de'),

('tt0012','Kill Bill: Volume 1','FR','en'), 
('tt0012','Kill Bill: Volumen 1','ES','es'),

('tt0013','Kill Bill: Volume 2','FR','en'),

('tt0014','Barbie','FR','fr'), 
('tt0014','Barbie','ES','es'),

('tt0015','Dune','FR','fr'), 
('tt0015','Duna','ES','es'),

('tt0016','Dune: Part Two','FR','en'), 
('tt0016','Dune: Part Two','DE','en'),

('tt0017','Titanic','FR','en'), 
('tt0017','Titanic','JP','en'),

('tt0018','Avatar','FR','en'), 
('tt0018','Avatar','BR','pt'),

('tt0019','La communauté de l’anneau','FR','fr'), 
('tt0019','The Fellowship of the Ring','DE','en'),

('tt0020','Les deux tours','FR','fr'), 

('tt0021','Le retour du roi','FR','fr'),

('tt0022','Parasite','FR','fr'), 
('tt0022','기생충','KR','ko'),

('tt0023','Le voyage de Chihiro','FR','fr'), 
('tt0023','千と千尋の神隠し','JP','ja'),

('tt0024','Fight Club','FR','en'), 

('tt0025','The Social Network','FR','en'),

('tt0026','Lost in Translation','FR','en'), 

('tt0027','The Grand Budapest Hotel','FR','en'),

('tt0028','Les évadés','FR','fr'), 

('tt0029','Breaking Bad','FR','en'), 

('tt0030','Chernobyl','FR','en');

-- Index GIN trigrammes sur les trois colonnes recherchées.
CREATE INDEX ind_personnes_nom_test  ON PERSONNES                 USING GIN (nom_complet gin_trgm_ops);
CREATE INDEX ind_titre_original_test ON OEUVRE                    USING GIN (titre_original gin_trgm_ops);
CREATE INDEX ind_titre_adapte_test   ON ADAPTATION_INTERNATIONALE USING GIN (titre_adapte gin_trgm_ops);

SET pg_trgm.similarity_threshold = 0.3;

