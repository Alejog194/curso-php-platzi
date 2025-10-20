<?php 

//namespace App; //
//require 'CourseType.php'; // Asegúrate de incluir el archivo CourseType.php

//
class Course { // Clase Course que representa un curso con título, subtítulo, descripción y etiquetas

    public function __construct(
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

// -------------------GETTERS PARA ACCEDER A LAS PROPIEDADES PROTEGIDAS-----------------------//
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

// -------------------METODO PARA AGREGAR TAGS-----------------------//

    public function addTag(string $tag): void // Método para agregar una etiqueta al arreglo de etiquetas, asegurando que sea una cadena ó texto, void porque no retorna nada osea 
    {
        if (in_array($tag, $this->tags)) { //si dentro de el arreglo de tags ya existe la etiqueta que se quiere agregar
            return; // aqui en returnm entonces Si la etiqueta ya existe, no hacer nada.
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
