<?php
$course = "Curso profesional de PHP";
$precio = 1000;
$fecha = "2023-10-01";
$archived = true; 
$nivelCurso = "Basico"; // Ejemplo de nivel de curso
$status = $archived ? "Archivado" : "Activo"; //operador ternario para determinar el estado del curso.
$languages_of_programming = [
    "PHP", //0
    "PERL", //1
    "JAVASCRIPT", //2
    "PYTHON" ,//3
]; // Ejemplo de arreglo 
$cursosRelacionados = [
    "Curso de Laravel",
    "Curso de JavaScript",
    "Curso de React"
]; // Ejemplo de arreglo multidimensional 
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
    <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Accusamus ratione, alias nam explicabo aspernatur optio ipsum suscipit animi laborum natus cumque, veniam molestias eligendi vitae neque maxime, deserunt velit sint.</p>

    <div>
    <h2>Nivel de curso <? $nivelCurso ?></h2>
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

    <p>El curso está <?= $status ?>.</p> //este es un ejemplo de uso de operador ternario para determinar el estado del curso.
    <?php 
    //condicionales
    /*if ($archived) {
        echo "<p>El curso está archivado.</p>";
    } else {
        echo "<p>El curso está activo.</p>";
    }*/
    ?>

    <P>
    <strong><h3>Etiquetas del curso:</h3></strong>
    <!--<br> -->
    <ul>
        <li><?= $languages_of_programming [1]?></li> 
        <li><?= $languages_of_programming [3]?></li>
        <p>solo me muestra estos 2 cursos mostrados</p>
    </ul>
    <?php foreach ($languages_of_programming as $tag): ?> <!-- Itera sobre el arreglo de etiquetas, $tag es una variable temporal en foreach --> 
    <li><?= $tag ?></li> <!-- Muestra cada etiqueta del arreglo -->
    <?php endforeach; ?> <!-- Cierra el bucle foreach -->
    <p>se está iterando sobre los cursos mencionados arriba</p>
    <br>
    <strong><h3>Curso Relacionados</h3></strong>      
      <! -- Aquí se muestra cómo iterar sobre un arreglo multidimensional --> 
    <ul>
        <?php foreach ($cursosRelacionados as $curso): ?> <!-- Itera sobre el arreglo de cursos relacionados, $curso es una variable temporal en foreach -->
            <li><?= $curso ?></li> <!-- Muestra cada curso relacionado -->
        <?php endforeach; ?> <!-- Cierra el bucle foreach -->
    </ul>
    </P>
</body>
</html>