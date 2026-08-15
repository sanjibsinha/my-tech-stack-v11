<?php
/**
 * Single Application Template
 */

get_header();
?>

<main id="primary" class="site-main">

    <div class="container single-content-container">

        <?php
        while ( have_posts() ) :
            the_post();

            $download_url   = get_post_meta( get_the_ID(), 'download_url', true );
            $button_text    = get_post_meta( get_the_ID(), 'button_text', true );
            $download_url_2 = get_post_meta( get_the_ID(), 'download_url_2', true );
            $button_text_2  = get_post_meta( get_the_ID(), 'button_text_2', true );
            $app_version    = get_post_meta( get_the_ID(), 'app_version', true );
        ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                <header class="entry-header single-entry-header">
                    <?php the_title( '<h1 class="entry-title single-entry-title">', '</h1>' ); ?>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="app-featured-image single-featured-image">
                        <?php the_post_thumbnail( 'large' ); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content single-entry-content">
                    <?php the_content(); ?>
                </div>

                <?php if ( $download_url || $download_url_2 || $app_version ) : ?>
                    <div class="application-action-buttons single-action-buttons">

                        <?php if ( $download_url ) : ?>
                            <a
                                href="<?php echo esc_url( $download_url ); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-download"
                            >
                                <?php echo esc_html( $button_text ? $button_text : 'Download' ); ?>
                            </a>
                        <?php endif; ?>

                        <?php if ( $download_url_2 ) : ?>
                            <a
                                href="<?php echo esc_url( $download_url_2 ); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-download-secondary"
                            >
                                <?php echo esc_html( $button_text_2 ? $button_text_2 : 'View Source' ); ?>
                            </a>
                        <?php endif; ?>

                        <?php if ( $app_version ) : ?>
                            <span class="app-version-badge">
                                Version <?php echo esc_html( $app_version ); ?>
                            </span>
                        <?php endif; ?>

                    </div>
                <?php endif; ?>

            </article>

        <?php endwhile; ?>

    </div>

</main>

<?php
get_footer();
?>