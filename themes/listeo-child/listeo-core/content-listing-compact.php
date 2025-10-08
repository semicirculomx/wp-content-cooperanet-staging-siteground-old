<?php
global $post;

// Título, imagen y dirección (meta reales)
$title     = get_post_meta($post->ID, 'listing_title', true);
if (!$title) $title = get_the_title($post->ID);

$thumbnail_id = get_post_meta($post->ID, '_thumbnail_id', true);
$thumbnail = '';
if ($thumbnail_id) {
    $thumbnail = wp_get_attachment_url($thumbnail_id);
}
if (!$thumbnail) {
    $thumbnail = 'https://images.pexels.com/photos/1112599/pexels-photo-1112599.jpeg?auto=compress&cs=tinysrgb&w=400';
}

$address   = get_post_meta($post->ID, '_friendly_address', true);
if (!$address) $address = get_post_meta($post->ID, '_address', true);
if (!$address) $address = 'No especificada';

// Características
$marca     = get_post_meta($post->ID, '_marca', true);
$modelo    = get_post_meta($post->ID, '_modelo', true);
$ano       = get_post_meta($post->ID, '_ano', true);
$area      = get_post_meta($post->ID, '_area', true);
$estado_de_uso = get_post_meta($post->ID, '_estado_de_uso', true);

$capacidad = $area ? $area : null;
$anio      = $ano ? $ano : get_the_date('Y', $post->ID);
$ubicacion = $address && $address !== 'No especificada' ? $address : null;

// Organización (no hay meta específico, muestra marca+modelo si existe)
$org_nombre = ($marca || $modelo) ? trim($marca . ' ' . $modelo) : '';
$org_tipo   = ''; // No hay campo

// Taxonomías
// listing_feature: Características
// region: Región
// listing_category: Categoría
$taxonomies = array(
    'listing_feature'   => 'Características',
    'region'            => 'Región'
    // 'listing_category'  => 'Categoría' // Se maneja aparte
);

// Obtener categoría principal (primer término de listing_category)
$main_category = '';
$cat_terms = get_the_terms($post->ID, 'listing_category');
if ($cat_terms && !is_wp_error($cat_terms)) {
    // Tomar sólo la principal (primer término)
    $main_category = $cat_terms[0]->name;
}

// Precios
$price_day   = get_post_meta($post->ID, '_normal_price', true);
if (!$price_day) $price_day = get_post_meta($post->ID, '_price_min', true);
if (!$price_day) $price_day = 0;
$price_week  = $price_day ? $price_day * 7 : 0;
$price_month = $price_day ? $price_day * 26 : 0;

// Estado/Destacado/Urgente
$is_featured  = get_post_meta($post->ID, '_featured', true) ? true : false;
$is_urgent    = false; // No hay campo
$is_available = get_post_meta($post->ID, '_booking_status', true); // No hay campo, siempre disponible

// Rating
$rating = get_post_meta($post->ID, 'listeo-avg-rating', true);
if (!$rating) $rating = 0; // Valor por defecto

// Favorito seguro
$is_favorite = function_exists('listeo_core_check_if_bookmarked') && listeo_core_check_if_bookmarked($post->ID);
$nonce_fav   = wp_create_nonce($is_favorite ? "listeo_core_bookmark_this_nonce" : "listeo_core_remove_fav_nonce");
?>
<div class="vehicle-card"
     data-tipo="<?php echo esc_attr($marca); ?>"
     data-capacidad="<?php echo esc_attr($capacidad); ?>"
     data-precio="<?php echo esc_attr($price_day); ?>">
    <div class="card-image">
        <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
        <div class="card-badges">
            <?php if ($is_available): ?>
                <span class="badge available">Disponible</span>
            <?php endif; ?>
            <?php if ($is_featured): ?>
                <span class="badge featured">Destacado</span>
            <?php endif; ?>
            <?php if ($is_urgent): ?>
                <span class="badge urgent">Urgente</span>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-content">
        <div class="card-header">
            <h3><?php echo esc_html($title); ?></h3>
            <div class="rating">
                <span class="stars">
                    <?php
                    $stars = round($rating * 2) / 2;
                    for ($i=1; $i<=5; $i++) {
                        if ($stars >= $i) {
                            echo '★';
                        } elseif ($stars >= $i-0.5) {
                            echo '☆';
                        } else {
                            echo '☆';
                        }
                    }
                    ?>
                </span>
                <span class="rating-text">(<?php echo esc_html($rating); ?>)</span>
            </div>
        </div>
        <div class="card-details">
            <?php if($ubicacion): ?>
                <div class="detail-item">
                    <span class="detail-label">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="vertical-align:middle;margin-right:4px;">
                            <path d="M8 0a5.53 5.53 0 0 0-5.5 5.5c0 3.037 4.38 9.03 4.573 9.293a.5.5 0 0 0 .854 0C9.12 14.53 13.5 8.537 13.5 5.5A5.53 5.53 0 0 0 8 0zm0 8A2.5 2.5 0 1 1 8 3a2.5 2.5 0 0 1 0 5z"/>
                        </svg>
                        Ubicación:
                    </span>
                    <span class="detail-value"><?php echo esc_html($ubicacion); ?></span>
                </div>
            <?php endif; ?>
        </div>

        <?php if($main_category): ?>
        <div class="card-category">
            <span class="badge category-badge"><?php echo esc_html($main_category); ?></span>
        </div>
        <?php endif; ?>

        <div class="card-organization">
            <?php if ($org_nombre): ?>
                <div class="org-badge particular">
                    <?php echo esc_html($org_nombre); ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="card-services">
    <?php
    // Mostrar taxonomías como badges, pero sin repetir la categoría principal ni mostrar listing_category aquí
    foreach ($taxonomies as $taxonomy => $label) {
        $terms = get_the_terms($post->ID, $taxonomy);
        if ($terms && !is_wp_error($terms)) {
            foreach ($terms as $term) {
                echo '<span class="service-tag">'.esc_html($term->name).'</span>';
            }
        }
    }
    ?>
</div>
        <div class="card-pricing">
            <div class="price-main">
                <span class="price">$<?php echo number_format($price_day, 0, '.', ','); ?></span>
                <span class="period">/día</span>
            </div>
            <div class="price-options">
                <span class="price-option">$<?php echo number_format($price_week, 0, '.', ','); ?>/semana</span>
                <span class="price-option">$<?php echo number_format($price_month, 0, '.', ','); ?>/mes</span>
            </div>
        </div>
        <div class="card-actions">
            <a href="<?php the_permalink(); ?>" class="btn btn-secondary btn-sm"><?php esc_html_e('Ver Detalles', 'listeo_core'); ?></a>
            <a href="mailto:<?php echo antispambot(get_the_author_meta('user_email', $post->post_author)); ?>" class="btn btn-primary btn-sm"><?php esc_html_e('Contactar', 'listeo_core'); ?></a>
        </div>
    </div>
</div>

<!--
Notas:
- El badge de categoría principal aparece en una línea aparte y sólo uno, con clase .category-badge (puedes definir color CSS específico).
- No se repite la categoría en los service-tags ni en ningún otro lado.
- Las features y regiones aparecen como badges normales (.service-tag).
-->