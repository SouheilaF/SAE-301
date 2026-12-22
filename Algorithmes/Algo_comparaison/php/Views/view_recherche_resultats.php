<?php
// Charge les outils de conversion et affiche le tableau si le résultat existe.
require_once __DIR__ . '/../Utils/tableau.php';
?>

<?php
if (isset($resultat)){
    echo conversion_tableau($resultat);
}
?>