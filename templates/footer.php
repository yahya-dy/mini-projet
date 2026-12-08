<?php 
    require __DIR__ . '/classes/Personne.php';
    require __DIR__ . '/classes/Utilisateur.php';

    $u = new Utilisateur('Alami', 'Sara', 'sara@test.ma', 'password123', 'ADMIN');
    echo $u->getPrenom() . ' ' . $u->getNom() . ' - ' . $u->getRole() . '<br>';
    echo $u->getMotDePasse();
?>