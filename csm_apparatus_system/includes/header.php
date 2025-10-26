<?php
// includes/header.php
require_once __DIR__ . '/db.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>CSM Borrowing System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold text-white" href="dashboard.php">
      <i class="bi bi-building"></i> CSM Borrowing
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <?php if (isset($_SESSION['user_id'])): ?>
          
          <?php if($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'assistant'): ?>
            <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="bi bi-house"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="manage_inventory.php"><i class="bi bi-box-seam"></i> Inventory</a></li>
            <li class="nav-item"><a class="nav-link" href="transactions.php"><i class="bi bi-journal-text"></i> Transactions</a></li>
            <li class="nav-item"><a class="nav-link" href="penalties.php"><i class="bi bi-exclamation-circle"></i> Penalties</a></li>
          <?php endif; ?>

          <?php if($_SESSION['role'] === 'student'): ?>
            <li class="nav-item"><a class="nav-link" href="borrow_request.php"><i class="bi bi-pencil-square"></i> Borrow Request</a></li>
             <li class="nav-item"><a class="nav-link" href="student_penalties.php"><i class="bi bi-exclamation-circle"></i> My Penalties</a></li>
        <?php endif; ?>


          <?php if($_SESSION['role'] === 'faculty'): ?>
            <li class="nav-item"><a class="nav-link" href="view_requests.php"><i class="bi bi-check-circle"></i> Approvals</a></li>
          <?php endif; ?>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white fw-semibold" href="#" id="userMenu" role="button" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle"></i>
              <?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'User'); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            </ul>
          </li>

        <?php else: ?>
          <li class="nav-item"><a class="nav-link text-white" href="index.php"><i class="bi bi-box-arrow-in-right"></i> Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>    
</nav>

<main class="container my-4">
