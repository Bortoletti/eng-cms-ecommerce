<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Z-Cell - Loja de Celulares e Acessórios</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark zc-navbar">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="assets/img/logo-z-cell.svg" alt="Z-Cell" height="36" class="me-2">
      <span>Z-Cell</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link" href="produtos.php"><i class="fa-solid fa-mobile-screen-button"></i> Produtos</a></li>
        <li class="nav-item"><a class="nav-link" href="checkout.php"><i class="fa-solid fa-cart-shopping"></i> Checkout</a></li>
      </ul>
    </div>
  </div>
</nav>
<main class="py-4">
  <div class="container">
