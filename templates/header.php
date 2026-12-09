
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>E-Stock Pro</title>
        <link rel="stylesheet" href="/mini-projet/assets/css/style.css">    </head>
    <body>
        <header>
            <h1>E-Stock Pro</h1>
            <nav>
                <a href="index.php">Tableau de bord</a>

                <?php if ($_SESSION['user']['role'] === 'ADMIN'): ?>
                    <a href="ajouter.php">Ajouter un produit</a>
                <?php endif; ?>

                <a href="export.php">Exporter CSV</a>
                <a href="logout.php">Déconnexion</a>
            </nav>

            <div class="user-info">
                Bienvenue,
                <strong>
                    <?= e($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?>
                </strong>

                <span>
                    (<?= e($_SESSION['user']['role']) ?>)
                </span>
            </div>
        </header>

        <main class="container">