<?php
use System\Session\Session;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <base href="<?php echo BASEURL; ?>">
    
    <title>Prata 925 - Joias Exclusivas</title>
    
    <meta name="description" content="Joias exclusivas em prata 925. Elegância e sofisticação em cada peça.">
    <meta name="keywords" content="joias, prata 925, anéis, colares, brincos, pulseiras">
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="<?php echo BASEURL;?>/public/img/favicon.png"/>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="<?php echo BASEURL; ?>/public/assets/css/bootstrap.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" type="text/css" href="<?php echo BASEURL; ?>/public/css/joias.css">
</head>
<body>
    <!-- Header -->
    <header class="joias-header">
        <div class="top-bar">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="contact-info">
                            <a href="tel:+5511999999999"><i class="fas fa-phone"></i> (11) 99999-9999</a>
                            <a href="mailto:contato@prata925.com"><i class="fas fa-envelope"></i> contato@prata925.com</a>
                        </div>
                    </div>
                    <div class="col-md-6 text-right">
                        <div class="social-links">
                            <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="#" target="_blank"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container">
                <a class="navbar-brand" href="<?php echo BASEURL; ?>/joias">
                    <span class="brand-text">PRATA <span class="highlight">925</span></span>
                </a>
                
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASEURL; ?>/joias">Início</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASEURL; ?>/joias/catalogo">Catálogo</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASEURL; ?>/joias/sobre">Sobre</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASEURL; ?>/joias/contato">Contato</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link cart-link" href="<?php echo BASEURL; ?>/carrinho">
                                <i class="fas fa-shopping-bag"></i>
                                <span class="cart-count" id="cart-count">0</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="joias-main">
        <?php $this->viewRender(); ?>
    </main>

    <!-- Footer -->
    <footer class="joias-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>PRATA <span class="highlight">925</span></h5>
                    <p>Joias exclusivas em prata 925. Elegância e sofisticação em cada peça.</p>
                    <div class="social-links">
                        <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h5>Links Rápidos</h5>
                    <ul class="footer-links">
                        <li><a href="<?php echo BASEURL; ?>/joias">Início</a></li>
                        <li><a href="<?php echo BASEURL; ?>/joias/catalogo">Catálogo</a></li>
                        <li><a href="<?php echo BASEURL; ?>/joias/sobre">Sobre</a></li>
                        <li><a href="<?php echo BASEURL; ?>/joias/contato">Contato</a></li>
                    </ul>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h5>Contato</h5>
                    <ul class="footer-contact">
                        <li><i class="fas fa-map-marker-alt"></i> Rua das Joias, 925 - São Paulo, SP</li>
                        <li><i class="fas fa-phone"></i> (11) 99999-9999</li>
                        <li><i class="fas fa-envelope"></i> contato@prata925.com</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Prata 925. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="<?php echo BASEURL; ?>/public/assets/js/core/jquery.min.js"></script>
    <script src="<?php echo BASEURL; ?>/public/assets/js/core/popper.min.js"></script>
    <script src="<?php echo BASEURL; ?>/public/assets/js/core/bootstrap.min.js"></script>
    <script src="<?php echo BASEURL; ?>/public/js/joias.js"></script>
    
    <script>
        // Atualizar contador do carrinho ao carregar a página
        $(document).ready(function() {
            atualizarContadorCarrinho();
        });
    </script>
</body>
</html>
