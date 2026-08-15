<?php
/**
 * Single Repository Template
 */

get_header();
?>

<main id="primary" class="site-main">

    <div class="container single-content-container">

        <?php
        while ( have_posts() ) :
            the_post();

            $github_url = get_post_meta( get_the_ID(), 'github_url', true );
        ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                <header class="entry-header single-entry-header">
                    <?php the_title( '<h1 class="entry-title single-entry-title">', '</h1>' ); ?>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="repo-featured-image single-featured-image">
                        <?php the_post_thumbnail( 'large' ); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content single-entry-content">
                    <?php the_content(); ?>
                </div>

                <?php if ( $github_url ) : ?>
                    <div class="repository-action-buttons single-action-buttons">
                        <a
                            href="<?php echo esc_url( $github_url ); ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-github"
                        >
                            View Source on GitHub
                        </a>
                    </div>
                <?php endif; ?>

            </article>

        <?php endwhile; ?>

    </div>

</main>

<?php
get_footer();
?>