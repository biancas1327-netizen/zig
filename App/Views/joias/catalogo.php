<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Catálogo de Produtos</h1>
        <p>Explore nossa coleção exclusiva de joias em prata 925</p>
    </div>
</section>

<!-- Catalog Section -->
<section class="catalog-section">
    <div class="container">
        <div class="row">
            <!-- Filters Sidebar -->
            <div class="col-md-3 mb-4">
                <div class="filters-box">
                    <h5>Filtros</h5>
                    
                    <!-- Search -->
                    <form method="GET" action="<?php echo BASEURL; ?>/joias/catalogo">
                        <div class="filter-group">
                            <label>Buscar</label>
                            <input type="text" name="busca" class="form-control" placeholder="Nome do produto" value="<?php echo isset($busca) ? htmlspecialchars($busca) : ''; ?>">
                        </div>
                        
                        <!-- Sort -->
                        <div class="filter-group">
                            <label>Ordenar por</label>
                            <select name="ordenar" class="form-control" onchange="this.form.submit()">
                                <option value="recentes" <?php echo (isset($ordenar) && $ordenar == 'recentes') ? 'selected' : ''; ?>>Mais Recentes</option>
                                <option value="menor-preco" <?php echo (isset($ordenar) && $ordenar == 'menor-preco') ? 'selected' : ''; ?>>Menor Preço</option>
                                <option value="maior-preco" <?php echo (isset($ordenar) && $ordenar == 'maior-preco') ? 'selected' : ''; ?>>Maior Preço</option>
                                <option value="nome" <?php echo (isset($ordenar) && $ordenar == 'nome') ? 'selected' : ''; ?>>Nome A-Z</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block">Aplicar Filtros</button>
                        <a href="<?php echo BASEURL; ?>/joias/catalogo" class="btn btn-outline-secondary btn-block">Limpar Filtros</a>
                    </form>
                </div>
            </div>
            
            <!-- Products Grid -->
            <div class="col-md-9">
                <div class="products-header mb-4">
                    <p class="results-count">
                        <?php 
                        $total = isset($produtos) ? count($produtos) : 0;
                        echo $total . ' produto' . ($total != 1 ? 's' : '') . ' encontrado' . ($total != 1 ? 's' : '');
                        ?>
                    </p>
                </div>
                
                <div class="row">
                    <?php if (!empty($produtos)): ?>
                        <?php foreach ($produtos as $produto): ?>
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
                                        <?php if (!empty($produto->descricao)): ?>
                                            <p class="product-description"><?php echo substr(htmlspecialchars($produto->descricao), 0, 60) . '...'; ?></p>
                                        <?php endif; ?>
                                        <p class="product-price">R$ <?php echo number_format($produto->preco, 2, ',', '.'); ?></p>
                                        <button class="btn btn-add-cart" onclick="adicionarAoCarrinho(<?php echo $produto->id; ?>)">
                                            <i class="fas fa-shopping-bag"></i> Adicionar ao Carrinho
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                <i class="fas fa-info-circle"></i> Nenhum produto encontrado com os filtros selecionados.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
