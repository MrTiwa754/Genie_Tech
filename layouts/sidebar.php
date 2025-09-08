<?php
// session_start();
$role = $_SESSION['role'] ?? '';
?>

<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <div class="sidebar-brand">
    <a href="./index.html" class="brand-link">
      <!-- <img src="../../dist/assets/img/img.jpeg" alt="AdminLTE Logo" class="brand-image opacity-75 shadow" /> -->
      <span class="brand-text fw-light animated-brand">ZANZIBAR</span>
      <style>
        .animated-brand {
          display: inline-block;
          font-weight: 300;
          color: #0d6efd;
          animation: glow 2s ease-in-out infinite;
        }
        @keyframes glow {
          0% { text-shadow: 0 0 2px #0d6efd; }
          50% { text-shadow: 0 0 10px #0d6efd, 0 0 20px #0d6efd; }
          100% { text-shadow: 0 0 2px #0d6efd; }
        }
      </style>
    </a>
  </div>

  <div class="sidebar-wrapper">
    <nav class="mt-2">
      <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">

        <!-- <li class="nav-item menu-open">
          <a href="#" class="nav-link active">
            <i class="nav-icon bi bi-speedometer"></i>
            <p>
              Dashboard
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
 </li> -->
<?php if ($role === 'admin'): ?>
    <li class="nav-item"><a href="../caissier/commandes_a_encaisser.php" class="nav-link fw-bold"><i class="nav-icon bi bi-receipt me-2"></i>Commandes à encaisser</a></li>
    <li class="nav-item"><a href="../commandes" class="nav-link fw-bold"><i class="nav-icon bi bi-basket me-2"></i>Commandes</a></li>
    <li class="nav-item"><a href="../livraisons" class="nav-link fw-bold"><i class="nav-icon bi bi-truck me-2"></i>Livraisons</a></li>
    <!-- <li class="nav-item"><a href="../plats" class="nav-link fw-bold"><i class="nav-icon bi bi-egg-fried me-2"></i>Plats / Menus</a></li> -->
    <li class="nav-item"><a href="../utilisateurs" class="nav-link fw-bold"><i class="nav-icon bi bi-person-badge me-2"></i>Utilisateurs</a></li>
    <li class="nav-item"><a href="../commandes/ajouter_sur_place.php" class="nav-link fw-bold"><i class="nav-icon bi bi-plus-circle me-2"></i>Commande sur place</a></li>
    <li class="nav-item"><a href="../commandes/notifications.php" class="nav-link fw-bold"><i class="nav-icon bi bi-bell me-2"></i>Commandes prêtes</a></li>
    <li class="nav-item"><a href="../livraisons/commandes_a_livrer.php" class="nav-link fw-bold"><i class="nav-icon bi bi-truck me-2"></i>Commandes à livrer</a></li>
    <li class="nav-item"><a href="../livraisons/historique_livraisons.php" class="nav-link fw-bold"><i class="nav-icon bi bi-clock-history me-2"></i>Historique livraisons</a></li>
    <li class="nav-item"><a href="../commandes/gestion_stock.php" class="nav-link fw-bold"><i class="nav-icon bi bi-box-seam me-2"></i>Gestion des Stocks</a></li>
    <li class="nav-item"><a href="../utilisateurs/mon_profil.php" class="nav-link fw-bold"><i class="nav-icon bi bi-person-circle me-2"></i>Mon Profil</a></li>
    <li class="nav-item"><a href="../reservations/liste_reservations.php" class="nav-link fw-bold"><i class="nav-icon bi bi-calendar-check me-2"></i>Listes des Réservations</a></li>
    <!-- Nouveau lien Bordereau Hebdomadaire -->
    <li class="nav-item"><a href="../rapports/rapport_hebdo.php" class="nav-link fw-bold"><i class="nav-icon bi bi-file-earmark-text me-2"></i>Bordereau Hebdomadaire</a></li>

<?php elseif ($role === 'serveur'): ?>
    <li class="nav-item"><a href="../commandes/liste_commandes.php" class="nav-link fw-bold"><i class="nav-icon bi bi-list-ul me-2"></i>Commandes en ligne</a></li>
    <li class="nav-item"><a href="../plats" class="nav-link fw-bold"><i class="nav-icon bi bi-egg-fried me-2"></i>Plats / Menus</a></li>
    <li class="nav-item"><a href="../commandes/ajouter_sur_place.php" class="nav-link fw-bold"><i class="nav-icon bi bi-plus-circle me-2"></i>Commande sur place</a></li>
    <li class="nav-item"><a href="../commandes/notifications.php" class="nav-link fw-bold"><i class="nav-icon bi bi-bell me-2"></i>Commandes prêtes</a></li>
    <li class="nav-item"><a href="../utilisateurs/mon_profil.php" class="nav-link fw-bold"><i class="nav-icon bi bi-person-circle me-2"></i>Mon Profil</a></li>
    <li class="nav-item"><a href="../commandes" class="nav-link fw-bold"><i class="nav-icon bi bi-basket me-2"></i>Facture</a></li>
    <li class="nav-item"><a href="../reservations/liste_reservations.php" class="nav-link fw-bold"><i class="nav-icon bi bi-calendar-check me-2"></i>Listes des Réservations</a></li>

<?php elseif ($role === 'livreur'): ?>
    <li class="nav-item"><a href="../livraisons/commandes_a_livrer.php" class="nav-link fw-bold"><i class="nav-icon bi bi-truck me-2"></i>Commandes à livrer</a></li>
    <li class="nav-item"><a href="../livraisons/historique_livraisons.php" class="nav-link fw-bold"><i class="nav-icon bi bi-clock-history me-2"></i>Historique livraisons</a></li>
    <li class="nav-item"><a href="../utilisateurs/mon_profil.php" class="nav-link fw-bold"><i class="nav-icon bi bi-person-circle me-2"></i>Mon Profil</a></li>

<?php elseif ($role === 'cuisinier'): ?>
    <li class="nav-item"><a href="../plats" class="nav-link fw-bold"><i class="nav-icon bi bi-egg-fried me-2"></i>Plats / Menus</a></li>
    <li class="nav-item"><a href="../commandes/en_attente.php" class="nav-link fw-bold"><i class="nav-icon bi bi-clock-history me-2"></i>Commandes en attente</a></li>
    <li class="nav-item"><a href="../commandes/gestion_stock.php" class="nav-link fw-bold"><i class="nav-icon bi bi-box-seam me-2"></i>Gestion des Stocks</a></li>
    <li class="nav-item"><a href="../utilisateurs/mon_profil.php" class="nav-link fw-bold"><i class="nav-icon bi bi-person-circle me-2"></i>Mon Profil</a></li>

<?php elseif ($role === 'caissier'): ?>
    <li class="nav-item"><a href="../caissier/index.php" class="nav-link fw-bold"><i class="nav-icon bi bi-cash-stack me-2"></i>Accueil Caissier</a></li>
    <li class="nav-item"><a href="../caissier/commandes_a_encaisser.php" class="nav-link fw-bold"><i class="nav-icon bi bi-receipt me-2"></i>Commandes à encaisser</a></li>
    <li class="nav-item"><a href="../caissier/historique.php" class="nav-link fw-bold"><i class="nav-icon bi bi-archive me-2"></i>Historique paiements</a></li>
    <li class="nav-item"><a href="../utilisateurs/mon_profil.php" class="nav-link fw-bold"><i class="nav-icon bi bi-person-circle me-2"></i>Mon Profil</a></li>
    <!-- Nouveau lien Bordereau Hebdomadaire pour caissier -->
    <li class="nav-item"><a href="../rapports/rapport_hebdo.php" class="nav-link fw-bold"><i class="nav-icon bi bi-file-earmark-text me-2"></i>Bordereau Hebdomadaire</a></li>
<?php endif; ?>

<!-- Liens communs à tous -->
<li class="nav-item"><a href="../logout.php" class="nav-link"><i class="nav-icon bi bi-box-arrow-right"></i><p>Déconnexion</p></a></li>
</ul>
</nav>
</div>
</aside>