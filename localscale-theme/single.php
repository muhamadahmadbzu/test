<?php
/**
 * Single post template
 */

get_header();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('section'); ?>>
    <div class="container">
        <?php localscale_breadcrumbs(); ?>
        
        <div class="grid grid-3" style="margin-top: var(--spacing-8);">
            <div style="grid-column: span 2;">
                <header class="entry-header" style="margin-bottom: var(--spacing-8);">
                    <div class="case-study-category">
                        <?php 
                        $categories = get_the_category();
                        if ($categories) {
                            echo '<a href="' . esc_url(get_category_link($categories[0]->term_id)) . '">' . esc_html($categories[0]->name) . '</a>';
                        }
                        ?>
                    </div>
                    
                    <h1><?php the_title(); ?></h1>
                    
                    <div style="display: flex; gap: var(--spacing-6); align-items: center; margin-bottom: var(--spacing-6); color: var(--color-gray); font-size: var(--font-size-sm);">
                        <span>
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" style="display: inline; vertical-align: middle; margin-right: 4px;">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                            </svg>
                            <?php the_author(); ?>
                        </span>
                        <span>
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" style="display: inline; vertical-align: middle; margin-right: 4px;">
                                <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                            </svg>
                            <?php echo get_the_date(); ?>
                        </span>
                        <span>
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" style="display: inline; vertical-align: middle; margin-right: 4px;">
                                <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                            </svg>
                            <?php echo human_time_diff(get_the_time('U'), current_time('timestamp')) . ' ' . __('ago', 'localscale'); ?>
                        </span>
                    </div>
                </header>
                
                <?php if (has_post_thumbnail()) : ?>
                    <div class="featured-image" style="margin-bottom: var(--spacing-8); border-radius: var(--radius-lg); overflow: hidden;">
                        <?php the_post_thumbnail('large', array('style' => 'width: 100%; height: auto;')); ?>
                    </div>
                <?php endif; ?>
                
                <div class="entry-content" style="font-size: var(--font-size-lg); line-height: var(--line-height-relaxed);">
                    <?php the_content(); ?>
                </div>
                
                <!-- Post Tags -->
                <?php the_tags('<div class="post-tags" style="margin-top: var(--spacing-8); padding-top: var(--spacing-6); border-top: 1px solid var(--color-gray-light);"><strong>' . __('Tags:', 'localscale') . '</strong> ', ', ', '</div>'); ?>
                
                <!-- Author Box -->
                <div class="author-box" style="margin-top: var(--spacing-12); padding: var(--spacing-8); background: var(--color-off-white); border-radius: var(--radius-lg); display: flex; gap: var(--spacing-6); align-items: center;">
                    <div style="flex-shrink: 0;">
                        <?php echo get_avatar(get_the_author_meta('ID'), 80, '', '', array('class' => 'border-radius-full')); ?>
                    </div>
                    <div>
                        <h4 style="margin-bottom: var(--spacing-2);"><?php printf(__('About %s', 'localscale'), get_the_author()); ?></h4>
                        <p style="margin-bottom: 0;"><?php echo esc_html(get_the_author_meta('description')); ?></p>
                    </div>
                </div>
                
                <!-- Share Buttons -->
                <div class="share-buttons" style="margin-top: var(--spacing-8); padding-top: var(--spacing-6); border-top: 1px solid var(--color-gray-light);">
                    <h4 style="margin-bottom: var(--spacing-4);"><?php _e('Share this article:', 'localscale'); ?></h4>
                    <div style="display: flex; gap: var(--spacing-4);">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" target="_blank" rel="noopener" class="btn btn-secondary" style="padding: var(--spacing-2) var(--spacing-4);">
                            Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" target="_blank" rel="noopener" class="btn btn-secondary" style="padding: var(--spacing-2) var(--spacing-4);">
                            Twitter
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode(get_permalink()); ?>&title=<?php echo urlencode(get_the_title()); ?>" target="_blank" rel="noopener" class="btn btn-secondary" style="padding: var(--spacing-2) var(--spacing-4);">
                            LinkedIn
                        </a>
                    </div>
                </div>
                
                <!-- Related Posts -->
                <div class="related-posts" style="margin-top: var(--spacing-16);">
                    <h3 style="margin-bottom: var(--spacing-6);"><?php _e('Related Articles', 'localscale'); ?></h3>
                    <div class="grid grid-3">
                        <?php
                        $categories = get_the_category();
                        if ($categories) {
                            $category_ids = array();
                            foreach ($categories as $category) {
                                $category_ids[] = $category->term_id;
                            }
                            
                            $args = array(
                                'category__in' => $category_ids,
                                'post__not_in' => array(get_the_ID()),
                                'posts_per_page' => 3,
                                'orderby' => 'date',
                                'order' => 'DESC',
                            );
                            
                            $related_query = new WP_Query($args);
                            
                            if ($related_query->have_posts()) :
                                while ($related_query->have_posts()) : $related_query->the_post();
                                ?>
                                    <article class="service-card">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <div class="case-study-image" style="margin-bottom: var(--spacing-4);">
                                                <?php the_post_thumbnail('localscale-card'); ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                        <p style="font-size: var(--font-size-sm); color: var(--color-gray);"><?php echo get_the_date(); ?></p>
                                    </article>
                                <?php
                                endwhile;
                                wp_reset_postdata();
                            endif;
                        }
                        ?>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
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
                    
                    <!-- Search Widget -->
                    <div class="widget" style="margin-bottom: var(--spacing-8);">
                        <h4 class="widget-title"><?php _e('Search', 'localscale'); ?></h4>
                        <?php get_search_form(); ?>
                    </div>
                    
                    <!-- Recent Posts Widget -->
                    <div class="widget">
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
                </div>
            </aside>
        </div>
    </div>
</article>

<?php
get_footer();
