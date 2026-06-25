<?php
/**
 * Page template
 */

get_header();
?>

<section class="section">
    <div class="container">
        <?php localscale_breadcrumbs(); ?>
        
        <div class="grid grid-3" style="margin-top: var(--spacing-8);">
            <div style="grid-column: span 2;">
                <h1><?php the_title(); ?></h1>
                
                <?php if (has_post_thumbnail()) : ?>
                    <div class="featured-image" style="margin-bottom: var(--spacing-8); border-radius: var(--radius-lg); overflow: hidden;">
                        <?php the_post_thumbnail('large', array('style' => 'width: 100%; height: auto;')); ?>
                    </div>
                <?php endif; ?>
                
                <div class="entry-content" style="font-size: var(--font-size-lg); line-height: var(--line-height-relaxed);">
                    <?php the_content(); ?>
                </div>
            </div>
            
            <aside style="grid-column: span 1;">
                <div class="sidebar" style="position: sticky; top: 100px;">
                    <!-- CTA Widget -->
                    <div class="widget" style="background: var(--color-primary); color: white; padding: var(--spacing-8); border-radius: var(--radius-lg); margin-bottom: var(--spacing-8);">
                        <h4 style="color: white; margin-bottom: var(--spacing-3);"><?php _e('Need Help?', 'localscale'); ?></h4>
                        <p style="color: rgba(255,255,255,0.9); margin-bottom: var(--spacing-4);"><?php _e('Get a free marketing audit from our experts.', 'localscale'); ?></p>
                        <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="btn btn-secondary btn-block">
                            <?php _e('Contact Us', 'localscale'); ?>
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php
get_footer();
