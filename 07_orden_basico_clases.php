<?php
require 'Course.php'; //
require 'Author.php'; // 

        // Constructor para inicializar las propiedades del curso
        
   /*public $title;
    public $subtitle;
    public $description;
    public $tags;
    public $lecciones;

    public function __construct($title, $subtitle, $description, $tags, $lecciones) {
        $this->title = $title;
        $this->subtitle = $subtitle;
        $this->description = $description;
        $this->tags = $tags;
        $this->lecciones = $lecciones;*/ 
        
        //esta es una version de sintaxis antigua que se puede usar, pero no es la más recomendada.

$course = new Course( // Crear una instancia de la clase Course
    title:"Curso profesional de PHP",
    subtitle:"Aprende PHP y laravel desde cero, crea apliaciones web modernas",
    precio:"1000",
    fecha:"2024-12-31",
    description:"Un curso completo de PHP y Laravel que te llevará desde lo básico hasta lo avanzado, incluyendo la creación de aplicaciones web modernas.",
    tags:["PHP","Laravel", "Javascript", "React"]// "antes estos 2 indices estaban en el arreglo -> "Backend","Programación"  //Aqui se está trabajando con un arreglo
);

$course->addTag('Frameworks'); // Agrega una nueva etiqueta al curso usando el método addTag
$course->addTag(('PHP')); // Intenta agregar una etiqueta que ya existe, no se añadirá
$course->addTag('Bases de datos'); // Agrega otra nueva etiqueta al curso
$course->addTag('APIs'); // Agrega otra nueva etiqueta al curso

$author = new Author ( // Crear una instancia de la clase Author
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
    <title><?= $course->getTitle() ?></title> 
</head>
<body>

    <h1>Bienvenido al <?= $course->getTitle() ?>  por un valor de <?= $course->getPrecio() ?>  pesos colombianos con fecha de caducidad hasta el <?= $course->getFecha() ?> </h1>
    
    <h2><?= $course->getSubtitle() ?></h2>

    <p><?= $course->getDescription() ?></p>

    <p>
        <strong>Etiquetas:</strong>
        <ul>
            <?php foreach ($course->getTags() as $tag): ?> <!-- Itera sobre el arreglo de etiquetas -->
                <li><?= $tag ?></li> <!-- Muestra cada etiqueta del arreglo -->
            <?php endforeach; ?> <!-- Cierra el bucle foreach -->
        </ul>
    </p>
    
    <strong><h3>Autor: <?= $author->getName() ?></h3></strong>
    <p>Trabajo: <?= $author->getJob() ?></p>
<p>GitHub: <a href="https://github.com/Alejog194"><?= $author->getGithub() ?></a></p>
<p>Email: <a href="mailto:<?= htmlspecialchars($author->getEmail() ?? '') ?>"><?= htmlspecialchars($author->email ?? 'No disponible') ?></a></p>

<h4>Áreas de especialización:</h4>
    <ul>
        <?php foreach ($author->getAreas() as $area): ?> <!-- Itera sobre el arreglo de áreas -->
            <li><?= $area ?></li> <!-- Muestra cada área del arreglo -->
        <?php endforeach; ?> <!-- Cierra el bucle foreach -->
    </ul>

    <p>¡Gracias por visitar nuestro curso!</p>
</body>
</html>