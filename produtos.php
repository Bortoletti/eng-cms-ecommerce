<?php include 'partials/header.php'; ?>
<?php include 'data/produtos.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3"><i class="fa-solid fa-mobile-screen-button"></i> Todos os produtos</h1>
  <a href="index.php" class="btn btn-sm btn-outline-light zc-btn-outline">
    <i class="fa-solid fa-arrow-left"></i> Voltar para Home
  </a>
</div>

<div class="row g-3">
  <?php foreach ($produtos as $produto): ?>
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="card h-100 zc-card-product">
        <img src="<?php echo $produto['imagem']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($produto['nome']); ?>">
        <div class="card-body d-flex flex-column">
          <span class="badge zc-badge-category mb-2"><?php echo htmlspecialchars($produto['categoria']); ?></span>
          <h5 class="card-title"><?php echo htmlspecialchars($produto['nome']); ?></h5>
          <p class="card-text small text-muted"><?php echo htmlspecialchars($produto['descricao_curta']); ?></p>
          <div class="mt-auto">
            <p class="h5 text-primary fw-bold">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
            <a href="produto.php?id=<?php echo $produto['id']; ?>" class="btn btn-sm zc-btn-primary w-100 mt-2">
              <i class="fa-solid fa-eye"></i> Ver detalhes
            </a>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include 'partials/footer.php'; ?>
