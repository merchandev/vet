<?php
/**
 * Template Name: Contacto
 * Template Post Type: page
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto | VETSEPT Home &amp; Pets Plus</title>
    <meta name="description" content="Contáctanos para pedidos, dudas o atención al cliente de VETSEPT Home & Pets Plus. Estamos para ayudarte.">
    <?php wp_head(); ?>
</head>
<body <?php body_class('legal-page'); ?>>

<div class="legal-topbar">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="legal-back-link">
        <span class="material-symbols-outlined">arrow_back</span> Volver al inicio
    </a>
</div>

<main class="legal-main">
    <div class="legal-container">

        <div class="legal-hero legal-hero--contact">
            <div class="legal-hero-icon"><span class="material-symbols-outlined">contact_support</span></div>
            <h1>Contacto</h1>
            <p>Estamos aquí para ayudarte con tu pedido, dudas sobre el producto o cualquier otra consulta.</p>
        </div>

        <div class="contact-page-grid">

            <!-- Info columna -->
            <div class="contact-info-col">
                <div class="contact-info-card">
                    <span class="material-symbols-outlined contact-info-icon">business</span>
                    <div>
                        <strong>Empresa</strong>
                        <p>Tsept Biopharma S.A. de C.V.</p>
                    </div>
                </div>
                <div class="contact-info-card">
                    <span class="material-symbols-outlined contact-info-icon">location_on</span>
                    <div>
                        <strong>Dirección</strong>
                        <p>Ciudad de México, México</p>
                    </div>
                </div>
                <div class="contact-info-card">
                    <span class="material-symbols-outlined contact-info-icon">phone</span>
                    <div>
                        <strong>WhatsApp / Teléfono</strong>
                        <p><a href="https://wa.me/5215522421911" target="_blank" rel="noopener">+52 55 2242 1911</a></p>
                    </div>
                </div>
                <div class="contact-info-card">
                    <span class="material-symbols-outlined contact-info-icon">email</span>
                    <div>
                        <strong>Correo electrónico</strong>
                        <p><a href="mailto:info@biotsept.shop">info@biotsept.shop</a></p>
                    </div>
                </div>
                <div class="contact-info-card">
                    <span class="material-symbols-outlined contact-info-icon">schedule</span>
                    <div>
                        <strong>Horario de atención</strong>
                        <p>Lunes a Viernes: 9:00 am – 6:00 pm (CST)</p>
                        <p>Sábados: 10:00 am – 2:00 pm (CST)</p>
                    </div>
                </div>
                <div class="contact-info-card">
                    <span class="material-symbols-outlined contact-info-icon">local_shipping</span>
                    <div>
                        <strong>Envíos</strong>
                        <p>Todo México y Estados Unidos.</p>
                        <p>Tiempo de entrega estimado: 3–7 días hábiles.</p>
                    </div>
                </div>
            </div>

            <!-- Formulario columna -->
            <div class="contact-form-col">
                <div class="legal-form-wrapper">
                    <h2>Envíanos un mensaje</h2>
                    <p style="color:#666; margin-bottom:24px; font-size:0.95rem;">Te respondemos en menos de 24 horas hábiles.</p>
                    <form id="fx-contact-form" class="fx-form" novalidate>
                        <div class="field">
                            <label for="fx_name">Nombre *</label>
                            <input type="text" id="fx_name" name="fx_name" required placeholder="Tu nombre completo">
                        </div>
                        <div class="field">
                            <label for="fx_email">Correo Electrónico *</label>
                            <input type="email" id="fx_email" name="fx_email" required placeholder="tu@correo.com">
                        </div>
                        <div class="field">
                            <label for="fx_phone">Teléfono / WhatsApp</label>
                            <input type="tel" id="fx_phone" name="fx_phone" placeholder="10 dígitos">
                        </div>
                        <div class="field">
                            <label for="fx_message">Mensaje *</label>
                            <textarea id="fx_message" name="fx_message" required placeholder="¿En qué te podemos ayudar?" rows="5"></textarea>
                        </div>
                        <!-- Honeypot -->
                        <div style="display:none;">
                            <input type="text" name="fx_website" id="fx_website" value="">
                        </div>
                        <button type="submit" class="btn btn-primary btn-full fx-submit-button">
                            Enviar mensaje <span class="material-symbols-outlined">send</span>
                        </button>
                        <div id="contact-form-response" style="margin-top:15px; font-weight:bold; text-align:center;"></div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</main>

<footer class="site-footer">
    <div class="container">
        <p>Vetsept Home &amp; Pets &copy; <?php echo date('Y'); ?>. Todos los derechos reservados.</p>
        <div class="footer-links">
            <a href="<?php echo esc_url(home_url('/contacto')); ?>">Contacto</a>
            <a href="<?php echo esc_url(home_url('/terminos-y-condiciones')); ?>">Términos y Condiciones</a>
            <a href="<?php echo esc_url(home_url('/politica-de-privacidad')); ?>">Política de Privacidad</a>
        </div>
        <p class="footer-disclaimer">Sanitizante de superficies. No aplicar directamente sobre animales o personas. Mantener fuera del alcance de niños. Leer etiqueta antes de usar.</p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
