
<?php

class Libro {

    // Estas son las propiedades
    public string $titulo;
    public string $autor;
    public string $isbn;
    public string $editorial;
    public float $precio;
    public string $genero;
    


    // Este es el Constructor
    public function __construct(string $titulo, string $autor, string $isbn, string $editorial, float $precio, string $genero) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->isbn = $isbn;
        $this->editorial = $editorial;
        $this->precio = $precio;
        $this->genero = $genero;
    }

    // Este es el Destructor
    public function __destruct() {
        echo "El libro '{$this->titulo}' ha sido eliminado." . PHP_EOL;
    }

    // Este es el Método
    public function mostrarInformacion() {
        echo "Título: " . $this->titulo . "<br>";
        echo "Autor: " . $this->autor . "<br>";
        echo "ISBN: " . $this->isbn . "<br>";
        echo "Editorial: " . $this->editorial . "<br>";
        echo "Precio: " . $this->precio . "<br>";
        echo "Género: " . $this->genero . "<br>";
    }

    // Estos son los Getters
    public function getTitulo() {
        return $this->titulo;
    }

    public function getAutor() {
        return $this->autor;
    }

    public function getEditorial() {
        return $this->editorial;
    }

    public function getPrecio() {
        return $this->precio;
    }

    public function getIsbn() {
        return $this->isbn;
    }

    public function getGenero() {
        return $this->genero;
    }

    // Estos son los Setters
    public function setTitulo(string $titulo) {
        $this->titulo = $titulo;
    }

    public function setAutor(string $autor) {
        $this->autor = $autor;
    }

    public function setIsbn(string $isbn) {
        $this->isbn = $isbn;
    }

    public function setEditorial(string $editorial) {
        $this->editorial = $editorial;
    }

    public function setPrecio(float $precio) {
        $this->precio = $precio;
    }

    public function setGenero(string $genero) {
        $this->genero = $genero;
    }
}

// Esto es la creación de un objeto
$libroInicial = new Libro(
    "La vida es una tombola", 
    "Brandon El Mejor", 
    "978-84-9759-467-0", 
    "Editorial Brandix", 
    49.99, 
    "Miedo"
    );

// Con esto llamamos a un metodo
$libroInicial->mostrarInformacion();

?>
