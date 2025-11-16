<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Carrinho de Compras</h1>
        <p>Revise seus itens antes de finalizar a compra</p>
    </div>
</section>

<!-- Cart Section -->
<section class="cart-section">
    <div class="container">
        <?php if (!empty($itens)): ?>
            <div class="row">
                <!-- Cart Items -->
                <div class="col-md-8 mb-4">
                    <div class="cart-items">
                        <?php foreach ($itens as $item): ?>
                            <div class="cart-item" data-produto-id="<?php echo $item['produto']->id; ?>">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <div class="cart-item-image">
                                            <?php if (!empty($item['produto']->imagem)): ?>
                                                <img src="<?php echo BASEURL . '/' . $item['produto']->imagem; ?>" alt="<?php echo htmlspecialchars($item['produto']->nome); ?>">
                                            <?php else: ?>
                                                <img src="<?php echo BASEURL; ?>/public/img/produto-placeholder.jpg" alt="<?php echo htmlspecialchars($item['produto']->nome); ?>">
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <h5 class="cart-item-name"><?php echo htmlspecialchars($item['produto']->nome); ?></h5>
                                        <p class="cart-item-price">R$ <?php echo number_format($item['produto']->preco, 2, ',', '.'); ?></p>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="quantity-selector">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary btn-sm" type="button" onclick="atualizarQuantidade(<?php echo $item['produto']->id; ?>, <?php echo $item['quantidade'] - 1; ?>)">-</button>
                                                </div>
                                                <input type="number" class="form-control form-control-sm text-center" value="<?php echo $item['quantidade']; ?>" min="1" readonly>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary btn-sm" type="button" onclick="atualizarQuantidade(<?php echo $item['produto']->id; ?>, <?php echo $item['quantidade'] + 1; ?>)">+</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <p class="cart-item-subtotal">R$ <?php echo number_format($item['subtotal'], 2, ',', '.'); ?></p>
                                    </div>
                                    <div class="col-md-1">
                                        <button class="btn btn-link text-danger" onclick="removerDoCarrinho(<?php echo $item['produto']->id; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="cart-actions mt-3">
                        <a href="<?php echo BASEURL; ?>/joias/catalogo" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Continuar Comprando
                        </a>
                        <button class="btn btn-outline-danger" onclick="limparCarrinho()">
                            <i class="fas fa-trash"></i> Limpar Carrinho
                        </button>
                    </div>
                </div>
                
                <!-- Cart Summary -->
                <div class="col-md-4 mb-4">
                    <div class="cart-summary">
                        <h4>Resumo do Pedido</h4>
                        <div class="summary-line">
                            <span>Subtotal:</span>
                            <span>R$ <?php echo number_format($total, 2, ',', '.'); ?></span>
                        </div>
                        <div class="summary-line">
                            <span>Frete:</span>
                            <span>A calcular</span>
                        </div>
                        <hr>
                        <div class="summary-total">
                            <span>Total:</span>
                            <span>R$ <?php echo number_format($total, 2, ',', '.'); ?></span>
                        </div>
                        
                        <button class="btn btn-primary btn-block btn-lg mt-3">
                            Finalizar Compra
                        </button>
                        
                        <div class="payment-methods mt-3">
                            <p class="text-center"><small>Formas de pagamento:</small></p>
                            <div class="text-center">
                                <i class="fab fa-cc-visa fa-2x"></i>
                                <i class="fab fa-cc-mastercard fa-2x"></i>
                                <i class="fab fa-cc-amex fa-2x"></i>
                                <i class="fas fa-barcode fa-2x"></i>
                            </div>
                        </div>
                        
                        <div class="security-badge mt-3 text-center">
                            <i class="fas fa-lock"></i> Compra 100% Segura
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-cart text-center">
                <i class="fas fa-shopping-bag fa-5x mb-4"></i>
                <h3>Seu carrinho está vazio</h3>
                <p>Adicione produtos ao carrinho para continuar comprando</p>
                <a href="<?php echo BASEURL; ?>/joias/catalogo" class="btn btn-primary btn-lg mt-3">
                    Ver Catálogo
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
