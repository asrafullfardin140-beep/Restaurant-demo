<?php
/**
 * Bambu Restaurant — WordPress Theme Functions
 *
 * Sets up theme support features and enqueues all CSS/JS assets.
 */

// ─── Theme Setup ────────────────────────────────────────────────────────────
function bambu_theme_setup() {
    // Allow WordPress to manage the <title> tag
    add_theme_support( 'title-tag' );

    // Support for custom logo via Customizer
    add_theme_support( 'custom-logo' );

    // Register navigation menus (optional – for future CMS use)
    register_nav_menus( [
        'primary' => __( 'Primary Navigation', 'bambu-restaurant' ),
    ] );
}
add_action( 'after_setup_theme', 'bambu_theme_setup' );


// ─── Enqueue Scripts & Styles ────────────────────────────────────────────────
function bambu_enqueue_scripts() {

    // 1. Google Fonts — Cormorant Garamond (headings) + Jost (text, labels, buttons).
    //    Only weights 500/600 of Cormorant are loaded; its 400 is too thin on dark backgrounds,
    //    and headings asking for 400 get 500 automatically.
    wp_enqueue_style(
        'bambu-google-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500;1,600&family=Jost:wght@300;400;500;600&display=swap',
        [],
        null
    );

    // 2. Main site stylesheet (all theme CSS)
    wp_enqueue_style(
        'bambu-main-style',
        get_template_directory_uri() . '/assets/css/bambu.css',
        [ 'bambu-google-fonts' ],
        filemtime( get_template_directory() . '/assets/css/bambu.css' )
    );

    // Gallery page styles are kept separate so the homepage stays lean.
    if ( is_page_template( 'page-gallery.php' ) || is_page( 'gallery' ) ) {
        wp_enqueue_style(
            'bambu-gallery-style',
            get_template_directory_uri() . '/assets/css/gallery.css',
            [ 'bambu-main-style' ],
            '1.0'
        );
    }

    // 4. Main site script
    wp_enqueue_script(
        'bambu-script',
        get_template_directory_uri() . '/assets/js/script.js',
        [],
        filemtime( get_template_directory() . '/assets/js/script.js' ),
        true // load in footer
    );

    wp_localize_script( 'bambu-script', 'bambuBooking', array( 'ajaxUrl' => admin_url( 'admin-ajax.php' ) ) );

    if ( is_page_template( 'page-gallery.php' ) || is_page( 'gallery' ) ) {
        wp_enqueue_script(
            'bambu-gallery-script',
            get_template_directory_uri() . '/assets/js/gallery.js',
            [ 'bambu-script' ],
            '1.0',
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'bambu_enqueue_scripts' );


// ─── Remove WordPress Emoji Scripts (performance) ───────────────────────────
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );


// ─── Remove Unnecessary <link> Tags ─────────────────────────────────────────
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );

require_once get_template_directory() . '/booking.php';

// ─── SEO: force HTTPS, redirect old URLs, homepage canonical (Cybro, Nov 2026) ───
function bambu_seo_redirects() {
    if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
        return;
    }
    $https = is_ssl()
        || ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && 'https' === strtolower( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) );
    $uri  = isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '/';
    $path = strtolower( rtrim( (string) parse_url( $uri, PHP_URL_PATH ), '/' ) );
    $old  = array( '/about' => '/our-story/', '/contact' => '/visit/', '/info' => '/visit/' );
    if ( isset( $old[ $path ] ) ) {
        wp_redirect( 'https://bambu.ie' . $old[ $path ], 301 );
        exit;
    }
    if ( ! $https ) {
        wp_redirect( 'https://bambu.ie' . $uri, 301 );
        exit;
    }
}
add_action( 'template_redirect', 'bambu_seo_redirects', 1 );

function bambu_home_canonical() {
    if ( is_front_page() ) {
        echo '<link rel="canonical" href="https://bambu.ie/" />' . "\n";
    }
}
add_action( 'wp_head', 'bambu_home_canonical', 1 );

// ─── SEO: page titles, meta descriptions, Restaurant schema (Cybro, Nov 2026) ───
function bambu_seo_map() {
    return array(
        'home'      => array( "Indian & Thai Restaurant Limerick | Bambu, O'Connell St", "Bambu is a halal Indian & Thai restaurant on O'Connell Street, Limerick. Curries, tandoori, biryani & Thai dishes. Dine in, takeaway or delivery. Book online." ),
        'menu'      => array( 'Menu | Indian & Thai Food Limerick – Bambu', 'See the Bambu menu: Indian curries, tandoori, biryani, Pad Thai, green & red curry and vegetarian options. Order takeaway or delivery in Limerick.' ),
        'visit'     => array( 'Opening Hours, Directions & FAQs | Bambu Limerick', "Bambu opening hours, directions and FAQs for 28 O'Connell Street, Limerick V94 FH02: halal, vegetarian and vegan options, booking and ordering. Call 061 217 661." ),
        'our-story' => array( 'Our Story | Halal Indian & Thai Restaurant Limerick', 'The story of Bambu, Limerick city centre restaurant serving authentic Indian and Thai cuisine made fresh with halal-certified meat.' ),
        'gallery'   => array( 'Gallery | Bambu Indian & Thai Restaurant Limerick', 'Photos of Bambu restaurant and food in Limerick city centre: Indian curries, Thai dishes, our dining room and more.' ),
        'book-a-table' => array( 'Book a Table | Bambu Indian & Thai Restaurant Limerick', "Book a table at Bambu, 28 O'Connell Street, Limerick. Request online in a minute and get an email when your table is confirmed, or call 061 217 661." ),
        'order-online' => array( 'Order Online | Indian & Thai Takeaway Limerick – Bambu', 'Halal Indian & Thai takeaway in Limerick. Order curries, biryani, tandoori and Pad Thai from Bambu online for collection or delivery in Limerick city.' ),
    );
}
function bambu_seo_key() {
    if ( is_front_page() ) {
        return 'home';
    }
    if ( is_page() ) {
        return get_post_field( 'post_name', get_queried_object_id() );
    }
    return '';
}
function bambu_meta_description() {
    $map = bambu_seo_map();
    $key = bambu_seo_key();
    return isset( $map[ $key ] ) ? $map[ $key ][1] : $map['home'][1];
}
add_filter( 'pre_get_document_title', function ( $title ) {
    $map = bambu_seo_map();
    $key = bambu_seo_key();
    return isset( $map[ $key ] ) ? $map[ $key ][0] : $title;
}, 20 );

function bambu_restaurant_schema() {
    if ( ! is_front_page() && ! is_page( 'visit' ) ) {
        return;
    }
    $data = array(
        '@context'            => 'https://schema.org',
        '@type'               => 'Restaurant',
        '@id'                 => 'https://bambu.ie/#restaurant',
        'name'                => 'Bambu Restaurant',
        'alternateName'       => array( 'Bambu', 'Bambu Indian & Thai Restaurant', 'Bambu Limerick' ),
        'url'                 => 'https://bambu.ie/',
        'logo'                => get_template_directory_uri() . '/assets/logo.webp',
        'image'               => get_template_directory_uri() . '/assets/hero-1.jpg',
        'email'               => 'info@bambu.ie',
        'telephone'           => '+353 61 217 661',
        'servesCuisine'       => array( 'Indian', 'Thai' ),
        'menu'                => 'https://bambu.ie/menu/',
        'acceptsReservations' => 'True',
        'priceRange'          => '€20–30',
        'hasMap'              => 'https://maps.app.goo.gl/QWcCknw64kSChXoe8',
        'address'             => array(
            '@type'           => 'PostalAddress',
            'streetAddress'   => "28 O'Connell Street",
            'addressLocality' => 'Limerick',
            'postalCode'      => 'V94 FH02',
            'addressCountry'  => 'IE',
        ),
        'openingHoursSpecification' => array(
            array(
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ),
                'opens'     => '17:00',
                'closes'    => '22:45',
            ),
            array(
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => 'Sunday',
                'opens'     => '14:00',
                'closes'    => '22:00',
            ),
        ),
        'sameAs'              => array(
            'https://www.facebook.com/bambulimerick/',
            'https://www.instagram.com/bambu_restaurant_limerick/',
            'https://www.tiktok.com/@bambu.restaurant',
            'https://www.tripadvisor.ie/Restaurant_Review-g186621-d2074015-Reviews-Bambu-Limerick_County_Limerick.html',
        ),
    );
    echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'bambu_restaurant_schema', 5 );

// ─── SEO: site name for Google (helps bambu.ie show as the official Bambu site) ───
function bambu_website_schema() {
    if ( ! is_front_page() ) {
        return;
    }
    $data = array(
        '@context'      => 'https://schema.org',
        '@type'         => 'WebSite',
        '@id'           => 'https://bambu.ie/#website',
        'name'          => 'Bambu Restaurant',
        'alternateName' => array( 'Bambu', 'Bambu Indian & Thai Restaurant', 'bambu.ie' ),
        'url'           => 'https://bambu.ie/',
        'publisher'     => array( '@id' => 'https://bambu.ie/#restaurant' ),
    );
    echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'bambu_website_schema', 4 );

/**
 * Open Graph tags: og:site_name is one of the signals Google reads for the
 * site name; the rest give links shared on WhatsApp and Facebook a proper preview.
 */
function bambu_open_graph() {
    $map = bambu_seo_map();
    $key = bambu_seo_key();
    if ( ! isset( $map[ $key ] ) ) {
        return;
    }
    $tags = array(
        'og:site_name'   => 'Bambu Restaurant',
        'og:type'        => 'website',
        'og:locale'      => 'en_IE',
        'og:title'       => $map[ $key ][0],
        'og:description' => $map[ $key ][1],
        'og:url'         => is_front_page() ? home_url( '/' ) : get_permalink( get_queried_object_id() ),
        'og:image'       => get_template_directory_uri() . '/assets/hero-1.jpg',
    );
    foreach ( $tags as $property => $content ) {
        echo '<meta property="' . esc_attr( $property ) . '" content="' . esc_attr( $content ) . '">' . "\n";
    }
}
add_action( 'wp_head', 'bambu_open_graph', 3 );

/**
 * Keep only the real restaurant pages in the sitemap and in Google.
 * The default post, author archive and category archives are hidden
 * (noindex + left out of wp-sitemap.xml); nothing is deleted.
 */
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
    return in_array( $name, array( 'users', 'taxonomies' ), true ) ? false : $provider;
}, 10, 2 );
add_filter( 'wp_sitemaps_post_types', function ( $post_types ) {
    unset( $post_types['post'] );
    return $post_types;
} );
add_filter( 'wp_robots', function ( $robots ) {
    if ( is_author() || is_category() || is_tag() || is_date() || is_singular( 'post' ) ) {
        $robots['noindex'] = true;
        $robots['follow']  = true;
    }
    return $robots;
} );

/**
 * BreadcrumbList schema (Home › Page) on every main page, so Google
 * reads the site structure clearly.
 */
function bambu_breadcrumb_schema() {
    if ( is_front_page() || ! is_page() ) {
        return;
    }
    $names = array(
        'menu'         => 'Menu',
        'visit'        => 'Visit & FAQs',
        'our-story'    => 'Our Story',
        'gallery'      => 'Gallery',
        'book-a-table' => 'Book a Table',
        'order-online' => 'Order Online',
    );
    $key = bambu_seo_key();
    if ( ! isset( $names[ $key ] ) ) {
        return;
    }
    $data = array(
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => array(
            array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Bambu', 'item' => home_url( '/' ) ),
            array( '@type' => 'ListItem', 'position' => 2, 'name' => $names[ $key ], 'item' => get_permalink() ),
        ),
    );
    echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'bambu_breadcrumb_schema', 6 );

/**
 * Menu page images. While the Meal Deal is paused, page 1 shows the
 * "not available till mid of January" version (Media Library upload).
 * To bring back the normal page 1, set BAMBU_MEAL_DEAL_PAUSED to false.
 * The original assets/menu/menu-1.webp is untouched.
 */
define( 'BAMBU_MEAL_DEAL_PAUSED', true );
function bambu_menu_page_url( $page ) {
    if ( 1 === (int) $page && BAMBU_MEAL_DEAL_PAUSED ) {
        return home_url( '/wp-content/uploads/2026/12/bambu-menu-page-1-until-january.webp' );
    }
    return get_template_directory_uri() . '/assets/menu/menu-' . (int) $page . '.webp';
}

// Smaller copies of the temporary page 1 (made by WordPress on upload), so
// phones download a picture close to the size they show.
function bambu_menu_page_srcset( $page ) {
    if ( 1 === (int) $page && BAMBU_MEAL_DEAL_PAUSED ) {
        $base = home_url( '/wp-content/uploads/2026/12/bambu-menu-page-1-until-january' );
        return $base . '-738x1024.webp 738w, ' . $base . '.webp 1065w';
    }
    return '';
}

// Connect to Google Fonts early so the heading and text fonts arrive sooner.
add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
    if ( 'preconnect' === $relation ) {
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
    }
    return $urls;
}, 10, 2 );
