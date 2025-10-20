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
}

?>