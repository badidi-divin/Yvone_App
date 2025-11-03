<?php

    include '../model/connexion.php';
    session_start();
    try {
        if (isset($_POST['envoie'])) {
            $username = htmlspecialchars($_POST['username']);
            $mdp = $_POST['password'];
    
            // Vérification si l'objet $pdo est bien défini avant d'exécuter la requête
            if (!isset($pdo)) {
                throw new Exception("Erreur de connexion à la base de données.");
            }
    
            $requete = "SELECT * FROM user WHERE username=:username AND mdp=:mdp";
            $req = $pdo->prepare($requete);
            $req->execute(['username' => $username, 'mdp' => $mdp]);
            $userexiste = $req->rowCount();
    
            if ($userexiste == 1) {
                $nomutilisateur = $req->fetch();
                $_SESSION['username'] = $nomutilisateur['username'];
                $_SESSION['role'] = $nomutilisateur['role'];
                header("Location: tableau_de_bord.php");
                exit(); // Éviter l'exécution inutile après la redirection
            } else {
                $erreur = "Données Incorrectes !!!";
            }
        }
    } catch (Exception $e) {
        echo "Vous avez commis une erreur : " . $e->getMessage();
        echo '<br><a href="login.php">Cliquez ici pour réessayer</a>';
    }
    
    
    if (isset($_GET['id'])) {
        $id=$_GET['id'];
        $requete="DELETE FROM user WHERE id='$id'";
        $req=$pdo->query($requete);
        header("Location: " . $_SERVER['HTTP_REFERER']);
    }