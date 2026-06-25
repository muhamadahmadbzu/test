<?php
/**
 * LocalScale Partners Theme Functions
 *
 * @package LocalScale
 * @since 1.0.0
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Define theme constants
 */
define( 'LOCALSCALE_VERSION', '1.0.0' );
define( 'LOCALSCALE_DIR', get_template_directory() );
define( 'LOCALSCALE_URI', get_template_directory_uri() );

/**
 * Theme Setup
 */
function localscale_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails
    add_theme_support( 'post-thumbnails' );
    set_post_thumbnail_size( 1200, 675, true ); // 16:9 aspect ratio
    add_image_size( 'localscale-hero', 1920, 800, true );
    add_image_size( 'localscale-card', 600, 400, true );
    add_image_size( 'localscale-avatar', 100, 100, true );

    // Register navigation menus
    register_nav_menus( array(
        'primary'   => __( 'Primary Menu', 'localscale' ),
        'footer'    => __( 'Footer Menu', 'localscale' ),
        'mobile'    => __( 'Mobile Menu', 'localscale' ),
    ) );

    // Switch default core markup for HTML5
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Add support for custom logo
    add_theme_support( 'custom-logo', array(
        'height'      => 96,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Add support for custom background
    add_theme_support( 'custom-background' );

    // Add support for alignwide blocks in Gutenberg
    add_theme_support( 'align-wide' );

    // Add support for responsive embeds
    add_theme_support( 'responsive-embeds' );

    // Add support for editor styles
    add_theme_support( 'editor-styles' );
    add_editor_style( 'css/editor-style.css' );

    // Custom color palette for Gutenberg
    add_theme_support( 'editor-color-palette', array(
        array(
            'name'  => __( 'Primary Blue', 'localscale' ),
            'slug'  => 'primary',
            'color' => '#0F4C81',
        ),
        array(
            'name'  => __( 'Secondary Orange', 'localscale' ),
            'slug'  => 'secondary',
            'color' => '#FF6B35',
        ),
        array(
            'name'  => __( 'Dark Gray', 'localscale' ),
            'slug'  => 'dark-gray',
            'color' => '#343A40',
        ),
        array(
            'name'  => __( 'Light Gray', 'localscale' ),
            'slug'  => 'light-gray',
            'color' => '#E9ECEF',
        ),
        array(
            'name'  => __( 'White', 'localscale' ),
            'slug'  => 'white',
            'color' => '#FFFFFF',
        ),
    ) );
}
add_action( 'after_setup_theme', 'localscale_setup' );

/**
 * Set content width
 */
function localscale_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'localscale_content_width', 1280 );
}
add_action( 'after_setup_theme', 'localscale_content_width', 0 );

/**
 * Register widget areas
 */
function localscale_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Blog Sidebar', 'localscale' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Add widgets here for blog sidebar.', 'localscale' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer Column 1', 'localscale' ),
        'id'            => 'footer-1',
        'description'   => __( 'First footer column.', 'localscale' ),
        'before_widget' => '<div class="footer-widget">%1$s%2$s</div>',
        'after_widget'  => '',
        'before_title'  => '<h4 class="footer-heading">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer Column 2', 'localscale' ),
        'id'            => 'footer-2',
        'description'   => __( 'Second footer column.', 'localscale' ),
        'before_widget' => '<div class="footer-widget">%1$s%2$s</div>',
        'after_widget'  => '',
        'before_title'  => '<h4 class="footer-heading">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer Column 3', 'localscale' ),
        'id'            => 'footer-3',
        'description'   => __( 'Third footer column.', 'localscale' ),
        'before_widget' => '<div class="footer-widget">%1$s%2$s</div>',
        'after_widget'  => '',
        'before_title'  => '<h4 class="footer-heading">',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'localscale_widgets_init' );

/**
 * Enqueue scripts and styles
 */
function localscale_scripts() {
    // Google Fonts - Preconnect for performance
    wp_enqueue_style(
        'localscale-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&display=swap',
        array(),
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'localscale-style',
        get_stylesheet_uri(),
        array( 'localscale-google-fonts' ),
        LOCALSCALE_VERSION
    );

    // Theme JavaScript
    wp_enqueue_script(
        'localscale-main',
        LOCALSCALE_URI . '/js/main.js',
        array(),
        LOCALSCALE_VERSION,
        true
    );

    // Comment reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }

    // Localize script with AJAX URL
    wp_localize_script( 'localscale-main', 'localscaleAjax', array(
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'localscale-nonce' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'localscale_scripts' );

/**
 * Add preload for critical fonts
 */
function localscale_resource_hints( $urls, $relation_type ) {
    if ( 'preconnect' === $relation_type ) {
        $urls[] = array(
            'href' => 'https://fonts.googleapis.com',
        );
        $urls[] = array(
            'href' => 'https://fonts.gstatic.com',
            'crossorigin' => 'anonymous',
        );
    }
    return $urls;
}
add_filter( 'wp_resource_hints', 'localscale_resource_hints', 10, 2 );

/**
 * Custom excerpt length
 */
function localscale_excerpt_length( $length ) {
    return 25;
}
add_filter( 'excerpt_length', 'localscale_excerpt_length' );

/**
 * Custom excerpt more
 */
function localscale_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'localscale_excerpt_more' );

/**
 * Add custom body classes
 */
function localscale_body_classes( $classes ) {
    // Add class if singular
    if ( is_singular() ) {
        $classes[] = 'singular';
    }

    // Add class for page templates
    if ( is_page_template() ) {
        $template = get_page_template_slug();
        $class = sanitize_html_class( str_replace( '.php', '', basename( $template, '.' ) ) );
        $classes[] = 'template-' . $class;
    }

    // Add browser-specific classes (detected via JS)
    $classes[] = 'js-enabled';

    return $classes;
}
add_filter( 'body_class', 'localscale_body_classes' );

/**
 * Custom navigation walker for primary menu
 */
class LocalScale_Nav_Walker extends Walker_Nav_Menu {
    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $indent = str_repeat( "\t", $depth );
        $output .= "\n$indent<ul class=\"sub-menu\">\n";
    }
}

/**
 * Register custom post types
 */
function localscale_register_post_types() {
    // Case Studies CPT
    register_post_type( 'case_study', array(
        'labels' => array(
            'name'               => __( 'Case Studies', 'localscale' ),
            'singular_name'      => __( 'Case Study', 'localscale' ),
            'menu_name'          => __( 'Case Studies', 'localscale' ),
            'add_new'            => __( 'Add New', 'localscale' ),
            'add_new_item'       => __( 'Add New Case Study', 'localscale' ),
            'edit_item'          => __( 'Edit Case Study', 'localscale' ),
            'new_item'           => __( 'New Case Study', 'localscale' ),
            'view_item'          => __( 'View Case Study', 'localscale' ),
            'search_items'       => __( 'Search Case Studies', 'localscale' ),
            'not_found'          => __( 'No case studies found', 'localscale' ),
            'not_found_in_trash' => __( 'No case studies found in trash', 'localscale' ),
        ),
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => array( 'slug' => 'case-studies' ),
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-portfolio',
        'menu_position'      => 5,
    ) );

    // Team Members CPT
    register_post_type( 'team_member', array(
        'labels' => array(
            'name'               => __( 'Team Members', 'localscale' ),
            'singular_name'      => __( 'Team Member', 'localscale' ),
            'menu_name'          => __( 'Team', 'localscale' ),
            'add_new'            => __( 'Add New', 'localscale' ),
            'add_new_item'       => __( 'Add New Team Member', 'localscale' ),
            'edit_item'          => __( 'Edit Team Member', 'localscale' ),
            'new_item'           => __( 'New Team Member', 'localscale' ),
            'view_item'          => __( 'View Team Member', 'localscale' ),
            'search_items'       => __( 'Search Team Members', 'localscale' ),
            'not_found'          => __( 'No team members found', 'localscale' ),
            'not_found_in_trash' => __( 'No team members found in trash', 'localscale' ),
        ),
        'public'             => true,
        'has_archive'        => false,
        'rewrite'            => array( 'slug' => 'team' ),
        'supports'           => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-groups',
        'menu_position'      => 6,
    ) );
}
add_action( 'init', 'localscale_register_post_types' );

/**
 * Register custom taxonomies
 */
function localscale_register_taxonomies() {
    // Service Category for Case Studies
    register_taxonomy( 'service_type', 'case_study', array(
        'labels' => array(
            'name'              => __( 'Service Types', 'localscale' ),
            'singular_name'     => __( 'Service Type', 'localscale' ),
            'search_items'      => __( 'Search Service Types', 'localscale' ),
            'all_items'         => __( 'All Service Types', 'localscale' ),
            'edit_item'         => __( 'Edit Service Type', 'localscale' ),
            'update_item'       => __( 'Update Service Type', 'localscale' ),
            'add_new_item'      => __( 'Add New Service Type', 'localscale' ),
            'new_item_name'     => __( 'New Service Type Name', 'localscale' ),
            'menu_name'         => __( 'Service Types', 'localscale' ),
        ),
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'service-type' ),
        'show_in_rest'      => true,
    ) );

    // Industry for Case Studies
    register_taxonomy( 'industry', 'case_study', array(
        'labels' => array(
            'name'              => __( 'Industries', 'localscale' ),
            'singular_name'     => __( 'Industry', 'localscale' ),
            'search_items'      => __( 'Search Industries', 'localscale' ),
            'all_items'         => __( 'All Industries', 'localscale' ),
            'edit_item'         => __( 'Edit Industry', 'localscale' ),
            'update_item'       => __( 'Update Industry', 'localscale' ),
            'add_new_item'      => __( 'Add New Industry', 'localscale' ),
            'new_item_name'     => __( 'New Industry Name', 'localscale' ),
            'menu_name'         => __( 'Industries', 'localscale' ),
        ),
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'industry' ),
        'show_in_rest'      => true,
    ) );
}
add_action( 'init', 'localscale_register_taxonomies' );

/**
 * Add custom meta boxes for Case Studies
 */
function localscale_add_meta_boxes() {
    add_meta_box(
        'case_study_metrics',
        __( 'Case Study Metrics', 'localscale' ),
        'localscale_case_study_metrics_callback',
        'case_study',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'localscale_add_meta_boxes' );

function localscale_case_study_metrics_callback( $post ) {
    wp_nonce_field( 'localscale_save_case_study_meta', 'localscale_case_study_nonce' );
    
    $roi = get_post_meta( $post->ID, '_case_study_roi', true );
    $leads = get_post_meta( $post->ID, '_case_study_leads', true );
    $revenue = get_post_meta( $post->ID, '_case_study_revenue', true );
    $timeframe = get_post_meta( $post->ID, '_case_study_timeframe', true );
    ?>
    <p>
        <label for="case_study_roi"><?php _e( 'ROI Increase (%)', 'localscale' ); ?></label><br>
        <input type="text" id="case_study_roi" name="case_study_roi" value="<?php echo esc_attr( $roi ); ?>" style="width: 100%;">
    </p>
    <p>
        <label for="case_study_leads"><?php _e( 'Lead Increase (%)', 'localscale' ); ?></label><br>
        <input type="text" id="case_study_leads" name="case_study_leads" value="<?php echo esc_attr( $leads ); ?>" style="width: 100%;">
    </p>
    <p>
        <label for="case_study_revenue"><?php _e( 'Revenue Generated ($)', 'localscale' ); ?></label><br>
        <input type="text" id="case_study_revenue" name="case_study_revenue" value="<?php echo esc_attr( $revenue ); ?>" style="width: 100%;">
    </p>
    <p>
        <label for="case_study_timeframe"><?php _e( 'Timeframe', 'localscale' ); ?></label><br>
        <input type="text" id="case_study_timeframe" name="case_study_timeframe" value="<?php echo esc_attr( $timeframe ); ?>" style="width: 100%;" placeholder="e.g., 6 months">
    </p>
    <?php
}

function localscale_save_case_study_meta( $post_id ) {
    if ( ! isset( $_POST['localscale_case_study_nonce'] ) ) {
        return;
    }
    
    if ( ! wp_verify_nonce( $_POST['localscale_case_study_nonce'], 'localscale_save_case_study_meta' ) ) {
        return;
    }
    
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    
    if ( isset( $_POST['case_study_roi'] ) ) {
        update_post_meta( $post_id, '_case_study_roi', sanitize_text_field( $_POST['case_study_roi'] ) );
    }
    if ( isset( $_POST['case_study_leads'] ) ) {
        update_post_meta( $post_id, '_case_study_leads', sanitize_text_field( $_POST['case_study_leads'] ) );
    }
    if ( isset( $_POST['case_study_revenue'] ) ) {
        update_post_meta( $post_id, '_case_study_revenue', sanitize_text_field( $_POST['case_study_revenue'] ) );
    }
    if ( isset( $_POST['case_study_timeframe'] ) ) {
        update_post_meta( $post_id, '_case_study_timeframe', sanitize_text_field( $_POST['case_study_timeframe'] ) );
    }
}
add_action( 'save_post_case_study', 'localscale_save_case_study_meta' );

/**
 * SEO Meta Description Support
 */
function localscale_add_seo_fields() {
    add_meta_box(
        'seo_meta_box',
        __( 'SEO Settings', 'localscale' ),
        'localscale_seo_meta_callback',
        array( 'post', 'page', 'case_study' ),
        'side',
        'default'
    );
}
add_action( 'add_meta_boxes', 'localscale_add_seo_fields' );

function localscale_seo_meta_callback( $post ) {
    wp_nonce_field( 'localscale_save_seo_meta', 'localscale_seo_nonce' );
    
    $meta_description = get_post_meta( $post->ID, '_meta_description', true );
    $focus_keyword = get_post_meta( $post->ID, '_focus_keyword', true );
    ?>
    <p>
        <label for="meta_description"><?php _e( 'Meta Description', 'localscale' ); ?></label><br>
        <textarea id="meta_description" name="meta_description" rows="3" style="width: 100%;"><?php echo esc_textarea( $meta_description ); ?></textarea>
        <small><?php _e( 'Recommended: 150-160 characters', 'localscale' ); ?></small>
    </p>
    <p>
        <label for="focus_keyword"><?php _e( 'Focus Keyword', 'localscale' ); ?></label><br>
        <input type="text" id="focus_keyword" name="focus_keyword" value="<?php echo esc_attr( $focus_keyword ); ?>" style="width: 100%;">
    </p>
    <?php
}

function localscale_save_seo_meta( $post_id ) {
    if ( ! isset( $_POST['localscale_seo_nonce'] ) ) {
        return;
    }
    
    if ( ! wp_verify_nonce( $_POST['localscale_seo_nonce'], 'localscale_save_seo_meta' ) ) {
        return;
    }
    
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    
    if ( isset( $_POST['meta_description'] ) ) {
        update_post_meta( $post_id, '_meta_description', sanitize_textarea_field( $_POST['meta_description'] ) );
    }
    if ( isset( $_POST['focus_keyword'] ) ) {
        update_post_meta( $post_id, '_focus_keyword', sanitize_text_field( $_POST['focus_keyword'] ) );
    }
}
add_action( 'save_post', 'localscale_save_seo_meta' );

/**
 * Output SEO meta description in head
 */
function localscale_output_seo_meta() {
    if ( is_singular() ) {
        global $post;
        $meta_description = get_post_meta( $post->ID, '_meta_description', true );
        
        if ( $meta_description ) {
            echo '<meta name="description" content="' . esc_attr( $meta_description ) . '">' . "\n";
        }
    }
}
add_action( 'wp_head', 'localscale_output_seo_meta', 1 );

/**
 * Add schema.org structured data
 */
function localscale_schema_markup() {
    if ( is_front_page() ) {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => get_bloginfo( 'name' ),
            'url' => home_url(),
            'logo' => get_custom_logo(),
            'description' => get_bloginfo( 'description' ),
            'telephone' => get_theme_mod( 'phone_number', '' ),
            'address' => array(
                '@type' => 'PostalAddress',
                'streetAddress' => get_theme_mod( 'street_address', '' ),
                'addressLocality' => get_theme_mod( 'city', '' ),
                'addressRegion' => get_theme_mod( 'state', '' ),
                'postalCode' => get_theme_mod( 'zip_code', '' ),
                'addressCountry' => 'US',
            ),
            'openingHours' => 'Mo-Fr 09:00-18:00',
            'priceRange' => '$$$',
        );
        
        echo '<script type="application/ld+json">' . json_encode( $schema ) . '</script>';
    }
    
    if ( is_singular( 'case_study' ) ) {
        global $post;
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => get_the_title(),
            'image' => get_the_post_thumbnail_url( $post->ID, 'full' ),
            'datePublished' => get_the_date( 'c' ),
            'dateModified' => get_the_modified_date( 'c' ),
            'author' => array(
                '@type' => 'Organization',
                'name' => get_bloginfo( 'name' ),
            ),
        );
        
        echo '<script type="application/ld+json">' . json_encode( $schema ) . '</script>';
    }
}
add_action( 'wp_footer', 'localscale_schema_markup' );

/**
 * Customizer additions
 */
function localscale_customize_register( $wp_customize ) {
    // Contact Information Section
    $wp_customize->add_section( 'localscale_contact', array(
        'title'    => __( 'Contact Information', 'localscale' ),
        'priority' => 30,
    ) );

    // Phone Number
    $wp_customize->add_setting( 'phone_number', array(
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'phone_number', array(
        'label'   => __( 'Phone Number', 'localscale' ),
        'section' => 'localscale_contact',
        'type'    => 'text',
    ) );

    // Email
    $wp_customize->add_setting( 'email_address', array(
        'sanitize_callback' => 'sanitize_email',
    ) );
    $wp_customize->add_control( 'email_address', array(
        'label'   => __( 'Email Address', 'localscale' ),
        'section' => 'localscale_contact',
        'type'    => 'email',
    ) );

    // Address
    $wp_customize->add_setting( 'street_address', array(
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'street_address', array(
        'label'   => __( 'Street Address', 'localscale' ),
        'section' => 'localscale_contact',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'city', array(
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'city', array(
        'label'   => __( 'City', 'localscale' ),
        'section' => 'localscale_contact',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'state', array(
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'state', array(
        'label'   => __( 'State', 'localscale' ),
        'section' => 'localscale_contact',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'zip_code', array(
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'zip_code', array(
        'label'   => __( 'ZIP Code', 'localscale' ),
        'section' => 'localscale_contact',
        'type'    => 'text',
    ) );

    // Social Media Links
    $wp_customize->add_section( 'localscale_social', array(
        'title'    => __( 'Social Media Links', 'localscale' ),
        'priority' => 31,
    ) );

    $social_networks = array(
        'facebook'  => 'Facebook',
        'twitter'   => 'Twitter',
        'linkedin'  => 'LinkedIn',
        'instagram' => 'Instagram',
        'youtube'   => 'YouTube',
    );

    foreach ( $social_networks as $network => $label ) {
        $wp_customize->add_setting( "social_{$network}", array(
            'sanitize_callback' => 'esc_url_raw',
        ) );
        $wp_customize->add_control( "social_{$network}", array(
            'label'   => sprintf( __( '%s URL', 'localscale' ), $label ),
            'section' => 'localscale_social',
            'type'    => 'url',
        ) );
    }
}
add_action( 'customize_register', 'localscale_customize_register' );

/**
 * Breadcrumbs function for SEO
 */
function localscale_breadcrumbs() {
    if ( is_front_page() ) {
        return;
    }

    echo '<nav class="breadcrumbs" aria-label="Breadcrumb">';
    echo '<ol class="breadcrumb-list">';
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . __( 'Home', 'localscale' ) . '</a></li>';

    if ( is_category() || is_single() ) {
        echo '<li><a href="' . esc_url( get_permalink( get_option( 'page_for_posts' ) ) ) . '">' . __( 'Blog', 'localscale' ) . '</a></li>';
        if ( is_category() ) {
            echo '<li>' . single_cat_title( '', false ) . '</li>';
        } elseif ( is_single() ) {
            $categories = get_the_category();
            if ( $categories ) {
                echo '<li><a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . $categories[0]->name . '</a></li>';
            }
            echo '<li>' . get_the_title() . '</li>';
        }
    } elseif ( is_page() ) {
        global $post;
        if ( $post->ancestors ) {
            $ancestors = array_reverse( $post->ancestors );
            foreach ( $ancestors as $ancestor ) {
                echo '<li><a href="' . esc_url( get_permalink( $ancestor ) ) . '">' . get_the_title( $ancestor ) . '</a></li>';
            }
        }
        echo '<li>' . get_the_title() . '</li>';
    } elseif ( is_singular( 'case_study' ) ) {
        echo '<li><a href="' . esc_url( get_post_type_archive_link( 'case_study' ) ) . '">' . __( 'Case Studies', 'localscale' ) . '</a></li>';
        echo '<li>' . get_the_title() . '</li>';
    } elseif ( is_tax() ) {
        $tax = get_queried_object();
        echo '<li>' . $tax->name . '</li>';
    } elseif ( is_author() ) {
        echo '<li>' . get_the_author() . '</li>';
    } elseif ( is_search() ) {
        echo '<li>' . __( 'Search Results', 'localscale' ) . '</li>';
    } elseif ( is_404() ) {
        echo '<li>' . __( 'Page Not Found', 'localscale' ) . '</li>';
    }

    echo '</ol>';
    echo '</nav>';
}

/**
 * Load template parts with fallback
 */
function localscale_get_template_part( $slug, $name = null ) {
    $templates = array();
    $name = (string) $name;

    if ( '' !== $name ) {
        $templates[] = "{$slug}-{$name}.php";
    }

    $templates[] = "{$slug}.php";

    locate_template( $templates, true, false );
}

/**
 * Check if Elementor is active
 */
function localscale_is_elementor_active() {
    return did_action( 'elementor/loaded' );
}

/**
 * Redirect to Elementor on theme activation if available
 */
function localscale_theme_activation_redirect() {
    if ( localscale_is_elementor_active() ) {
        // Could redirect to a starter template import page
    }
}
// add_action( 'after_switch_theme', 'localscale_theme_activation_redirect' );

/**
 * Disable emoji scripts for performance
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );

/**
 * Remove unnecessary WordPress head elements for performance
 */
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
remove_action( 'wp_head', 'wp_generator' );

/**
 * Add async/defer to scripts
 */
function localscale_script_async( $tag, $handle, $src ) {
    $scripts_to_async = array( 'localscale-main' );
    
    foreach ( $scripts_to_async as $async_handle ) {
        if ( $async_handle === $handle ) {
            return str_replace( ' src', ' async="async" src', $tag );
        }
    }
    
    return $tag;
}
add_filter( 'script_loader_tag', 'localscale_script_async', 10, 3 );
