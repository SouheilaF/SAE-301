\! echo ""
\! echo ""
\! echo "TEST 1 : genres communs entre Inception et The Dark Knight"
\! echo ""

SELECT g.id_genre, 
       g.nom_genre
FROM oeuvre_genre og1
JOIN oeuvre_genre og2 ON og1.id_genre = og2.id_genre
JOIN genre g          ON g.id_genre   = og1.id_genre
WHERE og1.id_titre = 'tt0001'
  AND og2.id_titre = 'tt0003'
ORDER BY g.nom_genre;

\! echo ""
\! echo ""
\! echo "TEST 2 : personnes ayant participé à Inception et The Dark Knight"
\! echo ""

SELECT p.id_personne, 
       p.nom_complet
FROM personne_oeuvre po1
JOIN personne_oeuvre po2 ON po1.id_personne = po2.id_personne
JOIN personnes p         ON p.id_personne   = po1.id_personne
WHERE po1.id_titre = 'tt0001'
  AND po2.id_titre = 'tt0003'
ORDER BY p.nom_complet;

\! echo ""
\! echo ""
\! echo "TEST 3 : œuvres communes entre Christopher Nolan et Hans Zimmer"
\! echo ""

SELECT o.id_titre, 
       o.titre_original, 
       o.date_sortie, 
       t.nom_type
FROM personne_oeuvre po1
JOIN personne_oeuvre po2 ON po1.id_titre = po2.id_titre
JOIN oeuvre o            ON o.id_titre   = po1.id_titre
JOIN type_oeuvre t ON t.id_type = o.id_type
WHERE po1.id_personne = 'nm0001'
  AND po2.id_personne = 'nm0004'
ORDER BY o.date_sortie DESC NULLS LAST;