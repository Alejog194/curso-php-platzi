<?php
$course = "Curso profesional de PHP";
$precio = 1000;
$fecha = "2023-10-01";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $course; ?></title>
</head>
<body>
    <h1>Bienvenido al <?= $course ?>  por un valor de <?= $precio ?>  pesos colombianos con fecha de caducidad hasta el <?= $fecha ?> </h1>
    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Alias, accusamus. Voluptatem repudiandae adipisci, incidunt consequuntur odio necessitatibus eligendi debitis voluptates quaerat distinctio suscipit dicta culpa at, facilis assumenda quidem placeat.</p>
    
</body>
</html>