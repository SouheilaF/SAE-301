<?php

// Recherche approximative des personnes, des œuvres et des adaptations internationales.
class Model_recherche_approximative {

    private $bd;
    private static $connexion = null;
    private $data;


    private function __construct(){

        $this->bd = new PDO("pgsql:host=localhost; dbname=test_cinetrackers", "postgres", "Test");
        $this->bd->query("SET NAMES 'utf8'");
        $this->bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    }



    // Réutilise la même connexion pour éviter d'en créer plusieurs.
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
            $requete->bindValue($parametre[0], $parametre[1], PDO::PARAM_STR);
        }
        $requete->execute();
        $is_entete = null;
        $entete = [];
        $resultat = [];

        // Récupère les noms des colonnes une seule fois.
        while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)){
            if ($is_entete === null){
                foreach($ligne as $c => $v){
                    $entete[] = $c;
                }
                $is_entete = 1;
            }
            // Transforme chaque ligne en tableau indexé.
            $provisoire = [];
            foreach ($ligne as $cle => $val){
                $provisoire[] = $val;
            }
            $resultat[] = $provisoire;
        }

        return [$entete, $resultat];
    }



    private function filtrerLevenshtein($donnees, $mot, $colonne){

        $indice = array_search($colonne, $donnees[0]);
        
        // Retire les accents et met le texte en minuscules pour la comparaison.
        $mot = strtolower(iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $mot));

        // Fixe la tolérance à un quart de la longueur du mot, arrondi à l'entier inférieur.
        $tolerance = intdiv(mb_strlen($mot), 4);
        $resultats = [];

        foreach ($donnees[1] as $ligne){

            $nom = strtolower(iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $ligne[$indice]));
            $distance = levenshtein($nom, $mot);

            if ($distance <= $tolerance){
                $resultats[] = [
                    'ligne' => $ligne,
                    'distance' => $distance
                ];
            }
        }

        // Trie les résultats par distance croissante.
        for ($i = 0; $i < count($resultats); $i++) {

            for ($j = $i + 1; $j < count($resultats); $j++) {

                if ($resultats[$i]['distance'] > $resultats[$j]['distance']) {

                    $temporaire = $resultats[$i];
                    $resultats[$i] = $resultats[$j];
                    $resultats[$j] = $temporaire;
                }
            }
        }

        $donnees[1] = [];

        foreach ($resultats as $resultat) {
            $donnees[1][] = $resultat['ligne'];
        }

        return $this->data = $donnees;
    }



    public function recherchePersonne($param){

        // Recherche les noms similaires sans tenir compte des accents ni des majuscules.
        $requete = "SELECT DISTINCT *,
                                    similarity(LOWER(unaccent(nom_complet)), LOWER(unaccent(:mot))) AS score
            FROM personnes
            WHERE LOWER(unaccent(nom_complet)) % LOWER(unaccent(:mot))
            ORDER BY score DESC";

        $parametre = [":mot", $param];

        $donnees = $this->executionRequete($requete, $parametre);

        return $this->filtrerLevenshtein($donnees, $param, 'nom_complet');
    }



    public function rechercheOeuvre($param){

        $requete = "SELECT DISTINCT o.id_titre, 
                                    o.titre_original, 
                                    t.nom_type, 
                                    o.date_sortie, 
                                    o.date_fin, 
                                    o.est_adulte, 
                                    o.duree, 
                                    similarity(LOWER(unaccent(titre_original)), LOWER(unaccent(:mot))) AS score
            FROM oeuvre o
            JOIN type_oeuvre t USING (id_type)
            WHERE LOWER(unaccent(titre_original)) % LOWER(unaccent(:mot))
            ORDER BY score DESC";

        $parametre = [":mot", $param];

        $donnees = $this->executionRequete($requete, $parametre);

        return $this->filtrerLevenshtein($donnees, $param, 'titre_original');
    }



    public function rechercheAdaptation($param){

        $requete = "SELECT DISTINCT o.id_titre, 
                                    o.titre_original,
                                    a.titre_adapte, 
                                    p.nom_pays, 
                                    l.nom_langue, 
                                    similarity(LOWER(unaccent(titre_adapte)), LOWER(unaccent(:mot))) AS score
            FROM adaptation_internationale a
            JOIN oeuvre   o USING (id_titre)
            JOIN pays     p USING (id_pays)
            JOIN langues  l USING (id_langue)
            WHERE LOWER(unaccent(titre_adapte)) % LOWER(unaccent(:mot))
            ORDER BY score DESC";

        $parametre = [":mot", $param];

        $donnees = $this->executionRequete($requete, $parametre);

        return $this->filtrerLevenshtein($donnees, $param, 'titre_adapte');
    }
}
?>