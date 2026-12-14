<?php
    //Conexion a la base de datos
    // 1 Servidor
    $servename = "localhost";
    // 2 Usuario
    $username = "root";
    // 3 Contraseña
    $password = "";
    // 4 Nombre de la base de datos
    $dbname = "mi_base_de_datos";
    // 5 Crear la conexión

    try{
        $conn = new mysqli($servename, $username, $password, $dbname);
        //check connection
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        echo "conexión exitosa a la base de datos";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }

    try{
        $conn = new PDO("mysql:host=$servename;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "conexión exitosa a la base de datos";
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }

    // 6 Cerrar la conexión
    //programacion estructurada
    mysqli_close($conn);
    //programacion orientada a objetos
    $conn->close();

    // 7 Crear la base de datos
    try {
        $conn = new mysqli($servename, $username, $password);
        //check connection
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        $sql = "CREATE DATABASE IF NOT EXISTS $dbname";
        if ($conn->query($sql) === TRUE) {
            echo "Base de datos creada correctamente";
        } else {
            throw new Exception("Error al crear la base de datos: " . $conn->error);
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }

    // 8 Crear la tabla
    try {
        $conn = new mysqli($servename, $username, $password, $dbname);
        //check connection
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        $sql = "CREATE TABLE IF NOT EXISTS docentes (
            id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            dni VARCHAR(9) NOT NULL,
            apellidos VARCHAR(50) NOT NULL,
            nombre VARCHAR(50) NOT NULL,
            sexo ENUM('M', 'F') NOT NULL,
            nacionalidad VARCHAR(50) NOT NULL,
            fechaNacimiento DATE NOT NULL,
            fechaEmision DATE NOT NULL,
            fechaValidez DATE NOT NULL,
            numSoporte VARCHAR(20) NOT NULL,
            can VARCHAR(20) NOT NULL,
            nrp VARCHAR(20) NOT NULL,
            especialidad VARCHAR(50) NOT NULL,
            departamento VARCHAR(50) NOT NULL
        )";
        if ($conn->query($sql) === TRUE) {
            echo "Tabla creada correctamente";
        } else {
            throw new Exception("Error al crear la tabla: " . $conn->error);
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
?>