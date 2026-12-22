<?php

// Contrôleur chargé de la page de comparaison et de ses résultats.

require_once __DIR__ . '/Controller.php';

class Controller_comparaison extends Controller {

    public function action_default(){

        $data = [
            'title' => 'Comparaison'
        ];

        $this->render('comparaison', $data);
    }

    public function action_comparer(){
        $data = [
            'title' => 'Comparaison'
        ];


        try {

            $m = Model_comparaison::getModel();

            $type = $_GET['type'];
            $id1 = $_GET['id1'];
            $id2 = $_GET['id2'];

            if ($type === 'Oeuvre'){

                $m->comparerFilms($id1, $id2);
                $resultat = $m->getRslt();

            } 

            elseif ($type === 'Personne'){

                $m->comparerPersonnes($id1, $id2);
                $resultat = $m->getRslt();

            }

            $data = [
                'title' => 'Résultats de la comparaison',
                'type' => $type,
                'id1' => $id1,
                'id2' => $id2,
                'result' => $resultat
            ];

            $this->render('comparaison_resultats', $data);

        } 

        catch (InvalidArgumentException $e){

            $data['error_message'] = $e->getMessage();
            $this->render('comparaison', $data);

        } 

        catch (PDOException $e){

            // Enregistre le détail de l'erreur dans les journaux du serveur.
            error_log("Erreur SQL comparaison : " . $e->getMessage());
            $data['error_message'] = "Une erreur est survenue lors de la comparaison.";
            $this->render('comparaison', $data);
        }
    }
}