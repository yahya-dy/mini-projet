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

    $sm = new StockManager();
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
            $erreur = 'Veuillez vérifier les informations saisies.';
        } else {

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
                        null,
                        $libelle,
                        (float)$prix,
                        $quantiteValide,
                        $seuilValide,
                        null,
                        $categorieId
                    );

                    if ($sm->ajouterProduit($nouveauProduit)) {
                        header('Location: index.php?message=ajoute');
                        exit;
                    }

                    $erreur = 'Impossible d\'ajouter le produit.';

                } catch (InvalidArgumentException $e) {
                    $erreur = $e->getMessage();
                }
            }
        }
    }
?>

<?php require __DIR__ . '/templates/header.php'; ?>

    <h2>Ajouter un produit</h2>

    <?php if ($erreur !== ''): ?>
        <p class="erreur"><?= e($erreur) ?></p>
    <?php endif; ?>

    <form method="POST" action="ajouter.php">

        <label>Libellé :</label>
        <input type="text" name="libelle" required
            value="<?= e($_POST['libelle'] ?? '') ?>">

        <label>Prix :</label>
        <input type="number" name="prix" step="0.01" min="0.01" required
            value="<?= e($_POST['prix'] ?? '') ?>">

        <label>Quantité :</label>
        <input type="number" name="quantite" min="0" required
            value="<?= e($_POST['quantite'] ?? '') ?>">

        <label>Seuil d'alerte :</label>
        <input type="number" name="seuil_alerte" min="0" required
            value="<?= e($_POST['seuil_alerte'] ?? '5') ?>">

        <label>Catégorie :</label>
        <select name="categorie_id">
            <option value="">Sans catégorie</option>

            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int)$cat['id'] ?>"
                    <?= (($_POST['categorie_id'] ?? '') == $cat['id'])
                        ? 'selected' : '' ?>>
                    <?= e($cat['libelle']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <button type="submit">Ajouter le produit</button>

    </form>

<?php require __DIR__ . '/templates/footer.php'; ?>
