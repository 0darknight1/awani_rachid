<?php
/**
 * SDBO Market — Daiko.ma Inspired Homepage
 * Structure:
 *  1. Full-width 3-slide Hero Carousel
 *  2. Quick Category Icon Strip
 *  3. Meilleures ventes (Featured products grid)
 *  4. Dual Editorial Promo Banners (Cuisine + Image & Son)
 *  5. Nouveautés SDBO Market (Latest products)
 *  6. Les indispensables de la cuisine (Kitchen & Breakfast products)
 *  7. SDBO Market Care, à vos côtés (4-pillar trust banner)
 *  8. Showroom & Espace Pro CTA
 */
get_header();

$storeName = function_exists('sdbo_setting') ? sdbo_setting('store_name', 'SDBO Market') : 'SDBO Market';
$heroTitle = function_exists('sdbo_setting') ? sdbo_setting('hero_title', 'Votre quotidien. Bien équipé.') : 'Votre quotidien. Bien équipé.';
$heroSubtitle = function_exists('sdbo_setting') ? sdbo_setting('hero_subtitle', 'Électroménager, image & son et essentiels de la maison au Maroc — livraison rapide et paiement à la livraison.') : '';
$shopUrl = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/boutique/');
$themeImg = get_template_directory_uri() . '/assets/img';
$showroomUrl = (function_exists('sdbo_get_brand_media_url') ? sdbo_get_brand_media_url('store_photo_id', 'full') : '') ?: ($themeImg . '/sdbo-showroom.jpg');
$storeAddress = function_exists('sdbo_setting') ? sdbo_setting('address', 'Casablanca, Maroc · Vente en gros et au détail') : '';
$storeHours = function_exists('sdbo_setting') ? sdbo_setting('store_hours', 'Lun–Sam · 9h–18h') : '';
$mapsUrl = function_exists('sdbo_get_google_maps_link_url') ? sdbo_get_google_maps_link_url() : '';

$bestSellers = function_exists('wc_get_products') ? wc_get_products([
    'status'   => 'publish',
    'featured' => true,
    'limit'    => 8,
]) : [];

$newArrivals = function_exists('wc_get_products') ? wc_get_products([
    'status'  => 'publish',
    'orderby' => 'date',
    'order'   => 'DESC',
    'limit'   => 8,
]) : [];

$kitchenProducts = function_exists('wc_get_products') ? wc_get_products([
    'status'   => 'publish',
    'category' => ['machines-a-cafe', 'cuisine', 'petit-dejeuner', 'preparation-culinaire'],
    'limit'    => 8,
]) : [];

$categories = get_terms([
    'taxonomy'   => 'product_cat',
    'hide_empty' => true,
    'exclude'    => [get_option('default_product_cat')],
]);
if (is_wp_error($categories)) {
    $categories = [];
}

$catIcons = [
    'climatisation-chauffage' => 'catalog-microwave.svg',
    'machines-a-cafe'         => 'catalog-kettle.svg',
    'mobilite-high-tech'      => 'catalog-tv.svg',
    'maison-aspirateurs'      => 'catalog-washer.svg',
    'tv-multimedia'           => 'catalog-tv.svg',
    'refrigerateurs'          => 'catalog-fridge.svg',
    'lavage-entretien'        => 'catalog-washer.svg',
    'lave-vaisselle'          => 'catalog-dishwasher.svg',
    'cuisine'                 => 'catalog-oven.svg',
    'congelateurs'            => 'catalog-freezer.svg',
    'petit-dejeuner'          => 'catalog-kettle.svg',
    'preparation-culinaire'   => 'catalog-blender.svg',
];
$brands = function_exists('sdbo_get_all_brands') ? sdbo_get_all_brands() : [];
?>

<!-- 1. DAIKO-STYLE FULL-WIDTH HERO CAROUSEL -->
<section class="daiko-hero-slider" data-daiko-slider aria-label="Offres et nouveautés <?php echo esc_attr($storeName); ?>">
    <div class="daiko-slides">
        <article class="daiko-slide daiko-slide-split is-active" data-daiko-slide>
            <div class="daiko-slide-inner">
                <span class="daiko-pill">NOUVELLE COLLECTION · <?php echo esc_html(mb_strtoupper($storeName)); ?></span>
                <h1><?php echo esc_html($heroTitle); ?></h1>
                <p><?php echo esc_html($heroSubtitle); ?></p>
                <div class="daiko-slide-cta">
                    <a class="btn daiko-btn-primary" href="<?php echo esc_url($shopUrl); ?>">Découvrir le catalogue →</a>
                    <a class="btn daiko-btn-ghost" href="<?php echo esc_url(home_url('/black-friday/')); ?>">✦ Offres Black Friday</a>
                </div>
            </div>
            <div class="daiko-slide-media">
                <img src="<?php echo esc_url($showroomUrl); ?>" alt="<?php echo esc_attr($storeName); ?>">
            </div>
        </article>

        <article class="daiko-slide" data-daiko-slide>
            <div class="daiko-slide-bg daiko-slide-bf"></div>
            <div class="daiko-slide-overlay daiko-overlay-dark"></div>
            <div class="daiko-slide-inner">
                <span class="daiko-pill">SÉLECTION ÉVÉNEMENTIELLE</span>
                <h2>Black Friday <?php echo esc_html($storeName); ?>.<br>Des prix remisés sur l’essentiel.</h2>
                <p>TV 4K OLED, réfrigérateurs Inverter, lave-linge AI DD et petit électroménager : paiement en espèces à la livraison sans carte bancaire.</p>
                <div class="daiko-slide-cta">
                    <a class="btn daiko-btn-primary" href="<?php echo esc_url(home_url('/black-friday/')); ?>">Voir les offres Black Friday →</a>
                </div>
            </div>
        </article>

        <article class="daiko-slide" data-daiko-slide>
            <div class="daiko-slide-bg daiko-slide-pro"></div>
            <div class="daiko-slide-overlay daiko-overlay-teal"></div>
            <div class="daiko-slide-inner">
                <span class="daiko-pill"><?php echo esc_html(mb_strtoupper($storeName)); ?> PRO · VENTE EN GROS</span>
                <h2>Équipez vos projets &amp; magasins<br>aux tarifs grossistes.</h2>
                <p>Revendeurs, hôtels et entreprises : profitez de nos prix dégressifs par volume, devis sous 24h et livraison partout au Maroc.</p>
                <div class="daiko-slide-cta">
                    <a class="btn daiko-btn-primary" href="<?php echo esc_url(home_url('/gros/')); ?>">Accéder à l’Espace Pro ↗</a>
                </div>
            </div>
        </article>
    </div>

    <div class="daiko-slider-controls">
        <button type="button" data-daiko-prev aria-label="Diapositive précédente">‹</button>
        <div class="daiko-slider-dots">
            <button type="button" class="is-active" data-daiko-dot="0" aria-label="Slide 1"></button>
            <button type="button" data-daiko-dot="1" aria-label="Slide 2"></button>
            <button type="button" data-daiko-dot="2" aria-label="Slide 3"></button>
        </div>
        <button type="button" data-daiko-next aria-label="Diapositive suivante">›</button>
    </div>
</section>

<!-- 2. QUICK CATEGORY ICON STRIP -->
<?php if (!empty($categories)): ?>
<section class="daiko-section daiko-cat-strip-wrap" id="categories">
    <div class="daiko-section-head">
        <div>
            <span class="daiko-kicker">EXPLORER PAR UNIVERS</span>
            <h2>Nos catégories phares</h2>
        </div>
        <a class="daiko-see-all" href="<?php echo esc_url($shopUrl); ?>">Tout voir →</a>
    </div>
    <div class="daiko-cat-strip">
        <?php foreach ($categories as $cat):
            $iconFile = $catIcons[$cat->slug] ?? 'product-placeholder.svg';
        ?>
            <a class="daiko-cat-tile" href="<?php echo esc_url(get_term_link($cat)); ?>">
                <span class="daiko-cat-icon">
                    <img src="<?php echo esc_url($themeImg . '/' . $iconFile); ?>" alt="" loading="lazy">
                </span>
                <strong><?php echo esc_html($cat->name); ?></strong>
                <small><?php echo esc_html((string) $cat->count); ?> articles</small>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- 3. MEILLEURES VENTES -->
<section class="daiko-section">
    <div class="daiko-section-head">
        <div>
            <span class="daiko-kicker">SÉLECTION <?php echo esc_html(mb_strtoupper($storeName)); ?></span>
            <h2>Meilleures ventes</h2>
        </div>
        <a class="daiko-see-all" href="<?php echo esc_url($shopUrl); ?>">Voir tous les produits →</a>
    </div>
    <?php if (class_exists('SDBO_Pages')) echo SDBO_Pages::render_product_grid($bestSellers, false); ?>
</section>

<!-- 4. DUAL EDITORIAL PROMO BANNERS (DAIKO STYLE) -->
<section class="daiko-dual-banners" aria-label="Mises en avant">
    <a class="daiko-promo-card daiko-promo-coral" href="<?php echo esc_url(add_query_arg('category', 'cuisine', $shopUrl)); ?>">
        <span class="daiko-promo-tag">CUISINE &amp; PETIT DÉJEUNER</span>
        <h3>Les indispensables de la cuisine</h3>
        <p>Fours encastrables, plaques 4 feux, hottes, micro-ondes, blenders et bouilloires pour équiper votre cuisine avec élégance.</p>
        <span class="daiko-promo-cta">Découvrir la gamme →</span>
    </a>
    <a class="daiko-promo-card daiko-promo-teal" href="<?php echo esc_url(add_query_arg('category', 'tv-multimedia', $shopUrl)); ?>">
        <span class="daiko-promo-tag">IMAGE &amp; SON · SMART TV 4K</span>
        <h3>Grand écran &amp; divertissement</h3>
        <p>Des téléviseurs LED, Crystal UHD et OLED evo jusqu’à 77 pouces avec garantie officielle et installation sur demande.</p>
        <span class="daiko-promo-cta">Voir les téléviseurs →</span>
    </a>
</section>

<!-- 5. NOUVEAUTÉS SDBO MARKET -->
<section class="daiko-section">
    <div class="daiko-section-head">
        <div>
            <span class="daiko-kicker">DERNIERS ARRIVAGES</span>
            <h2>Nouveautés <?php echo esc_html($storeName); ?></h2>
        </div>
        <a class="daiko-see-all" href="<?php echo esc_url(add_query_arg('sort', 'newest', $shopUrl)); ?>">Toutes les nouveautés →</a>
    </div>
    <?php if (class_exists('SDBO_Pages')) echo SDBO_Pages::render_product_grid($newArrivals, false); ?>
</section>

<!-- 6. LES INDISPENSABLES DE LA CUISINE -->
<?php if (!empty($kitchenProducts)): ?>
<section class="daiko-section">
    <div class="daiko-section-head">
        <div>
            <span class="daiko-kicker">ART CULINAIRE &amp; PETIT ÉLECTROMÉNAGER</span>
            <h2>Les indispensables de la cuisine</h2>
        </div>
        <a class="daiko-see-all" href="<?php echo esc_url(add_query_arg('category', 'cuisine', $shopUrl)); ?>">Toute la cuisine →</a>
    </div>
    <?php if (class_exists('SDBO_Pages')) echo SDBO_Pages::render_product_grid($kitchenProducts, false); ?>
</section>
<?php endif; ?>

<!-- 7. SDBO MARKET CARE, À VOS CÔTÉS (MIRRORING DAIKO CARE) -->
<section class="daiko-care-section" aria-label="Engagements <?php echo esc_attr($storeName); ?>">
    <div class="daiko-care-head">
        <span class="daiko-kicker-teal">SERVICE CLIENT &amp; GARANTIE</span>
        <h2><?php echo esc_html($storeName); ?> Care, à vos côtés</h2>
        <p>De la commande jusqu’à l’installation et au suivi SAV, notre équipe vous accompagne partout au Maroc.</p>
    </div>
    <div class="daiko-care-grid">
        <a href="<?php echo esc_url(home_url('/livraison-services/')); ?>" class="daiko-care-card">
            <span class="daiko-care-icon">🚚</span>
            <strong>Livraison partout au Maroc</strong>
            <p>Expédition rapide dans les 12 régions du Maroc ou retrait gratuit en magasin.</p>
        </a>
        <a href="<?php echo esc_url(home_url('/livraison-services/')); ?>" class="daiko-care-card">
            <span class="daiko-care-icon">💵</span>
            <strong>Paiement à la livraison</strong>
            <p>Réglez en espèces à la réception après vérification, sans création de compte obligatoire.</p>
        </a>
        <a href="<?php echo esc_url(home_url('/garantie/')); ?>" class="daiko-care-card">
            <span class="daiko-care-icon">◈</span>
            <strong>Garantie officielle &amp; SAV</strong>
            <p>Certificats numériques traçables et prise en charge SAV dédiée sur chaque appareil.</p>
        </a>
        <button type="button" class="daiko-care-card daiko-care-btn" data-assistant-open>
            <span class="daiko-care-icon">✦</span>
            <strong>Conseiller &amp; rappel humain</strong>
            <p>Posez vos questions en français ou en darija ou demandez à être rappelé.</p>
        </button>
    </div>
</section>

<!-- 8. BRANDS & SHOWROOM -->
<?php if (!empty($brands)): ?>
<section class="brand-section daiko-brands">
    <span class="daiko-kicker">MARQUES DISPONIBLES</span>
    <div class="brand-row">
        <?php foreach ($brands as $brand): ?>
            <a href="<?php echo esc_url(add_query_arg('brand', $brand, $shopUrl)); ?>"><?php echo esc_html($brand); ?> ↗</a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="store-showroom daiko-showroom" id="about">
    <img src="<?php echo esc_url($showroomUrl); ?>" alt="Showroom <?php echo esc_attr($storeName); ?>" loading="lazy">
    <div>
        <span class="daiko-kicker">NOTRE SHOWROOM</span>
        <h2>Découvrez <?php echo esc_html($storeName); ?> en magasin</h2>
        <p><?php echo esc_html($storeAddress); ?><?php if ($storeHours): ?><br><?php echo esc_html($storeHours); ?><?php endif; ?></p>
        <div class="hero-actions">
            <a class="btn daiko-btn-primary" href="<?php echo esc_url($shopUrl); ?>">Explorer la boutique →</a>
            <?php if ($mapsUrl): ?>
                <a class="btn outline" href="<?php echo esc_url($mapsUrl); ?>" target="_blank" rel="noopener noreferrer">📍 Localisation Google Maps ↗</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
get_footer();
