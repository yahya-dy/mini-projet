<?php
    class StockManager
    {
        private PDO $pdo;
        public function __construct()
        {
            $this->pdo = ConnexionBDD::getInstance();
        }

        public function getStatistiques(): array{
            $sql = 'SELECT
                        COALESCE(SUM(prix * quantite), 0)          AS valeur_totale,
                        COUNT(*)                                   AS nb_references,
                        COALESCE(SUM(quantite <= seuil_alerte), 0) AS nb_alertes
                    FROM produits';

            try {
                return $this->pdo->query($sql)->fetch();
            } catch (PDOException $e) {
                error_log('getStatistiques : ' . $e->getMessage());
                return ['valeur_totale' => 0, 'nb_references' => 0, 'nb_alertes' => 0];
            }
        }
        public function getAllProduits(?int $categorieId = null, ?string $recherche = null): array
        {
            $sql = 'SELECT p.id, p.libelle, p.prix, p.quantite, p.seuil_alerte,
                        p.categorie_id, c.libelle AS categorie
                    FROM produits p
                    LEFT JOIN categories c ON c.id = p.categorie_id
                    WHERE 1=1';
            $params = [];

            if ($categorieId !== null) {
                $sql .= ' AND p.categorie_id = :cat';
                $params['cat'] = $categorieId;
            }
            if ($recherche !== null && trim($recherche) !== '') {
                $sql .= ' AND p.libelle LIKE :rech';
                $params['rech'] = '%' . trim($recherche) . '%';
            }
            $sql .= ' ORDER BY p.libelle';

            try {
                $st = $this->pdo->prepare($sql);
                $st->execute($params);

                $produits = [];
                foreach ($st->fetchAll() as $l) {
                    $produits[] = new Produit(
                        (int) $l['id'],
                        $l['libelle'],
                        (float) $l['prix'],
                        (int) $l['quantite'],
                        (int) $l['seuil_alerte'],
                        $l['categorie'],
                        $l['categorie_id'] !== null ? (int) $l['categorie_id'] : null
                    );
                }
                return $produits;
            } catch (PDOException $e) {
                error_log('getAllProduits : ' . $e->getMessage());
                return [];
            }
        }
        public function getProduitById(int $id): ?Produit
        {
            $sql = 'SELECT p.id, p.libelle, p.prix, p.quantite, p.seuil_alerte,
                        p.categorie_id, c.libelle AS categorie
                    FROM produits p
                    LEFT JOIN categories c ON c.id = p.categorie_id
                    WHERE p.id = :id';

            try {
                $st = $this->pdo->prepare($sql);
                $st->execute(['id' => $id]);
                $l = $st->fetch();

                if ($l === false) {
                    return null;
                }
                return new Produit(
                    (int) $l['id'],
                    $l['libelle'],
                    (float) $l['prix'],
                    (int) $l['quantite'],
                    (int) $l['seuil_alerte'],
                    $l['categorie'],
                    $l['categorie_id'] !== null ? (int) $l['categorie_id'] : null
                );
            } catch (PDOException $e) {
                error_log('getProduitById : ' . $e->getMessage());
                return null;
            }
        }
        public function ajouterProduit(Produit $p): bool
        {
            $sql = 'INSERT INTO produits (libelle, prix, quantite, seuil_alerte, categorie_id)
                    VALUES (:libelle, :prix, :quantite, :seuil, :cat)';

            try {
                $st = $this->pdo->prepare($sql);
                return $st->execute([
                    'libelle'  => $p->getLibelle(),
                    'prix'     => $p->getPrix(),
                    'quantite' => $p->getQuantite(),
                    'seuil'    => $p->getSeuilAlerte(),
                    'cat'      => $p->getCategorieId(),
                ]);
            } catch (PDOException $e) {
                error_log('ajouterProduit : ' . $e->getMessage());
                return false;
            }
        }
        public function modifierProduit(Produit $p): bool
        {
            if ($p->getId() === null) {
                return false;
            }
            $sql = 'UPDATE produits
                    SET libelle = :libelle,
                        prix = :prix,
                        quantite = :quantite,
                        seuil_alerte = :seuil,
                        categorie_id = :cat
                    WHERE id = :id';

            try {
                $st = $this->pdo->prepare($sql);
                return $st->execute([
                    'libelle'  => $p->getLibelle(),
                    'prix'     => $p->getPrix(),
                    'quantite' => $p->getQuantite(),
                    'seuil'    => $p->getSeuilAlerte(),
                    'cat'      => $p->getCategorieId(),
                    'id'       => $p->getId(),
                ]);
            } catch (PDOException $e) {
                error_log('modifierProduit : ' . $e->getMessage());
                return false;
            }
        }
        public function modifierQuantite(int $idProduit, int $delta): bool
        {
            $sql = 'UPDATE produits
                    SET quantite = quantite + :delta
                    WHERE id = :id
                    AND quantite + :delta2 >= 0';

            try {
                $st = $this->pdo->prepare($sql);
                $st->execute([
                    'delta'  => $delta,
                    'delta2' => $delta,
                    'id'     => $idProduit,
                ]);
                return $st->rowCount() === 1;
            } catch (PDOException $e) {
                error_log('modifierQuantite : ' . $e->getMessage());
                return false;
            }
        }
        public function supprimerProduit(int $idProduit): bool
        {
            $sql = 'DELETE FROM produits WHERE id = :id';

            try {
                $st = $this->pdo->prepare($sql);
                $st->execute(['id' => $idProduit]);
                return $st->rowCount() === 1;
            } catch (PDOException $e) {
                error_log('supprimerProduit : ' . $e->getMessage());
                return false;
            }
        }
        public function exporterStockCSV(string $filename): void
        {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');

            $out = fopen('php://output', 'w');

            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['ID', 'Libelle', 'Prix', 'Quantite', 'Statut', 'Categorie'], ';');

            foreach ($this->getAllProduits() as $p) {
                fputcsv($out, [
                    $p->getId(),
                    $p->getLibelle(),
                    number_format($p->getPrix(), 2, '.', ''),
                    $p->getQuantite(),
                    $p->estEnAlerte() ? 'ALERTE STOCK' : 'EN STOCK',
                    $p->getCategorie() ?? '',
                ], ';');
            }
            fclose($out);
        }
        public function trouverUtilisateurParEmail(string $email): ?array
        {
            try {
                $st = $this->pdo->prepare(
                    'SELECT id, nom, prenom, email, mot_de_passe, role
                    FROM utilisateurs WHERE email = :email'
                );
                $st->execute(['email' => $email]);
                $ligne = $st->fetch();
                return $ligne === false ? null : $ligne;
            } catch (PDOException $e) {
                error_log('trouverUtilisateurParEmail : ' . $e->getMessage());
                return null;
            }
        }
        public function getCategories(): array
        {
            try {
                $sql = 'SELECT id, libelle FROM categories ORDER BY libelle';
                return $this->pdo->query($sql)->fetchAll();
            } catch (PDOException $e) {
                error_log('getCategories : ' . $e->getMessage());
                return [];
            }
        }
    }
?>