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

/* ---------------------------------------------------------
 * 4. Contact Form
 * --------------------------------------------------------- */

add_shortcode( 'mts_contact', 'mts_contact_form_shortcode' );

/**
 * Display the contact form.
 */
function mts_contact_form_shortcode() {

    $message_status = '';

    if ( isset( $_GET['mts_contact_status'] ) ) {

        $status = sanitize_key( wp_unslash( $_GET['mts_contact_status'] ) );

        if ( 'success' === $status ) {
            $message_status = '<div class="mts-contact-success">Thank you! Your message has been sent successfully.</div>';
        } elseif ( 'error' === $status ) {
            $message_status = '<div class="mts-contact-error">There was an error sending your message from the server. Please try again.</div>';
        } elseif ( 'invalid' === $status ) {
            $message_status = '<div class="mts-contact-error">Please fill in all fields correctly.</div>';
        } elseif ( 'security' === $status ) {
            $message_status = '<div class="mts-contact-error">The security check failed. Please try again.</div>';
        }
    }

    ob_start();

    echo $message_status;
    ?>

    <div class="mts-contact-form-container">

        <form
            action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
            method="post"
        >

            <input type="hidden" name="action" value="mts_contact_submit">

            <?php wp_nonce_field( 'mts_contact_nonce', 'mts_contact_nonce' ); ?>

            <div class="mts-contact-field">
                <label for="mts_name">Your Name</label>
                <input
                    type="text"
                    id="mts_name"
                    name="mts_name"
                    required
                >
            </div>

            <div class="mts-contact-field">
                <label for="mts_email">Your Email</label>
                <input
                    type="email"
                    id="mts_email"
                    name="mts_email"
                    required
                >
            </div>

            <div class="mts-contact-field mts-contact-message-field">
                <label for="mts_message">Your Message</label>
                <textarea
                    id="mts_message"
                    name="mts_message"
                    rows="5"
                    required
                ></textarea>
            </div>

            <button
                type="submit"
                name="mts_contact_submit"
                class="mts-contact-submit"
            >
                Send Message
            </button>

        </form>

    </div>

    <?php

    return ob_get_clean();
}


/**
 * Process contact form submissions.
 */
function mts_process_contact_form() {

    if (
        ! isset( $_POST['mts_contact_nonce'] ) ||
        ! wp_verify_nonce(
            sanitize_text_field( wp_unslash( $_POST['mts_contact_nonce'] ) ),
            'mts_contact_nonce'
        )
    ) {
        wp_safe_redirect(
            add_query_arg(
                'mts_contact_status',
                'security',
                wp_get_referer() ?: home_url( '/' )
            )
        );
        exit;
    }

    $name = isset( $_POST['mts_name'] )
        ? sanitize_text_field( wp_unslash( $_POST['mts_name'] ) )
        : '';

    $email = isset( $_POST['mts_email'] )
        ? sanitize_email( wp_unslash( $_POST['mts_email'] ) )
        : '';

    $message = isset( $_POST['mts_message'] )
        ? sanitize_textarea_field( wp_unslash( $_POST['mts_message'] ) )
        : '';

    if (
        empty( $name ) ||
        empty( $message ) ||
        ! is_email( $email )
    ) {
        wp_safe_redirect(
            add_query_arg(
                'mts_contact_status',
                'invalid',
                wp_get_referer() ?: home_url( '/' )
            )
        );
        exit;
    }

    $to      = 'sanjibdebsinha@gmail.com';
    $subject = 'New Contact Message from sanjibsinha.in';

    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . $name . ' <wordpress@sanjibsinha.in>',
        'Reply-To: ' . $email,
    );

    $body = sprintf(
        '<strong>Name:</strong> %s<br><strong>Email:</strong> %s<br><br><strong>Message:</strong><br>%s',
        esc_html( $name ),
        esc_html( $email ),
        nl2br( esc_html( $message ) )
    );

    $sent = wp_mail(
        $to,
        $subject,
        $body,
        $headers
    );

    $status = $sent ? 'success' : 'error';

    wp_safe_redirect(
        add_query_arg(
            'mts_contact_status',
            $status,
            wp_get_referer() ?: home_url( '/' )
        )
    );

    exit;
}

add_action(
    'admin_post_mts_contact_submit',
    'mts_process_contact_form'
);

add_action(
    'admin_post_nopriv_mts_contact_submit',
    'mts_process_contact_form'
);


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
 * Validate SVG uploads before WordPress accepts them.
 *
 * Reject SVG files containing executable or external content.
 */
function mts_validate_svg_upload( $file ) {

    if ( empty( $file['name'] ) ) {
        return $file;
    }

    $extension = strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) );

    if ( 'svg' !== $extension || empty( $file['tmp_name'] ) ) {
        return $file;
    }

    $svg = file_get_contents( $file['tmp_name'] );

    if ( false === $svg ) {
        $file['error'] = __( 'Unable to read the SVG file.', 'mts-functionality' );
        return $file;
    }

    /*
     * Reject XML features and SVG elements that can introduce
     * scripts, external resources, or embedded documents.
     */
    $dangerous_patterns = array(
        '/<\s*script\b/i',
        '/<\s*foreignObject\b/i',
        '/\bon[a-z]+\s*=/i',
        '/\bhref\s*=\s*["\']\s*(?:https?:|javascript:|data:)/i',
        '/\bxlink:href\s*=\s*["\']\s*(?:https?:|javascript:|data:)/i',
        '/<!DOCTYPE\b/i',
        '/<!ENTITY\b/i',
    );

    foreach ( $dangerous_patterns as $pattern ) {
        if ( preg_match( $pattern, $svg ) ) {
            $file['error'] = __(
                'This SVG contains unsupported or potentially unsafe content.',
                'mts-functionality'
            );

            return $file;
        }
    }

    return $file;
}
add_filter( 'wp_handle_upload_prefilter', 'mts_validate_svg_upload' );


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