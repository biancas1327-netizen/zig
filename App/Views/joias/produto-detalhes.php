<!-- Page Header -->
<section class="page-header-small">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo BASEURL; ?>/joias">Início</a></li>
                <li class="breadcrumb-item"><a href="<?php echo BASEURL; ?>/joias/catalogo">Catálogo</a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($produtoDetalhes->nome); ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- Product Details Section -->
<section class="product-details-section">
    <div class="container">
        <div class="row">
            <!-- Product Image -->
            <div class="col-md-6 mb-4">
                <div class="product-image-large">
                    <?php if (!empty($produtoDetalhes->imagem)): ?>
                        <img src="<?php echo BASEURL . '/' . $produtoDetalhes->imagem; ?>" alt="<?php echo htmlspecialchars($produtoDetalhes->nome); ?>" class="img-fluid">
                    <?php else: ?>
                        <img src="<?php echo BASEURL; ?>/public/img/produto-placeholder.jpg" alt="<?php echo htmlspecialchars($produtoDetalhes->nome); ?>" class="img-fluid">
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Product Info -->
            <div class="col-md-6 mb-4">
                <div class="product-details-info">
                    <h1 class="product-title"><?php echo htmlspecialchars($produtoDetalhes->nome); ?></h1>
                    
                    <div class="product-rating mb-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <span class="rating-text">(5.0)</span>
                    </div>
                    
                    <div class="product-price-large mb-4">
                        R$ <?php echo number_format($produtoDetalhes->preco, 2, ',', '.'); ?>
                    </div>
                    
                    <?php if (!empty($produtoDetalhes->descricao)): ?>
                        <div class="product-description mb-4">
                            <h5>Descrição</h5>
                            <p><?php echo nl2br(htmlspecialchars($produtoDetalhes->descricao)); ?></p>
                        </div>
                    <?php endif; ?>
                    
                    <div class="product-features mb-4">
                        <h5>Características</h5>
                        <ul>
                            <li><i class="fas fa-check"></i> Prata 925 Autêntica</li>
                            <li><i class="fas fa-check"></i> Garantia de 1 ano</li>
                            <li><i class="fas fa-check"></i> Embalagem Premium</li>
                            <li><i class="fas fa-check"></i> Certificado de Autenticidade</li>
                        </ul>
                    </div>
                    
                    <div class="product-actions">
                        <div class="quantity-selector mb-3">
                            <label>Quantidade:</label>
                            <div class="input-group" style="max-width: 150px;">
                                <div class="input-group-prepend">
                                    <button class="btn btn-outline-secondary" type="button" onclick="decrementarQuantidade()">-</button>
                                </div>
                                <input type="number" class="form-control text-center" id="quantidade" value="1" min="1">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" onclick="incrementarQuantidade()">+</button>
                                </div>
                            </div>
                        </div>
                        
                        <button class="btn btn-primary btn-lg btn-block mb-2" onclick="adicionarAoCarrinhoDetalhes(<?php echo $produtoDetalhes->id; ?>)">
                            <i class="fas fa-shopping-bag"></i> Adicionar ao Carrinho
                        </button>
                        
                        <button class="btn btn-outline-primary btn-lg btn-block">
                            <i class="fab fa-whatsapp"></i> Comprar via WhatsApp
                        </button>
                    </div>
                    
                    <div class="product-meta mt-4">
                        <p><strong>SKU:</strong> <?php echo isset($produtoDetalhes->codigo) ? $produtoDetalhes->codigo : 'N/A'; ?></p>
                        <p><strong>Compartilhar:</strong> 
                            <a href="#" class="share-link"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="share-link"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="share-link"><i class="fab fa-pinterest"></i></a>
                            <a href="#" class="share-link"><i class="fab fa-whatsapp"></i></a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products Section -->
<?php if (!empty($produtosRelacionados)): ?>
<section class="related-products-section">
    <div class="container">
        <h3 class="section-title text-center mb-4">Produtos Relacionados</h3>
        <div class="row">
            <?php foreach ($produtosRelacionados as $produto): ?>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="product-card">
                        <div class="product-image">
                            <?php if (!empty($produto->imagem)): ?>
                                <img src="<?php echo BASEURL . '/' . $produto->imagem; ?>" alt="<?php echo htmlspecialchars($produto->nome); ?>">
                            <?php else: ?>
                                <img src="<?php echo BASEURL; ?>/public/img/produto-placeholder.jpg" alt="<?php echo htmlspecialchars($produto->nome); ?>">
                            <?php endif; ?>
                            <div class="product-overlay">
                                <a href="<?php echo BASEURL; ?>/joias/produto/<?php echo $produto->id; ?>" class="btn btn-view">Ver Detalhes</a>
                            </div>
                        </div>
                        <div class="product-info">
                            <h5 class="product-name"><?php echo htmlspecialchars($produto->nome); ?></h5>
                            <p class="product-price">R$ <?php echo number_format($produto->preco, 2, ',', '.'); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
function incrementarQuantidade() {
    var input = document.getElementById('quantidade');
    input.value = parseInt(input.value) + 1;
}

function decrementarQuantidade() {
    var input = document.getElementById('quantidade');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
}

function adicionarAoCarrinhoDetalhes(idProduto) {
    var quantidade = document.getElementById('quantidade').value;
    adicionarAoCarrinho(idProduto, quantidade);
}
</script>
