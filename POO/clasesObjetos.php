<?php

declare(strict_types=1);

class Persona
{
    private string $dni;
    private string $apellidos;
    private string $nombre;
    private string $sexo;
    private string $nacionalidad;
    private string $fechaNacimiento;
    private string $fechaEmision;
    private string $fechaValidez;
    private string $numSoporte;
    private string $can;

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
        string $can
    ) {
        $this->dni = $dni;
        $this->apellidos = $apellidos;
        $this->nombre = $nombre;
        $this->sexo = $sexo;
        $this->nacionalidad = $nacionalidad;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->fechaEmision = $fechaEmision;
        $this->fechaValidez = $fechaValidez;
        $this->numSoporte = $numSoporte;
        $this->can = $can;
    }

    // 2. DESTRUCTOR
    public function __destruct()
    {
        echo "El objeto Persona de {$this->nombre} ({$this->dni}) ha sido destruido." . PHP_EOL;
    }

    // 3. GETTERS Y SETTERS
    public function getDni(): string
    {
        return $this->dni;
    }

    public function setDni(string $dni): void
    {
        $this->dni = $dni;
    }

    public function getApellidos(): string
    {
        return $this->apellidos;
    }

    public function setApellidos(string $apellidos): void
    {
        $this->apellidos = $apellidos;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function getSexo(): string
    {
        return $this->sexo;
    }

    public function setSexo(string $sexo): void
    {
        $this->sexo = $sexo;
    }

    public function getNacionalidad(): string
    {
        return $this->nacionalidad;
    }

    public function setNacionalidad(string $nacionalidad): void
    {
        $this->nacionalidad = $nacionalidad;
    }

    public function getFechaNacimiento(): string
    {
        return $this->fechaNacimiento;
    }

    public function setFechaNacimiento(string $fechaNacimiento): void
    {
        $this->fechaNacimiento = $fechaNacimiento;
    }

    public function getFechaEmision(): string
    {
        return $this->fechaEmision;
    }

    public function setFechaEmision(string $fechaEmision): void
    {
        $this->fechaEmision = $fechaEmision;
    }

    public function getFechaValidez(): string
    {
        return $this->fechaValidez;
    }

    public function setFechaValidez(string $fechaValidez): void
    {
        $this->fechaValidez = $fechaValidez;
    }

    public function getNumSoporte(): string
    {
        return $this->numSoporte;
    }

    public function setNumSoporte(string $numSoporte): void
    {
        $this->numSoporte = $numSoporte;
    }

    public function getCan(): string
    {
        return $this->can;
    }

    public function setCan(string $can): void
    {
        $this->can = $can;
    }
}

// 4. PRUEBA CON UN OBJETO
$carmen = new Persona(
    "99999999R",
    "ESPAÑOLA ESPAÑOLA",
    "CARMEN",
    "F",
    "ESP",
    "01/01/1980",
    "02/06/2021",
    "02/06/2031",
    "CAA000000",
    "987654"
);
