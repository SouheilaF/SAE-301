<?php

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
        
        if (isset($_GET['filtre']) && isset($_GET['mot']) && trim($_GET['mot']) !== ""){

            $mot = trim($_GET['mot']);

            $filtre = $_GET['filtre'];

            $methode = "recherche" . $filtre;
            $data['resultat'] = $m->$methode($mot);
        }
        $this->render('recherche_resultats', $data);
    }
}




?>