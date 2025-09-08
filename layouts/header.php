<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8" />
    <title>Genie_Tech | Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>

    <!-- Bootstrap & AdminLTE -->
    <link rel="stylesheet" href="../css/bootstrap.min.css"/>
    <link rel="stylesheet" href="../css/adminlte.css"/>
    
    <!-- ApexCharts (optionnel si tu veux des graphiques) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"/>
  </head>
  <body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
      <!-- Navbar -->
      <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
          </li>
          <li class="nav-item d-none d-md-inline-block">
            <a href="index.php" class="nav-link">Dashboard</a>
          </li>
          <li class="nav-item d-none d-md-inline-block">
            <a href="#" class="nav-link">Contact</a>
          </li>
        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto">
          <!-- Search -->
          <li class="nav-item">
            <a class="nav-link" data-widget="navbar-search" href="#">
              <i class="fas fa-search"></i>
            </a>
          </li>

          <!-- User Account -->
          <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
              <img src="../layouts/img.jpeg" class="user-image img-circle elevation-2" alt="User Image"/>
              <span class="d-none d-md-inline">Admin</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
              <!-- User image -->
              <li class="user-header bg-primary">
                <img src="../layouts/img.jpeg" class="img-circle elevation-2" alt="User Image"/>
                <p>
                  Admin Genie_Tech
                  <small>Membre depuis 2025</small>
                </p>
              </li>
              <!-- Menu Body -->
              <li class="user-body">
                <div class="row">
                  <div class="col-4 text-center"><a href="#">Clients</a></div>
                  <div class="col-4 text-center"><a href="#">Produits</a></div>
                  <div class="col-4 text-center"><a href="#">Commandes</a></div>
                </div>
              </li>
              <!-- Menu Footer-->
              <li class="user-footer">
                <a href="#" class="btn btn-default btn-flat">Profil</a>
                <a href="logout.php" class="btn btn-default btn-flat float-right">Déconnexion</a>
              </li>
            </ul>
          </li>
        </ul>
      </nav>
      <!-- /.navbar -->
