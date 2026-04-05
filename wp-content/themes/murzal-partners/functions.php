<?php
/**
 * Murzal & Partners — functions.php
 * Theme setup, enqueue assets, custom post types
 */

defined( 'ABSPATH' ) || exit;

// ─── 1. THEME SETUP ────────────────────────────────────────────────────────
function mnp_theme_setup(): void {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', [
        'height'      => 60,
        'flex-height' => true,
    ] );
    add_theme_support( 'html5', [
        'search-form', 'comment-form', 'comment-list',
        'gallery', 'caption', 'style', 'script',
    ] );
    add_theme_support( 'customize-selective-refresh-widgets' );

    register_nav_menus( [
        'primary' => __( 'Primary Navigation', 'murzal-partners' ),
        'footer'  => __( 'Footer Navigation',  'murzal-partners' ),
    ] );

    load_theme_textdomain( 'murzal-partners', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'mnp_theme_setup' );

// ─── 2. ENQUEUE ASSETS ─────────────────────────────────────────────────────
function mnp_enqueue_assets(): void {
    // Google Fonts
    wp_enqueue_style(
        'mnp-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap',
        [],
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'mnp-main',
        get_template_directory_uri() . '/assets/css/main.css',
        [ 'mnp-google-fonts' ],
        '1.0.0'
    );

    // Main script (deferred via wp_script_add_data)
    wp_enqueue_script(
        'mnp-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        '1.0.0',
        true   // load in footer
    );

    // Pass ajaxurl and nonce to JS
    wp_localize_script( 'mnp-main', 'mnpData', [
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'mnp_contact_nonce' ),
    ] );

    // Comment reply script (only on singular with comments open)
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'mnp_enqueue_assets' );

// ─── 3. CUSTOM POST TYPE: TEAM MEMBER ──────────────────────────────────────
function mnp_register_cpts(): void {
    // Team Members
    $team_labels = [
        'name'               => __( 'Team Members',        'murzal-partners' ),
        'singular_name'      => __( 'Team Member',         'murzal-partners' ),
        'add_new_item'       => __( 'Add New Team Member', 'murzal-partners' ),
        'edit_item'          => __( 'Edit Team Member',    'murzal-partners' ),
        'search_items'       => __( 'Search Team Members', 'murzal-partners' ),
        'not_found'          => __( 'No team members found.', 'murzal-partners' ),
    ];
    register_post_type( 'team_member', [
        'labels'        => $team_labels,
        'public'        => false,
        'show_ui'       => true,
        'show_in_rest'  => true,
        'menu_icon'     => 'dashicons-groups',
        'supports'      => [ 'title', 'editor', 'thumbnail', 'custom-fields' ],
        'has_archive'   => false,
        'rewrite'       => false,
    ] );

    // Practice Areas
    $practice_labels = [
        'name'               => __( 'Practice Areas',         'murzal-partners' ),
        'singular_name'      => __( 'Practice Area',          'murzal-partners' ),
        'add_new_item'       => __( 'Add New Practice Area',  'murzal-partners' ),
        'edit_item'          => __( 'Edit Practice Area',     'murzal-partners' ),
        'search_items'       => __( 'Search Practice Areas',  'murzal-partners' ),
        'not_found'          => __( 'No practice areas found.', 'murzal-partners' ),
    ];
    register_post_type( 'practice_area', [
        'labels'        => $practice_labels,
        'public'        => true,
        'show_in_rest'  => true,
        'menu_icon'     => 'dashicons-clipboard',
        'supports'      => [ 'title', 'editor', 'thumbnail', 'custom-fields' ],
        'has_archive'   => false,
        'rewrite'       => [ 'slug' => 'practices' ],
    ] );
}
add_action( 'init', 'mnp_register_cpts' );

// ─── 4. CUSTOM FIELDS META BOX ─────────────────────────────────────────────
// Team Member meta: position/role, icon class, order
function mnp_team_meta_boxes(): void {
    add_meta_box(
        'mnp_team_details',
        __( 'Team Member Details', 'murzal-partners' ),
        'mnp_team_meta_callback',
        'team_member',
        'normal',
        'high'
    );
    add_meta_box(
        'mnp_practice_details',
        __( 'Practice Area Details', 'murzal-partners' ),
        'mnp_practice_meta_callback',
        'practice_area',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'mnp_team_meta_boxes' );

function mnp_team_meta_callback( WP_Post $post ): void {
    wp_nonce_field( 'mnp_save_team_meta', 'mnp_team_nonce' );
    $role  = get_post_meta( $post->ID, '_mnp_team_role',  true );
    $order = get_post_meta( $post->ID, '_mnp_team_order', true );
    ?>
    <table class="form-table">
        <tr>
            <th><label for="mnp_team_role"><?php _e( 'Role / Position', 'murzal-partners' ); ?></label></th>
            <td><input type="text" id="mnp_team_role" name="mnp_team_role" value="<?php echo esc_attr( $role ); ?>" class="regular-text" placeholder="e.g. Managing Partner"/></td>
        </tr>
        <tr>
            <th><label for="mnp_team_order"><?php _e( 'Display Order', 'murzal-partners' ); ?></label></th>
            <td><input type="number" id="mnp_team_order" name="mnp_team_order" value="<?php echo esc_attr( $order ); ?>" class="small-text" min="0"/></td>
        </tr>
    </table>
    <?php
}

function mnp_practice_meta_callback( WP_Post $post ): void {
    wp_nonce_field( 'mnp_save_practice_meta', 'mnp_practice_nonce' );
    $icon = get_post_meta( $post->ID, '_mnp_practice_icon', true );
    ?>
    <table class="form-table">
        <tr>
            <th><label for="mnp_practice_icon"><?php _e( 'Icon SVG Path', 'murzal-partners' ); ?></label></th>
            <td>
                <textarea id="mnp_practice_icon" name="mnp_practice_icon" rows="3" class="large-text"><?php echo esc_textarea( $icon ); ?></textarea>
                <p class="description"><?php _e( 'Paste raw SVG markup (the full &lt;svg&gt; element).', 'murzal-partners' ); ?></p>
            </td>
        </tr>
    </table>
    <?php
}

// ─── 5. SAVE META BOX DATA ─────────────────────────────────────────────────
function mnp_save_post_meta( int $post_id ): void {
    // Team member meta
    if (
        isset( $_POST['mnp_team_nonce'] ) &&
        wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mnp_team_nonce'] ) ), 'mnp_save_team_meta' ) &&
        current_user_can( 'edit_post', $post_id )
    ) {
        update_post_meta( $post_id, '_mnp_team_role',  sanitize_text_field( wp_unslash( $_POST['mnp_team_role']  ?? '' ) ) );
        update_post_meta( $post_id, '_mnp_team_order', absint( $_POST['mnp_team_order'] ?? 0 ) );
    }

    // Practice area meta
    if (
        isset( $_POST['mnp_practice_nonce'] ) &&
        wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mnp_practice_nonce'] ) ), 'mnp_save_practice_meta' ) &&
        current_user_can( 'edit_post', $post_id )
    ) {
        // kses_post strips dangerous tags, safe for SVG content
        update_post_meta( $post_id, '_mnp_practice_icon', wp_kses_post( wp_unslash( $_POST['mnp_practice_icon'] ?? '' ) ) );
    }
}
add_action( 'save_post', 'mnp_save_post_meta' );

// ─── 6. EXCERPT LENGTH ─────────────────────────────────────────────────────
add_filter( 'excerpt_length', fn() => 22 );
add_filter( 'excerpt_more', fn() => '…' );

// ─── 7. BODY CLASSES ───────────────────────────────────────────────────────
add_filter( 'body_class', function ( array $classes ): array {
    if ( is_front_page() ) {
        $classes[] = 'mnp-home';
    }
    return $classes;
} );
