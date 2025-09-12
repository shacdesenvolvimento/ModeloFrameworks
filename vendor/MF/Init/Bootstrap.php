<?php

namespace MF\Init;

abstract class Bootstrap{
     private $routes;

     abstract protected function initRoutes();
    public function getRoutes(){
        return $this->routes;
    }
    
    public function setRoutes(array $routes){
        $this->routes= $routes;
    }
    //inicia a classe rodando a action que controi 
    // a rota de acordo com os parametos da url
    public function __construct(){
        $this->initRoutes();
        //definino getUrl porque ele defini o parameto passado pelo usuario
        $this->run($this->getUrl());
    }
     //action para definir o array que vai chamar em initRoutes
    protected function run($url){
        foreach ($this->getRoutes() as $key => $value) {
            
            if($url== $value['route']){
                //crio a classe que sera intanciada dinamicamente
                $class= "App\\Controllers\\".ucfirst($value['controller']);
                $controller= new $class;
                $action=$value['action'];
                $controller->$action();
            }
        }
    }

    //pega url digitado 
    public function getUrl(){
        $path= parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);  
        return $path;
    }
}

?>