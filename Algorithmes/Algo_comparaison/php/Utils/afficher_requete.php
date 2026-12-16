<?php

function afficherListe($titre, $resultats, $type){
    echo "<h3>$titre</h3>";

    if (empty($resultats)) {
        echo "<p>Aucun résultat commun.</p>";
        return;
    }

 
    if ($type === 'Oeuvre') {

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
                echo "<li>" . htmlspecialchars((string) $genre['nom_genre'], ENT_QUOTES, 'UTF-8') . "</li>";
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
                echo "<li>" . htmlspecialchars((string) $personne['nom_complet'], ENT_QUOTES, 'UTF-8') . "</li>";
            }
            echo "</ul>";
        }
    }

  
    elseif ($type === 'Personne') {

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
                echo "<p>" . htmlspecialchars((string) $oeuvre['titre_original'], ENT_QUOTES, 'UTF-8') . "</p>";

                $dateSortie = 'Date inconnue';
                if (isset($oeuvre['date_sortie'])) {
                    $dateSortie = $oeuvre['date_sortie'];
                }

                echo " (" . htmlspecialchars((string) $oeuvre, ENT_QUOTES, 'UTF-8') . ")";

                echo " - " . htmlspecialchars((string) $oeuvre['nom_type'], ENT_QUOTES, 'UTF-8');
                echo "</li>";
            }
            echo "</ul>";
        }
    }
}

function conversion_tableau ($donnees){

    $a = "<table border=1>";
    $a .= "<tr>";

    foreach ($donnees[0] as $entete){
        if ($entete != 'score'){
            $a .= '<td style="padding : 20px;">' . $entete . '</td>';
        }
    }
    $a .= "</tr>";

    foreach ($donnees[1] as $ligne) {
        $a .= "<tr>";
        foreach ($ligne as $indice => $valeur) {
            if ($donnees[0][$indice]  != 'score'){
                $a .= '<td style="padding : 20px;">' . htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8') . '</td>';
            }
        }
        $a .= "</tr>";
    }
    $a .= "</table>";
    return $a;
}

?>