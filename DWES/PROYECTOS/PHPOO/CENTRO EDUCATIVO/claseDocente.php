<?php

class Docente extends Persona
{
    private string $nrp;
    private string $especialidad;
    private string $departamento;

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
        string $nrp,
        string $especialidad,
        string $departamento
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
        $this->nrp = $nrp;
        $this->especialidad = $especialidad;
        $this->departamento = $departamento;
    }

    // 2. DESTRUCTOR
    public function __destruct()
    {
        echo "El docente con NRP {$this->nrp} ha sido eliminado." . PHP_EOL;
        parent::__destruct();
    }

    // 3. GETTERS Y SETTERS
    public function getNrp(): string
    {
        return $this->nrp;
    }

    public function setNrp(string $nrp): void
    {
        $this->nrp = $nrp;
    }

    public function getEspecialidad(): string
    {
        return $this->especialidad;
    }

    public function setEspecialidad(string $especialidad): void
    {
        $this->especialidad = $especialidad;
    }

    public function getDepartamento(): string
    {
        return $this->departamento;
    }

    public function setDepartamento(string $departamento): void
    {
        $this->departamento = $departamento;
    }
}

// 4. PRUEBA CON UN OBJETO
$docente = new Docente(
    "12345678Z",
    "GARCÍA PÉREZ",
    "JAVIER",
    "M",
    "ESP",
    "15/05/1975",
    "10/03/2020",
    "10/03/2030",
    "BAA111111",
    "123456",
    "NRP-590107",
    "Informática",
    "Desarrollo de Aplicaciones Web"
);
?>