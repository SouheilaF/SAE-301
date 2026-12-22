<?php

// Contrôleur chargé de la page de recherche et de ses résultats.

require_once __DIR__ . '/Controller.php';

class Controller_recherche extends Controller {

    public function action_default (){

        $data = [
            'title' => 'Recherche'
        ];

        $this->render('recherche', $data);
    }


    public function action_rechercher(){

        $m = Model_recherche_approximative::getModel();

        $data = [
            'title' => 'Recherche', 
            'resultat' => []
        ];

        if (isset($_GET['type']) && isset($_GET['mot']) && trim($_GET['mot']) !== ""){

            $mot = trim($_GET['mot']);

            $type = $_GET['type'];

            // Construit le nom de la méthode de recherche selon le type choisi.
            $methode = "recherche" . $type;
            $data['resultat'] = $m->$methode($mot);
        }
        $this->render('recherche_resultats', $data);
    }
}
?>