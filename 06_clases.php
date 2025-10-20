<?php
$precio = 1000;
$fecha = "2023-10-01";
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

class Course {

    public function __construct( //esta es la nueva sintaxis de php 8 para definir propiedades y el constructor en una sola línea
        public string $title,
        public string $subtitle,
        public string $description,
        public array $tags // Este es un arreglo de etiquetas
        
    ) { 

    }
}


$course = new Course( // Crear una instancia de la clase Course
    title:"Curso profesional de PHP",
    subtitle:"Aprende PHP y laravel desde cero, crea apliaciones web modernas",
    description:"Un curso completo de PHP y Laravel que te llevará desde lo básico hasta lo avanzado, incluyendo la creación de aplicaciones web modernas.",
    tags:["PHP","Laravel", "Javascript", "React", "Backend","Programación"],  //Aqui se está trabajando con un arreglo
);

class Author { // Definición de la clase Author
    public function __construct(
        public $name,
        public $job,
        public $github,
        public $email,
        public $areas
    ) { // Constructor para inicializar las propiedades del autor   
    }
}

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
    <title><?= $course->title ?></title> 
</head>
<body>

    <h1>Bienvenido al <?= $course->title ?>  por un valor de <?= $precio ?>  pesos colombianos con fecha de caducidad hasta el <?= $fecha ?> </h1>
    
    <h2><?= $course->subtitle ?></h2>

    <p><?= $course->description ?></p>

    <p>
        <strong>Etiquetas:</strong>
        <ul>
            <?php foreach ($course->tags as $tag): ?> <!-- Itera sobre el arreglo de etiquetas -->
                <li><?= $tag ?></li> <!-- Muestra cada etiqueta del arreglo -->
            <?php endforeach; ?> <!-- Cierra el bucle foreach -->
        </ul>
    </p>
    
    <strong><h3>Autor: <?= $author->name ?></h3></strong>
    <p>Trabajo: <?= $author->job ?></p>
<p>GitHub: <a href="https://github.com/Alejog194"><?= $author->github ?></a></p>
<p>Email: <a href="mailto:<?= htmlspecialchars($author->email ?? '') ?>"><?= htmlspecialchars($author->email ?? 'No disponible') ?></a></p>

<h4>Áreas de especialización:</h4>
    <ul>
        <?php foreach ($author->areas as $area): ?> <!-- Itera sobre el arreglo de áreas -->
            <li><?= $area ?></li> <!-- Muestra cada área del arreglo -->
        <?php endforeach; ?> <!-- Cierra el bucle foreach -->
    </ul>

    <p>¡Gracias por visitar nuestro curso!</p>
</body>
</html>