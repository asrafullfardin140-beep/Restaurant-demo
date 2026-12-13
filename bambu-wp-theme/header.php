<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo esc_attr( function_exists( 'bambu_meta_description' ) ? bambu_meta_description() : 'Bambu Indian & Thai Restaurant, Limerick' ); ?>">
    <meta name="theme-color" content="#0f0d0c">
    <meta name="google-site-verification" content="YYxViaIAJMgpKFNVtfJSIWldtYGUA4whwLVdaXKtnrk" />
    <?php
    $bambu_preload_image = ( is_page_template( 'page-gallery.php' ) || is_page( 'gallery' ) )
        ? '/assets/anim-11.webp'
        : '/assets/anim-1.webp';
    ?>
    <link rel="preload" href="<?php echo esc_url( get_template_directory_uri() . $bambu_preload_image ); ?>" as="image" type="image/webp" fetchpriority="high">
<?php wp_head(); ?>
    <link rel="stylesheet" href="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/css/site-pages.css?v=<?php echo (int) filemtime( get_template_directory() . '/assets/css/site-pages.css' ); ?>">
</head>
<body <?php body_class(); ?>>
<script src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/js/site-pages.js?v=<?php echo (int) filemtime( get_template_directory() . '/assets/js/site-pages.js' ); ?>"></script>

<?php
// Preload frequently used URI
$t = get_template_directory_uri();
?>

    <!-- ═══════════════════════════════════ NAVBAR ═══════════════════════════════════ -->
    <nav class="navbar" id="main-navbar">
        <div class="nav-container">

            <!-- Mobile: Left actions -->
            <div class="mobile-actions left">
                <button class="mobile-icon-btn menu-toggle" aria-label="Open navigation menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 12h18M3 6h18M3 18h18"/>
                    </svg>
                </button>
            </div>

            <!-- Logo -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-container">
                <img src="<?php echo esc_url( $t ); ?>/assets/logo.jpg" alt="Bambu Restaurant Logo" class="logo-img">
                <div class="logo-text">
                    <span class="logo-title">Bambu</span>
                    <span class="logo-subtitle">INDIAN &amp; THAI &middot; LIMERICK</span>
                </div>
            </a>

            <!-- Mobile: Right action -->
            <div class="mobile-actions right">
                <a href="<?php echo esc_url( home_url( '/book-a-table/' ) ); ?>" class="mobile-book-btn btn-book">Book</a>
            </div>

            <!-- Desktop navigation links -->
            <div class="nav-links"><a href="<?php echo esc_url( home_url( '/our-story/' ) ); ?>">Our Story</a><a href="<?php echo esc_url( home_url( '/menu/' ) ); ?>">Menu</a><a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>">Gallery</a><a href="<?php echo esc_url( home_url( '/visit/' ) ); ?>">Visit</a><a class="desktop-order" href="https://food-hub.ie/limerick/bambu-restaurant/4204725/ordernow" target="_blank" rel="noopener">Order Now</a><a class="desktop-book btn-book" href="<?php echo esc_url( home_url( '/book-a-table/' ) ); ?>">Book a Table</a></div>

            <!-- Mobile dropdown navigation -->
            <div class="mobile-nav-menu" id="mobile-nav-menu">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>#home">HOME</a>
<a href="<?php echo esc_url( home_url( '/our-story/' ) ); ?>">OUR STORY</a>
<a href="<?php echo esc_url( home_url( '/visit/' ) ); ?>">VISIT &amp; FAQs</a>
                <a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>"<?php echo ( is_page_template( 'page-gallery.php' ) || is_page( 'gallery' ) ) ? ' aria-current="page"' : ''; ?>>GALLERY</a>
                <a href="https://maps.app.goo.gl/QWcCknw64kSChXoe8" target="_blank" rel="noopener">GET DIRECTIONS</a>
                <a href="<?php echo esc_url( home_url( '/menu/' ) ); ?>">MENU</a>
                <a href="<?php echo esc_url( home_url( '/book-a-table/' ) ); ?>">BOOK A TABLE</a>
                <a href="<?php echo esc_url( home_url( '/order-online/' ) ); ?>">ORDER ONLINE</a>
                <a href="tel:+35361217661">CALL +353 61 217 661</a>
            </div>

        </div>
    </nav>
    <!-- ════════════════════════════════ END NAVBAR ═════════════════════════════════ -->
