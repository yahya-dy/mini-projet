<?php 
    abstract class Personne{
        
        protected string $nom;
        protected string $prenom;
        protected string $email;

        public function __construct(string $nom, string $prenom, string $email)
        {
            $this->setNom($nom);
            $this->setPrenom($prenom);
            $this->setEmail($email);
        }

        public function getNom(): string
        {
            return $this->nom;
        }

        public function getPrenom(): string
        {
            return $this->prenom;
        }

        public function getEmail(): string
        {
            return $this->email;
        }

        public function setNom(string $nom): void
        {
            $this->nom = trim($nom);
        }

        public function setPrenom(string $prenom): void
        {
            $this->prenom = trim($prenom);
        }

        public function setEmail(string $email): void
        {
            $email = trim($email);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new InvalidArgumentException('Email invalide.');
            }
            $this->email = $email;
        }
    }
?>