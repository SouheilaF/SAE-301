-- TEST 1 : faute volontaire dans le nom.
\! echo ""
\! echo ""
\! echo "recherche avec 'Christoper Nolan' dans la table PERSONNES"
\! echo ""

SELECT DISTINCT *, similarity(nom_complet, 'Christoper Nolan') AS score
FROM PERSONNES
WHERE nom_complet % 'Christoper Nolan'
ORDER BY score DESC;

-- TEST 2 : faute volontaire dans le titre original.
\! echo ""
\! echo ""
\! echo "recherche avec 'Interstelar' dans la table OEUVRE"
\! echo ""

SELECT DISTINCT o.id_titre, 
                o.titre_original, 
                t.nom_type,
                o.date_sortie, 
                o.date_fin, 
                o.est_adulte, 
                o.duree,
                similarity(o.titre_original, 'Interstelar') AS score
FROM OEUVRE o 
JOIN TYPE_OEUVRE t USING (id_type)
WHERE o.titre_original % 'Interstelar'
ORDER BY score DESC;

-- TEST 3 : recherche d'un titre adapté.
\! echo ""
\! echo ""
\! echo "recherche avec 'Interstellaire' dans la table ADAPTATION_INTERNATIONALE"
\! echo ""

SELECT DISTINCT o.id_titre, 
                o.titre_original,  
                a.titre_adapte,
                p.nom_pays, 
                l.nom_langue,
                similarity(a.titre_adapte, 'Interstellaire') AS score
FROM ADAPTATION_INTERNATIONALE a
JOIN OEUVRE o  USING (id_titre)
JOIN PAYS p    USING (id_pays)
JOIN LANGUES l USING (id_langue)
WHERE a.titre_adapte % 'Interstellaire'
ORDER BY score DESC;