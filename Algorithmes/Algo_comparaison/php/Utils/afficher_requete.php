<?php

function afficherListe($titre, $resultats, $type){
    echo "<h3>$titre</h3>";

    if (empty($resultats)){
        echo "<p>Aucun résultat commun.</p>";
        return;
    }

 
    if ($type === 'Oeuvre'){

        $genres = [];
        $personnes = [];
        $dates = [];
        $adulte = [];
        $duree = [];

        if (isset($resultats['genres'])){
            $genres = $resultats['genres'];
        }

        if (isset($resultats['personnes'])){
            $personnes = $resultats['personnes'];
        }

        if (isset($resultats['dates'])){
            $dates = $resultats['dates'];
        }

        if (isset($resultats['adulte'])){
            $adulte = $resultats['adulte'];
        }

        if (isset($resultats['duree'])){
            $duree = $resultats['duree'];
        }



        echo "<h4>Genres communs</h4>";

        if (empty($genres)) {
            echo "<p>Aucun genre commun.</p>";
        } 
        
        else {
            echo "<ul>";
            foreach ($genres as $genre){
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
            foreach ($personnes as $personne){
                echo "<li>" . htmlspecialchars((string) $personne['nom_complet'], ENT_QUOTES, 'UTF-8') . "</li>";
            }
            echo "</ul>";
        }



        echo "<h4>Difference de date de sortie</h4>";

        if (empty($dates)) {
            echo "<p>Information sur dates manquante</p>";
        } 
        
        else {

            $date1 = htmlspecialchars((string) $dates[0]['oeuvre1'], ENT_QUOTES, 'UTF-8');
            $date2 = htmlspecialchars((string) $dates[0]['oeuvre2'], ENT_QUOTES, 'UTF-8'); 

            if ($date1 > $date2){
                $temp = $date1;
                $date1 = $date2;
                $date2 = $temp;
            }

            echo "<ul>";
            echo "<li>" . htmlspecialchars((string) $dates[0]['difference'], ENT_QUOTES, 'UTF-8') . " ans ($date1 / $date2) </li>";
            echo "</ul>";
        }


        echo "<h4>Film adulte</h4>";

        if (empty($adulte)){
            echo "<p>Impossible de comparer les deux films</p>";
        } 

        else {
            if ($adulte[0]['identiques'] == 't'){

                if ($adulte[0]['oeuvre1'] == 't'){
                    echo "<p>Les deux films sont déconseillés aux moins de 18 ans</p>";
                } 

                else {
                    echo "<p>Les deux films sont tout public</p>";
                }
            } 

            else {
                echo "<p>Les deux films n'ont pas la même interdiction</p>";
            }
        }


        echo "<h4>Difference de durée</h4>";

        if (empty($duree)){
            echo "<p>Information sur durée manquante</p>";
        } 
        
        else {

            $duree1 = htmlspecialchars((string) $duree[0]['oeuvre1'], ENT_QUOTES, 'UTF-8');
            $duree2 = htmlspecialchars((string) $duree[0]['oeuvre2'], ENT_QUOTES, 'UTF-8'); 

            if ($duree1 > $duree2){
                $temp = $duree1;
                $duree1 = $duree2;
                $duree2 = $temp;
            }

            echo "<ul>";
            echo "<li>" . htmlspecialchars((string) $duree[0]['difference'], ENT_QUOTES, 'UTF-8') . " minutes ($duree1 / $duree2) </li>";
            echo "</ul>";
        }
    }

  
    elseif ($type === 'Personne'){

        $oeuvres = [];

        if (isset($resultats['oeuvres_communes'])){
            $oeuvres = $resultats['oeuvres_communes'];
        }


        echo "<h4>Œuvres communes</h4>";

        if (empty($oeuvres)){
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

    foreach ($donnees[1] as $ligne){
        $a .= "<tr>";
        foreach ($ligne as $indice => $valeur){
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