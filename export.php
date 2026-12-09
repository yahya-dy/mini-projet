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

    $nomFichier = 'stock_' . date('Y-m-d') . '.csv';

    $sm->exporterStockCSV($nomFichier);

    exit;
?>