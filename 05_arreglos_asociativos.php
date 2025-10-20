<?php

$precio = 1000;
$fecha = "2023-10-01";
$archived = true; 
$nivelCurso = "Basico"; // Ejemplo de nivel de curso
$status = $archived ? "Archivado" : "Activo"; //operador ternario para determinar el estado del curso.
$tags = ["PHP", "LARAVEL", "JAVASCRIPT", "REACT"]; // Ejemplo de arreglo
$cursosRelacionados = [
    "Curso de Laravel",
    "Curso de JavaScript",
    "Curso de React"
]; // Ejemplo de arreglo multidimensional 
$course = [ //arreglo asociativo 
    'title' => "Curso profesional de PHP y laravel", // 'title' key
    'subtitle' => "Aprende PHP desde cero hasta avanzado con Laravel",
    'description' => "Un curso completo de PHP y Laravel que te llevará desde lo básico hasta lo avanzado, incluyendo la creación de aplicaciones web modernas.",
    'tags' => [ // 'tags' key con un arreglo
        "PHP",
        "Laravel",
        "JavaScript",
        "React"
    ],
    'lecciones' => [ // 'lecciones' key con un arreglo
        "Introducción a PHP",
        "Fundamentos de Laravel",
        "Desarrollo de aplicaciones web con Laravel",
        "Integración con JavaScript y React"
    ],
    'levelMessages' => [ // 'levelMessages'key, arreglo asociativo anidado
    'basico'=> "Cualquiera puede tomar el curso",
    'intermedio' => "Se necesitan habilidades básicas de programación",
    'avanzado' => "Necesitas buen dominio del lenguaje"
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $course['title'] ?></title> 
</head>
<body>

    <h1>Bienvenido al <?= $course['title'] ?>  por un valor de <?= $precio ?>  pesos colombianos con fecha de caducidad hasta el <?= $fecha ?> </h1>
    
    <p>Aprenderás lecciones <?= implode(', ', $course['lecciones']) ?> Lorem, ipsum dolor sit amet consectetur adipisicing elit. Accusamus ratione, alias nam explicabo aspernatur optio ipsum suscipit animi laborum natus cumque, veniam molestias eligendi vitae neque maxime, deserunt velit sint.</p>
    <h2>Lecciones</h2>
    <ul>
        <?php foreach ($course['lecciones'] as $leccion): ?>
            <li><?= $leccion ?></li>
        <?php endforeach; ?>
    </ul>
    
        <div>
            <p>
                <?= $course['levelMessages'][strtolower($nivelCurso)] ?>
            </p>
            <h2>Nivel de curso <?= $nivelCurso ?></h2>
        </div>

    <?php if ($nivelCurso == "Basico"): ?>
        <p>Este es un nivel de curso para principiantes</p>
    <?php endif; ?>   

    <?php if($nivelCurso == "Intermedio"): ?>
        <p>Este es un curso para estudiantes que tienen nociones de programación</p>
    <?php endif; ?>

    <?php if($nivelCurso == "Avanzado"): ?>
        <p>Este es un curso para estudiantes con conocimientos solidos en programación</p>
    <?php endif; ?>

    <p>El curso está <?= $status ?>.</p> <!-- este es un ejemplo de uso de operador ternario para determinar el estado del curso. --> 
    <?php 
    //condicionales
    /*

    if ($archived) {
        echo "<p>El curso está archivado.</p>";
    } else {
        echo "<p>El curso está activo.</p>";
    }
    */
    ?> 

    <P>
        <strong>Etiquetas:</strong>
        <br>
        <ul>
            <li><?= $tags [0] ?></li> 
            <li><?= $tags [1]?></li>
        </ul>
        <p> aqui iteracion de tags </p>
        <br>
        <p>
            <?php foreach ($tags as $tag): ?> <!-- Itera sobre el arreglo de etiquetas -->
                <li><?= $tag ?></li> <!-- Muestra cada etiqueta del arreglo -->
            <?php endforeach; ?> <!-- Cierra el bucle foreach -->
        </p>
        
            <br>
            
        <strong>Curso Relacionados</strong>
        <br>
        <ul>
            <?php foreach ($cursosRelacionados as $curso): ?> <!-- Itera sobre el arreglo de cursos relacionados -->
                <li><?= $curso ?></li> <!-- Muestra cada curso relacionado -->
            <?php endforeach; ?> <!-- Cierra el bucle foreach -->
        </ul>
    </P>
</body>
</html>