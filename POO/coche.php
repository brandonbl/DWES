<?php
    class Coche {
        //Atributos
        public $matricula;
        public $marca;
        public $modelo;
        public $color;

        //Metodos
        //setters ( Dar valor a las propiedades)
        function set_Matricula($matricula){
            $this->matricula = $matricula;
        }

        function set_Marca($marca){
            $this->marca = $marca;
        }

        function set_Modelo($modelo){
            $this->modelo = $modelo;
        }

        function set_Color($color){
            $this->color = $color;
            }
        
            function get_Matricula(){
            return $this->matricula;
        }

        function get_Marca(){
            return $this->marca;
        }

        function get_Modelo(){
            return $this->modelo;
        }

        function get_Color(){
            return $this->color;
        }
    }
?>