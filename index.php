<?php include 'partials/header.php'; ?>
<?php include 'data/produtos.php'; ?>

<div class="row mb-4 align-items-center">
  <div class="col-md-7">
    <h1 class="display-5 fw-bold zc-title">Bem-vindo à Z-Cell</h1>
    <p class="lead">A sua loja virtual de celulares e acessórios com as melhores ofertas, envio rápido e suporte especializado.</p>
    <a href="produtos.php" class="btn zc-btn-primary btn-lg me-2">
      <i class="fa-solid fa-mobile-screen-button"></i> Ver produtos
    </a>
    <a href="#destaques" class="btn btn-outline-light btn-lg zc-btn-outline">
      <i class="fa-solid fa-bolt"></i> Ofertas em destaque
    </a>
  </div>
  <div class="col-md-5 text-center">
    <i class="fa-solid fa-mobile-screen-button zc-hero-icon"></i>
  </div>
</div>

<hr>

<section id="destaques" class="mt-4">
  <h2 class="h3 mb-3"><i class="fa-solid fa-star text-warning"></i> Destaques</h2>
  <div class="row g-3">
    <?php foreach ($produtos as $produto): ?>
      <div class="col-12 col-sm-6 col-lg-3">
        <div class="card h-100 zc-card-product">
          <img src="<?php echo $produto['imagem']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($produto['nome']); ?>">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?php echo htmlspecialchars($produto['nome']); ?></h5>
            <p class="card-text small text-muted"><?php echo htmlspecialchars($produto['descricao_curta']); ?></p>
            <div class="mt-auto">
              <p class="h5 text-primary fw-bold">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
              <a href="produto.php?id=<?php echo $produto['id']; ?>" class="btn zc-btn-primary w-100 mt-2">
                <i class="fa-solid fa-eye"></i> Ver detalhes
              </a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
