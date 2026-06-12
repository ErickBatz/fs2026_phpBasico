<?php
    class Solucion7{
        private $texto;

        public function setTexto($texto){
            $this->texto=$texto;
        }

        public  function mostrarCaracteres(){
            $palabra = $this->texto;
            $longitud = strlen($palabra);

            for($i = 0; $i < $longitud-1; $i++){
                echo $palabra[$i].$palabra[$i+1]."<br>";
            }
        }

    }

?>