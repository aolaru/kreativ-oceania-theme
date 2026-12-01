		<footer class="kreativ-footer">
            <?php if ( has_nav_menu( 'footer' ) ) : ?>
                <nav class="kreativ-footer-links" aria-label="<?php esc_attr_e( 'Footer menu', 'kreativ-core' ); ?>">
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'footer',
                            'container'      => false,
                            'menu_class'     => 'kreativ-footer-links-menu',
                            'fallback_cb'    => false,
                            'depth'          => 0,
                        )
                    );
                    ?>
                </nav>
            <?php endif; ?>

			<p class="kreativ-footer-meta">
                <?php echo esc_html( kreativ_get_footer_copyright() ); ?>
                <?php
                $footer_text = trim( (string) get_theme_mod( 'kreativ_footer_text', '' ) );
                if ( '' !== $footer_text ) :
                    ?>
                    &middot; <?php echo esc_html( $footer_text ); ?>
                <?php endif; ?>
			</p>
		</footer>
        <?php wp_footer(); ?>
</body>
</html>
