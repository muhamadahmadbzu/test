<?php
/**
 * Case Studies Archive Template
 */

get_header();
?>

<section class="section">
    <div class="container">
        <?php localscale_breadcrumbs(); ?>
        
        <div class="text-center" style="max-width: 800px; margin: var(--spacing-12) auto;">
            <h1><?php _e('Case Studies', 'localscale'); ?></h1>
            <p class="lead"><?php _e('See how we\'ve helped local businesses achieve remarkable results through strategic digital marketing.', 'localscale'); ?></p>
        </div>
        
        <!-- Filter by Service Type -->
        <div class="case-study-filters" style="display: flex; justify-content: center; gap: var(--spacing-4); margin-bottom: var(--spacing-12); flex-wrap: wrap;">
            <a href="<?php echo esc_url(get_post_type_archive_link('case_study')); ?>" class="btn btn-secondary">
                <?php _e('All', 'localscale'); ?>
            </a>
            <?php
            $service_types = get_terms(array(
                'taxonomy' => 'service_type',
                'hide_empty' => true,
            ));
            
            if ($service_types && !is_wp_error($service_types)) :
                foreach ($service_types as $term) :
            ?>
                <a href="<?php echo esc_url(get_term_link($term)); ?>" class="btn btn-secondary">
                    <?php echo esc_html($term->name); ?>
                </a>
            <?php
                endforeach;
            endif;
            ?>
        </div>
        
        <div class="case-study-grid">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); 
                    $roi = get_post_meta(get_the_ID(), '_case_study_roi', true);
                    $leads = get_post_meta(get_the_ID(), '_case_study_leads', true);
                    $revenue = get_post_meta(get_the_ID(), '_case_study_revenue', true);
                    $timeframe = get_post_meta(get_the_ID(), '_case_study_timeframe', true);
                ?>
                    <article class="case-study-card">
                        <div class="case-study-image">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('localscale-card'); ?>
                            <?php else : ?>
                                <div style="background-color: var(--color-gray-light); height: 100%;"></div>
                            <?php endif; ?>
                        </div>
                        <div class="case-study-content">
                            <div class="case-study-category">
                                <?php
                                $terms = get_the_terms(get_the_ID(), 'service_type');
                                if ($terms && !is_wp_error($terms)) {
                                    echo esc_html($terms[0]->name);
                                }
                                ?>
                            </div>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            
                            <?php if ($roi || $leads) : ?>
                            <div class="case-study-metrics">
                                <?php if ($roi) : ?>
                                <div class="metric">
                                    <span class="metric-value"><?php echo esc_html($roi); ?>%</span>
                                    <span class="metric-label"><?php _e('ROI Increase', 'localscale'); ?></span>
                                </div>
                                <?php endif; ?>
                                
                                <?php if ($leads) : ?>
                                <div class="metric">
                                    <span class="metric-value"><?php echo esc_html($leads); ?>%</span>
                                    <span class="metric-label"><?php _e('More Leads', 'localscale'); ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                            
                            <a href="<?php the_permalink(); ?>" class="btn btn-secondary btn-block">
                                <?php _e('Read Case Study', 'localscale'); ?>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
                
                <!-- Pagination -->
                <div class="pagination" style="margin-top: var(--spacing-16); display: flex; justify-content: center; gap: var(--spacing-4);">
                    <?php
                    the_posts_pagination(array(
                        'mid_size'  => 2,
                        'prev_text' => '← ' . __('Previous', 'localscale'),
                        'next_text' => __('Next', 'localscale') . ' →',
                    ));
                    ?>
                </div>
                
            <?php else : ?>
                <p><?php _e('No case studies found.', 'localscale'); ?></p>
            <?php endif; ?>
        </div>
        
        <!-- CTA Section -->
        <div class="testimonial-section" style="margin-top: var(--spacing-20); padding: var(--spacing-12); border-radius: var(--radius-xl); text-align: center;">
            <h2 style="color: var(--color-white);"><?php _e('Ready to Be Our Next Success Story?', 'localscale'); ?></h2>
            <p class="lead" style="color: rgba(255,255,255,0.9); margin-bottom: var(--spacing-8);"><?php _e('Get your free marketing audit and see what we can do for your business.', 'localscale'); ?></p>
            <a href="<?php echo esc_url(get_permalink(get_page_by_path('contact'))); ?>" class="btn btn-primary btn-lg">
                <?php _e('Get Started Today', 'localscale'); ?>
            </a>
        </div>
    </div>
</section>

<?php
get_footer();
