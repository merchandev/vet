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
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<!-- 1. BARRAS DE NAVEGACIÓN Y AVISO -->
<div class="top-bar">
    <span class="material-symbols-outlined" style="vertical-align: text-bottom; font-size: 1.2em; margin-right: 5px;">local_shipping</span> ENVÍO GRATIS a todo México en compras a partir de 2 kits
</div>

<header class="site-header">
    <div class="container">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--color-blue)"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            VETSEPT <span>Home & Pets</span>
        </a>
        <a href="#comprar" class="btn btn-primary" style="padding: 10px 20px; font-size:1rem;">Comprar VETSEPT</a>
    </div>
</header>

<main>

    <!-- 1. HERO SECTION -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div style="margin-bottom: 15px; font-weight: bold; color: var(--color-blue); display: flex; align-items: center; gap: 8px;">
                    <span class="material-symbols-outlined">pets</span> VETSEPT HOME & PETS
                </div>
                <h1>Sanitización Profesional para Hogares con Mascotas</h1>
                <h2 style="font-weight: 600; color: #333; margin-bottom: 10px;">Limpio. Seguro. Sin culpa.</h2>
                <h2>Protege a tu familia eliminando olores y desinfectando las superficies con las que tus mascotas tienen contacto. Desarrollado con tecnología profesional y máximo nivel de inocuidad (99.999%), adaptado para el bienestar de tu hogar.</h2>
                <div class="hero-cta">
                    <a href="#comprar" class="btn btn-primary hero-btn-primary">ADQUIRIR MI KIT</a>
                </div>
            </div>
            <div class="hero-image">
                <div class="safe-pets-image-wrapper pain-edu-split__visual">
                    <img src="https://vet.arturomerchan.com/wp-content/themes/index/assets/images/VETSEP-AD03.png" alt="Mascotas seguras con VETSEPT Home & Pets" class="safe-pets-image" loading="lazy" style="width: 100%; height: auto; border-radius: 12px; display: block;">
                </div>
            </div>
        </div>
    </section>

    <!-- 2. OFERTA Y PRICING (Kit Principal) -->
    <section id="comprar" class="pricing-section" style="background-color: #f9f9f9; padding: 60px 0;">
        <div class="container">
            <div class="pricing-cards">
                <div class="pricing-card popular" style="max-width: 500px; width: 100%; text-align: center;">
                    <div class="popular-badge" style="font-size: 1.1rem; padding: 8px 15px;"><span class="material-symbols-outlined" style="vertical-align:text-bottom;font-size:1.2em;">star</span> Oferta Principal</div>
                    <h3 style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 10px;"><span class="material-symbols-outlined" style="font-size: 1.5em; color: var(--color-blue);">inventory_2</span> KIT VETSEPT HOME & PETS REGULAR</h3>
                    <div class="price" style="font-size: 3rem; font-weight: bold; color: #333;">$390.00 <span style="font-size: 1.2rem; color: #666; font-weight: normal;">MXN</span></div>
                    <p style="margin-bottom:20px; font-size: 1.1rem; color:#555;">Una solución completa y de alto rendimiento para mantener tus espacios impecables y seguros. <strong style="color: var(--color-blue);">ELIMINA OLORES.</strong></p>
                    
                    <div style="text-align: left; margin-bottom: 15px; font-weight: bold; font-size: 1.1rem;">EL KIT INCLUYE:</div>
                    <ul style="text-align: left;">
                        <li style="align-items: flex-start; margin-bottom: 15px;"><span class="material-symbols-outlined check-icon" style="font-size:1.5rem; margin-top: 3px;">water_drop</span> <span><strong>Sobre de 70 grs de VETSEPT HOME & PETS REGULAR</strong><br>(Concentrado de tecnología profesional. ¡Rinde hasta 70 LITROS!)</span></li>
                        <li style="align-items: flex-start; margin-bottom: 15px;"><span class="material-symbols-outlined check-icon" style="font-size:1.5rem; margin-top: 3px;">cleaning_services</span> <span><strong>50 pz de TOALLITAS SANITIZANTES VETSEPT HOME & PETS</strong><br>(Limpia y desinfecta superficies de forma rápida y práctica)</span></li>
                        <li style="align-items: flex-start; margin-bottom: 15px;"><span class="material-symbols-outlined check-icon" style="font-size:1.5rem; margin-top: 3px;">sanitizer</span> <span><strong>ATOMIZADOR de 1LT</strong><br>(Para una fácil aplicación en cualquier espacio)</span></li>
                    </ul>
                    <button class="btn btn-primary" style="font-size:1.3rem; padding:20px; margin-top: 20px; width: 100%; display: flex; align-items: center; justify-content: center; gap: 10px;" data-open-kit-modal="true" data-kit-name="Kit Vetsept Home & Pets Regular (Precio: $390.00 MXN)">
                        Comprar Kit Vetsept <span class="material-symbols-outlined">shopping_cart</span>
                    </button>
                    <div style="margin-top: 15px; font-size: 0.95rem; color: #555; text-align: center; display: flex; align-items: center; justify-content: center; gap: 5px;">
                        <span class="material-symbols-outlined" style="font-size: 1.2rem; color: var(--color-green);">local_shipping</span> Envío Gratis a todo México a partir de 2 kits
                    </div>
                    <div style="margin-top: 25px; display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; padding-top: 20px; border-top: 1px solid #eaeaea;">
                        <div style="display: flex; align-items: center; gap: 5px; font-size: 0.9rem; color: #666;">
                            <span class="material-symbols-outlined" style="font-size: 1.3rem;">lock</span> Pago Seguro
                        </div>
                        <div style="display: flex; align-items: center; gap: 5px; font-size: 0.9rem; color: #666;">
                            <span class="material-symbols-outlined" style="font-size: 1.3rem;">verified</span> Garantía 30 días
                        </div>
                        <div style="display: flex; align-items: center; gap: 5px; font-size: 0.9rem; color: #666;">
                            <span class="material-symbols-outlined" style="font-size: 1.3rem;">credit_card</span> Tarjeta o Efectivo
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2.5 VIDEO + CARACTERÍSTICAS DESTACADAS -->
    <section class="product-solution-grid">
        <div class="container">
            <h2 style="font-size: 2rem; color: var(--color-blue); margin-bottom: 32px;">Mira cómo funciona VETSEPT en el hogar</h2>
            <div class="product-solution-grid__inner">
                <div class="solution-video-column">
                    <div class="hero-video-wrapper" style="width: 100%;">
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
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; flex-wrap: wrap; margin-bottom: 20px;">
                        <h2 style="text-align: left; font-size: clamp(1.9rem, 3vw, 2.4rem); margin: 0; line-height: 1.1;">Características destacadas <br><span style="color:var(--color-green);">de nuestra fórmula</span>.</h2>
                    </div>
                    <div class="benefits-grid">
                        <div class="benefit-item">
                            <div class="benefit-icon" style="font-size: 2.5rem; display:flex; align-items:center; justify-content:center;"><span class="material-symbols-outlined" style="font-size:inherit;">pets</span></div>
                            <div class="benefit-content">
                                <h3>Seguro para mascotas</h3>
                                <p>Apto para perros, gatos, conejos y aves.</p>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon" style="font-size: 2.5rem; display:flex; align-items:center; justify-content:center;"><span class="material-symbols-outlined" style="font-size:inherit;">coronavirus</span></div>
                            <div class="benefit-content">
                                <h3>Efectivo</h3>
                                <p>Elimina el 99.999% de virus y bacterias.</p>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon" style="font-size: 2.5rem; display:flex; align-items:center; justify-content:center;"><span class="material-symbols-outlined" style="font-size:inherit;">timer</span></div>
                            <div class="benefit-content">
                                <h3>Fácil de usar</h3>
                                <p>Para el día a día.</p>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon" style="font-size: 2.5rem; display:flex; align-items:center; justify-content:center;"><span class="material-symbols-outlined" style="font-size:inherit;">eco</span></div>
                            <div class="benefit-content">
                                <h3>Olor neutro</h3>
                                <p>Elimina malos olores sin dejar aromas químicos fuertes.</p>
                            </div>
                        </div>
                    </div>
                    <div style="text-align: center; margin-top: 40px; padding: 40px; background: rgba(0,0,0,0.03); border-radius: 12px; border: 1px solid #eee;">
                        <h3 style="color: var(--color-blue); margin-bottom: 15px; font-size: 1.8rem; display: flex; align-items: center; justify-content: center; gap: 10px;">
                            <span class="material-symbols-outlined" style="font-size: 2rem;">verified_user</span> Respaldo que da tranquilidad
                        </h3>
                        <p style="font-size: 1.2rem; max-width: 800px; margin: 0 auto; color: #444; line-height: 1.6;">Una solución de sanitización desarrollada bajo estándares profesionales (ideal para clínicas, veterinarias y hogares), pensada exclusivamente para el bienestar de tu familia y tus mascotas.</p>
                    </div>
                    <div class="solution-grid-cta" style="margin-top: 30px; text-align: center;">
                        <a href="#comprar" class="btn btn-primary">Comprar ahora</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2.5 REVIEWS UGC -->
    <section class="reviews-section" style="padding: 60px 0; background-color: #fff;">
        <div class="container">
            <div style="text-align: center; margin-bottom: 40px;">
                <h2 style="font-size: 2.2rem; color: var(--color-blue);">Familias que ya confían en VETSEPT</h2>
                <p style="font-size: 1.1rem; color: #666;">Únete a miles de hogares que protegen a sus mascotas sin usar químicos tóxicos.</p>
            </div>
            <style>
                .wa-carousel {
                    display: flex;
                    overflow-x: auto;
                    scroll-snap-type: x mandatory;
                    gap: 20px;
                    padding: 20px 10px 30px;
                    scrollbar-width: thin;
                    scrollbar-color: #075e54 #ddd;
                }
                .wa-carousel::-webkit-scrollbar {
                    height: 10px;
                }
                .wa-carousel::-webkit-scrollbar-track {
                    background: #ddd;
                    border-radius: 5px;
                }
                .wa-carousel::-webkit-scrollbar-thumb {
                    background: #075e54;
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
                    color: #075e54;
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

            <div style="background-color: #efeae2; padding: 40px 20px; border-radius: 20px; box-shadow: inset 0 0 20px rgba(0,0,0,0.05); background-image: url('https://user-images.githubusercontent.com/15075759/28719144-86dc0f70-73b1-11e7-911d-60d70fcded21.png'); background-blend-mode: overlay; position: relative;">

                <div id="wa-carousel-slider" class="wa-carousel">
                    <!-- Mensaje 1 -->
                    <div class="wa-bubble">
                        <div>
                            <div class="wa-name">~ Mariana López</div>
                            <div style="color: #ffd700; margin-bottom: 10px; font-size: 0.9rem; letter-spacing: 2px;">★★★★★</div>
                            <p class="wa-text">Tengo 3 perros y el olor a veces era insoportable. Desde que uso Vetsept, la casa huele a limpio, sin ese perfume mareador de otros productos. ¡Me encanta que es seguro para ellos! 🐶💚</p>
                        </div>
                        <div class="wa-meta">
                            <span>Hoy</span>
                            <span>10:24 am</span>
                        </div>
                    </div>
                    
                    <!-- Mensaje 2 -->
                    <div class="wa-bubble">
                        <div>
                            <div class="wa-name">~ Roberto G.</div>
                            <div style="color: #ffd700; margin-bottom: 10px; font-size: 0.9rem; letter-spacing: 2px;">★★★★★</div>
                            <p class="wa-text">Mi gato es muy delicado y siempre le daban alergias los limpiadores normales. Con Vetsept no ha tenido ningún problema y limpia súper bien los accidentes fuera del arenero. 🐱✨</p>
                        </div>
                        <div class="wa-meta">
                            <span>Hoy</span>
                            <span>11:45 am</span>
                        </div>
                    </div>

                    <!-- Mensaje 3 -->
                    <div class="wa-bubble">
                        <div>
                            <div class="wa-name">~ Familia Pérez</div>
                            <div style="color: #ffd700; margin-bottom: 10px; font-size: 0.9rem; letter-spacing: 2px;">★★★★★</div>
                            <p class="wa-text">El rendimiento es brutal. Preparo mis botellas rociadoras y me duran muchísimo. Definitivamente la mejor inversión para proteger a mis mascotas y mi hogar. 💯</p>
                        </div>
                        <div class="wa-meta">
                            <span>Ayer</span>
                            <span>2:30 pm</span>
                        </div>
                    </div>

                    <!-- Mensaje 4 -->
                    <div class="wa-bubble">
                        <div>
                            <div class="wa-name">~ Sofía M.</div>
                            <div style="color: #ffd700; margin-bottom: 10px; font-size: 0.9rem; letter-spacing: 2px;">★★★★★</div>
                            <p class="wa-text">Lo usamos en nuestra clínica y ahora también en mi casa. Saber que tiene un nivel de sanitización profesional me da toda la tranquilidad. Adiós a las bacterias. 🦠🚫</p>
                        </div>
                        <div class="wa-meta">
                            <span>Ayer</span>
                            <span>5:15 pm</span>
                        </div>
                    </div>

                    <!-- Mensaje 5 -->
                    <div class="wa-bubble">
                        <div>
                            <div class="wa-name">~ Carlos T.</div>
                            <div style="color: #ffd700; margin-bottom: 10px; font-size: 0.9rem; letter-spacing: 2px;">★★★★★</div>
                            <p class="wa-text">Ideal si tienes un cachorro aprendiendo a ir al baño. Neutraliza el olor de la orina al instante y no deja residuos pegajosos en el piso. 10/10. 🐕</p>
                        </div>
                        <div class="wa-meta">
                            <span>Lunes</span>
                            <span>9:05 am</span>
                        </div>
                    </div>

                    <!-- Mensaje 6 -->
                    <div class="wa-bubble">
                        <div>
                            <div class="wa-name">~ Andrea V.</div>
                            <div style="color: #ffd700; margin-bottom: 10px; font-size: 0.9rem; letter-spacing: 2px;">★★★★★</div>
                            <p class="wa-text">Tengo un conejito y dos aves, soy muy cuidadosa con lo que uso para limpiar. Vetsept es el único que no les irrita y mantiene sus jaulas impecables. 🐰✨</p>
                        </div>
                        <div class="wa-meta">
                            <span>Lunes</span>
                            <span>4:20 pm</span>
                        </div>
                    </div>
                </div>
                <div style="display: flex; justify-content: center; gap: 20px; margin-top: 10px;">
                    <button onclick="document.getElementById('wa-carousel-slider').scrollBy({left: -320, behavior: 'smooth'})" aria-label="Anterior testimonio" style="background: #fff; border: none; border-radius: 50%; width: 50px; height: 50px; box-shadow: 0 4px 10px rgba(0,0,0,0.15); cursor: pointer; display: flex; justify-content: center; align-items: center; color: #075e54;">
                        <span class="material-symbols-outlined" style="font-size: 32px;">chevron_left</span>
                    </button>
                    <button onclick="document.getElementById('wa-carousel-slider').scrollBy({left: 320, behavior: 'smooth'})" aria-label="Siguiente testimonio" style="background: #fff; border: none; border-radius: 50%; width: 50px; height: 50px; box-shadow: 0 4px 10px rgba(0,0,0,0.15); cursor: pointer; display: flex; justify-content: center; align-items: center; color: #075e54;">
                        <span class="material-symbols-outlined" style="font-size: 32px;">chevron_right</span>
                    </button>
                </div>
            </div>
            

        </div>
    </section>

    <!-- 3. CARACTERÍSTICAS DESTACADAS -->
    <section class="solution-section">
        <div class="container">
            <h2>Características destacadas <br><span style="color:var(--color-green);">de nuestra fórmula</span>.</h2>
            <div class="benefits-grid">
                <div class="benefit-item">
                    <div class="benefit-icon" style="font-size: 2.5rem; display:flex; align-items:center; justify-content:center;"><span class="material-symbols-outlined" style="font-size:inherit;">pets</span></div>
                    <div class="benefit-content">
                        <h3>Seguro para mascotas</h3>
                        <p>Apto para perros, gatos, conejos y aves.</p>
                    </div>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon" style="font-size: 2.5rem; display:flex; align-items:center; justify-content:center;"><span class="material-symbols-outlined" style="font-size:inherit;">coronavirus</span></div>
                    <div class="benefit-content">
                        <h3>Efectivo</h3>
                        <p>Elimina el 99.999% de virus y bacterias.</p>
                    </div>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon" style="font-size: 2.5rem; display:flex; align-items:center; justify-content:center;"><span class="material-symbols-outlined" style="font-size:inherit;">timer</span></div>
                    <div class="benefit-content">
                        <h3>Fácil de usar</h3>
                        <p>Para el día a día.</p>
                    </div>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon" style="font-size: 2.5rem; display:flex; align-items:center; justify-content:center;"><span class="material-symbols-outlined" style="font-size:inherit;">eco</span></div>
                    <div class="benefit-content">
                        <h3>Olor neutro</h3>
                        <p>Elimina malos olores sin dejar aromas químicos fuertes.</p>
                    </div>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 40px; padding: 40px; background: rgba(0,0,0,0.03); border-radius: 12px; border: 1px solid #eee;">
                <h3 style="color: var(--color-blue); margin-bottom: 15px; font-size: 1.8rem; display: flex; align-items: center; justify-content: center; gap: 10px;">
                    <span class="material-symbols-outlined" style="font-size: 2rem;">verified_user</span> Respaldo que da tranquilidad
                </h3>
                <p style="font-size: 1.2rem; max-width: 800px; margin: 0 auto; color: #444; line-height: 1.6;">Una solución de sanitización desarrollada bajo estándares profesionales (ideal para clínicas, veterinarias y hogares), pensada exclusivamente para el bienestar de tu familia y tus mascotas.</p>
            </div>
        </div>
    </section>

    <!-- 4. INFORMACIÓN EDUCATIVA -->
    <section class="pain-section" style="background-color: #fff; padding: 80px 0;">
        <div class="container">
            <div style="display: flex; flex-direction: column; gap: 60px;">
                
                <!-- Bloque 1 -->
                <div style="display: grid; grid-template-columns: 1fr; gap: 30px; align-items: center; text-align: left;">
                    <div>
                        <h2 style="text-align: left; font-size: clamp(1.5rem, 4vw, 2.2rem); margin-bottom: 20px; display: flex; align-items: flex-start; gap: 12px;">
                            <span class="material-symbols-outlined" style="font-size: 2.5rem; color: var(--color-blue); flex-shrink: 0;">menu_book</span>
                            <div>Higiene en el hogar: <br><span style="color:var(--color-blue);">la clave para proteger a tus mascotas de virus y bacterias</span></div>
                        </h2>
                        <p style="font-size: 1.1rem; line-height: 1.8;">Las mascotas son parte de la familia. Comparten nuestros espacios, descansan en casa y conviven diariamente con niños y adultos. Por eso, <strong>mantener un entorno limpio y sanitizado no solo es una cuestión de orden, sino una acción directa de cuidado y prevención</strong> para su salud.</p>
                    </div>
                </div>

                <!-- Bloque 2 -->
                <div style="background: #f4f7f6; padding: 50px; border-radius: 16px; text-align: left;">
                    <h2 style="text-align: left; font-size: clamp(1.4rem, 4vw, 2rem); margin-bottom: 20px; display: flex; align-items: flex-start; gap: 12px;">
                        <span class="material-symbols-outlined" style="font-size: 2.5rem; color: var(--color-blue); flex-shrink: 0;">help</span>
                        ¿Por qué la limpieza del hogar es tan importante para tus mascotas?
                    </h2>
                    <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 25px;">Las superficies del hogar pueden convertirse en un <strong>punto de acumulación de microorganismos como virus y bacterias</strong>. Bebederos, pisos, camas, transportadoras y áreas de descanso son espacios donde <strong>las mascotas tienen contacto constante</strong> y donde una limpieza inadecuada puede representar un riesgo.</p>
                    
                    <h3 style="font-size: 1.3rem; margin-bottom: 20px; color: #333;">Una correcta sanitización ayuda a:</h3>
                    <div class="responsive-grid">
                        <div style="display: flex; align-items: flex-start; gap: 15px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                            <span class="material-symbols-outlined" style="font-size: 2rem; color: var(--color-blue);">trending_down</span> 
                            <span style="font-size: 1.05rem;">Reducir la carga microbiana y contagios en el entorno.</span>
                        </div>
                        <div style="display: flex; align-items: flex-start; gap: 15px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                            <span class="material-symbols-outlined" style="font-size: 2rem; color: var(--color-blue);">shield</span> 
                            <span style="font-size: 1.05rem;">Prevenir enfermedades gastrointestinales, respiratorias o dérmicas.</span>
                        </div>
                        <div style="display: flex; align-items: flex-start; gap: 15px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                            <span class="material-symbols-outlined" style="font-size: 2rem; color: var(--color-blue);">block</span> 
                            <span style="font-size: 1.05rem;">Eliminar malos olores causados por bacterias sin dañar a los animales.</span>
                        </div>
                        <div style="display: flex; align-items: flex-start; gap: 15px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                            <span class="material-symbols-outlined" style="font-size: 2rem; color: var(--color-blue);">home</span> 
                            <span style="font-size: 1.05rem;">Crear un ambiente más seguro para la convivencia diaria.</span>
                        </div>
                    </div>
                </div>

                <!-- Bloques 3–4: Sanitizar + Seguridad -->
                <div style="display: flex; flex-direction: column; gap: 36px; text-align: left;">
                    <div>
                        <h2 style="text-align: left; font-size: clamp(1.5rem, 4vw, 2.2rem); margin-bottom: 20px; display: flex; align-items: flex-start; gap: 12px;">
                            <span class="material-symbols-outlined" style="font-size: 2.5rem; color: var(--color-blue); flex-shrink: 0;">sanitizer</span>
                            <div>Sanitizar <span style="color:var(--color-blue);">no es lo mismo que solo limpiar</span></div>
                        </h2>
                        <p style="font-size: 1.1rem; line-height: 1.8;">Limpiar elimina la suciedad visible, pero sanitizar va un paso más allá. La sanitización con VETSEPT está diseñada para disminuir significativamente la presencia de microorganismos que no siempre se ven a simple vista, pero que sí pueden afectar la salud de tus mascotas. Por eso es vital usar productos formulados específicamente para entornos con animales.</p>
                    </div>
                    <div>
                        <h2 style="text-align: left; font-size: clamp(1.5rem, 4vw, 2.2rem); margin-bottom: 20px; display: flex; align-items: flex-start; gap: 12px;">
                            <span class="material-symbols-outlined" style="font-size: 2.5rem; color: var(--color-green); flex-shrink: 0;">favorite</span>
                            <div>Seguridad ante todo: <br><span style="color:var(--color-green);">productos pensados para hogares con mascotas</span></div>
                        </h2>
                        <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 20px;">No todos los desinfectantes son aptos para uso alrededor de animales. Muchos químicos pueden ser agresivos, irritantes o dejar residuos peligrosos. VETSEPT cumple con todo lo que necesitas:</p>
                        <ul style="list-style: none; padding: 0;">
                            <li style="margin-bottom: 15px; display: flex; align-items: center; gap: 12px; font-size: 1.1rem;"><span class="material-symbols-outlined" style="color:var(--color-green); font-size: 1.5rem;">check_circle</span> Alta eficacia como desinfectante de alto nivel.</li>
                            <li style="margin-bottom: 15px; display: flex; align-items: center; gap: 12px; font-size: 1.1rem;"><span class="material-symbols-outlined" style="color:var(--color-green); font-size: 1.5rem;">check_circle</span> Fórmulas seguras y no tóxicas para uso cotidiano.</li>
                            <li style="margin-bottom: 15px; display: flex; align-items: center; gap: 12px; font-size: 1.1rem;"><span class="material-symbols-outlined" style="color:var(--color-green); font-size: 1.5rem;">check_circle</span> No es abrasivo ni corrosivo.</li>
                            <li style="margin-bottom: 15px; display: flex; align-items: center; gap: 12px; font-size: 1.1rem;"><span class="material-symbols-outlined" style="color:var(--color-green); font-size: 1.5rem;">check_circle</span> Espacios inocuos sin olores fuertes ni residuos dañinos.</li>
                        </ul>
                    </div>
                </div>

                <!-- Bloque 5 -->
                <div style="background: #eef5f9; padding: 50px; border-radius: 16px; border: 1px solid #d0e3ec; text-align: left;">
                    <h2 style="text-align: left; font-size: clamp(1.4rem, 4vw, 2rem); margin-bottom: 20px; display: flex; align-items: flex-start; gap: 12px;">
                        <span class="material-symbols-outlined" style="font-size: 2.5rem; color: var(--color-blue); flex-shrink: 0;">fact_check</span>
                        Tu rutina de higiene recomendada
                    </h2>
                    <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 25px;">Implementar una rutina sencilla con tu Kit Vetsept marcará una gran diferencia:</p>
                    <div class="responsive-grid">
                        <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                            <span class="material-symbols-outlined" style="color:var(--color-blue); font-size: 2rem; margin-bottom: 10px; display: block;">mop</span>
                            <strong style="display: block; margin-bottom: 5px;">Sanitiza pisos y superficies</strong>
                            <span style="font-size: 0.95rem; color: #555;">para que tu mascota descanse en un lugar libre de infecciones.</span>
                        </div>
                        <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                            <span class="material-symbols-outlined" style="color:var(--color-blue); font-size: 2rem; margin-bottom: 10px; display: block;">cleaning_services</span>
                            <strong style="display: block; margin-bottom: 5px;">Limpia platos y juguetes</strong>
                            <span style="font-size: 0.95rem; color: #555;">para prevenir enfermedades gastrointestinales por bacterias.</span>
                        </div>
                        <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                            <span class="material-symbols-outlined" style="color:var(--color-blue); font-size: 2rem; margin-bottom: 10px; display: block;">inventory_2</span>
                            <strong style="display: block; margin-bottom: 5px;">Desinfecta camas y transportadoras</strong>
                            <span style="font-size: 0.95rem; color: #555;">para evitar malos olores y reacciones alérgicas persistentes.</span>
                        </div>
                        <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                            <span class="material-symbols-outlined" style="color:var(--color-blue); font-size: 2rem; margin-bottom: 10px; display: block;">health_and_safety</span>
                            <strong style="display: block; margin-bottom: 5px;">Refuerza la higiene tras los paseos</strong>
                            <span style="font-size: 0.95rem; color: #555;">para que los virus de la calle no entren a tu hogar.</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 5. FINAL CTA -->
    <section class="final-cta" style="padding: 80px 0; background: linear-gradient(135deg, var(--color-blue) 0%, #001f3f 100%); color: #fff;">
        <div class="container" style="text-align: center;">
            <h2 style="color: #fff; font-size: clamp(1.6rem, 5vw, 2.5rem); margin-bottom: 20px; display: flex; align-items: center; justify-content: center; gap: 15px; flex-wrap: wrap; text-align: center;">
                <span class="material-symbols-outlined" style="font-size: 3rem; color: #ffd700; flex-shrink: 0;">auto_awesome</span> Un entorno limpio es bienestar diario
            </h2>
            <p style="font-size: 1.2rem; line-height: 1.8; max-width: 800px; margin: 0 auto 20px; color: #e0e0e0;">La prevención empieza en casa. Mantener un ambiente fresco y seguro reduce riesgos invisibles y permite que tus mascotas jueguen, descansen y convivan con total tranquilidad.</p>
            <p style="font-size: 1.2rem; line-height: 1.8; max-width: 800px; margin: 0 auto 40px; color: #e0e0e0;">La higiene no es solo una tarea del hogar, es una muestra de amor y responsabilidad. Invertir en productos diseñados para la sanitización segura del hogar es una decisión inteligente para quienes buscan proteger la salud de su familia todos los días.</p>
            
            <a href="#comprar" class="btn btn-primary" style="font-size: 1.3rem; padding: 20px 40px; background-color: var(--color-green); border-color: var(--color-green); border-radius: 50px; text-transform: uppercase; letter-spacing: 1px; font-weight: bold; box-shadow: 0 10px 20px rgba(0,0,0,0.2);">Comprar Kit Vetsept Home & Pets por $390.00 MXN</a>
        </div>
    </section>

    <!-- Modal de Kits -->
    <div class="fx-modal" id="fx-kit-modal" aria-hidden="true" role="dialog" aria-modal="true">
        <div class="fx-modal-overlay" data-close-kit-modal></div>
        <div class="fx-modal-content">
            <button class="fx-modal-close" aria-label="Cerrar modal" data-close-kit-modal>&times;</button>
            <div class="fx-modal-header">
                <h2 class="fx-modal-title">Solicitar <span id="fx-kit-modal-name">Kit</span></h2>
                <p class="fx-modal-subtitle">Elige cómo prefieres agendar y procesar tu pedido:</p>
            </div>
            
            <div class="fx-modal-options">
                <a href="#contacto" class="btn btn-secondary btn-full" id="fx-kit-modal-email-btn">
                    Ir al formulario de contacto
                </a>
                
                <div class="fx-modal-divider"><span>O solicita por WhatsApp</span></div>
                
                <form id="fx-kit-whatsapp-form" class="fx-modal-form">
                    <div class="field">
                        <label for="kw_name">Nombre *</label>
                        <input type="text" id="kw_name" required placeholder="Tu nombre">
                    </div>
                    <div class="field">
                        <label for="kw_email">Correo *</label>
                        <input type="email" id="kw_email" required placeholder="tu@correo.com">
                    </div>
                    <div class="field fx-address-wrapper">
                        <label for="kw_address">Dirección de entrega *</label>
                        <div class="fx-address-input-group">
                            <input type="text" id="kw_address" required placeholder="Calle, Número, Colonia, Ciudad, C.P.">
                            <button type="button" class="fx-btn-icon-only" id="fx_btn_geolocate" aria-label="Usar mi ubicación actual" title="Usar mi ubicación actual">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="fx-qty-field">
                        <label>Cantidad de Kits *</label>
                        <div class="fx-qty-controls">
                            <button type="button" class="fx-qty-btn" id="kw_qty_minus" aria-label="Reducir cantidad">&minus;</button>
                            <input type="number" id="kw_qty" value="1" min="1" step="1" required>
                            <button type="button" class="fx-qty-btn" id="kw_qty_plus" aria-label="Aumentar cantidad">&plus;</button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full" style="display:flex; justify-content:center; align-items:center; gap:8px;">
                        Enviar por WhatsApp <span class="material-symbols-outlined" style="vertical-align:bottom;">send</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const kitModal = document.getElementById('fx-kit-modal');
        if (!kitModal) return;

        const modalNameSpan = document.getElementById('fx-kit-modal-name');
        const emailBtn = document.getElementById('fx-kit-modal-email-btn');
        const waForm = document.getElementById('fx-kit-whatsapp-form');
        const qtyInput = document.getElementById('kw_qty');
        const btnMinus = document.getElementById('kw_qty_minus');
        const btnPlus = document.getElementById('kw_qty_plus');
        const addressInput = document.getElementById('kw_address');
        const btnGeolocate = document.getElementById('fx_btn_geolocate');
        
        let currentKitName = '';

        // Open Modal logic
        document.querySelectorAll('[data-open-kit-modal]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                currentKitName = btn.getAttribute('data-kit-name');
                modalNameSpan.textContent = currentKitName;
                
                // reset form
                waForm.reset();
                qtyInput.value = 1;

                kitModal.classList.add('is-active');
            });
        });

        // Close Modal logic
        document.querySelectorAll('[data-close-kit-modal]').forEach(btn => {
            btn.addEventListener('click', () => {
                kitModal.classList.remove('is-active');
            });
        });

        // Email Button closes modal
        emailBtn.addEventListener('click', () => {
            kitModal.classList.remove('is-active');
        });

        // Qty logic
        btnMinus.addEventListener('click', () => {
            let val = parseInt(qtyInput.value) || 1;
            if (val > 1) qtyInput.value = val - 1;
        });
        btnPlus.addEventListener('click', () => {
            let val = parseInt(qtyInput.value) || 1;
            qtyInput.value = val + 1;
        });

        // Geolocation logic
        btnGeolocate.addEventListener('click', () => {
            if (!navigator.geolocation) {
                alert('Geolocalización no es soportada por este navegador.');
                return;
            }
            btnGeolocate.classList.add('is-loading');
            navigator.geolocation.getCurrentPosition(
                async (position) => {
                    const lat = position.coords.latitude;
                    const lon = position.coords.longitude;
                    try {
                        const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}&zoom=18&addressdetails=1`);
                        const data = await response.json();
                        if (data && data.display_name) {
                            addressInput.value = data.display_name;
                        } else {
                            addressInput.value = `${lat}, ${lon}`;
                        }
                    } catch (err) {
                        console.error(err);
                        addressInput.value = `${lat}, ${lon}`;
                    }
                    btnGeolocate.classList.remove('is-loading');
                },
                (error) => {
                    console.error(error);
                    alert('No pudimos acceder a tu ubicación. Por favor escríbela manualmente o verifica que tengas el GPS activado.');
                    btnGeolocate.classList.remove('is-loading');
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        });

        // WhatsApp Submit
        waForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const name = document.getElementById('kw_name').value.trim();
            const email = document.getElementById('kw_email').value.trim();
            const address = document.getElementById('kw_address').value.trim();
            const qty = qtyInput.value;
            
            const waNumber = '5215522421911'; 

            const msg = `Hola VETSEPT,\n\nMe interesa solicitar el siguiente paquete:\n\n*${currentKitName}*\nCantidad: *${qty}*\n\nMis datos:\n- Nombre: ${name}\n- Correo: ${email}\n- Dirección de entrega: ${address}\n\nQuedo atento a la información de pago y envío. Gracias.`;
            
            const waUrl = `https://wa.me/${waNumber.replace(/[^0-9]/g, '')}?text=${encodeURIComponent(msg)}`;
            
            // Try to save to "Ventas" CPT tracking endpoint dynamically
            if (window.vetseptTheme && window.vetseptTheme.ajaxUrl) {
                const trackData = new FormData();
                trackData.append('action', 'vetsept_track_whatsapp_click');
                trackData.append('nonce', window.vetseptTheme.whatsappTrackNonce);
                trackData.append('source', 'modal-kit-' + encodeURIComponent(currentKitName));
                trackData.append('target_url', waUrl);
                trackData.append('page_url', window.location.href);
                trackData.append('referrer', document.referrer);
                // Order details
                trackData.append('wa_name', name);
                trackData.append('wa_email', email);
                trackData.append('wa_address', address);
                trackData.append('wa_qty', qty);

                try {
                    await fetch(window.vetseptTheme.ajaxUrl, {
                        method: 'POST',
                        body: trackData
                    });
                } catch (err) {
                    console.error('Tracking failed', err);
                }
            }

            window.open(waUrl, '_blank');
            kitModal.classList.remove('is-active');
        });
    });
    </script>

</main>

<footer class="site-footer">
    <div class="container">
        <p>TSEPT BIOPHARMA &copy; <?php echo date('Y'); ?>. Todos los derechos reservados.</p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
