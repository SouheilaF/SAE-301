<?php
require_once __DIR__ . '/view_debut.php';
?>

<h1><?= $title?> </h1>


<form method="GET" action="index.php">

    <input type="hidden" name="controller" value="recherche">
    <input type="hidden" name="action" value="rechercher">

    <p>
        Choisissez ce que vous cherchez :
        <Select name="filtre">
            <option value="" selected disabled> Choisir... </option>
            <option value="Personne">Personne</option>
            <option value="Oeuvre">Titre</option>
            <option value="Adaptation">Adaptation</option>
        </Select>
    </p>
    <p>Tapez ce que vous cherchez :
        <input type="text" name="mot" required>
    </p>        
    <input type="submit">

</form>



<?php require_once __DIR__ . '/../Utils/afficher_requete.php'; 
echo conversion_tableau($resultat);
?>



<?php
require_once __DIR__ . '/view_fin.php';
?>