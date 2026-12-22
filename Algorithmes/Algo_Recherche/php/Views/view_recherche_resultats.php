<?php 
// Affiche les résultats de la recherche sous forme de tableau.

require_once __DIR__ . '/view_debut.php';
require_once __DIR__ . '/../Utils/afficher_requete.php'; 
?>

<h2>Résultats de la recherche :</h2>

<?php
if (isset($resultat)){
    echo conversion_tableau($resultat);
}
?>

<p>
    <a href="index.php?controller=recherche&action=default"> <button>Nouvelle recherche</button> </a>
</p>

<?php require_once __DIR__ . '/view_fin.php'; ?>