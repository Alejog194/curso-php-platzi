<?php

require_once "Course.php"; // Asegúrate de que el archivo Course.php esté incluido
require_once "Author.php"; // Asegúrate de que el archivo Author.php esté incluido

$course = new Course( // --> es esto un objeto ? 
    title:"Curso profesional de PHP",
    subtitle:"Aprende PHP y laravel desde cero, crea apliaciones web modernas",
    precio: "$99.99",
    fecha: "31 de diciembre de 2024",
    description:"Un curso completo de PHP y Laravel que te llevará desde lo básico hasta lo avanzado, incluyendo la creación de aplicaciones web modernas.",
    tags:["PHP","Laravel", "Javascript", "React"],  //Aqui borré a "Backend","Programación"
);

$course->addTag("MySQL"); // Agrega una nueva etiqueta al curso
$course->addTag("APIs"); // Agrega otra etiqueta al curso
$course->addTag("PHP"); // Intenta agregar una etiqueta que ya existe (no se agregará)
$course->addTag(""); // Intenta agregar una etiqueta vacía (no se agregará)
$course->addTag("HTML"); // Intenta agregar una sexta etiqueta (no se agregará)
$course->addTag("CSS"); // Intenta agregar una séptima etiqueta (no se agregará)
$course->addTag("Node.js"); // Intenta agregar una octava etiqueta (no se agregará)

$author = new Author (
    name:"Stive Gonzalez",
    job: "Desarrollador de Software",
    github:"Alejog194",
    email:"stivegonzalez.ing@gmail.com",
    areas:["Desarrollo front end", "Desarrollo Back end","ciberseguridad","Bases de datos"], //Aqui se está trabajando con un arreglo
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $course->title?></title> 
</head>
    <!-- </*?= //$course ?*/> -->
    <!-- </*?= $author ?*/> -->
     <body> 

    <h1>Bienvenido al <?= $course->title?>  por un valor de <?= $precio ?>  pesos colombianos con fecha de caducidad hasta el <?= $fecha ?> </h1> <! -- title, precio, fecha  -> propiedad de la clase course  --
    
    <h2><?= $course->subtitle ?></h2> <! -- subtitle -> propiedad de la clase course  --

    <p><?= $course->description ?></p> <! -- description -> propiedad de la clase course  --

    <p>
        <strong>Etiquetas:</strong>
        <ul>
            <?php foreach ($course->tags as $tag): ?> <!-- Itera sobre el arreglo de etiquetas -->
                <li><?= $tag ?></li> <!-- Muestra cada etiqueta del arreglo -->
            <?php endforeach; ?> <!-- Cierra el bucle foreach -->
        </ul>
    </p>
    
    <h3>Autor: <?= $author->name ?></h3> <! --name -> propiedad de la clase autor  --
    <p>Trabajo: <?= $author->job ?></p> <! -- job -> propiedad de la clase autor  --
    <p>GitHub: <a href="https://github.com/Alejog194"><?= $author->github ?></a></p>  <! -- github -> propiedad de la clase autor  --
    <p>Email: <a href="mailto:<?= $author->email ?>"><?= $author->email ?></a></p> <! -- email -> propiedad de la clase autor  --
    
    <h4>Áreas de especialización:</h4>
    <ul>
        <?php foreach ($author->areas as $area): ?> <!-- Itera sobre el arreglo de áreas -->
            <li><?= $area ?></li> <!-- Muestra cada área del arreglo -->
        <?php endforeach; ?> <!-- Cierra el bucle foreach -->
    </ul>

    <p>¡Gracias por visitar nuestro curso!</p>
</body>

</html>