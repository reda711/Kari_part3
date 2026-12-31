<?php 
declare(strict_types= 1);

    class Client {
        public function __construct(
            public string $nom,
            public string $prenom){

            }
        public function nomComplet  () : string{
            return "$this->prenom $this->nom";
        }
    }