</main><!-- #primary -->

<footer id="colophon" class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <h3 class="site-logo"><?php bloginfo( 'name' ); ?></h3>
                <?php endif; ?>
                
                <p><?php _e( 'We help local businesses dominate their market through data-driven Local SEO, Google Ads, and Meta Ads strategies.', 'localscale' ); ?></p>
                
                <div class="footer-social">
                    <?php
                    $facebook = get_theme_mod( 'social_facebook' );
                    $twitter = get_theme_mod( 'social_twitter' );
                    $linkedin = get_theme_mod( 'social_linkedin' );
                    $instagram = get_theme_mod( 'social_instagram' );
                    
                    if ( $facebook ) : ?>
                        <a href="<?php echo esc_url( $facebook ); ?>" aria-label="Facebook" target="_blank" rel="noopener">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                    <?php endif; ?>
                    
                    <?php if ( $linkedin ) : ?>
                        <a href="<?php echo esc_url( $linkedin ); ?>" aria-label="LinkedIn" target="_blank" rel="noopener">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="footer-column">
                <h4 class="footer-heading"><?php _e( 'Services', 'localscale' ); ?></h4>
                <ul class="footer-links">
                    <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'local-seo' ) ) ); ?>"><?php _e( 'Local SEO', 'localscale' ); ?></a></li>
                    <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'google-ads' ) ) ); ?>"><?php _e( 'Google Ads', 'localscale' ); ?></a></li>
                    <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'meta-ads' ) ) ); ?>"><?php _e( 'Meta Ads', 'localscale' ); ?></a></li>
                    <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'case-studies' ) ) ); ?>"><?php _e( 'Case Studies', 'localscale' ); ?></a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h4 class="footer-heading"><?php _e( 'Company', 'localscale' ); ?></h4>
                <ul class="footer-links">
                    <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'about' ) ) ); ?>"><?php _e( 'About Us', 'localscale' ); ?></a></li>
                    <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'contact' ) ) ); ?>"><?php _e( 'Contact', 'localscale' ); ?></a></li>
                    <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'blog' ) ) ); ?>"><?php _e( 'Blog', 'localscale' ); ?></a></li>
                    <li><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'privacy-policy' ) ) ); ?>"><?php _e( 'Privacy Policy', 'localscale' ); ?></a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h4 class="footer-heading"><?php _e( 'Contact', 'localscale' ); ?></h4>
                <ul class="footer-contact">
                    <?php if ( get_theme_mod( 'phone_number' ) ) : ?>
                        <li>
                            <a href="tel:<?php echo esc_attr( get_theme_mod( 'phone_number' ) ); ?>">
                                📞 <?php echo esc_html( get_theme_mod( 'phone_number' ) ); ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if ( get_theme_mod( 'email_address' ) ) : ?>
                        <li>
                            <a href="mailto:<?php echo esc_attr( get_theme_mod( 'email_address' ) ); ?>">
                                ✉️ <?php echo esc_html( get_theme_mod( 'email_address' ) ); ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if ( get_theme_mod( 'street_address' ) ) : ?>
                        <li>
                            <address>
                                <?php echo esc_html( get_theme_mod( 'street_address' ) ); ?><br>
                                <?php echo esc_html( get_theme_mod( 'city' ) ); ?>, <?php echo esc_html( get_theme_mod( 'state' ) ); ?> <?php echo esc_html( get_theme_mod( 'zip_code' ) ); ?>
                            </address>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. <?php _e( 'All rights reserved.', 'localscale' ); ?></p>
            
            <div class="footer-trust">
                <span><?php _e( 'Google Partner', 'localscale' ); ?></span> | 
                <span><?php _e( 'Meta Business Partner', 'localscale' ); ?></span> |
                <span><?php _e( 'Licensed & Insured', 'localscale' ); ?></span>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>
