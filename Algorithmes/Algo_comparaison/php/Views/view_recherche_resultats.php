<?php 
require_once __DIR__ . '/../Utils/afficher_requete.php'; 
?>

<?php
if (isset($resultat)){
    echo conversion_tableau($resultat);
}
?>

