<?php

    namespace App\Eventos\Controller;
    class FrontController {

        // Definicion de atributos que serán constantes
        private $dir;
        private $controller;        
        private $url;

        public function __construct() {

            // Capturamos la URL o usamos 'participantes' por defecto
            $urlRaw = isset($_REQUEST["url"]) ? $_REQUEST["url"] : 'participantes';

            // Si el valor es 'eventos' (nombre de la carpeta), lo redirigimos lógicamente a 'participantes'
            $this->url = ($urlRaw === 'eventos') ? 'participantes' : $urlRaw;

            // Directorio donde están los controladores
            $this->dir = 'app/controller/';

            // Llamamos al método para cargar el archivo
            $this->getURL();
        }

        private function getURL() {

            // Construimos el nombre del archivo correctamente:
            // Ej: 'participantes' -> 'ParticipantesController.php'
            $controllerFileName = ucfirst($this->url) . 'Controller.php';
            $fullPath = $this->dir . $controllerFileName;

            if(file_exists($fullPath)) {
                require_once($fullPath);
            } else {
                // En lugar de redirección infinita, mostramos un error descriptivo
                echo "Error 404: El controlador '" . htmlspecialchars($controllerFileName) . "' no fue encontrado.";
            }
        }

    }

?>