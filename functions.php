<?php
/**
 * Vetsept Theme Functions
 */

function vetsept_enqueue_assets() {
    // Enqueue Google Fonts (Inter)
    wp_enqueue_style(
        'vetsept-fonts', 
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800;900&display=swap', 
        array(), 
        null
    );
    
    // Enqueue Material Symbols
    wp_enqueue_style(
        'vetsept-icons', 
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0',
        array(), 
        null
    );
    
    // Enqueue Main Theme CSS
    wp_enqueue_style(
        'vetsept-style', 
        get_stylesheet_uri(), 
        array(), 
        wp_get_theme()->get('Version')
    );
    
    // Inline script for AJAX and modal behavior
    wp_enqueue_script('jquery');
    wp_enqueue_script(
        'vetsept-script',
        get_template_directory_uri() . '/assets/js/vetsept.js',
        array('jquery'),
        wp_get_theme()->get('Version'),
        true
    );

    wp_localize_script('vetsept-script', 'vetseptTheme', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'contactFormNonce' => wp_create_nonce('vetsept_ajax_contact_form'),
        'whatsappTrackNonce' => wp_create_nonce('vetsept_track_whatsapp_click'),
    ));
}
add_action('wp_enqueue_scripts', 'vetsept_enqueue_assets');

// Setup Theme Features
function vetsept_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'vetsept_theme_setup');

/**
 * Register Leads Custom Post Type
 */
function vetsept_register_cpts() {
    register_post_type('vetsept_form', array(
        'labels' => array(
            'name' => 'Formularios',
            'singular_name' => 'Formulario',
            'menu_name' => 'Formularios',
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'supports' => array('title', 'custom-fields'),
        'menu_icon' => 'dashicons-feedback',
        'capability_type' => 'post',
    ));

    register_post_type('biotsept_lead', array(
        'labels' => array(
            'name' => 'Leads Web',
            'singular_name' => 'Lead',
            'menu_name' => 'Leads Web',
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-email-alt',
        'capability_type' => 'post',
    ));
    
    register_post_type('vetsept_wa_lead', array(
        'labels' => array(
            'name' => 'Clics WhatsApp',
            'singular_name' => 'Clic WhatsApp',
            'menu_name' => 'Clics WA',
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'supports' => array('title', 'custom-fields'),
        'menu_icon' => 'dashicons-smartphone',
        'capability_type' => 'post',
    ));
    
    register_post_type('vetsept_venta', array(
        'labels' => array(
            'name' => 'Pedidos VETSEPT',
            'singular_name' => 'Pedido',
            'menu_name' => 'Pedidos',
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'supports' => array('title', 'custom-fields'),
        'menu_icon' => 'dashicons-cart',
        'capability_type' => 'post',
    ));
}
add_action('init', 'vetsept_register_cpts');

/**
 * Send data to Google Sheets via Apps Script Web App.
 */
function vetsept_send_to_sheets( array $payload ) {
    $web_app_url = 'https://script.google.com/macros/s/AKfycbyVQhI09HSDiPuKuUeMRm-FPkN_r6L1Dpxt3zBUNnT4/exec';
    wp_remote_post( $web_app_url, array(
        'timeout'   => 10,
        'blocking'  => false, // fire-and-forget
        'body'      => $payload,
    ) );
}

/**
 * AJAX handler for the contact form.
 */
function vetsept_ajax_contact_form() {
    $nonce_valid = isset($_POST['nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'vetsept_ajax_contact_form');
    if (!$nonce_valid) {
        wp_send_json_error(array('message' => 'Nonce inválido.'), 403);
    }

    $name = sanitize_text_field(wp_unslash($_POST['fx_name'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['fx_email'] ?? ''));
    $phone = sanitize_text_field(wp_unslash($_POST['fx_phone'] ?? ''));
    $company = sanitize_text_field(wp_unslash($_POST['fx_company'] ?? ''));
    $country = sanitize_text_field(wp_unslash($_POST['fx_country'] ?? ''));
    $message = sanitize_textarea_field(wp_unslash($_POST['fx_message'] ?? ''));
    $honeypot = sanitize_text_field(wp_unslash($_POST['fx_website'] ?? ''));

    if (!empty($honeypot) || empty($name) || !is_email($email)) {
        wp_send_json_error(array('message' => 'Completa nombre y email válidos para enviar la solicitud.'), 400);
    }

    $post_id = wp_insert_post(array(
        'post_title' => sprintf('Contacto: %1$s', $name),
        'post_status' => 'publish',
        'post_type' => 'vetsept_form',
    ));

    if (!is_wp_error($post_id) && $post_id) {
        update_post_meta($post_id, '_lead_name', $name);
        update_post_meta($post_id, '_lead_email', $email);
        update_post_meta($post_id, '_lead_phone', $phone);
        update_post_meta($post_id, '_lead_company', $company);
        update_post_meta($post_id, '_lead_country', $country);
        update_post_meta($post_id, '_lead_message', $message);
    }

    $mail_subject = sprintf('Nueva solicitud (Landing Vetsept): %s', $name);
    $mail_body = implode("\n", array(
        'Nombre: ' . $name,
        'Email: ' . $email,
        'Teléfono: ' . $phone,
        'Institución: ' . $company,
        'País: ' . $country,
        '',
        'Necesidad:',
        $message,
    ));

    wp_mail('info@biotsept.shop', $mail_subject, $mail_body);

    // Send to Google Sheets
    vetsept_send_to_sheets( array(
        'tipo'    => 'lead',
        'nombre'  => $name,
        'empresa' => $company,
        'correo'  => $email,
        'telefono'=> $phone,
        'mensaje' => $message,
        'url'     => $page_url ?? '',
        'ip'      => sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) ),
    ) );

    wp_send_json_success(array('message' => 'Solicitud enviada correctamente.'));
}
add_action('wp_ajax_vetsept_ajax_contact_form', 'vetsept_ajax_contact_form');
add_action('wp_ajax_nopriv_vetsept_ajax_contact_form', 'vetsept_ajax_contact_form');

/**
 * Track WhatsApp button clicks and store as separate lead records.
 */
function vetsept_track_whatsapp_click() {
    $nonce_valid = isset($_POST['nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'vetsept_track_whatsapp_click');
    if (!$nonce_valid) {
        wp_send_json_error(array('message' => 'Nonce invalido.'), 403);
    }

    $source = sanitize_text_field(wp_unslash($_POST['source'] ?? 'boton_whatsapp'));
    $target_url = sanitize_text_field(wp_unslash($_POST['target_url'] ?? ''));
    $page_url = sanitize_text_field(wp_unslash($_POST['page_url'] ?? ''));
    $referrer = sanitize_text_field(wp_unslash($_POST['referrer'] ?? ''));

    $phone = '';
    if (preg_match('/wa\.me\/(\d+)/', $target_url, $matches)) {
        $phone = $matches[1];
    }

    $post_id = wp_insert_post(array(
        'post_title' => sprintf('Click WhatsApp: %s', $source),
        'post_status' => 'publish',
        'post_type' => 'vetsept_wa_lead',
    ));

    if (!is_wp_error($post_id) && $post_id) {
        update_post_meta($post_id, '_whatsapp_event_type', 'button_click');
        update_post_meta($post_id, '_whatsapp_source', $source);
        update_post_meta($post_id, '_whatsapp_phone', $phone);
        update_post_meta($post_id, '_whatsapp_target_url', $target_url);
        update_post_meta($post_id, '_whatsapp_page_url', $page_url);
        update_post_meta($post_id, '_whatsapp_referrer', $referrer);
        update_post_meta($post_id, '_whatsapp_ip', sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'] ?? '')));
        update_post_meta($post_id, '_whatsapp_user_agent', sanitize_text_field(wp_unslash($_SERVER['HTTP_USER_AGENT'] ?? '')));
    }

    if (strpos($source, 'modal-kit') !== false && !is_wp_error($post_id)) {
        $venta_name = sanitize_text_field(wp_unslash($_POST['wa_name'] ?? ''));
        $venta_email = sanitize_email(wp_unslash($_POST['wa_email'] ?? ''));
        $venta_address = sanitize_text_field(wp_unslash($_POST['wa_address'] ?? ''));
        $venta_qty = intval(wp_unslash($_POST['wa_qty'] ?? 1));

        $venta_id = wp_insert_post(array(
            'post_title' => sprintf('Pedido: %s (%s)', $venta_name, $source),
            'post_status' => 'publish',
            'post_type' => 'vetsept_venta',
        ));

        if (!is_wp_error($venta_id) && $venta_id) {
            update_post_meta($venta_id, '_venta_name', $venta_name);
            update_post_meta($venta_id, '_venta_email', $venta_email);
            update_post_meta($venta_id, '_venta_address', $venta_address);
            update_post_meta($venta_id, '_venta_quantity', $venta_qty);
            update_post_meta($venta_id, '_venta_ip', sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'] ?? '')));
            update_post_meta($venta_id, '_venta_user_agent', sanitize_text_field(wp_unslash($_SERVER['HTTP_USER_AGENT'] ?? '')));

            // Send to Google Sheets
            vetsept_send_to_sheets( array(
                'tipo'      => 'pedido',
                'nombre'    => $venta_name,
                'correo'    => $venta_email,
                'direccion' => $venta_address,
                'cantidad'  => $venta_qty,
                'plan'      => $source,
                'ip'        => sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) ),
            ) );
        }
    }

    wp_send_json_success(array('saved' => true));
}
add_action('wp_ajax_vetsept_track_whatsapp_click', 'vetsept_track_whatsapp_click');
add_action('wp_ajax_nopriv_vetsept_track_whatsapp_click', 'vetsept_track_whatsapp_click');

/**
 * Auto-create legal pages on theme activation if they don't exist.
 * Each page is assigned its corresponding page template.
 */
function vetsept_create_legal_pages() {
    $pages = array(
        array(
            'title'    => 'Contacto',
            'slug'     => 'contacto',
            'template' => 'page-contacto.php',
            'content'  => '',
        ),
        array(
            'title'    => 'Términos y Condiciones',
            'slug'     => 'terminos-y-condiciones',
            'template' => 'page-terminos-y-condiciones.php',
            'content'  => '',
        ),
        array(
            'title'    => 'Política de Privacidad',
            'slug'     => 'politica-de-privacidad',
            'template' => 'page-politica-de-privacidad.php',
            'content'  => '',
        ),
    );

    foreach ( $pages as $page_data ) {
        // Check if page with this slug already exists
        $existing = get_page_by_path( $page_data['slug'], OBJECT, 'page' );
        if ( $existing ) {
            // Make sure the template is assigned even if page already exists
            if ( get_post_meta( $existing->ID, '_wp_page_template', true ) !== $page_data['template'] ) {
                update_post_meta( $existing->ID, '_wp_page_template', $page_data['template'] );
            }
            continue;
        }

        $page_id = wp_insert_post( array(
            'post_title'   => $page_data['title'],
            'post_name'    => $page_data['slug'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => $page_data['content'],
        ) );

        if ( ! is_wp_error( $page_id ) && $page_id ) {
            update_post_meta( $page_id, '_wp_page_template', $page_data['template'] );
        }
    }

    // Flush rewrite rules so slugs work immediately
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'vetsept_create_legal_pages' );

/**
 * Also run on init in case pages were deleted or theme was not re-activated.
 * Only runs once per day using a transient.
 */
function vetsept_ensure_legal_pages() {
    if ( get_transient( 'vetsept_legal_pages_checked' ) ) {
        return;
    }
    vetsept_create_legal_pages();
    set_transient( 'vetsept_legal_pages_checked', true, DAY_IN_SECONDS );
}
add_action( 'init', 'vetsept_ensure_legal_pages' );
