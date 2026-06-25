<?php
/**
 * 404 Error Page Template
 */

get_header();
?>

<section class="section" style="min-height: 60vh; display: flex; align-items: center; justify-content: center;">
    <div class="container" style="text-align: center; max-width: 600px;">
        <h1 style="font-size: var(--font-size-6xl); color: var(--color-secondary);">404</h1>
        <h2><?php _e('Page Not Found', 'localscale'); ?></h2>
        <p class="lead"><?php _e('Oops! The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'localscale'); ?></p>
        
        <div style="margin-top: var(--spacing-8); display: flex; gap: var(--spacing-4); justify-content: center; flex-wrap: wrap;">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                <?php _e('Go Home', 'localscale'); ?>
            </a>
            <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="btn btn-secondary">
                <?php _e('Contact Us', 'localscale'); ?>
            </a>
        </div>
        
        <div style="margin-top: var(--spacing-12);">
            <h3><?php _e('Try searching:', 'localscale'); ?></h3>
            <?php get_search_form(); ?>
        </div>
    </div>
</section>

<?php
get_footer();
