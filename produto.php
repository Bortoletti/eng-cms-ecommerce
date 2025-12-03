<?php include 'partials/header.php'; ?>
<?php include 'data/produtos.php'; ?>

<?php
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!isset($produtos[$id])) {
    echo '<div class="alert alert-warning">Produto não encontrado.</div>';
    include 'partials/footer.php';
    exit;
}
$produto = $produtos[$id];
?>

<div class="row">
  <div class="col-md-6 mb-3">
    <img src="<?php echo $produto['imagem']; ?>" class="img-fluid rounded shadow-sm" alt="<?php echo htmlspecialchars($produto['nome']); ?>">
  </div>
  <div class="col-md-6">
    <h1 class="h3 mb-1"><?php echo htmlspecialchars($produto['nome']); ?></h1>
    <span class="badge zc-badge-category mb-2"><?php echo htmlspecialchars($produto['categoria']); ?></span>
    <p class="lead">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
    <p><?php echo nl2br(htmlspecialchars($produto['descricao'])); ?></p>
    <form method="post" action="checkout.php" class="mt-3">
      <input type="hidden" name="produto_id" value="<?php echo $produto['id']; ?>">
      <div class="mb-3">
        <label for="quantidade" class="form-label">Quantidade</label>
        <input type="number" name="quantidade" id="quantidade" class="form-control" value="1" min="1">
      </div>
      <button type="submit" class="btn zc-btn-primary btn-lg">
        <i class="fa-solid fa-cart-plus"></i> Comprar agora
      </button>
    </form>
    <a href="produtos.php" class="btn btn-link mt-3"><i class="fa-solid fa-arrow-left"></i> Voltar para produtos</a>
  </div>
</div>

<?php include 'partials/footer.php'; ?>
