<?php

abstract class Controller {


    public function __construct(){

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

        extract($data);
        $nom_fichier = __DIR__ . '/../Views/view_' . $vue . '.php';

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