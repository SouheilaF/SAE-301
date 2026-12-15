<?php

require_once __DIR__ . '/Model_recherche_approximative.php';

class Model_comparaison {

    private $bd;
    private static $connexion = null;



    private function __construct(){

        $this->bd = new PDO("pgsql:host=localhost;dbname=test_cinetrackers", "postgres", "Test");


        $this->bd->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $this->bd->setAttribute( PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }



    public static function getModel(){

        if (self::$connexion === null) {
            self::$connexion = new self();
        }
        return self::$connexion;
    }


    
    public function rechercher($type, $terme){

        $terme = trim($terme);

        if ($terme === ''){
            throw new InvalidArgumentException(
                "Le terme de recherche est vide."
            );
        }

        $recherche = Model_recherche_approximative::getModel();

        if ($type === 'film'){
            $resultat = $recherche->rechercheOeuvre($terme);
            $cle = 'id_titre';
        } 
        
        elseif ($type === 'personne'){
            $resultat = $recherche->recherchePersonne($terme);
            $cle = 'id_personne';
        } 

        $entetes = $resultat[0];
        $lignes = $resultat[1];

        if (empty($lignes)){
            throw new InvalidArgumentException(
                "Aucun résultat trouvé pour : " . $terme
            );
        }

        $position = array_search($cle, $entetes, true);

        $premiereLigne = $lignes[0];

        return $premiereLigne[$position];
    }



    private function verifierFilms($id1, $id2){

        if ( $id1 === $id2){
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

        $rslt = $this->bd->prepare($sql);

        $rslt->bindValue(':id1', $id1, PDO::PARAM_STR);
        $rslt->bindValue(':id2', $id2, PDO::PARAM_STR);
        $rslt->execute();

        if ((int) $rslt->fetchColumn() !== 2) {
            throw new InvalidArgumentException(
                "Un ou plusieurs films sont introuvables."
            );
        }
    }



    public function comparerFilms($id1, $id2){

        $this->verifierFilms($id1, $id2);

        $sqlGenres = "SELECT DISTINCT g.id_genre,
                                      g.nom_genre
            FROM oeuvre_genre og1
            JOIN oeuvre_genre og2 ON og1.id_genre = og2.id_genre
            JOIN genre g          ON g.id_genre   = og1.id_genre
            WHERE og1.id_titre = :id1
            AND   og2.id_titre = :id2
            ORDER BY g.nom_genre";

        $rslt = $this->bd->prepare($sqlGenres);

        $rslt->bindValue(':id1', $id1, PDO::PARAM_STR);
        $rslt->bindValue(':id2', $id2, PDO::PARAM_STR);
        $rslt->execute();

        $genres = $rslt->fetchAll();

        $sqlPersonnes = "SELECT DISTINCT p.id_personne,
                                         p.nom_complet
            FROM personne_oeuvre po1
            JOIN personne_oeuvre po2 ON po1.id_personne = po2.id_personne
            JOIN personnes p         ON p.id_personne   = po1.id_personne
            WHERE po1.id_titre = :id1
            AND   po2.id_titre = :id2
            ORDER BY p.nom_complet";

        $rslt = $this->bd->prepare($sqlPersonnes);

        $rslt->bindValue(':id1', $id1, PDO::PARAM_STR);
        $rslt->bindValue(':id2', $id2, PDO::PARAM_STR);
        $rslt->execute();

        $personnes = $rslt->fetchAll();

        return [
            'genres' => $genres,
            'personnes' => $personnes
        ];
    }



    private function verifierPersonnes($id1, $id2){

        if ((string) $id1 === (string) $id2) {
            throw new InvalidArgumentException(
                "Vous devez choisir deux personnes différentes."
            );
        }

        $sql = "SELECT COUNT(DISTINCT id_personne)
                FROM personnes
                WHERE id_personne IN (:id1, :id2)
        ";

        $rslt = $this->bd->prepare($sql);

        $rslt->bindValue(':id1', $id1, PDO::PARAM_STR);
        $rslt->bindValue(':id2', $id2, PDO::PARAM_STR);
        $rslt->execute();

        if ($rslt->fetchColumn() != 2) {
            throw new InvalidArgumentException(
                "Une ou plusieurs personnes sont introuvables."
            );
        }
    }

    public function comparerPersonnes($id1, $id2)
    {
        $this->verifierPersonnes($id1, $id2);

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

        $rslt = $this->bd->prepare($sqlOeuvres);

        $rslt->bindValue(':id1', $id1, PDO::PARAM_STR);
        $rslt->bindValue(':id2', $id2, PDO::PARAM_STR);
        $rslt->execute();

        $oeuvres = $rslt->fetchAll();

        return ['oeuvres_communes' => $oeuvres];
    }
}
