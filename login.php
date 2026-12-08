<?php
    session_start();

    require __DIR__ . '/config/database.php';
    require __DIR__ . '/classes/Produit.php';
    require __DIR__ . '/classes/StockManager.php';

    if (isset($_SESSION['user'])) {
        header('Location: index.php');
        exit;
    }

    $erreurs = [];
    $email = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';

        if ($email === '' || $motDePasse === '') {
            $erreurs[] = 'Veuillez remplir tous les champs.';
        }

        if (empty($erreurs)) {
            $sm = new StockManager();
            $ligne = $sm->trouverUtilisateurParEmail($email);

            if ($ligne !== null && password_verify($motDePasse, $ligne['mot_de_passe'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id'     => (int) $ligne['id'],
                    'nom'    => $ligne['nom'],
                    'prenom' => $ligne['prenom'],
                    'email'  => $ligne['email'],
                    'role'   => $ligne['role'],
                ];
                header('Location: index.php');
                exit;
            }
            $erreurs[] = 'Email ou mot de passe incorrect.';
        }
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Connexion - E-Stock Pro</title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body>
        <main style="max-width:380px;margin:60px auto;font-family:sans-serif;">
            <h1>Connexion</h1>

            <?php foreach ($erreurs as $erreur): ?>
                <p style="color:#b00020;"><?= e($erreur) ?></p>
            <?php endforeach; ?>

            <form method="POST" action="login.php">
                <p>
                    <label for="email">Email</label><br>
                    <input type="email" id="email" name="email"
                        value="<?= e($email) ?>" required>
                </p>
                <p>
                    <label for="mot_de_passe">Mot de passe</label><br>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" required>
                </p>
                <button type="submit">Se connecter</button>
            </form>
        </main>
    </body>
</html>
