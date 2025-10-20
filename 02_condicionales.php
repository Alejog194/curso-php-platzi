<?php
date_default_timezone_set('America/Bogota');
$course = "Curso profesional de PHP";
$price= 1000;
$published_at = date('Y-m-d',strtotime("2025-12-31"));
$archived = true;  //falso -> si el curso esta activo, verdadero -> si el curso esta archivado.
$status = $archived ? "Archivado" : "Activo"; //operador ternario para determinar el estado del curso.
$level_knowledge = "Basico"; // Ejemplo de nivel de curso
//$knowledge = $level_knowledge ? "Básico" : ($level_knowledge == "Intermedio" ? "Intermedio" : "Avanzado");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $course; ?></title>
</head>
<body>
    <h1>Bienvenido al <?= $course ?>  por un valor de <?= $price?>  pesos colombianos con fecha de caducidad hasta el <?= $published_at ?> </h1>

    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Alias, accusamus. Voluptatem repudiandae adipisci, incidunt consequuntur odio necessitatibus eligendi debitis voluptates quaerat distinctio suscipit dicta culpa at, facilis assumenda quidem placeat.</p>
    
    <?php 
        /*if($archived): ?>
        <p>El curso está archivado.</p>
        <?php else: ?>
        <p>El curso está activo.</p>
        <?php endif; */
    ?>

    <p>
        El curso está <?= $status ?>. <!-- este es un ejemplo de uso de operador ternario para determinar el estado del curso. -->
    </p>
    <?php 
        if($level_knowledge == "Basico"): ?>
        <p>Este es un nivel de curso para principiantes</p>
        <?php elseif($level_knowledge == "Intermedio"): ?>
        <p>Este es un curso para estudiantes que tienen nociones de programación</p>
        <?php elseif($level_knowledge == "Avanzado"): ?>
        <p>Este es un curso para estudiantes con conocimientos solidos en programación</p>
        <?php endif; ?>
        
</body>
</html>