
<?php

require_once __DIR__ . '/Controller.php';

class Controller_comparaison extends Controller
{
    public function action_default()
    {
        $data = [
            'title' => 'Comparaison'
        ];

        $this->render('comparaison', $data);
    }

    public function action_comparer()
    {
        $data = [
            'title' => 'Comparaison'
        ];

        if (!isset($_GET['type'], $_GET['element1'], $_GET['element2'])|| !is_string($_GET['type'])|| !is_string($_GET['element1'])|| !is_string($_GET['element2'])) {
            $data['error_message'] = "Veuillez renseigner les deux éléments à comparer.";

            $this->render('comparaison', $data);
            return;
        }

        $type = $_GET['type'];
        $terme1 = trim($_GET['element1']);
        $terme2 = trim($_GET['element2']);

        if (!in_array($type, ['film', 'personne'], true) || $terme1 === '' || $terme2 === '') {
            $data['error_message'] = "Les paramètres de comparaison sont invalides.";

            $this->render('comparaison', $data);
            return;
        }

        try {

            $m = Model_comparaison::getModel();

            $id1 = $m->rechercher($type, $terme1);
            $id2 = $m->rechercher($type, $terme2);

            if ($type === 'film') {

                $resultat = $m->comparerFilms($id1, $id2);

            } elseif ($type === 'personne') {

                $resultat = $m->comparerPersonnes($id1, $id2);

            }

            $data = [
                'title' => 'Résultats de la comparaison',
                'type' => $type,
                'id1' => $id1,
                'id2' => $id2,
                'result' => $resultat
            ];

            $this->render('comparaison_resultats', $data);

        } catch (InvalidArgumentException $e) {

            $data['error_message'] = $e->getMessage();

            $this->render('comparaison', $data);

        } catch (PDOException $e) {

            error_log("Erreur SQL comparaison : " . $e->getMessage());

            $data['error_message'] = "Une erreur est survenue lors de la comparaison.";

            $this->render('comparaison', $data);
        }
    }
}
