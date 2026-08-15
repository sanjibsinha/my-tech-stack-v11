<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="container" style="max-width: 800px; margin: 0 auto; padding: 2rem 20px;">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'single-article' ); ?>>
                
                <header class="entry-header" style="margin-bottom: 2rem;">
                    <?php 
                    // Display the post type label (Blog, Repository, Application)
                    $post_type = get_post_type();
                    echo '<span class="entry-label" style="display: inline-block; background-color: #1a1a1a; color: #fff; padding: 4px 8px; font-size: 0.8rem; font-weight: bold; border-radius: 4px; text-transform: uppercase; margin-bottom: 15px;">' . esc_html( $post_type ) . '</span><br>';
                    
                    the_title( '<h1 class="entry-title" style="font-size: 2.5rem; color: #1a1a1a; margin-bottom: 0.5rem; margin-top: 0;">', '</h1>' ); 
                    ?>
                    
                    <div class="entry-meta" style="color: #777; font-size: 0.9rem;">
                        <span class="posted-on">Published on <?php echo get_the_date(); ?></span>
                    </div>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="entry-thumbnail" style="margin-bottom: 2rem;">
                        <?php the_post_thumbnail( 'full', array( 'style' => 'width: 100%; height: auto; max-width: 800px; border-radius: 4px;' ) ); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content" style="line-height: 1.8; color: #444; font-size: 1.1rem;">
                    <?php
                    // This outputs the main body of your post, repo description, or app details
                    the_content();
                    
                    // Handles pagination if you split a long post into multiple pages
                    wp_link_pages( array(
                        'before' => '<div class="page-links" style="margin-top: 2rem; font-weight: bold;">Pages:',
                        'after'  => '</div>',
                    ) );
                    ?>
                </div>

                <footer class="entry-footer" style="margin-top: 3rem; padding-top: 1rem; border-top: 1px solid #eaeaea; color: #777; font-size: 0.9rem;">
                    <?php
                    // Display categories and tags if applicable
                    the_category( ', ' );
                    the_tags( '<br><span style="color: #1a1a1a; font-weight: bold;">Tags:</span> ', ', ' );
                    ?>
                </footer>
                
            </article>

            <div class="post-navigation" style="margin-top: 2rem; padding-bottom: 2rem;">
                <?php
                // Display post navigation (Previous/Next)
                the_post_navigation( array(
                    'prev_text' => '&larr; %title',
                    'next_text' => '%title &rarr;',
                ) );
                ?>
            </div>

        <?php
        endwhile; // End of the loop.
        ?>
    </div>
</main>

<?php get_footer(); ?>