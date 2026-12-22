<?php

// Classe de base des contrôleurs, chargée de lancer les actions et d'afficher les vues.
abstract class Controller {


    public function __construct(){

        // Lance l'action demandée si elle existe, sinon lance l'action par défaut.
        if(isset($_GET['action']) && method_exists($this, "action_" . $_GET["action"]) ){
            $action = "action_" . $_GET["action"];
            $this->$action();
        }
        else{
            $this->action_default(); 

        }
    }


    abstract public function action_default();


    protected function render($vue, $data = []){

        // Transforme les clés du tableau en variables utilisables dans la vue.
        extract($data);

        $nom_fichier = "Views/view_" . $vue . '.php';

        if(file_exists($nom_fichier)){
            require $nom_fichier;
        }
        else{
            $this->action_error("La vue n'existe pas !");
        }

        die(); 
    }

    protected function action_error($message = '')
    {
        $data = [
            'title' => "Error",
            'message' => $message,
        ];
        $this->render("message", $data);

        die();
    }
}
?>