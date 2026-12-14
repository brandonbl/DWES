<?php 

class Estudiante extends Persona
{
    private string $matricula;
    private string $curso;
    private string $ciclo;

    // 1. CONSTRUCTOR
    public function __construct(
        string $dni,
        string $apellidos,
        string $nombre,
        string $sexo,
        string $nacionalidad,
        string $fechaNacimiento,
        string $fechaEmision,
        string $fechaValidez,
        string $numSoporte,
        string $can,
        string $matricula,
        string $curso,
        string $ciclo
    ) {
        parent::__construct(
            $dni,
            $apellidos,
            $nombre,
            $sexo,
            $nacionalidad,
            $fechaNacimiento,
            $fechaEmision,
            $fechaValidez,
            $numSoporte,
            $can
        );
        $this->matricula = $matricula;
        $this->curso = $curso;
        $this->ciclo = $ciclo;
    }

    // 2. DESTRUCTOR
    public function __destruct()
    {
        echo "El estudiante con matrícula {$this->matricula} ha sido eliminado." . PHP_EOL;
        parent::__destruct();
    }

    // 3. GETTERS Y SETTERS
    public function getMatricula(): string
    {
        return $this->matricula;
    }

    public function setMatricula(string $matricula): void
    {
        $this->matricula = $matricula;
    }

    public function getCurso(): string
    {
        return $this->curso;
    }

    public function setCurso(string $curso): void
    {
        $this->curso = $curso;
    }

    public function getCiclo(): string
    {
        return $this->ciclo;
    }

    public function setCiclo(string $ciclo): void
    {
        $this->ciclo = $ciclo;
    }
}

// 4. PRUEBA CON UN OBJETO
$estudiante = new Estudiante(
    "99999999R",
    "ESPAÑOLA ESPAÑOLA",
    "CARMEN",
    "F",
    "ESP",
    "01/01/1980",
    "02/06/2021",
    "02/06/2031",
    "CAA000000",
    "987654",
    "DAW001",
    "2º",
    "Desarrollo de Aplicaciones Web"
);

?>