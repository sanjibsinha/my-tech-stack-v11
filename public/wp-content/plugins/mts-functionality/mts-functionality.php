<?php
/**
 * Plugin Name: MTS Functionality
 * Description: Core functionality for the My Tech Stack architecture (Custom Post Types, Custom Fields, and Contact Form).
 * Version: 1.0.0
 * Author: Sanjib Sinha & Gemini AI
 * Author URI: https://github.com/sanjibsinha
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* ---------------------------------------------------------
 * 1. Register Custom Post Types
 * --------------------------------------------------------- */
function mts_register_custom_post_types() {

    // Repository CPT
    register_post_type( 'repository', array(
        'labels' => array(
            'name'          => 'Repositories',
            'singular_name' => 'Repository',
            'menu_name'     => 'Repositories',
            'add_new'       => 'Add New',
            'add_new_item'  => 'Add New Repository',
            'edit_item'     => 'Edit Repository',
            'view_item'     => 'View Repository',
            'all_items'     => 'All Repositories',
            'search_items'  => 'Search Repositories',
            'not_found'     => 'No repositories found.',
        ),
        'public'       => true,
        'has_archive'  => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-media-code',
        'supports'     => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt',
            'custom-fields',
        ),
        'rewrite'      => array(
            'slug' => 'repositories',
        ),
    ));


    // Application CPT
    register_post_type( 'application', array(
        'labels' => array(
            'name'          => 'Applications',
            'singular_name' => 'Application',
            'menu_name'     => 'Applications',
            'add_new'       => 'Add New',
            'add_new_item'  => 'Add New Application',
            'edit_item'     => 'Edit Application',
            'view_item'     => 'View Application',
            'all_items'     => 'All Applications',
            'search_items'  => 'Search Applications',
            'not_found'     => 'No applications found.',
        ),
        'public'       => true,
        'has_archive'  => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-download',
        'supports'     => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt',
            'custom-fields',
        ),
        'rewrite'      => array(
            'slug' => 'applications',
        ),
    ));
}

add_action( 'init', 'mts_register_custom_post_types' );

/* ---------------------------------------------------------
 * 2. Add Custom Meta Boxes (For Custom Fields in Editor)
 * --------------------------------------------------------- */
function mts_add_meta_boxes() {
    add_meta_box( 'mts_repo_meta', 'Repository Details', 'mts_repo_meta_callback', 'repository', 'normal', 'high' );
    add_meta_box( 'mts_app_meta', 'Application Details', 'mts_app_meta_callback', 'application', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'mts_add_meta_boxes' );

// Repository Meta Box Callback
function mts_repo_meta_callback( $post ) {
    wp_nonce_field( 'mts_save_meta_box_data', 'mts_meta_box_nonce' );
    $github_url = get_post_meta( $post->ID, 'github_url', true );
    ?>
    <p>
        <label for="github_url"><strong>GitHub URL:</strong></label><br>
        <input type="url" id="github_url" name="github_url" value="<?php echo esc_attr( $github_url ); ?>" style="width:100%;" />
    </p>
    <?php
}

// Application Meta Box Callback
function mts_app_meta_callback( $post ) {
    wp_nonce_field( 'mts_save_meta_box_data', 'mts_meta_box_nonce' );
    
    $download_url   = get_post_meta( $post->ID, 'download_url', true );
    $button_text    = get_post_meta( $post->ID, 'button_text', true );
    $download_url_2 = get_post_meta( $post->ID, 'download_url_2', true );
    $button_text_2  = get_post_meta( $post->ID, 'button_text_2', true );
    $app_version    = get_post_meta( $post->ID, 'app_version', true );
    ?>
    <p>
        <label for="download_url"><strong>Primary Download URL (Theme):</strong></label><br>
        <input type="url" id="download_url" name="download_url" value="<?php echo esc_attr( $download_url ); ?>" style="width:100%;" />
    </p>
    <p>
        <label for="button_text"><strong>Primary Button Text:</strong></label><br>
        <input type="text" id="button_text" name="button_text" value="<?php echo esc_attr( $button_text ); ?>" style="width:100%;" placeholder="e.g., Download Theme" />
    </p>
    <hr style="margin: 15px 0;">
    <p>
        <label for="download_url_2"><strong>Secondary Download URL (Plugin):</strong></label><br>
        <input type="url" id="download_url_2" name="download_url_2" value="<?php echo esc_attr( $download_url_2 ); ?>" style="width:100%;" />
    </p>
    <p>
        <label for="button_text_2"><strong>Secondary Button Text:</strong></label><br>
        <input type="text" id="button_text_2" name="button_text_2" value="<?php echo esc_attr( $button_text_2 ); ?>" style="width:100%;" placeholder="e.g., Download Plugin" />
    </p>
    <hr style="margin: 15px 0;">
    <p>
        <label for="app_version"><strong>Application Version:</strong></label><br>
        <input type="text" id="app_version" name="app_version" value="<?php echo esc_attr( $app_version ); ?>" style="width:100%;" placeholder="e.g., 1.0.0" />
    </p>
    <?php
}

/* ---------------------------------------------------------
 * 3. Save Custom Meta Box Data
 * --------------------------------------------------------- */
function mts_save_meta_box_data( $post_id ) {
    // Check nonce and permissions for security
    if ( ! isset( $_POST['mts_meta_box_nonce'] ) || ! wp_verify_nonce( $_POST['mts_meta_box_nonce'], 'mts_save_meta_box_data' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Save Repository Fields
    if ( isset( $_POST['github_url'] ) ) {
        update_post_meta( $post_id, 'github_url', sanitize_text_field( $_POST['github_url'] ) );
    }

    // Save Application Fields
    $app_fields = array( 'download_url', 'button_text', 'download_url_2', 'button_text_2', 'app_version' );
    foreach ( $app_fields as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, $field, sanitize_text_field( $_POST[ $field ] ) );
        }
    }
}
add_action( 'save_post', 'mts_save_meta_box_data' );

/* ---------------------------------------------------------
 * 4. Custom Zero-Bloat Contact Form Shortcode
 * --------------------------------------------------------- */
add_shortcode('mts_contact', 'mts_contact_form_shortcode');

function mts_contact_form_shortcode() {
    ob_start();
    $message_status = '';

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['mts_contact_submit'])) {
        // Verify security nonce
        if (isset($_POST['_wpnonce']) && wp_verify_nonce($_POST['_wpnonce'], 'mts_contact_nonce')) {
            
            // Sanitize inputs
            $name = sanitize_text_field($_POST['mts_name']);
            $email = sanitize_email($_POST['mts_email']);
            $message = sanitize_textarea_field($_POST['mts_message']);

            if (!empty($name) && !empty($email) && !empty($message) && is_email($email)) {
                
                // Email Setup
                $to = 'sanjibdebsinha@gmail.com';
                $subject = 'New Contact Message from sanjibsinha.in';
                
                // Use the server domain for "From" to prevent spam blocking by the host
                $headers = array(
                    'Content-Type: text/html; charset=UTF-8',
                    'From: ' . $name . ' <wordpress@sanjibsinha.in>', 
                    'Reply-To: ' . $email
                );
                
                $body = "<strong>Name:</strong> $name<br><strong>Email:</strong> $email<br><br><strong>Message:</strong><br>$message";

                // Send Email
                if (wp_mail($to, $subject, $body, $headers)) {
                    $message_status = '<div style="color: #155724; background-color: #d4edda; padding: 15px; border-radius: 4px; margin-bottom: 20px;">Thank you! Your message has been sent successfully.</div>';
                } else {
                    $message_status = '<div style="color: #721c24; background-color: #f8d7da; padding: 15px; border-radius: 4px; margin-bottom: 20px;">There was an error sending your message from the server. Please try again.</div>';
                }
            } else {
                $message_status = '<div style="color: #721c24; background-color: #f8d7da; padding: 15px; border-radius: 4px; margin-bottom: 20px;">Please fill in all fields correctly.</div>';
            }
        }
    }

    // Display Form output
    echo $message_status;
    ?>
    <div class="mts-contact-form-container" style="max-width: 600px; margin: 0 auto; background: #f4f4f4; padding: 30px; border-radius: 8px; border: 1px solid #eaeaea;">
        <form action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>" method="post">
            <?php wp_nonce_field('mts_contact_nonce'); ?>
            
            <div style="margin-bottom: 15px;">
                <label for="mts_name" style="display: block; margin-bottom: 5px; font-weight: bold; color: #1a1a1a;">Your Name</label>
                <input type="text" id="mts_name" name="mts_name" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: inherit;">
            </div>
            
            <div style="margin-bottom: 15px;">
                <label for="mts_email" style="display: block; margin-bottom: 5px; font-weight: bold; color: #1a1a1a;">Your Email</label>
                <input type="email" id="mts_email" name="mts_email" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: inherit;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label for="mts_message" style="display: block; margin-bottom: 5px; font-weight: bold; color: #1a1a1a;">Your Message</label>
                <textarea id="mts_message" name="mts_message" rows="5" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: inherit; resize: vertical;"></textarea>
            </div>
            
            <button type="submit" name="mts_contact_submit" style="background-color: #e91e63; color: white; padding: 12px 24px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; transition: opacity 0.3s ease; width: 100%; font-size: 1.1rem;">Send Message</button>
        </form>
    </div>
    <?php
    return ob_get_clean();
}

/* ---------------------------------------------------------
 * 5. SVG Upload Support
 * --------------------------------------------------------- */

/**
 * Enable SVG uploads in the WordPress Media Library.
 */
function mts_allow_svg_uploads( $mimes ) {

    $mimes['svg'] = 'image/svg+xml';

    return $mimes;
}
add_filter( 'upload_mimes', 'mts_allow_svg_uploads' );


/**
 * Fix SVG display rendering in the Media Library grid.
 */
function mts_fix_svg_media_display() {

    echo '<style type="text/css">
        .attachment-266x266,
        .thumbnail img {
            width: 100% !important;
            height: auto !important;
        }
    </style>';
}
add_action( 'admin_head', 'mts_fix_svg_media_display' );