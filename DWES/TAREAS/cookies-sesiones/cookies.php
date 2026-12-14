<?php
/*una cookie es un pequeño fragmento de texto que 
el servidor envía al navegador y este lo almacena.
El navegador envia la cookie de nuevo al servidor con cada solicitud HTTP.
Por este motivo, se puede recuperar informacion posteriormente.
La cookies son ideales para almacenar informacion que se puede
recuperar posteriormente:
- Nombre de usuario
-Estado de inicio de sesion
- Contenido del carrito de la compra
- Preferencias de idioma
- Seguimiento de la actividad del usuario

*/

// 1. Crear cookie
/*
Funcion setcookie()
setcookie(name, value, expire, path, domain, secure, httponly)
Parametros:
    -name (obligatorio): nombre de cookie
    -Value(opcional): valor de cookie
    -Expire(opcional): caducidad cookie
    -Path(opcional): ruta del servidor de la cookie
    -Domain(opcional): dominio de cookie
    -Secure (opcional): conexion solamente a traves de https
    -HTTPOnly(opcional): si "true" solo se accede a traves de HTTP


Nota:
A la funcion setcookie() hay que llamarla antes de que se envie
cualquier resultado ya que las cookies forman parte del encabezado http
*/

//2. Recuperar cookie
/*
La variable superglobal $_COOKIE
nos permite recuperar el valor de una cookie
*/

$cookiename = "username";
$cookievalue = "Pepe";

//1. crear la cookie
setcookie($cookiename, $cookievalue);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if (isset($_COOKIE[$cookiename])){
        echo "Cookie: ". $cookiename . " en el cliente <br>";
        echo "Valor: " . htmlspecialchars($_COOKIE[$cookiename]);
    } else {
        echo "Cookie: " . $cookiename . " no está en el cliente <br>";
    }
    ?>
</body>
</html>