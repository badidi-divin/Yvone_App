<?php
    
    include '../model/connexion.php';
    if (isset($_GET['id'])) {
        $id=$_GET['id'];
        $requete="DELETE FROM mouvements WHERE id='$id'";
        $req=$pdo->query($requete);
        header("location:".$_SERVER['HTTP_REFERER']);
    }