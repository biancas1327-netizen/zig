<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Entre em Contato</h1>
        <p>Estamos aqui para ajudar você</p>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section">
    <div class="container">
        <div class="row">
            <!-- Contact Form -->
            <div class="col-md-7 mb-4">
                <div class="contact-form-box">
                    <h3 class="mb-4">Envie sua Mensagem</h3>
                    
                    <?php if (isset($_SESSION['mensagem'])): ?>
                        <div class="alert alert-<?php echo $_SESSION['tipo']; ?> alert-dismissible fade show">
                            <?php echo $_SESSION['mensagem']; ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                        <?php unset($_SESSION['mensagem'], $_SESSION['tipo']); ?>
                    <?php endif; ?>
                    
                    <form id="contact-form" method="POST" action="<?php echo BASEURL; ?>/joias/enviar-contato">
                        <div class="form-group">
                            <label for="nome">Nome Completo *</label>
                            <input type="text" class="form-control" id="nome" name="nome" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">E-mail *</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="telefone">Telefone *</label>
                                    <input type="tel" class="form-control" id="telefone" name="telefone" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="assunto">Assunto</label>
                            <select class="form-control" id="assunto" name="assunto">
                                <option value="Dúvida sobre produto">Dúvida sobre produto</option>
                                <option value="Informações de entrega">Informações de entrega</option>
                                <option value="Orçamento">Orçamento</option>
                                <option value="Reclamação">Reclamação</option>
                                <option value="Sugestão">Sugestão</option>
                                <option value="Outro">Outro</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="mensagem">Mensagem *</label>
                            <textarea class="form-control" id="mensagem" name="mensagem" rows="5" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg btn-block">
                            <i class="fas fa-paper-plane"></i> Enviar Mensagem
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Contact Info -->
            <div class="col-md-5 mb-4">
                <div class="contact-info-box">
                    <h3 class="mb-4">Informações de Contato</h3>
                    
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-text">
                            <h5>Endereço</h5>
                            <p>Rua das Joias, 925<br>Centro - São Paulo, SP<br>CEP: 01000-000</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-text">
                            <h5>Telefone</h5>
                            <p>(11) 99999-9999<br>(11) 3333-3333</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-text">
                            <h5>E-mail</h5>
                            <p>contato@prata925.com<br>vendas@prata925.com</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-text">
                            <h5>Horário de Atendimento</h5>
                            <p>Segunda a Sexta: 9h às 18h<br>Sábado: 9h às 13h<br>Domingo: Fechado</p>
                        </div>
                    </div>
                    
                    <div class="social-links-contact mt-4">
                        <h5>Redes Sociais</h5>
                        <a href="#" target="_blank" class="social-btn"><i class="fab fa-facebook-f"></i> Facebook</a>
                        <a href="#" target="_blank" class="social-btn"><i class="fab fa-instagram"></i> Instagram</a>
                        <a href="#" target="_blank" class="social-btn"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="map-section">
    <div class="container-fluid p-0">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3657.1975359204254!2d-46.63360908502207!3d-23.561684684682!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94ce59c8da0aa315%3A0xd59f9431f2c9776a!2sSão%20Paulo%2C%20SP!5e0!3m2!1spt-BR!2sbr!4v1234567890123!5m2!1spt-BR!2sbr" 
            width="100%" 
            height="400" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy">
        </iframe>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section">
    <div class="container">
        <h2 class="section-title text-center mb-5">Perguntas Frequentes</h2>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="faq-item">
                    <h5><i class="fas fa-question-circle"></i> Como posso ter certeza da autenticidade da prata 925?</h5>
                    <p>Todas as nossas peças acompanham certificado de autenticidade e possuem o selo de garantia 925 gravado.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="faq-item">
                    <h5><i class="fas fa-question-circle"></i> Qual o prazo de entrega?</h5>
                    <p>O prazo varia de acordo com a região, mas geralmente é de 7 a 15 dias úteis após a confirmação do pagamento.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="faq-item">
                    <h5><i class="fas fa-question-circle"></i> Posso trocar ou devolver um produto?</h5>
                    <p>Sim! Você tem até 7 dias após o recebimento para solicitar troca ou devolução, conforme o Código de Defesa do Consumidor.</p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="faq-item">
                    <h5><i class="fas fa-question-circle"></i> Vocês fazem joias personalizadas?</h5>
                    <p>Sim! Entre em contato conosco para discutir seu projeto personalizado. Teremos prazer em criar uma peça única para você.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    $('#contact-form').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert('Mensagem enviada com sucesso! Entraremos em contato em breve.');
                    $('#contact-form')[0].reset();
                }
            },
            error: function() {
                alert('Erro ao enviar mensagem. Por favor, tente novamente.');
            }
        });
    });
});
</script>
