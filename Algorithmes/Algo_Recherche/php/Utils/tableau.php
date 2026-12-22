<?php

// Convertit les données en tableau HTML sans afficher la colonne score.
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
                // Évite que les caractères spéciaux soient interprétés comme du HTML.
                $a .= '<td style="padding : 20px;">' . htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8') . '</td>';
            }
        }
        $a .= "</tr>";
    }
    $a .= "</table>";
    return $a;
}
?>