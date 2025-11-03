<?php
    
    include '../model/connexion.php';
    $requete="TRUNCATE mouvements";
    $req=$pdo->query($requete);
    header("location:".$_SERVER['HTTP_REFERER']);