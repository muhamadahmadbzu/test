<?php
/**
 * The main template file
 */

get_header();
?>

<section class="section">
    <div class="container">
        <?php localscale_breadcrumbs(); ?>
        
        <div class="grid grid-3" style="margin-top: var(--spacing-8);">
            <div style="grid-column: 1 / -1;">
                <h1><?php 
                    if (is_home()) {
                        _e('Blog', 'localscale');
                    } elseif (is_search()) {
                        printf(__('Search Results for: %s', 'localscale'), get_search_query());
                    } elseif (is_category()) {
                        single_cat_title();
                    } elseif (is_tag()) {
                        single_tag_title();
                    } elseif (is_author()) {
                        printf(__('Author Archives: %s', 'localscale'), get_the_author());
                    } elseif (is_archive()) {
                        post_type_archive_title();
                    }
                ?></h1>
                
                <?php if (is_search() || is_category() || is_tag()) : ?>
                    <p class="lead"><?php the_archive_description(); ?></p>
                <?php endif; ?>
            </div>
            
            <div style="grid-column: span 2;">
                <?php if (have_posts()) : ?>
                    <div class="blog-grid" style="display: grid; gap: var(--spacing-8);">
                        <?php while (have_posts()) : the_post(); ?>
                            <article class="service-card">
                                <?php if (has_post_thumbnail()) : ?>
                                    <div class="case-study-image" style="margin-bottom: var(--spacing-6);">
                                        <?php the_post_thumbnail('localscale-card'); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="case-study-category">
                                    <?php 
                                    $categories = get_the_category();
                                    if ($categories) {
                                        echo esc_html($categories[0]->name);
                                    }
                                    ?>
                                </div>
                                
                                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                
                                <p><?php echo wp_trim_words(get_the_excerpt(), 25); ?></p>
                                
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: var(--spacing-6);">
                                    <span style="font-size: var(--font-size-sm); color: var(--color-gray);">
                                        <?php echo get_the_date(); ?>
                                    </span>
                                    <a href="<?php the_permalink(); ?>" class="service-link">
                                        <?php _e('Read More', 'localscale'); ?> →
                                    </a>
                                </div>
                            </article>
                        <?php endwhile; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="pagination" style="margin-top: var(--spacing-12); display: flex; justify-content: center; gap: var(--spacing-4);">
                        <?php
                        the_posts_pagination(array(
                            'mid_size'  => 2,
                            'prev_text' => '← ' . __('Previous', 'localscale'),
                            'next_text' => __('Next', 'localscale') . ' →',
                            'class'     => 'btn btn-secondary',
                        ));
                        ?>
                    </div>
                    
                <?php else : ?>
                    <div class="no-results" style="text-align: center; padding: var(--spacing-12);">
                        <h2><?php _e('Nothing Found', 'localscale'); ?></h2>
                        <p><?php _e('It seems we can\'t find what you\'re looking for. Try searching below.', 'localscale'); ?></p>
                        
                        <?php get_search_form(); ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <aside style="grid-column: span 1;">
                <div class="sidebar" style="position: sticky; top: 100px;">
                    <!-- Search Widget -->
                    <div class="widget" style="margin-bottom: var(--spacing-8);">
                        <h4 class="widget-title"><?php _e('Search', 'localscale'); ?></h4>
                        <?php get_search_form(); ?>
                    </div>
                    
                    <!-- Categories Widget -->
                    <div class="widget" style="margin-bottom: var(--spacing-8);">
                        <h4 class="widget-title"><?php _e('Categories', 'localscale'); ?></h4>
                        <ul style="list-style: none; padding: 0;">
                            <?php
                            wp_list_categories(array(
                                'title_li' => '',
                                'style'    => 'div',
                            ));
                            ?>
                        </ul>
                    </div>
                    
                    <!-- Recent Posts Widget -->
                    <div class="widget" style="margin-bottom: var(--spacing-8);">
                        <h4 class="widget-title"><?php _e('Recent Posts', 'localscale'); ?></h4>
                        <ul style="list-style: none; padding: 0;">
                            <?php
                            $recent_posts = wp_get_recent_posts(array(
                                'numberposts' => 5,
                                'post_status' => 'publish',
                            ));
                            
                            foreach ($recent_posts as $post) :
                            ?>
                                <li style="margin-bottom: var(--spacing-3);">
                                    <a href="<?php echo get_permalink($post['ID']); ?>">
                                        <?php echo esc_html($post['post_title']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
                    <!-- CTA Widget -->
                    <div class="widget" style="background: var(--color-primary); color: white; padding: var(--spacing-6); border-radius: var(--radius-lg);">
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
