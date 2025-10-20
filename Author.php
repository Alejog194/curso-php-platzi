<?php

//namespace App;

class Author {
    public function __construct(
        public $name,
        public $job,
        public $github,
        public $email,
        public $areas,
        //public CourseType $type = CourseType::FREE
    ) { // Constructor para inicializar las propiedades del autor   
    }

// METODO MAGICO __GET PARA ACCEDER A LAS PROPIEDADES PROTEGIDAS //
    public function __get($name) {  //$name es la propiedad a la que se quiere acceder
        if (property_exists($this, $name)) { //el signo $this se refiere a la instancia actual de la clase Course osea el objeto creado, está buscando si la propiedad existe en la clase.
            return $this->$name; // si la propiedad existe, retorna su valor
        }
        return null;
    } // se lee de la siguiente manera, 

    public function __toString()
    {
        $html = "<strong>{$this->name}</strong>";
        $html .= "<p>{$this->job}</p>";
        $html .= "<p><a href'>{$this->github}</a></p>";
        $html .= "<p>{$this->email}</p>";
        $html .= "<h4>Áreas de especialización:</h4>";
        $html .= "<ul>";
        foreach ($this->areas as $area) {
            $html .= "<li>{$area}</li>";    
        }
        $html .= "</ul>";
        return $html;
    }
// -------------------GETTERS PARA ACCEDER A LAS PROPIEDADES PROTEGIDAS-----------------------//
//NOTA: ahora los dejo comentados por que voy a crear el metodo magico __get para acceder a las propiedades protegidas
/*
    public function getName(): string {
        return $this->name;
    }

    public function getJob(): string {
        return $this->job;
    }

    public function getGithub(): string {
        return $this->github;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getAreas(): array {
        return $this->areas;
    }
        */
}

?>

