<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipos de Datos</title>
</head>
<body>
<?php
// TIPOS DE DATOS
// CADENA
$a = "Hola mundo";
var_dump($a);

// ENTEROS
//Bases
// DECIMAL(10)
// BINARIA(2)
// OCTAL(8)
// HEXADECIMAL(16)
$b = 8;
var_dump($b);

// FLOTANTE
$c = 9.75;
var_dump($c);

// BOOLEANO
$d = true;
var_dump($d);

//ARRAY
$e = array("Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo");
var_dump($e);

// OBJETO
class Persona {
    public $nombre;
    public $edad;

    public function __construct($nombre, $edad) {
        $this->nombre = $nombre;
        $this->edad = $edad;
    }
}
$f = new Persona("Juan", 30);
var_dump($f);

// NULL
$g = null;
var_dump($g);
?>
</body>
</html>