<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
        echo $_GET("nombre");
        echo ", te doy la bienvenida a mi sitio web";
        echo "Te enviare unos boletines de suscripcion";
        echo $_GET("emal");
    ?>
</body>

</html>