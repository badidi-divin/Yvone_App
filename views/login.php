<?php require_once('../controllers/userController.php');  ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Connexion</title>
  <!-- Bootstrap 5.3 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Icônes Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to right, #007bff, #28a745, #ffc107); /* Bleu, Vert, Jaune */
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-card {
      background-color: #ffffffee;
      padding: 2rem;
      border-radius: 1rem;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.25);
      width: 100%;
      max-width: 400px;
    }

    .login-card h3 {
      color: #007bff;
      margin-bottom: 1.5rem;
      text-align: center;
    }

    .form-control:focus {
      border-color: #28a745;
      box-shadow: 0 0 0 0.25rem rgba(40, 167, 69, 0.25);
    }

    .btn-primary {
      background-color: #ffc107;
      border-color: #ffc107;
      color: #000;
    }

    .btn-primary:hover {
      background-color: #e0a800;
      border-color: #d39e00;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <h3><i class="bi bi-lock-fill"></i> Connexion</h3>
    <div align="center">
        <img src="logo.png" alt="" width="100px" height="100px">
    </div>  
    <form method="POST" action="">
        <?php 
                if (isset($erreur)) {?>
                   <div class="alert alert-danger">
                        <?php echo $erreur; ?>
                   </div> 
              <?php  }
        ?>
      <div class="mb-3">
        <label for="username" class="form-label">Nom d'utilisateur</label>
        <input type="text" class="form-control" name="username" placeholder="Entrez votre nom d'utilisateur" required>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Mot de passe</label>
        <input type="password" class="form-control" name="password" placeholder="Entrez votre mot de passe" required>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-primary" name="envoie">Se connecter</button>
      </div>
    </form>
  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
