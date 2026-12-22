\! echo ""
\! echo ""
\! echo "TEST 1 : genres communs entre Inception et Oppenheimer"
\! echo ""

SELECT g.id_genre,
       g.nom_genre
FROM OEUVRE_GENRE og1
JOIN OEUVRE_GENRE og2 ON og1.id_genre = og2.id_genre
JOIN GENRE g          ON g.id_genre   = og1.id_genre
WHERE og1.id_titre = 'tt0001'
  AND og2.id_titre = 'tt0003'
ORDER BY g.nom_genre;

\! echo ""
\! echo ""
\! echo "TEST 2 : personnes ayant participé à Inception et Oppenheimer"
\! echo ""

SELECT p.id_personne,
       p.nom_complet
FROM PERSONNE_OEUVRE po1
JOIN PERSONNE_OEUVRE po2 ON po1.id_personne = po2.id_personne
JOIN PERSONNES p         ON p.id_personne   = po1.id_personne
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
FROM PERSONNE_OEUVRE po1
JOIN PERSONNE_OEUVRE po2 ON po1.id_titre = po2.id_titre
JOIN OEUVRE o            ON o.id_titre   = po1.id_titre
JOIN TYPE_OEUVRE t       ON t.id_type    = o.id_type
WHERE po1.id_personne = 'nm0001'
  AND po2.id_personne = 'nm0004'
ORDER BY o.date_sortie DESC NULLS LAST;