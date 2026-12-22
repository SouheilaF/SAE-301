<?php

// Routeur du site : charge le contrôleur demandé ou le contrôleur par défaut.

require_once __DIR__ . '/Models/Model_comparaison.php';
require_once __DIR__ . '/Models/Model_recherche_approximative.php';
require_once __DIR__ . '/Controllers/Controller.php';

$controllers = ["comparaison", "recherche"];
$controller_default = "comparaison";


// Vérifie que le contrôleur demandé fait partie des contrôleurs autorisés.
if (isset($_GET['controller']) && in_array($_GET['controller'], $controllers)){
    $nom_controller = $_GET['controller'];
} 
else {
    $nom_controller = $controller_default;
}

$nom_classe = 'Controller_' . $nom_controller;

$nom_fichier = 'Controllers/' . $nom_classe . '.php';

// Vérifie que le fichier du contrôleur est accessible en lecture.
if (is_readable($nom_fichier)){

    require_once $nom_fichier;
    new $nom_classe();
} 
else {
    die("Erreur 404 : contrôleur introuvable !");
}
?>