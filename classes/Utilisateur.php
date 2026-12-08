<?php 
    class Utilisateur extends Personne{
        
        private string $motDePasse;
        private string $role;

        public function __construct(
            string $nom,
            string $prenom,
            string $email,
            string $motDePasse,
            string $role = 'GESTIONNAIRE'
        ) {
            parent::__construct($nom, $prenom, $email);
            $this->setMotDePasse($motDePasse);
            $this->setRole($role);
        }

        public function getMotDePasse(): string
        {
            return $this->motDePasse;
        }

        public function getRole(): string
        {
            return $this->role;
        }

        public function setMotDePasse(string $motDePasse): void
        {
            if (strlen($motDePasse) < 8) {
                throw new InvalidArgumentException('Mot de passe trop court (8 caractères minimum).');
            }
            $this->motDePasse = password_hash($motDePasse, PASSWORD_DEFAULT);
        }

        public function setRole(string $role): void
        {
            if (!in_array($role, ['ADMIN', 'GESTIONNAIRE'], true)) {
                throw new InvalidArgumentException('Rôle invalide.');
            }
            $this->role = $role;
        }

        public function estAdmin(): bool
        {
            return $this->role === 'ADMIN';
        }
    }
?>