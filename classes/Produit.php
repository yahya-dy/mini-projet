<?php
    class Produit
    {
        private ?int $id;
        private string $libelle;
        private float $prix;
        private int $quantite;
        private int $seuilAlerte;
        private ?string $categorie;

        public function __construct(
            ?int $id,
            string $libelle,
            float $prix,
            int $quantite,
            int $seuilAlerte = 5,
            ?string $categorie = null,
            ?int $categorieId = null
        ){
            $this->id = $id;
            $this->setLibelle($libelle);
            $this->setPrix($prix);
            $this->setQuantite($quantite);
            $this->setSeuilAlerte($seuilAlerte);
            $this->categorie = $categorie;
            $this->categorieId = $categorieId;
        }
        public function getId(): ?int
        {
            return $this->id;
        }
        public function getLibelle(): string
        {
            return $this->libelle;
        }
        public function getPrix(): float
        {
            return $this->prix;
        }
        public function getQuantite(): int
        {
            return $this->quantite;
        }
        public function getSeuilAlerte(): int
        {
            return $this->seuilAlerte;
        }
        public function getCategorie(): ?string
        {
            return $this->categorie;
        }
        private ?int $categorieId;
        public function getCategorieId(): ?int
        {
            return $this->categorieId;
        }
        public function setLibelle(string $libelle): void
        {
            $libelle = trim($libelle);
            if ($libelle === '' || mb_strlen($libelle) > 100) {
                throw new InvalidArgumentException('Libellé invalide (1 à 100 caractères).');
            }
            $this->libelle = $libelle;
        }
        public function setPrix(float $prix): void
        {
            if ($prix <= 0) {
                throw new InvalidArgumentException('Le prix doit être positif.');
            }
            $this->prix = $prix;
        }
        public function setQuantite(int $quantite): void
        {
            if ($quantite < 0) {
                throw new InvalidArgumentException('La quantité ne peut pas être négative.');
            }
            $this->quantite = $quantite;
        }
        public function setSeuilAlerte(int $seuil): void
        {
            if ($seuil < 0) {
                throw new InvalidArgumentException('Le seuil ne peut pas être négatif.');
            }
            $this->seuilAlerte = $seuil;
        }
        public function estEnAlerte(): bool
        {
            return $this->quantite <= $this->seuilAlerte;
        }
        public function __toString(): string
        {
            return $this->libelle . ' (' . number_format($this->prix, 2) . ' DH, stock : ' . $this->quantite . ')';
        }
    }
?>