<?php 

//namespace App; //
//require 'CourseType.php'; // Asegúrate de incluir el archivo CourseType.php

//
class Course { // Clase Course que representa un curso con título, subtítulo, descripción y etiquetas

    public function __construct( // cuando comienza asi con __ se refiere a un metodo magico osea __construct.
        protected $title,           //antes era public $title, se usa protected para encapsular
        protected $subtitle,  
        protected $precio,
        protected $fecha,      //antes era public $subtitle, se usa protected para encapsular
        protected $description,   //antes era public $description, se usa protected para encapsular
        protected $tags,//antes era public $tags, se usa protected para encapsular
        //Type: free,paid
        //protected CourseType $type = CourseType::FREE // Tipo de curso, por defecto es gratuito
    ) {
        //constructor code here
    }

// METODO MAGICO __GET PARA ACCEDER A LAS PROPIEDADES PROTEGIDAS //
    public function __get($name) {  //$name es la propiedad a la que se quiere acceder
        if (property_exists($this, $name)) { //el signo $this se refiere a la instancia actual de la clase Course osea el objeto creado, está buscando si la propiedad existe en la clase.
            return $this->$name; // si la propiedad existe, retorna su valor
        }
    } // se lee de la siguiente manera, 

    public function __toString()
    {
        $html = "<h1>{$this->title}</h1>";
        $html .= "<h2>{$this->subtitle}</h2>";
        $html .= "<p>{$this->precio}</p>";
        $html .= "<p>{$this->description}</p>";
        $html .= "<h3>Etiquetas:</h3>";
        $html .= "<ul>";
        foreach ($this->tags as $tag) {
            $html .= "<li>{$tag}</li>";
        }
        $html .= "</ul>";
        return $html;

    }
    

// -------------------GETTERS PARA ACCEDER A LAS PROPIEDADES PROTEGIDAS-----------------------//
//NOTA: ahora los dejo comentados por que voy a crear el metodo magico __get para acceder a las propiedades protegidas
/*
    public function getTitle(): string 
    {
        return $this->title;
    }

    public function getSubtitle(): string 
    {
        return $this->subtitle;
    }   

    public function getPrecio(): string  //
    {
        return $this->precio;
    }

    public function getFecha(): string 
    {
        return $this->fecha;
    }

    public function getDescription(): string 
    {
        return $this->description;
    }

    public function getTags(): array 
    {
        return $this->tags;
    }
*/
// -------------------METODO PARA AGREGAR TAGS-----------------------//

    public function addTag(string $tag): void // Método para agregar una etiqueta al arreglo de etiquetas, asegurando que sea una cadena ó texto, void porque no retorna nada osea 
    {
        if (in_array($tag, $this->tags)) { //si dentro de el arreglo de tags ya existe la etiqueta que se quiere agregar
            return; // aqui en return entonces Si la etiqueta ya existe, no hacer nada.
        }
        if (empty($tag)) { //si la etiqueta que se quiere agregar está vacía
            return; // Si la etiqueta está vacía, no hacer nada.
        }

        if(count($this->tags) >= 5) { //si el conteo de etiquetas ya es mayor o igual a 5
            return; // Si ya hay 5 etiquetas, no hacer nada.
        }

        $this->tags[] = $tag; //actualiza el arreglo de tags agregando una nueva etiqueta.
    }
        
}
     
?> 
