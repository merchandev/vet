<?php
/**
 * Template Name: Landing Page Vetsept
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<!-- 1. BARRAS DE NAVEGACIÓN Y AVISO -->
<div class="top-bar flex-center gap-1">
    <span class="material-symbols-outlined">local_shipping</span> ENVÍO GRATIS a todo México en pedidos de 2 o más unidades
</div>


<main id="main-content" role="main">

    <!-- 1. HERO SECTION -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-logo-wrapper" style="margin-bottom: 20px;">
                    <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="Ir al inicio">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/LOGO VETSEPT-color.png" alt="Vetsept Home & Pets" style="max-width: 250px; height: auto;">
                    </a>
                </div>
                <h1>¿Limpiaste ayer y hoy tu casa sigue oliendo a perro?</h1>
                <p class="hero-subheadline">No es que limpies mal. Es que la mayoría de los productos solo cubren el olor. VETSEPT Plus lo neutraliza desde la raíz.</p>
                <p class="hero-tagline-text">Limpio. Seguro. Sin culpa.</p>
                <p class="hero-copy">Formulación exclusiva de nivel profesional. Elimina malos olores y desinfecta las superficies donde vive tu mascota. Seguro en tu hogar una vez seco.</p>
                <div class="hero-cta">
                    <button data-open-kit-modal="true" data-kit-name="VETSEPT Home & Pets Plus — Sanitizante Profesional" class="btn btn-primary hero-btn-primary">Quiero el mío</button>
                    <small class="hero-disclaimer">Sanitizante de superficies. No aplicar sobre animales o personas.</small>
                </div>
            </div>
            <div class="hero-image">
                <div class="safe-pets-image-wrapper pain-edu-split__visual">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/VETSEP-AD03.png" alt="Mascotas seguras con VETSEPT Home & Pets" class="safe-pets-image" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <!-- 2. OFERTA Y PRICING (Kit Principal) -->
    <section id="comprar" class="pricing-section">
        <div class="container">
            <div class="pricing-cards">
<div class="pricing-card popular">
                    <div class="popular-badge"><span class="material-symbols-outlined popular-badge-icon">star</span> ⭐ FORMULACIÓN PLUS — NIVEL PROFESIONAL</div>
                    <h3 class="pricing-card-title"><span class="material-symbols-outlined pricing-card-icon">inventory_2</span> VETSEPT Home & Pets Plus — Sanitizante Profesional</h3>
                    <div class="price">$390.00 <span>MXN</span></div>
                    <p class="pricing-card-intro">Para el dueño que ya probó de todo y quiere que el olor no vuelva. La fórmula Plus neutraliza los compuestos orgánicos que generan mal olor — no los cubre con fragancia. Resultado desde la primera aplicación.</p>

                    <ul class="pricing-list pricing-list--features">
                        <li>✓ Neutraliza malos olores desde la raíz — no los enmascara</li>
                        <li>✓ Desinfecta superficies donde duerme y juega tu mascota</li>
                        <li>✓ Formulación exclusiva. Sin aromas químicos fuertes</li>
                        <li>✓ Seguro en superficies. Seguro en tu hogar, una vez seco.</li>
                    </ul>

                    <button class="btn btn-primary btn-full pricing-cta" data-open-kit-modal="true" data-kit-name="VETSEPT Home & Pets Plus — Sanitizante Profesional">
                        Quiero el mío <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                    <p class="pricing-disclaimer">Sanitizante de superficies. No aplicar sobre animales o personas.</p>

                    <div class="guarantee-block">
                        <div class="guarantee-item">
                            <span class="material-symbols-outlined">verified_user</span>
                            <div><strong>Garantía 30 días</strong> — Si no ves diferencia en el olor de tu hogar, te devolvemos tu dinero. Sin preguntas.</div>
                        </div>
                        <div class="guarantee-item">
                            <span class="material-symbols-outlined">lock</span>
                            <div><strong>Pago 100% seguro</strong> — Tarjeta, transferencia o efectivo.</div>
                        </div>
                        <div class="guarantee-item">
                            <span class="material-symbols-outlined">local_shipping</span>
                            <div><strong>Envío a todo México</strong> — Gratis a partir de 2 unidades.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2.5 VIDEO + CARACTERÍSTICAS DESTACADAS -->
    <section class="product-solution-grid">
        <div class="container">
            <h2 class="section-title section-title--blue">Mira cómo funciona la fórmula VETSEPT en tu hogar</h2>
            <p class="video-pre-text">Este video lo ven los dueños que ya no quieren gastar en productos que no funcionan.</p>
            <div class="product-solution-grid__inner">
                <div class="solution-video-column">
                    <div class="hero-video-wrapper">
                        <video
                            controls
                            preload="metadata"
                            playsinline
                            class="hero-video"
                        >
                            <source src="<?php echo get_template_directory_uri(); ?>/assets/images/A veces el problema no es el olor….mp4" type="video/mp4">
                        </video>
                    </div>

                </div>
                <div class="solution-features-column">
                    <div class="benefits-grid">
                        <div class="benefit-item">
                            <div class="benefit-icon"><span class="material-symbols-outlined">pets</span></div>
                            <div class="benefit-content">
                                <h3>Superficies seguras para tu familia</h3>
                                <p>Una vez que la superficie seca, el área queda lista. Sin residuos activos, sin riesgo para quien la pisa, huele o toca.</p>
                                <small class="benefit-disclaimer">Sanitizante de superficies. No aplicar sobre animales o personas.</small>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon"><span class="material-symbols-outlined">eco</span></div>
                            <div class="benefit-content">
                                <h3>El olor desaparece. De verdad.</h3>
                                <p>No fragancia encima del problema. Neutraliza los compuestos orgánicos que lo generan. Tu casa huele a limpio, no a producto.</p>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon"><span class="material-symbols-outlined">coronavirus</span></div>
                            <div class="benefit-content">
                                <h3>Desinfección de nivel profesional</h3>
                                <p>La misma formulación usada en clínicas veterinarias. Elimina el 99.999% de virus y bacterias en superficies del hogar.</p>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon"><span class="material-symbols-outlined">timer</span></div>
                            <div class="benefit-content">
                                <h3>Un paso. Sin complicaciones.</h3>
                                <p>Diluye, aplica, deja secar. Sin enjuague. Sin pasos extra. Listo para tu rutina diaria.</p>
                            </div>
                        </div>
                    </div>
                    <div class="bento-trust-card">
                        <div class="bento-trust-icon">
                            <span class="material-symbols-outlined">verified_user</span>
                        </div>
                        <div class="bento-trust-content">
                            <h3>El único que combina nivel veterinario con uso cotidiano en el hogar</h3>
                            <p>Desarrollado bajo estándares profesionales. Certificado. Biodegradable. Para las familias que no se conforman con cualquier cosa.</p>
                        </div>
                    </div>
                    <div class="solution-grid-cta">
                        <button data-open-kit-modal="true" data-kit-name="VETSEPT Home & Pets Plus — Sanitizante Profesional" class="btn btn-primary">Empezar hoy</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2.5 REVIEWS UGC -->
    <section class="reviews-section">
        <div class="container">
            <div class="reviews-header">
                <h2 class="section-title section-title--blue">Familias que ya confían en VETSEPT</h2>
                <p class="section-copy">Únete a miles de hogares que protegen a sus mascotas sin usar químicos tóxicos.</p>
            </div>
            <style>
                .wa-carousel {
                    display: flex;
                    overflow-x: auto;
                    scroll-snap-type: x mandatory;
                    gap: 20px;
                    padding: 20px 10px 30px;
                    scrollbar-width: thin;
                    scrollbar-color: #0d9488 #e0f2f1;
                }
                .wa-carousel::-webkit-scrollbar {
                    height: 10px;
                }
                .wa-carousel::-webkit-scrollbar-track {
                    background: #ddd;
                    border-radius: 5px;
                }
                .wa-carousel::-webkit-scrollbar-thumb {
                    background: #0d9488;
                    border-radius: 5px;
                }
                .wa-bubble {
                    background: #fff;
                    padding: 20px;
                    border-radius: 0 15px 15px 15px;
                    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
                    flex: 0 0 320px;
                    scroll-snap-align: center;
                    position: relative;
                    text-align: left;
                    display: flex;
                    flex-direction: column;
                    justify-content: space-between;
                }
                .wa-bubble::before {
                    content: '';
                    position: absolute;
                    top: 0;
                    left: -10px;
                    width: 0;
                    height: 0;
                    border-top: 15px solid #fff;
                    border-left: 15px solid transparent;
                    filter: drop-shadow(-2px 2px 2px rgba(0,0,0,0.05));
                }
                .wa-name {
                    font-size: 0.95rem;
                    color: #0d9488;
                    font-weight: 800;
                    margin-bottom: 5px;
                }
                .wa-text {
                    color: #333;
                    font-size: 1rem;
                    line-height: 1.5;
                    margin-bottom: 15px;
                }
                .wa-meta {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    font-size: 0.75rem;
                    color: #999;
                }
            </style>

            <div style="background-color: #e6f7f5; padding: 40px 20px; border-radius: 20px; box-shadow: inset 0 0 20px rgba(13,148,136,0.08); position: relative;">

                <div id="wa-carousel-slider" class="wa-carousel">
                    <!-- Mensaje 1 -->
                    <article class="wa-bubble">
                        <div>
                            <div class="wa-name">~ Mariana López</div>
                            <div style="color: #ffd700; margin-bottom: 10px; font-size: 0.9rem; letter-spacing: 2px;">★★★★★</div>
                            <p class="wa-text">Tengo 3 perros y el olor a veces era insoportable. Desde que uso Vetsept, la casa huele a limpio, sin ese perfume mareador de otros productos. ¡Me encanta que es seguro para ellos! 🐶💚</p>
                        </div>
                        <div class="wa-meta">
                            <span>Hoy</span>
                            <span>10:24 am</span>
                        </div>
                    </article>
                    
                    <!-- Mensaje 2 -->
                    <article class="wa-bubble">
                        <div>
                            <div class="wa-name">~ Roberto G.</div>
                            <div style="color: #ffd700; margin-bottom: 10px; font-size: 0.9rem; letter-spacing: 2px;">★★★★★</div>
                            <p class="wa-text">Mi gato es muy delicado y siempre le daban alergias los limpiadores normales. Con Vetsept no ha tenido ningún problema y limpia súper bien los accidentes fuera del arenero. 🐱✨</p>
                        </div>
                        <div class="wa-meta">
                            <span>Hoy</span>
                            <span>11:45 am</span>
                        </div>
                    </article>

                    <!-- Mensaje 3 -->
                    <article class="wa-bubble">
                        <div>
                            <div class="wa-name">~ Familia Pérez</div>
                            <div style="color: #ffd700; margin-bottom: 10px; font-size: 0.9rem; letter-spacing: 2px;">★★★★★</div>
                            <p class="wa-text">El rendimiento es brutal. Preparo mis botellas rociadoras y me duran muchísimo. Definitivamente la mejor inversión para proteger a mis mascotas y mi hogar. 💯</p>
                        </div>
                        <div class="wa-meta">
                            <span>Ayer</span>
                            <span>2:30 pm</span>
                        </div>
                    </article>

                    <!-- Mensaje 4 -->
                    <article class="wa-bubble">
                        <div>
                            <div class="wa-name">~ Sofía M.</div>
                            <div style="color: #ffd700; margin-bottom: 10px; font-size: 0.9rem; letter-spacing: 2px;">★★★★★</div>
                            <p class="wa-text">Lo usamos en nuestra clínica y ahora también en mi casa. Saber que tiene un nivel de sanitización profesional me da toda la tranquilidad. Adiós a las bacterias. 🦠🚫</p>
                        </div>
                        <div class="wa-meta">
                            <span>Ayer</span>
                            <span>5:15 pm</span>
                        </div>
                    </article>

                    <!-- Mensaje 5 -->
                    <article class="wa-bubble">
                        <div>
                            <div class="wa-name">~ Carlos T.</div>
                            <div style="color: #ffd700; margin-bottom: 10px; font-size: 0.9rem; letter-spacing: 2px;">★★★★★</div>
                            <p class="wa-text">Ideal si tienes un cachorro aprendiendo a ir al baño. Neutraliza el olor de la orina al instante y no deja residuos pegajosos en el piso. 10/10. 🐕</p>
                        </div>
                        <div class="wa-meta">
                            <span>Lunes</span>
                            <span>9:05 am</span>
                        </div>
                    </article>

                    <!-- Mensaje 6 -->
                    <article class="wa-bubble">
                        <div>
                            <div class="wa-name">~ Andrea V.</div>
                            <div style="color: #ffd700; margin-bottom: 10px; font-size: 0.9rem; letter-spacing: 2px;">★★★★★</div>
                            <p class="wa-text">Tengo un conejito y dos aves, soy muy cuidadosa con lo que uso para limpiar. Vetsept es el único que no les irrita y mantiene sus jaulas impecables. 🐰✨</p>
                        </div>
                        <div class="wa-meta">
                            <span>Lunes</span>
                            <span>4:20 pm</span>
                        </div>
                    </article>
                    <!-- Mensaje 7 -->
                    <article class="wa-bubble">
                        <div>
                            <div class="wa-name">~ Laura H.</div>
                            <div style="color: #ffd700; margin-bottom: 10px; font-size: 0.9rem; letter-spacing: 2px;">★★★★★</div>
                            <p class="wa-text">Increíble producto. Mis pisos quedan rechinando de limpios y sin ese clásico olor a "perro". Saber que no les hace daño es lo mejor de todo. ¡Recomendadísimo! 🐾✨</p>
                        </div>
                        <div class="wa-meta">
                            <span>Martes</span>
                            <span>10:15 am</span>
                        </div>
                    </article>

                    <!-- Mensaje 8 -->
                    <article class="wa-bubble">
                        <div>
                            <div class="wa-name">~ Ricardo S.</div>
                            <div style="color: #ffd700; margin-bottom: 10px; font-size: 0.9rem; letter-spacing: 2px;">★★★★★</div>
                            <p class="wa-text">Teníamos problemas con el olor a humedad en la zona de los perros. Con la primera aplicación notamos la diferencia. Es mágico y rinde una barbaridad. 🪄🐕</p>
                        </div>
                        <div class="wa-meta">
                            <span>Miércoles</span>
                            <span>1:30 pm</span>
                        </div>
                    </article>

                    <!-- Mensaje 9 -->
                    <article class="wa-bubble">
                        <div>
                            <div class="wa-name">~ Elena P.</div>
                            <div style="color: #ffd700; margin-bottom: 10px; font-size: 0.9rem; letter-spacing: 2px;">★★★★★</div>
                            <p class="wa-text">Tenemos un pequeño refugio temporal y Vetsept ha sido nuestra salvación. Desinfecta a nivel clínico y nos ayuda a mantener un ambiente sano para los perritos rescatados. 🏡🐶</p>
                        </div>
                        <div class="wa-meta">
                            <span>Miércoles</span>
                            <span>6:45 pm</span>
                        </div>
                    </article>

                    <!-- Mensaje 10 -->
                    <article class="wa-bubble">
                        <div>
                            <div class="wa-name">~ Valeria C.</div>
                            <div style="color: #ffd700; margin-bottom: 10px; font-size: 0.9rem; letter-spacing: 2px;">★★★★★</div>
                            <p class="wa-text">Lo uso para los tapetes y la cama de mi perrita. Neutraliza los olores casi al instante y no destiñe las telas. Nunca falta en mis compras del mes. 🛋️🧼</p>
                        </div>
                        <div class="wa-meta">
                            <span>Jueves</span>
                            <span>8:20 am</span>
                        </div>
                    </article>
                </div>
                <div class="flex-center gap-2 mt-2">
                    <button id="carousel-prev" aria-label="Anterior testimonio" class="btn" style="background: #fff; border: none; border-radius: 50%; width: 50px; height: 50px; box-shadow: 0 4px 10px rgba(0,0,0,0.15); display: flex; justify-content: center; align-items: center; color: #0d9488; padding:0;">
                        <span class="material-symbols-outlined" style="font-size: 32px;">chevron_left</span>
                    </button>
                    <button id="carousel-next" aria-label="Siguiente testimonio" class="btn" style="background: #fff; border: none; border-radius: 50%; width: 50px; height: 50px; box-shadow: 0 4px 10px rgba(0,0,0,0.15); display: flex; justify-content: center; align-items: center; color: #0d9488; padding:0;">
                        <span class="material-symbols-outlined" style="font-size: 32px;">chevron_right</span>
                    </button>
                </div>
            </div>
            

        </div>
    </section>

            </div>
        </div>
    </section>

    <!-- 4. INFORMACIÓN EDUCATIVA -->
    <section class="pain-section">
        <div class="container">
            <div class="edu-block">
                <!-- Bloque 1 -->
                <div class="text-left mb-4">
                    <h2 class="flex-start gap-2 mb-3" style="font-size: clamp(1.5rem, 4vw, 2.2rem);">
                        <span class="material-symbols-outlined text-blue" style="font-size: 2.5rem; flex-shrink: 0;">menu_book</span>
                        <div>Higiene en el hogar: <br><span class="text-blue">la clave para proteger a tus mascotas de virus y bacterias</span></div>
                    </h2>
                    <p style="font-size: 1.1rem; line-height: 1.8;">Las mascotas son parte de la familia. Comparten nuestros espacios, descansan en casa y conviven diariamente con niños y adultos. Por eso, <strong>mantener un entorno limpio y sanitizado no solo es una cuestión de orden, sino una acción directa de cuidado y prevención</strong> para su salud.</p>
                </div>

                <!-- Bloque 2 -->
                <div class="edu-card text-left mb-4">
                    <h2 class="flex-start gap-2 mb-3" style="font-size: clamp(1.4rem, 4vw, 2rem);">
                        <span class="material-symbols-outlined text-blue" style="font-size: 2.5rem; flex-shrink: 0;">help</span>
                        ¿Por qué la limpieza del hogar es tan importante para tus mascotas?
                    </h2>
                    <p class="mb-3" style="font-size: 1.1rem; line-height: 1.8;">Las superficies del hogar pueden convertirse en un <strong>punto de acumulación de microorganismos como virus y bacterias</strong>. Bebederos, pisos, camas, transportadoras y áreas de descanso son espacios donde <strong>las mascotas tienen contacto constante</strong> y donde una limpieza inadecuada puede representar un riesgo.</p>
                    
                    <h3 class="mb-3" style="font-size: 1.3rem; color: #333;">Una correcta sanitización ayuda a:</h3>
                    <div class="responsive-grid">
                        <div class="info-card flex-column gap-2">
                            <span class="material-symbols-outlined text-blue" style="font-size: 2rem;">trending_down</span> 
                            <span style="font-size: 1.05rem;">Reducir la carga microbiana y contagios en el entorno.</span>
                        </div>
                        <div class="info-card flex-column gap-2">
                            <span class="material-symbols-outlined text-blue" style="font-size: 2rem;">shield</span> 
                            <span style="font-size: 1.05rem;">Prevenir enfermedades gastrointestinales, respiratorias o dérmicas.</span>
                        </div>
                        <div class="info-card flex-column gap-2">
                            <span class="material-symbols-outlined text-blue" style="font-size: 2rem;">block</span> 
                            <span style="font-size: 1.05rem;">Eliminar malos olores causados por bacterias sin dañar a los animales.</span>
                        </div>
                        <div class="info-card flex-column gap-2">
                            <span class="material-symbols-outlined text-blue" style="font-size: 2rem;">home</span> 
                            <span style="font-size: 1.05rem;">Crear un ambiente más seguro para la convivencia diaria.</span>
                        </div>
                    </div>
                </div>

                <!-- Bloque 3: Sanitizar -->
                <div class="edu-card text-left mb-4" style="background: #ffffff; border: 1px solid #f0f0f0;">
                    <h2 class="flex-start gap-2 mb-3" style="font-size: clamp(1.4rem, 4vw, 2rem);">
                        <span class="material-symbols-outlined text-blue" style="font-size: 2.5rem; flex-shrink: 0;">sanitizer</span>
                        <div>Sanitizar <span class="text-blue">no es lo mismo que solo limpiar</span></div>
                    </h2>
                    <p style="font-size: 1.1rem; line-height: 1.8; margin: 0;">Limpiar elimina la suciedad visible, pero sanitizar va un paso más allá. La sanitización con VETSEPT está diseñada para disminuir significativamente la presencia de microorganismos que no siempre se ven a simple vista, pero que sí pueden afectar la salud de tus mascotas. Por eso es vital usar productos formulados específicamente para entornos con animales.</p>
                </div>

                <!-- Bloque 4: Seguridad -->
                <div class="edu-card text-left mb-4" style="background: #f4faeb; border: 1px solid #e1eed4;">
                    <h2 class="flex-start gap-2 mb-3" style="font-size: clamp(1.4rem, 4vw, 2rem);">
                        <span class="material-symbols-outlined text-green" style="font-size: 2.5rem; flex-shrink: 0;">favorite</span>
                        <div>Seguridad ante todo: <br><span class="text-green">productos pensados para hogares con mascotas</span></div>
                    </h2>
                    <p style="font-size: 1.1rem; line-height: 1.8; margin: 0;">La mayoría de los productos que están en tu cocina ahora mismo no fueron formulados pensando en una casa con animales.</p>
                    <p style="font-size: 1.1rem; line-height: 1.8; margin: 16px 0 0;"><strong>VETSEPT sí.</strong> Para los dueños que investigan antes de comprar. Para los que leen la etiqueta. Para los que no usan cualquier cosa cerca de quien importa.</p>
                    <p style="font-size: 0.9rem; color: #888; margin-top: 12px; font-style: italic;">Sanitizante de superficies. No aplicar sobre animales o personas.</p>
                </div>

                <!-- Bloque 5 -->
                <div class="edu-card text-left" style="background: #eef5f9; border: 1px solid #d0e3ec;">
                    <h2 class="flex-start gap-2 mb-3" style="font-size: clamp(1.4rem, 4vw, 2rem);">
                        <span class="material-symbols-outlined text-blue" style="font-size: 2.5rem; flex-shrink: 0;">fact_check</span>
                        Tu rutina de higiene recomendada
                    </h2>
                    <p class="mb-3" style="font-size: 1.1rem; line-height: 1.8;">Implementar esta rutina sencilla con <strong>VETSEPT Plus</strong> marcará la diferencia desde el primer uso:</p>
                    <div class="responsive-grid">
                         <div class="info-card">
                                <span class="material-symbols-outlined text-blue mb-1" style="font-size: 2rem; display: block;">mop</span>
                                <strong class="mb-1" style="display: block;">Sanitiza pisos y superficies</strong>
                                <span style="font-size: 0.95rem; color: #555;">para que tu mascota descanse en un lugar libre de infecciones.</span>
                                <small class="routine-reminder">Aplica en superficie. Deja secar antes del contacto.</small>
                            </div>
                            <div class="info-card">
                                <span class="material-symbols-outlined text-blue mb-1" style="font-size: 2rem; display: block;">cleaning_services</span>
                                <strong class="mb-1" style="display: block;">Limpia platos y juguetes</strong>
                                <span style="font-size: 0.95rem; color: #555;">para prevenir enfermedades gastrointestinales por bacterias.</span>
                                <small class="routine-reminder">Aplica en superficie. Deja secar antes del contacto.</small>
                            </div>
                            <div class="info-card">
                                <span class="material-symbols-outlined text-blue mb-1" style="font-size: 2rem; display: block;">inventory_2</span>
                                <strong class="mb-1" style="display: block;">Desinfecta camas y transportadoras</strong>
                                <span style="font-size: 0.95rem; color: #555;">para evitar malos olores y reacciones alérgicas persistentes.</span>
                                <small class="routine-reminder">Aplica en superficie. Deja secar antes del contacto.</small>
                            </div>
                            <div class="info-card">
                                <span class="material-symbols-outlined text-blue mb-1" style="font-size: 2rem; display: block;">health_and_safety</span>
                                <strong class="mb-1" style="display: block;">Refuerza la higiene tras los paseos</strong>
                                <span style="font-size: 0.95rem; color: #555;">para que los virus de la calle no entren a tu hogar.</span>
                                <small class="routine-reminder">Aplica en superficie. Deja secar antes del contacto.</small>
                            </div>
                    </div>
                    <div class="routine-closing">
                        <p>Así se ve la rutina de alguien que ya resolvió esto.</p>
                        <p class="routine-closing-tagline">Limpio. Seguro. Sin culpa.</p>
                        <div style="margin-top:16px;">
                            <button data-open-kit-modal="true" data-kit-name="VETSEPT Home &amp; Pets Plus — Sanitizante Profesional" class="btn btn-primary">Quiero empezar hoy →</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 5. FINAL CTA -->
    <section class="final-cta">
        <div class="container final-cta__content">
            <h2 class="final-cta-title"><span class="material-symbols-outlined final-cta-icon">auto_awesome</span> Un entorno limpio es bienestar diario</h2>
            <p>La prevención empieza en casa. Mantener un ambiente fresco y seguro reduce riesgos invisibles y permite que tus mascotas jueguen, descansen y convivan con total tranquilidad.</p>
            <p>La higiene no es solo una tarea del hogar, es una muestra de amor y responsabilidad. Invertir en productos diseñados para la sanitización segura del hogar es una decisión inteligente para quienes buscan proteger la salud de su familia todos los días.</p>
            
            <button data-open-kit-modal="true" data-kit-name="VETSEPT Home &amp; Pets Plus — Sanitizante Profesional" class="btn btn-primary btn-full final-cta-button">Quiero el mío →</button>
        </div>
    </section>

    <!-- Modal de Kits -->
    <div class="fx-modal" id="fx-kit-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="fx-kit-modal-title">
        <div class="fx-modal-overlay" data-close-kit-modal></div>
        <div class="fx-modal-content">
            <button class="fx-modal-close" aria-label="Cerrar modal" data-close-kit-modal>&times;</button>
            <div class="fx-modal-header">
                <h2 class="fx-modal-title" id="fx-kit-modal-title">Solicitar <span id="fx-kit-modal-name">Kit</span></h2>
                <p class="fx-modal-subtitle">Elige cómo prefieres agendar y procesar tu pedido:</p>
            </div>
            
            <div class="fx-modal-options">
                <form id="fx-kit-whatsapp-form" class="fx-modal-form" novalidate>
                    <div class="field">
                        <label for="kw_name">Nombre *</label>
                        <input type="text" id="kw_name" required placeholder="Tu nombre">
                        <small class="error-msg" id="error-name" style="color:red; display:none;">Requerido</small>
                    </div>
                    <div class="field">
                        <label for="kw_email">Correo *</label>
                        <input type="email" id="kw_email" required placeholder="tu@correo.com">
                        <small class="error-msg" id="error-email" style="color:red; display:none;">Correo inválido</small>
                    </div>
                    <div class="field fx-address-wrapper">
                        <label for="kw_address">Dirección de entrega *</label>
                        <div class="fx-address-input-group">
                            <input type="text" id="kw_address" required placeholder="Calle, Número, Colonia, Ciudad, C.P.">
                            <button type="button" class="fx-btn-icon-only" id="fx_btn_geolocate" aria-label="Usar mi ubicación actual" title="Usar mi ubicación actual">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                            </button>
                        </div>
                        <small class="error-msg" id="error-address" style="color:red; display:none;">Requerido</small>
                    </div>
                    <div class="fx-qty-field">
                        <label>Cantidad de unidades *</label>
                        <div class="fx-qty-controls">
                            <button type="button" class="fx-qty-btn" id="kw_qty_minus" aria-label="Reducir cantidad">&minus;</button>
                            <input type="number" id="kw_qty" value="1" min="1" step="1" required>
                            <button type="button" class="fx-qty-btn" id="kw_qty_plus" aria-label="Aumentar cantidad">&plus;</button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full fx-submit-button">
                        Enviar por WhatsApp <span class="material-symbols-outlined send-icon">send</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- 6. CONTACTO -->
    <section id="contacto" class="contact-section">
        <div class="container">
            <div class="contact-header">
                <h2 class="section-title section-title--blue">¿Tienes alguna duda adicional?</h2>
                <p class="section-copy">Envíanos un mensaje y nuestro equipo se pondrá en contacto contigo lo antes posible.</p>
            </div>
            <div class="contact-form-wrapper">
                <form id="fx-contact-form" class="fx-form" novalidate>
                    <div class="field">
                        <label for="fx_name">Nombre *</label>
                        <input type="text" id="fx_name" name="fx_name" required placeholder="Tu nombre">
                    </div>
                    <div class="field">
                        <label for="fx_email">Correo Electrónico *</label>
                        <input type="email" id="fx_email" name="fx_email" required placeholder="tu@correo.com">
                    </div>
                    <div class="field">
                        <label for="fx_phone">Teléfono (opcional)</label>
                        <input type="tel" id="fx_phone" name="fx_phone" placeholder="10 dígitos">
                    </div>
                    <div class="field">
                        <label for="fx_message">Mensaje *</label>
                        <textarea id="fx_message" name="fx_message" required placeholder="¿En qué te podemos ayudar?" rows="4"></textarea>
                    </div>
                    <!-- Honeypot -->
                    <div style="display:none;">
                        <input type="text" name="fx_website" id="fx_website" value="">
                    </div>
                    <button type="submit" class="btn btn-primary btn-full fx-submit-button">
                        Enviar mensaje <span class="material-symbols-outlined">send</span>
                    </button>
                    <div id="contact-form-response" style="margin-top: 15px; font-weight: bold; text-align: center;"></div>
                </form>
            </div>
        </div>
    </section>

</main>

<footer class="site-footer">
    <div class="container">
        <p>Vetsept Home &amp; Pets &copy; <?php echo date('Y'); ?>. Todos los derechos reservados.</p>
        <div style="margin-top: 30px; display: flex; justify-content: center;">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/LOGO VETSEPT.png" alt="Vetsept" style="max-width: 180px; height: auto;">
        </div>
        <div class="footer-links" style="margin-top: 24px;">
            <a href="<?php echo esc_url(home_url('/contacto')); ?>">Contacto</a>
            <a href="<?php echo esc_url(home_url('/terminos-y-condiciones')); ?>">Términos y Condiciones</a>
            <a href="<?php echo esc_url(home_url('/politica-de-privacidad')); ?>">Política de Privacidad</a>
        </div>
        <p class="footer-disclaimer" style="margin-top: 18px;">Sanitizante de superficies. No aplicar directamente sobre animales o personas. Mantener fuera del alcance de niños. Leer etiqueta antes de usar.</p>
    </div>
</footer>

<!-- Sticky CTA Mobile -->
<div class="sticky-cta-bar" id="sticky-cta-bar">
    <div class="sticky-cta-inner">
        <span class="sticky-cta-label">VETSEPT Plus</span>
        <button data-open-kit-modal="true" data-kit-name="VETSEPT Home &amp; Pets Plus — Sanitizante Profesional" class="btn sticky-cta-btn">Quiero el mío</button>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
