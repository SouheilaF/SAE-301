<?php

// Compare deux films ou deux personnes à partir des données de la base.
class Model_comparaison {

    private $bd;
    private static $connexion = null;
    private $rslt;



    private function __construct(){

        $this->bd = new PDO("pgsql:host=localhost;dbname=test_cinetrackers", "postgres", "Test");
        $this->bd->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->bd->setAttribute( PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    }



    // Réutilise la même connexion pour éviter d'en créer plusieurs.
    public static function getModel(){

        if (self::$connexion === null) {
            self::$connexion = new self();
        }
        return self::$connexion;
    }



    public function getRslt (){
        return $this->rslt;
    }


    private function execution_requete($r, $id1, $id2){

        $stmt = $this->bd->prepare($r);
        $stmt->bindValue(':id1', $id1, PDO::PARAM_STR);
        $stmt->bindValue(':id2', $id2, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt;

    }



    // Vérifie que les deux identifiants correspondent à des films différents.
    private function verifierFilms($id1, $id2){

        if ($id1 === $id2){
            throw new InvalidArgumentException(
                "Vous devez choisir deux films différents."
            );
        }

        $sql = "SELECT COUNT(DISTINCT id_titre)
                FROM oeuvre
                JOIN type_oeuvre USING (id_type)
                WHERE id_titre IN (:id1, :id2)
                AND nom_type = 'Film'
        ";

        $stmt =  $this->execution_requete($sql, $id1, $id2);

        if ((int) $stmt->fetchColumn() !== 2) {
            throw new InvalidArgumentException(
                "Un ou plusieurs films sont introuvables."
            );
        }
    }



    public function comparerFilms($id1, $id2){

        $this->verifierFilms($id1, $id2);


        // Recherche les genres communs aux deux films.
        $sqlGenres = "SELECT DISTINCT g.id_genre,
                                      g.nom_genre
            FROM oeuvre_genre og1
            JOIN oeuvre_genre og2 ON og1.id_genre = og2.id_genre
            JOIN genre g          ON g.id_genre   = og1.id_genre
            WHERE og1.id_titre = :id1
            AND   og2.id_titre = :id2
            ORDER BY g.nom_genre";


        $stmt = $this->execution_requete($sqlGenres, $id1, $id2);

        $genres = $stmt->fetchAll();


        // Recherche les personnes ayant participé aux deux films.
        $sqlPersonnes = "SELECT DISTINCT p.id_personne,
                                         p.nom_complet
            FROM personne_oeuvre po1
            JOIN personne_oeuvre po2 ON po1.id_personne = po2.id_personne
            JOIN personnes p         ON p.id_personne   = po1.id_personne
            WHERE po1.id_titre = :id1
            AND   po2.id_titre = :id2
            ORDER BY p.nom_complet";

        $stmt = $this->execution_requete($sqlPersonnes, $id1, $id2);

        $personnes = $stmt->fetchAll();


        // Soustrait la plus petite date de sortie à la plus grande.
        $sqlDiffDateSortie = "SELECT o1.date_sortie AS oeuvre1,
                                     o2.date_sortie AS oeuvre2,
                                     GREATEST(o1.date_sortie, o2.date_sortie) - LEAST(o1.date_sortie, o2.date_sortie) AS difference
            FROM oeuvre o1 
            CROSS JOIN oeuvre o2
            WHERE o1.id_titre = :id1
            AND   o2.id_titre = :id2";


        $stmt = $this->execution_requete($sqlDiffDateSortie, $id1, $id2);

        $dates = $stmt->fetchAll();


        $sqlEstAdulte = "SELECT o1.est_adulte AS oeuvre1,
                                o2.est_adulte AS oeuvre2,
                                o1.est_adulte = o2.est_adulte AS identiques
            FROM oeuvre o1
            CROSS JOIN oeuvre o2
            WHERE o1.id_titre = :id1
            AND   o2.id_titre = :id2;";


        $stmt = $this->execution_requete($sqlEstAdulte, $id1, $id2);

        $adulte = $stmt->fetchAll();


        $sqlDifferenceDuree = "SELECT o1.duree as oeuvre1,
                                   o2.duree as oeuvre2,
                                   GREATEST(o1.duree, o2.duree) - LEAST(o1.duree, o2.duree) AS difference
            FROM oeuvre o1
            CROSS JOIN oeuvre o2
            WHERE o1.id_titre = :id1
            AND   o2.id_titre = :id2";

        $stmt = $this->execution_requete($sqlDifferenceDuree, $id1, $id2);

        $duree = $stmt->fetchAll();


        return $this->rslt = [
            'genres'    => $genres,
            'personnes' => $personnes,
            'dates'     => $dates,
            'adulte'    => $adulte,
            'duree'     => $duree
        ];
    }



    // Vérifie que les deux identifiants correspondent à des personnes différentes.
    private function verifierPersonnes($id1, $id2){

        if ($id1 === $id2) {
            throw new InvalidArgumentException(
                "Vous devez choisir deux personnes différentes."
            );
        }

        $sql = "SELECT COUNT(DISTINCT id_personne)
                FROM personnes
                WHERE id_personne IN (:id1, :id2)
        ";

        $stmt = $this->execution_requete($sql, $id1, $id2);

        if ($stmt->fetchColumn() != 2) {
            throw new InvalidArgumentException(
                "Une ou plusieurs personnes sont introuvables."
            );
        }
    }

    public function comparerPersonnes($id1, $id2)
    {
        $this->verifierPersonnes($id1, $id2);

        // Recherche les œuvres auxquelles les deux personnes ont participé.
        $sqlOeuvres = "SELECT DISTINCT o.id_titre,
                                       o.titre_original,
                                       o.date_sortie,
                                       t.nom_type
            FROM personne_oeuvre po1
            JOIN personne_oeuvre po2 ON po1.id_titre = po2.id_titre
            JOIN oeuvre o            ON o.id_titre = po1.id_titre
            JOIN type_oeuvre t       ON t.id_type = o.id_type
            WHERE po1.id_personne = :id1
            AND   po2.id_personne = :id2
            ORDER BY o.date_sortie DESC NULLS LAST";

        $stmt = $this->execution_requete($sqlOeuvres, $id1, $id2);

        $oeuvres = $stmt->fetchAll();

        return $this->rslt = ['oeuvres_communes' => $oeuvres];
    }
}