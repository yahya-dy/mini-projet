<?php
require __DIR__ . '/config/database.php';
require __DIR__ . '/classes/Produit.php';
require __DIR__ . '/classes/StockManager.php';

$sm = new StockManager();
$u = $sm->trouverUtilisateurParEmail('admin@estock.ma');
echo $u ? $u['prenom'] . ' ' . $u['nom'] . ' - ' . $u['role'] : 'introuvable';
echo '<br>';
echo password_verify('password', $u['mot_de_passe']) ? 'Mot de passe OK' : 'Mot de passe faux';