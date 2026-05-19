<?php
/**
 * Template Name: Política de Privacidad
 * Template Post Type: page
 */
$fecha_actualizacion = '18 de mayo de 2025';
$empresa             = 'Tsept Biopharma S.A. de C.V.';
$rfc                 = 'TBP000101ABC'; // actualizar con RFC real
$domicilio           = 'Ciudad de México, México';
$correo              = 'info@biotsept.shop';
$sitio               = 'vet.arturomerchan.com';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Política de Privacidad | VETSEPT Home &amp; Pets Plus</title>
    <meta name="description" content="Política de Privacidad de VETSEPT Home & Pets Plus. Conoce cómo protegemos y tratamos tus datos personales conforme a la LFPDPPP y la CCPA.">
    <meta name="robots" content="noindex, follow">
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

        <div class="legal-hero">
            <div class="legal-hero-icon"><span class="material-symbols-outlined">privacy_tip</span></div>
            <h1>Política de Privacidad</h1>
            <p>Última actualización: <strong><?php echo esc_html($fecha_actualizacion); ?></strong></p>
        </div>

        <div class="legal-content">

            <div class="legal-notice">
                <span class="material-symbols-outlined">info</span>
                <p>Esta Política de Privacidad cumple con la <strong>Ley Federal de Protección de Datos Personales en Posesión de los Particulares (LFPDPPP)</strong> de México y, para usuarios ubicados en California, EE. UU., con la <strong>California Consumer Privacy Act (CCPA)</strong>.</p>
            </div>

            <h2>1. Responsable del tratamiento de datos</h2>
            <p><strong><?php echo esc_html($empresa); ?></strong>, con domicilio en <?php echo esc_html($domicilio); ?>, es responsable del tratamiento de tus datos personales recopilados a través del sitio web <strong><?php echo esc_html($sitio); ?></strong> y sus formularios.</p>
            <p>Correo electrónico de contacto: <a href="mailto:<?php echo esc_attr($correo); ?>"><?php echo esc_html($correo); ?></a></p>

            <h2>2. Datos personales que recopilamos</h2>
            <p>Podemos recopilar las siguientes categorías de datos personales:</p>
            <ul>
                <li><strong>Datos de identificación:</strong> nombre completo.</li>
                <li><strong>Datos de contacto:</strong> correo electrónico, número de teléfono / WhatsApp.</li>
                <li><strong>Datos de ubicación:</strong> dirección de entrega (únicamente cuando realizas un pedido).</li>
                <li><strong>Datos de navegación:</strong> dirección IP, tipo de navegador, sistema operativo, páginas visitadas y duración de la visita (mediante cookies y herramientas analíticas).</li>
                <li><strong>Datos de transacción:</strong> información sobre los productos solicitados y el historial de pedidos.</li>
            </ul>
            <p>No recopilamos datos sensibles (según el artículo 3, fracción VI de la LFPDPPP) tales como información de salud, origen étnico, opiniones políticas, creencias religiosas, datos biométricos o información genética.</p>

            <h2>3. Finalidades del tratamiento</h2>
            <p><strong>Finalidades primarias (necesarias para la relación comercial):</strong></p>
            <ul>
                <li>Procesar y gestionar pedidos de productos VETSEPT.</li>
                <li>Coordinar envíos y confirmar entregas.</li>
                <li>Atender solicitudes de soporte, quejas o reclamaciones.</li>
                <li>Emitir comprobantes de compra cuando aplique.</li>
            </ul>
            <p><strong>Finalidades secundarias (opcionales — puedes oponerte):</strong></p>
            <ul>
                <li>Enviarte comunicaciones informativas o promocionales sobre nuevos productos VETSEPT.</li>
                <li>Realizar encuestas de satisfacción.</li>
                <li>Mejorar la experiencia del sitio web mediante análisis de comportamiento.</li>
            </ul>
            <p>Si no deseas que tus datos sean utilizados para finalidades secundarias, puedes manifestarlo enviando un correo a <a href="mailto:<?php echo esc_attr($correo); ?>"><?php echo esc_html($correo); ?></a> con el asunto "Oposición a finalidades secundarias".</p>

            <h2>4. Base legal del tratamiento</h2>
            <p>El tratamiento de tus datos personales se realiza bajo las siguientes bases legales:</p>
            <ul>
                <li><strong>Ejecución de un contrato:</strong> para procesar tus pedidos y enviarte los productos solicitados.</li>
                <li><strong>Consentimiento:</strong> para finalidades secundarias (comunicaciones comerciales).</li>
                <li><strong>Interés legítimo:</strong> para la seguridad del sitio web, prevención de fraudes y mejora del servicio.</li>
                <li><strong>Obligación legal:</strong> cuando la ley mexicana o estadounidense así lo requiera.</li>
            </ul>

            <h2>5. Cookies y tecnologías de rastreo</h2>
            <p>Utilizamos cookies y tecnologías similares para mejorar la experiencia de navegación. Los tipos de cookies que podemos usar son:</p>
            <ul>
                <li><strong>Cookies esenciales:</strong> necesarias para el funcionamiento básico del sitio.</li>
                <li><strong>Cookies analíticas:</strong> para comprender cómo interactúas con el sitio (p. ej., Google Analytics).</li>
                <li><strong>Cookies de marketing:</strong> para mostrarte contenido relevante en plataformas de terceros (p. ej., Facebook Pixel, Google Ads).</li>
            </ul>
            <p>Puedes gestionar tus preferencias de cookies desde la configuración de tu navegador. Ten en cuenta que desactivar cookies esenciales puede afectar el funcionamiento del sitio.</p>

            <h2>6. Transferencia de datos a terceros</h2>
            <p>Tus datos personales pueden ser compartidos con:</p>
            <ul>
                <li><strong>Empresas de paquetería y logística:</strong> exclusivamente para gestionar el envío de tu pedido.</li>
                <li><strong>Plataformas de pago:</strong> para procesar transacciones de forma segura (nunca almacenamos datos de tarjetas de crédito).</li>
                <li><strong>Proveedores de servicios en la nube:</strong> como Google (Google Sheets, Google Analytics) bajo acuerdos de confidencialidad.</li>
                <li><strong>WhatsApp Business (Meta Platforms):</strong> cuando eliges contactarnos por ese canal.</li>
            </ul>
            <p>No vendemos, alquilamos ni cedemos tus datos personales a terceros con fines comerciales sin tu consentimiento previo.</p>

            <h2>7. Transferencias internacionales de datos</h2>
            <p>Algunas de las empresas proveedoras de servicios que utilizamos están ubicadas fuera de México (p. ej., Estados Unidos). En todos los casos, nos aseguramos de que dichas transferencias cuenten con salvaguardas adecuadas conforme al artículo 37 de la LFPDPPP.</p>

            <h2>8. Derechos ARCO</h2>
            <p>Conforme a la LFPDPPP, tienes los siguientes derechos sobre tus datos personales:</p>
            <ul>
                <li><strong>Acceso:</strong> conocer qué datos tenemos sobre ti y cómo los usamos.</li>
                <li><strong>Rectificación:</strong> corregir datos incorrectos o desactualizados.</li>
                <li><strong>Cancelación:</strong> solicitar la eliminación de tus datos cuando ya no sean necesarios.</li>
                <li><strong>Oposición:</strong> oponerte al tratamiento de tus datos para finalidades específicas.</li>
            </ul>
            <p>Para ejercer tus derechos ARCO, envía una solicitud a <a href="mailto:<?php echo esc_attr($correo); ?>"><?php echo esc_html($correo); ?></a> incluyendo:</p>
            <ul>
                <li>Nombre completo e identificación oficial.</li>
                <li>Descripción clara del derecho que deseas ejercer.</li>
                <li>Cualquier documento que facilite la atención de tu solicitud.</li>
            </ul>
            <p>Atenderemos tu solicitud en un plazo máximo de <strong>20 días hábiles</strong> conforme a la ley.</p>

            <h2>9. Derechos adicionales para residentes de California (CCPA)</h2>
            <p>Si eres residente del estado de California, EE. UU., tienes los siguientes derechos adicionales conforme a la <em>California Consumer Privacy Act (CCPA)</em> y su reforma CPRA:</p>
            <ul>
                <li><strong>Derecho a saber:</strong> qué datos personales recopilamos, usamos, divulgamos o vendemos.</li>
                <li><strong>Derecho a eliminar:</strong> solicitar la eliminación de tus datos personales (sujeto a excepciones legales).</li>
                <li><strong>Derecho a optar por no participar:</strong> oponerte a la "venta" o "compartición" de tus datos personales para publicidad dirigida. <em>No vendemos datos personales.</em></li>
                <li><strong>Derecho a la no discriminación:</strong> no recibirás un trato discriminatorio por ejercer tus derechos bajo la CCPA.</li>
                <li><strong>Derecho a la corrección:</strong> solicitar que corrijamos datos personales inexactos.</li>
            </ul>
            <p>Para ejercer estos derechos, contáctanos en <a href="mailto:<?php echo esc_attr($correo); ?>"><?php echo esc_html($correo); ?></a>.</p>

            <h2>10. Comunicaciones comerciales (CAN-SPAM Act)</h2>
            <p>Si te suscribes a nuestras comunicaciones por correo electrónico, cumplimos con la <em>Controlling the Assault of Non-Solicited Pornography And Marketing Act (CAN-SPAM Act)</em> de EE. UU.:</p>
            <ul>
                <li>No usamos información o líneas de asunto engañosas.</li>
                <li>Identificamos claramente que el mensaje es un correo comercial.</li>
                <li>Incluimos nuestra dirección física en cada correo comercial.</li>
                <li>Cada correo incluye un mecanismo claro para cancelar la suscripción (<em>opt-out</em>).</li>
                <li>Procesamos las solicitudes de cancelación en un máximo de <strong>10 días hábiles</strong>.</li>
            </ul>

            <h2>11. Seguridad de los datos</h2>
            <p>Implementamos medidas técnicas, administrativas y físicas razonables para proteger tus datos personales contra pérdida, robo, acceso no autorizado, divulgación, alteración o destrucción, incluyendo:</p>
            <ul>
                <li>Transmisión de datos mediante protocolos cifrados (HTTPS/TLS).</li>
                <li>Acceso restringido a datos personales únicamente al personal autorizado.</li>
                <li>Revisiones periódicas de nuestras prácticas de seguridad.</li>
            </ul>
            <p>En caso de una vulneración de seguridad que afecte significativamente tus derechos, te notificaremos conforme a los plazos establecidos por la LFPDPPP y las leyes aplicables.</p>

            <h2>12. Retención de datos</h2>
            <p>Conservamos tus datos personales durante el tiempo necesario para cumplir las finalidades descritas, o mientras exista una obligación legal que nos obligue a conservarlos. Los datos de clientes se retienen durante un mínimo de <strong>5 años</strong> conforme al Código Fiscal de la Federación (México).</p>

            <h2>13. Menores de edad</h2>
            <p>Nuestros productos y servicios están dirigidos a personas mayores de 18 años. No recopilamos intencionalmente datos personales de menores de 13 años. Si detectamos que hemos recopilado datos de un menor sin consentimiento parental verificable, los eliminaremos de inmediato conforme a la <em>Children's Online Privacy Protection Act (COPPA)</em>.</p>

            <h2>14. Cambios a esta Política</h2>
            <p>Nos reservamos el derecho de modificar esta Política de Privacidad en cualquier momento. Cualquier cambio será publicado en esta página con la fecha de actualización correspondiente. Te recomendamos revisar esta política periódicamente.</p>

            <h2>15. Autoridad regulatoria</h2>
            <p>Si consideras que el tratamiento de tus datos infringe la LFPDPPP, puedes presentar una queja ante el <strong>Instituto Nacional de Transparencia, Acceso a la Información y Protección de Datos Personales (INAI)</strong>: <a href="https://home.inai.org.mx" target="_blank" rel="noopener noreferrer">www.inai.org.mx</a></p>

            <div class="legal-contact-box">
                <span class="material-symbols-outlined">contact_mail</span>
                <div>
                    <strong>¿Preguntas sobre esta Política?</strong>
                    <p>Escríbenos a <a href="mailto:<?php echo esc_attr($correo); ?>"><?php echo esc_html($correo); ?></a> — te respondemos en menos de 48 horas hábiles.</p>
                </div>
            </div>

        </div>
    </div>
</main>

<footer class="legal-footer">
    <div class="legal-container">
        <p>&copy; <?php echo esc_html(date('Y')); ?> <?php echo esc_html($empresa); ?> — Todos los derechos reservados.</p>
        <nav class="legal-footer-nav">
            <a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a>
            <a href="<?php echo esc_url(home_url('/contacto')); ?>">Contacto</a>
            <a href="<?php echo esc_url(home_url('/terminos-y-condiciones')); ?>">Términos y Condiciones</a>
            <a href="<?php echo esc_url(home_url('/politica-de-privacidad')); ?>">Política de Privacidad</a>
        </nav>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
