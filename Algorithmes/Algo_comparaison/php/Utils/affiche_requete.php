<?php

function afficherListe($titre, $resultats, $type){
    echo "<h3>$titre</h3>";

    if (empty($resultats)) {
        echo "<p>Aucun résultat commun.</p>";
        return;
    }

 
    if ($type === 'film') {

        $genres = [];
        $personnes = [];

        if (isset($resultats['genres'])){
            $genres = $resultats['genres'];
        }

        if (isset($resultats['personnes'])){
            $personnes = $resultats['personnes'];
        }



        echo "<h4>Genres communs</h4>";

        if (empty($genres)) {
            echo "<p>Aucun genre commun.</p>";
        } 
        
        else {
            echo "<ul>";
            foreach ($genres as $genre) {
                echo "<li>" . htmlspecialchars($genre['nom_genre'], ENT_QUOTES, 'UTF-8') . "</li>";
            }
            echo "</ul>";
        }



        echo "<h4>Personnes communes</h4>";

        if (empty($personnes)) {
            echo "<p>Aucune personne commune.</p>";

        } 
        
        else {
            echo "<ul>";
            foreach ($personnes as $personne) {
                echo "<li>" . htmlspecialchars($personne['nom_complet'], ENT_QUOTES, 'UTF-8') . "</li>";
            }
            echo "</ul>";
        }
    }

  
    elseif ($type === 'personne') {

        $oeuvres = [];

        if (isset($resultats['oeuvres_communes'])){
            $oeuvres = $resultats['oeuvres_communes'];
        }


        echo "<h4>Œuvres communes</h4>";

        if (empty($oeuvres)) {
            echo "<p>Aucune œuvre commune.</p>";
        } 
        
        else {
            echo "<ul>";
            foreach ($oeuvres as $oeuvre){

                echo "<li>";
                echo "<p>" . htmlspecialchars($oeuvre['titre_original'], ENT_QUOTES, 'UTF-8') . "</p>";

                $dateSortie = 'Date inconnue';
                if (isset($oeuvre['date_sortie'])) {
                    $dateSortie = $oeuvre['date_sortie'];
                }

                echo " (" . htmlspecialchars($oeuvre, ENT_QUOTES, 'UTF-8') . ")";

                echo " - " . htmlspecialchars($oeuvre['nom_type'], ENT_QUOTES, 'UTF-8');
                echo "</li>";
            }
            echo "</ul>";
        }
    }
}
