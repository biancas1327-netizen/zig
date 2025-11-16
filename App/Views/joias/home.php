<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1 class="hero-title">Elegância em Prata 925</h1>
        <p class="hero-subtitle">Joias exclusivas que contam sua história</p>
        <a href="<?php echo BASEURL; ?>/joias/catalogo" class="btn btn-primary btn-hero">Ver Catálogo</a>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                <div class="feature-box">
                    <i class="fas fa-gem feature-icon"></i>
                    <h4>Prata 925 Autêntica</h4>
                    <p>Todas as nossas peças são confeccionadas em prata 925 certificada</p>
                </div>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="feature-box">
                    <i class="fas fa-shipping-fast feature-icon"></i>
                    <h4>Entrega Rápida</h4>
                    <p>Enviamos para todo o Brasil com segurança e agilidade</p>
                </div>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="feature-box">
                    <i class="fas fa-shield-alt feature-icon"></i>
                    <h4>Garantia de Qualidade</h4>
                    <p>Garantia de 1 ano em todas as peças</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="products-section">
    <div class="container">
        <div class="section-header text-center">
            <h2 class="section-title">Produtos em Destaque</h2>
            <p class="section-subtitle">Conheça nossas peças mais exclusivas</p>
        </div>
        
        <div class="row">
            <?php if (!empty($produtosDestaque)): ?>
                <?php foreach ($produtosDestaque as $produto): ?>
                    <div class="col-md-4 col-sm-6 mb-4">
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
                                <button class="btn btn-add-cart" onclick="adicionarAoCarrinho(<?php echo $produto->id; ?>)">
                                    <i class="fas fa-shopping-bag"></i> Adicionar ao Carrinho
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p>Nenhum produto disponível no momento.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo BASEURL; ?>/joias/catalogo" class="btn btn-primary btn-lg">Ver Todos os Produtos</a>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4">
                <img src="<?php echo BASEURL; ?>/public/img/about-joias.jpg" alt="Sobre Nós" class="img-fluid rounded">
            </div>
            <div class="col-md-6 mb-4">
                <h2 class="section-title">Sobre Nós</h2>
                <p>Há mais de 10 anos no mercado, a Prata 925 se dedica a criar joias exclusivas que combinam elegância, qualidade e sofisticação.</p>
                <p>Cada peça é cuidadosamente confeccionada em prata 925 autêntica, garantindo durabilidade e beleza atemporal.</p>
                <a href="<?php echo BASEURL; ?>/joias/sobre" class="btn btn-outline-primary">Saiba Mais</a>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <h3>Receba Nossas Novidades</h3>
                <p>Cadastre-se e receba ofertas exclusivas e lançamentos em primeira mão</p>
                <form class="newsletter-form" id="newsletter-form">
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Seu e-mail" required>
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">Cadastrar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
