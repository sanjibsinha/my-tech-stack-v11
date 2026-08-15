<footer class="site-footer">

    <?php
    if ( has_nav_menu( 'footer_menu' ) ) {
        wp_nav_menu( array(
            'theme_location' => 'footer_menu',
            'container'      => 'nav',
            'container_class'=> 'footer-nav-container',
            'menu_class'     => 'footer-menu-list',
            'depth'          => 1,
            'fallback_cb'    => false,
        ) );
    }
    ?>

    <div class="site-info">
        &copy; <?php echo date( 'Y' ); ?> My Tech Stack. Developed by Sanjib Sinha & Gemini AI.
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>