<?php
    session_start();

    require __DIR__ . '/config/database.php';
    require __DIR__ . '/classes/Produit.php';
    require __DIR__ . '/classes/StockManager.php';

    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }

    if ($_SESSION['user']['role'] !== 'ADMIN') {
        header('Location: index.php');
        exit;
    }
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

    if ($id <= 0) {
        header('Location: index.php');
        exit;
    }
    $sm = new StockManager();
    $produit = $sm->getProduitById($id);
    if ($produit === null) {
        header('Location: index.php');
        exit;
    }
    $categories = $sm->getCategories();
    $erreur = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $libelle = trim($_POST['libelle'] ?? '');
        $prix = $_POST['prix'] ?? '';
        $quantite = $_POST['quantite'] ?? '';
        $seuil = $_POST['seuil_alerte'] ?? '';
        $categorie = $_POST['categorie_id'] ?? '';

        $prixValide = filter_var($prix, FILTER_VALIDATE_FLOAT);
        $quantiteValide = filter_var($quantite, FILTER_VALIDATE_INT);
        $seuilValide = filter_var($seuil, FILTER_VALIDATE_INT);

        if (
            $libelle === '' ||
            $prixValide === false || $prixValide <= 0 ||
            $quantiteValide === false || $quantiteValide < 0 ||
            $seuilValide === false || $seuilValide < 0
        ) {
            $erreur = 'Veuillez vérifier les informations saisies.';} 
            else {
            $categorieId = null;

            if ($categorie !== '') {
                $categorieId = filter_var($categorie, FILTER_VALIDATE_INT);

                $idsCategories = array_map(
                    'intval',
                    array_column($categories, 'id')
                );

                if (
                    $categorieId === false ||
                    !in_array($categorieId, $idsCategories, true)
                ) {
                    $erreur = 'Catégorie invalide.';
                }
            }

            if ($erreur === '') {
                try {
                    $nouveauProduit = new Produit(
                        $id,
                        $libelle,
                        (float)$prix,
                        $quantiteValide,
                        $seuilValide,
                        null,
                        $categorieId
                    );

                    if ($sm->modifierProduit($nouveauProduit)) {
                        header('Location: index.php?message=modifie');
                        exit;
                    }

                    $erreur = 'Impossible de modifier le produit.';

                }  catch (InvalidArgumentException $e) {
                    $erreur = $e->getMessage();
                }
            }
        }
    }

?>

<?php require __DIR__ . '/templates/header.php'; ?>

<h2>Modifier un produit</h2>
<?php if ($erreur !== ''): ?>
    <p class="erreur"><?= e($erreur) ?></p>
<?php endif; ?>

<form method="POST" action="modifier.php?id=<?= $id ?>">
    <div>
        <label for="libelle">Nom du produit :</label>
        <input type="text" id="libelle" name="libelle" value="<?= e($produit->getLibelle()) ?>" required >
    </div>

    <div>
        <label for="prix">Prix (DH) :</label>
        <input
            type="number"
            id="prix"
            name="prix"
            step="0.01"
            min="0.01"
            value="<?= e($produit->getPrix()) ?>"
            required
        >
    </div>

    <div>
        <label for="quantite">Quantité :</label>
        <input
            type="number"
            id="quantite"
            name="quantite"
            min="0"
            value="<?= e($produit->getQuantite()) ?>"
            required
        >
    </div>

    <div>
        <label for="seuil_alerte">Seuil d'alerte :</label>
        <input
            type="number"
            id="seuil_alerte"
            name="seuil_alerte"
            min="0"
            value="<?= e($produit->getSeuilAlerte()) ?>"
            required
        >
    </div>

    <div>
        <label for="categorie_id">Catégorie :</label>

        <select name="categorie_id" id="categorie_id">
            <option value="">Sans catégorie</option>

            <?php foreach ($categories as $categorie): ?>
                <option
                    value="<?= (int)$categorie['id'] ?>"
                    <?= $produit->getCategorieId() === (int)$categorie['id']
                        ? 'selected' : '' ?>
                >
                    <?= e($categorie['libelle']) ?>
                </option>
            <?php endforeach; ?>

        </select>
    </div>

    <button type="submit">Enregistrer les modifications</button>

    <a href="index.php">Annuler</a>

</form>

<?php require __DIR__ . '/templates/footer.php'; ?>
