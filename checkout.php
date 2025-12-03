<?php include 'partials/header.php'; ?>
<?php include 'data/produtos.php'; ?>

<?php
$produtoSelecionado = null;
$quantidade = 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['produto_id'])) {
    $id = (int) $_POST['produto_id'];
    if (isset($produtos[$id])) {
        $produtoSelecionado = $produtos[$id];
        $quantidade = max(1, (int) ($_POST['quantidade'] ?? 1));
    }
}
?>

<div class="row g-4">
  <div class="col-md-7">
    <h1 class="h3 mb-3"><i class="fa-solid fa-credit-card"></i> Checkout</h1>
    <form>
      <h5 class="mb-2">Dados pessoais</h5>
      <div class="row g-2 mb-3">
        <div class="col-md-6">
          <label class="form-label">Nome completo</label>
          <input type="text" class="form-control" placeholder="Seu nome">
        </div>
        <div class="col-md-6">
          <label class="form-label">E-mail</label>
          <input type="email" class="form-control" placeholder="voce@exemplo.com">
        </div>
      </div>
      <div class="row g-2 mb-3">
        <div class="col-md-6">
          <label class="form-label">Telefone / WhatsApp</label>
          <input type="text" class="form-control" placeholder="(11) 99999-9999">
        </div>
        <div class="col-md-6">
          <label class="form-label">CPF</label>
          <input type="text" class="form-control" placeholder="000.000.000-00">
        </div>
      </div>

      <h5 class="mb-2">Endereço de entrega</h5>
      <div class="mb-3">
        <label class="form-label">Endereço</label>
        <input type="text" class="form-control" placeholder="Rua, número, complemento">
      </div>
      <div class="row g-2 mb-3">
        <div class="col-md-4">
          <label class="form-label">Bairro</label>
          <input type="text" class="form-control">
        </div>
        <div class="col-md-4">
          <label class="form-label">Cidade</label>
          <input type="text" class="form-control">
        </div>
        <div class="col-md-4">
          <label class="form-label">CEP</label>
          <input type="text" class="form-control" placeholder="00000-000">
        </div>
      </div>

      <h5 class="mb-2">Pagamento</h5>
      <div class="mb-3">
        <select class="form-select">
          <option>Cartão de crédito</option>
          <option>Boleto bancário</option>
          <option>Pix</option>
        </select>
      </div>
      <button type="submit" class="btn zc-btn-primary btn-lg w-100">
        <i class="fa-solid fa-lock"></i> Finalizar pedido
      </button>
      <p class="small text-muted mt-2">* Este é um checkout demonstrativo. Integre aqui com o gateway de pagamento da sua preferência.</p>
    </form>
  </div>

  <div class="col-md-5">
    <h2 class="h5 mb-3"><i class="fa-solid fa-cart-shopping"></i> Resumo do pedido</h2>
    <?php if ($produtoSelecionado): ?>
      <?php
        $subtotal = $produtoSelecionado['preco'] * $quantidade;
        $frete = 29.90;
        $total = $subtotal + $frete;
      ?>
      <div class="card zc-card-summary mb-3">
        <div class="card-body">
          <div class="d-flex align-items-center mb-2">
            <img src="<?php echo $produtoSelecionado['imagem']; ?>" alt="<?php echo htmlspecialchars($produtoSelecionado['nome']); ?>" class="me-3 rounded" style="width: 64px; height: 64px; object-fit: cover;">
            <div>
              <strong><?php echo htmlspecialchars($produtoSelecionado['nome']); ?></strong><br>
              <span class="small text-muted">Qtd: <?php echo $quantidade; ?></span>
            </div>
          </div>
          <hr>
          <div class="d-flex justify-content-between">
            <span>Subtotal</span>
            <span>R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></span>
          </div>
          <div class="d-flex justify-content-between">
            <span>Frete</span>
            <span>R$ <?php echo number_format($frete, 2, ',', '.'); ?></span>
          </div>
          <div class="d-flex justify-content-between fw-bold mt-2">
            <span>Total</span>
            <span>R$ <?php echo number_format($total, 2, ',', '.'); ?></span>
          </div>
        </div>
      </div>
    <?php else: ?>
      <div class="alert alert-info">Nenhum produto selecionado. Volte para a vitrine e escolha um produto para comprar.</div>
    <?php endif; ?>

    <a href="produtos.php" class="btn btn-outline-light zc-btn-outline w-100">
      <i class="fa-solid fa-arrow-left"></i> Voltar para produtos
    </a>
  </div>
</div>

<?php include 'partials/footer.php'; ?>
