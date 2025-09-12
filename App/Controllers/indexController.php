<?php

    namespace App\Controllers;

    class IndexController{
        public function index(){
            $dados=['carro', 'moto','caminhão'];
            $view='sobreNos';
            $this->render($view, $dados);
        }
        public function sobreNos(){
            $dados=['casa', 'bitcoin','poupança'];
            $view='sobreNos';
            $this->render($view, $dados);
        }
        public function render($view, $dados){

            require_once '../App/Views/index/'.$view.'.phtml';
        }
    }

?>