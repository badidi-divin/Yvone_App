<?php
  $current_page = basename($_SERVER['PHP_SELF']);
  
?>
<nav class="col-md-2 d-none d-md-block sidebar-dark sidebar py-4">
  <div class="position-sticky">

    <!-- Logo application -->
    <div class="text-center mb-4">
      <img src="logo.png" alt="Logo" class="img-fluid rounded-circle" style="width: 80px; height: 80px;">
      <div class="text-white mt-2 fw-bold" style="font-size: 14px;">Gestion de Finance</div>
    </div>

    <ul class="nav flex-column px-2">
      <li class="nav-item mb-2">
        <a class="nav-link <?= ($current_page == 'tableau_de_bord.php') ? 'active' : '' ?>" href="tableau_de_bord.php">
          <i class="bi bi-speedometer2"></i> Tableau de bord
        </a>
      </li>
      <li class="nav-item mb-2">
        <a class="nav-link <?= ($current_page == 'service.php') ? 'active' : '' ?>" href="service.php">
          <i class="bi bi-tools"></i> Service
        </a>
      </li>
      <li class="nav-item mb-2">
        <a class="nav-link <?= ($current_page == 'client.php') ? 'active' : '' ?>" href="client.php">
          <i class="bi bi-people-fill"></i> Demandeur
        </a>
      </li>
      <li class="nav-item mb-2">
        <a class="nav-link <?= ($current_page == 'entrees.php') ? 'active' : '' ?>" href="entrees.php">
          <i class="bi bi-cash-coin"></i> Recettes
        </a>
      </li>
      <li class="nav-item mb-2">
        <a class="nav-link <?= ($current_page == 'sorties.php') ? 'active' : '' ?>" href="sorties.php">
          <i class="bi bi-wallet2"></i> Dépenses
        </a>
      </li>

      <?php if ($_SESSION['role'] == 'Administrateur') { ?>
      <li class="nav-item mb-2">
        <a class="nav-link <?= ($current_page == 'utilisateurs.php') ? 'active' : '' ?>" href="utilisateurs.php">
          <i class="bi bi-person-gear"></i> Utilisateurs
        </a>
      </li>
      <?php } ?>

      <li class="nav-item mt-4">
        <a class="nav-link text-danger" href="logout.php">
          <i class="bi bi-box-arrow-right"></i> Déconnexion
        </a>
      </li>
    </ul>
  </div>
</nav>
