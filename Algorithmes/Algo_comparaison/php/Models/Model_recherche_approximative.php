<?php

class Model_recherche_approximative {

    private $bd;
    private static $connexion = null;
    private $data;

    private function __construct() {

        $this->bd = new PDO("pgsql:host=localhost; dbname=test_cinetrackers", "postgres", "Test");
        $this->bd->query("SET NAMES 'utf8'");
        $this->bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    }

    public static function getModel(){
        
        if (self::$connexion === null){
            self::$connexion = new self();
        }
        return self::$connexion;

    }

    public function getData(){
        return $this->data;
    }

    public function executionRequete ($r, $parametre = []){

        $requete = $this->bd->prepare($r);
        if (! empty($parametre)){
            $requete->bindValue($parametre[0], $parametre[1]);
        }
        $requete->execute();
        $is_entete = null;
        $entete = [];
        $resultat = [];

        while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)){
            if ($is_entete === null){
                foreach($ligne as $c => $v){
                    $entete[] = $c;
                }
                $is_entete = 1;
            }
            $provisoire = [];
            foreach ($ligne as $cle => $val){
                $provisoire[] = $val;
            }
            $resultat[] = $provisoire;
        }

        return $this->data = [$entete, $resultat];


    }

    public function recherchePersonne($param){

        $requete = 'SELECT DISTINCT *, similarity(nom_complet, :mot) AS score
            FROM personnes
            WHERE nom_complet % :mot
            ORDER BY score DESC';

        $parametre = [':mot', $param];

        return $this->executionRequete($requete, $parametre);
    }

    public function rechercheOeuvre($param){

        $requete = 'SELECT DISTINCT o.id_titre, 
                                    o.titre_original, 
                                    t.nom_type, 
                                    o.date_sortie, 
                                    o.date_fin, 
                                    o.est_adulte, 
                                    o.duree, 
                                    similarity(titre_original, :mot) AS score
            FROM oeuvre o
            JOIN type_oeuvre t USING (id_type)
            WHERE titre_original % :mot
            ORDER BY score DESC';

        $parametre = [':mot', $param];

        return $this->executionRequete($requete, $parametre);
    }

    public function rechercheAdaptation($param){

        $requete = 'SELECT DISTINCT o.id_titre, 
                                    o.titre_original,
                                    a.titre_adapte, 
                                    p.nom_pays, 
                                    l.nom_langue, 
                                    similarity(titre_adapte, :mot) AS score
            FROM adaptation_internationale a
            JOIN oeuvre   o USING (id_titre)
            JOIN pays     p USING (id_pays)
            JOIN langues  l USING (id_langue)
            WHERE titre_adapte % :mot
            ORDER BY score DESC';

        $parametre = [':mot', $param];

        return $this->executionRequete($requete, $parametre);
    }
}
?>