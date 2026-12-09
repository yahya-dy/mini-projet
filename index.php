<?php
    session_start();

    require __DIR__ . '/config/database.php';
    require __DIR__ . '/classes/Produit.php';
    require __DIR__ . '/classes/StockManager.php';

    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }

    $sm = new StockManager();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idProduit = (int) ($_POST['id_produit'] ?? 0);
        $delta = (int) ($_POST['delta'] ?? 0);

        if ($idProduit > 0 && in_array($delta, [-1, 1], true)) {
            $resultat = $sm->modifierQuantite($idProduit, $delta);
            $message = $resultat
                ? 'success'
                : 'error';
        } else {
            $message = 'error';
        }

        $url = 'index.php?' . http_build_query([
            'recherche' => $_GET['recherche'] ?? '',
            'categorie' => $_GET['categorie'] ?? '',
            'message' => $message
        ]);

        header('Location: ' . $url);
        exit;
    }
    $stats = $sm->getStatistiques();
    $recherche = trim($_GET['recherche'] ?? '');
    $categories = $sm->getCategories();
    $categorieId = isset($_GET['categorie'])
        && $_GET['categorie'] !== ''
        ? (int) $_GET['categorie']
        : null;
    $produits = $sm->getAllProduits($categorieId, $recherche);
?>
<?php require __DIR__ . '/templates/header.php'; ?>
    <h2>Tableau de bord</h2>
    <a href="export.php" class="btn-ajouter">
        Exporter le stock en CSV
    </a>
    <?php if ($_SESSION['user']['role'] === 'ADMIN'): ?>
        <a href="ajouter.php" class="btn-ajouter">
            + Ajouter un produit
        </a>
    <?php endif; ?>
    <?php if (isset($_GET['message'])): ?>

        <?php if ($_GET['message'] === 'success'): ?>

            <p class="succes">Quantité modifiée avec succès.</p>

        <?php elseif ($_GET['message'] === 'modifie'): ?>

            <p class="succes">Produit modifié avec succès.</p>

        <?php elseif ($_GET['message'] === 'supprime'): ?>

            <p class="succes">Produit supprimé avec succès.</p>
        
        <?php elseif ($_GET['message'] === 'ajoute'): ?>

            <p class="succes">Produit ajouté avec succès.</p>

        <?php else: ?>

            <p class="erreur">Impossible d'effectuer cette opération.</p>

        <?php endif; ?>

    <?php endif; ?>
    <section class="kpi-container">
        <div class="kpi-card">
            <h3>Valeur totale du stock</h3>
            <p>
                <?= number_format((float)$stats['valeur_totale'], 2, ',', ' ') ?> DH
            </p>
        </div>

        <div class="kpi-card">
            <h3>Nombre de références</h3>
            <p><?= (int)$stats['nb_references'] ?></p>
        </div>

        <div class="kpi-card">
            <h3>Produits en alerte</h3>
            <p><?= (int)$stats['nb_alertes'] ?></p>
        </div>
    </section>
    <form method="GET" action="index.php" class="form-recherche">
        <div>
            <label for="recherche">Rechercher un produit :</label>
            <input type="text" id="recherche" name="recherche" placeholder="Nom du produit..." value="<?= e($recherche) ?>"
            >
        </div>

        <div>
            <label for="categorie">Filtrer par catégorie :</label>

            <select name="categorie" id="categorie">
                <option value="">Toutes les catégories</option>

                <?php foreach ($categories as $categorie): ?>
                    <option
                        value="<?= (int)$categorie['id'] ?>"
                        <?= $categorieId === (int)$categorie['id'] ? 'selected' : '' ?>
                    >
                        <?= e($categorie['libelle']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <button type="submit">Rechercher</button>
        <a href="index.php">Réinitialiser</a>
    </form>

    <h2>Liste des produits</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Produit</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Seuil d'alerte</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produits as $p): ?>

                <tr class="<?= $p->estEnAlerte() ? 'alerte' : '' ?>">
                    <td><?= e($p->getId()) ?></td>
                    <td><?= e($p->getLibelle()) ?></td>
                    <td><?= e($p->getCategorie() ?? 'Sans catégorie') ?></td>
                    <td><?= number_format($p->getPrix(), 2, ',', ' ') ?> DH</td>
                    <td><?= e($p->getQuantite()) ?></td>
                    <td><?= e($p->getSeuilAlerte()) ?></td>
                    <td>
                        <?php if ($p->estEnAlerte()): ?>
                            <span class="erreur">Stock faible</span>
                        <?php else: ?>
                            <span class="succes">En stock</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form method="POST" action="index.php">
                            <input
                                type="hidden"
                                name="id_produit"
                                value="<?= (int)$p->getId() ?>"
                            >

                            <button type="submit" name="delta" value="1">+</button>
                            <button type="submit" name="delta" value="-1">-</button>
                        </form>

                        
                        <?php if ($_SESSION['user']['role'] === 'ADMIN'): ?>

                        <a href="modifier.php?id=<?= (int)$p->getId() ?>">Modifier</a>

                        <form method="POST" action="supprimer.php"
                            onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?');">
                            <input type="hidden" name="id_produit"
                                value="<?= (int)$p->getId() ?>">

                            <button type="submit" class="btn-supprimer">
                                    Supprimer
                            </button>
                        </form>
                        <?php endif; ?>

                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($produits)): ?>
                <tr>
                    <td colspan="8">Aucun produit trouvé.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
<?php require __DIR__ . '/templates/footer.php'; ?>
