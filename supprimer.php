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

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php');
        exit;
    }
    $id = filter_input(INPUT_POST, 'id_produit', FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        header('Location: index.php?message=erreur');
        exit;
    }

    $sm = new StockManager();

    if ($sm->supprimerProduit($id)) {
        header('Location: index.php?message=supprime');
        exit;
    }

    header('Location: index.php?message=erreur');
    exit;
?>