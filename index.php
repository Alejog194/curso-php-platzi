<?php

/*require_once "Course.php"; // Asegúrate de que el archivo Course.php esté incluido
require_once "Author.php"; // Asegúrate de que el archivo Author.php esté incluido */
/*require __DIR__ . '/vendor/autoload.php'; // Autoload de Composer

use App\Course; // Importa la clase Course del espacio de nombres App
use App\CourseType; // Importa la enumeración CourseType del espacio de nombres App
use App\Author; // Importa la clase Author del espacio de nombres App
*/
/*$course = new Course(
    title:"Curso profesional de PHP",
    subtitle:"Aprende PHP y laravel desde cero, crea apliaciones web modernas",
    description:"Un curso completo de PHP y Laravel que te llevará desde lo básico hasta lo avanzado, incluyendo la creación de aplicaciones web modernas.",
    tags:["PHP","Laravel", "Javascript", "React"],  //Aqui borré a "Backend","Programación"
    //type: CourseType::FREE, // Establece el tipo de curso como de pago
);

$author = new Author (
    name:"Stive Gonzalez",
    job: "Desarrollador de Software junior",
    github:"Alejog194",
    email:"stivegonzalez.ing@gmail.com",
    areas:["Desarrollo front end", "Desarrollo Back end","ciberseguridad","Bases de datos"], //Aqui se está trabajando con un arreglo
    //type: CourseType::PAID,
); */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $course->title?></title> 
</head>
<body>
    <?= $course ?>
</body>
</html>