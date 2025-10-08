<?php
// Obtención de datos del listing
$show_as_ad = false;
if (isset($data)) :
    $style        = (isset($data->style)) ? $data->style : '';
    $grid_columns = (isset($data->grid_columns)) ? $data->grid_columns : '';
    $show_as_ad   = isset($data->ad) ? $data->ad : '';
    if ($show_as_ad) {
        $ad_type = get_post_meta($post->ID, 'ad_type', true);
        $ad_id   = get_post_meta($post->ID, 'ad_id', true);
    }
endif;

// Datos principales
$listing_type = get_post_meta($post->ID, '_listing_type', true) ?: '';
$is_featured  = listeo_core_is_featured($post->ID);
$is_urgent    = get_post_meta($post->ID, '_urgent', true) === 'on';
$is_available = get_post_meta($post->ID, '_availability_status', true) === 'available';
$title        = get_the_title();
$address      = get_the_listing_address();
$thumbnail    = get_the_post_thumbnail_url($post->ID, 'large') ?: 'https://images.pexels.com/photos/1112599/pexels-photo-1112599.jpeg?auto=compress&cs=tinysrgb&w=400';

// Detalles personalizados (ajusta a tus custom fields)
$capacidad    = get_post_meta($post->ID, '_capacidad', true) ?: 'N/D';
$anio         = get_post_meta($post->ID, '_anio', true) ?: get_the_date('Y');
$ubicacion    = $address ?: 'No especificada';

// Organización
$org_tipo   = get_post_meta($post->ID, '_org_tipo', true); // sindicato, cooperativa, asociacion, particular
$org_nombre = get_post_meta($post->ID, '_org_nombre', true);

// Servicios
$servicios = get_post_meta($post->ID, '_servicios', true);
if (!$servicios) $servicios = ['Con Operador', 'Combustible'];

// Precios
$price_day    = get_post_meta($post->ID, '_price_day', true);
$price_week   = get_post_meta($post->ID, '_price_week', true);
$price_month  = get_post_meta($post->ID, '_price_month', true);
if (!$price_day) $price_day = 1650;
if (!$price_week) $price_week = 10500;
if (!$price_month) $price_month = 38000;

// Rating
$rating = get_post_meta($post->ID, 'listeo-avg-rating', true);
if (!$rating && function_exists('listeo_get_google_reviews')) {
    $reviews = listeo_get_google_reviews($post);
    if (!empty($reviews['result']['reviews'])) {
        $rating = number_format_i18n($reviews['result']['rating'], 1);
    }
}
if (!$rating) $rating = 4.6;

// Favorito
$is_favorite = listeo_core_check_if_bookmarked($post->ID);

// Nonce para favorito (puedes adaptar según tu lógica JS)
$nonce_fav   = wp_create_nonce($is_favorite ? "listeo_core_bookmark_this_nonce" : "listeo_core_remove_fav_nonce");
?>
<div class="vehicle-card"
     data-tipo="<?php echo esc_attr($listing_type); ?>"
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
        <button class="favorite-btn<?php echo $is_favorite ? ' active' : ''; ?>"
            data-post_id="<?php echo esc_attr($post->ID); ?>"
            data-nonce="<?php echo esc_attr($nonce_fav); ?>"
            title="<?php echo $is_favorite ? esc_html__('Quitar de favoritos','listeo_core') : esc_html__('Agregar a favoritos','listeo_core'); ?>">
            <?php echo $is_favorite ? '♥' : '♡'; ?>
        </button>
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
            <div class="detail-item">
                <span class="detail-label">Capacidad:</span>
                <span class="detail-value"><?php echo esc_html($capacidad); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Año:</span>
                <span class="detail-value"><?php echo esc_html($anio); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Ubicación:</span>
                <span class="detail-value"><?php echo esc_html($ubicacion); ?></span>
            </div>
        </div>
        <div class="card-organization">
            <?php if ($org_nombre): ?>
                <div class="org-badge <?php echo esc_attr($org_tipo ?: 'particular'); ?>">
                    <?php echo esc_html($org_nombre); ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="card-services">
            <?php
            if ($servicios && is_array($servicios)) {
                foreach ($servicios as $serv) {
                    echo '<span class="service-tag">'.esc_html($serv).'</span>';
                }
            }
            ?>
        </div>
        <div class="card-pricing">
            <div class="price-main">
                <span class="price">$<?php echo number_format_i18n($price_day, 0); ?></span>
                <span class="period">/día</span>
            </div>
            <div class="price-options">
                <span class="price-option">$<?php echo number_format_i18n($price_week, 0); ?>/semana</span>
                <span class="price-option">$<?php echo number_format_i18n($price_month, 0); ?>/mes</span>
            </div>
        </div>
        <div class="card-actions">
            <a href="<?php the_permalink(); ?>" class="btn btn-secondary btn-sm"><?php esc_html_e('Ver Detalles', 'listeo_core'); ?></a>
            <a href="mailto:<?php echo antispambot(get_the_author_meta('user_email', $post->post_author)); ?>" class="btn btn-primary btn-sm"><?php esc_html_e('Contactar', 'listeo_core'); ?></a>
        </div>
    </div>
</div>