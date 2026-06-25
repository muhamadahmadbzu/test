<?php
/**
 * Template Name: Service Page
 * Description: Template for Local SEO, Google Ads, and Meta Ads service pages
 */

get_header();

// Get service type from page slug
$page_slug = get_post_field('post_name', get_queried_object());
$service_type = '';
$service_title = get_the_title();
$service_icon = '';

switch($page_slug) {
    case 'local-seo':
        $service_type = 'local-seo';
        $service_icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>';
        break;
    case 'google-ads':
        $service_type = 'google-ads';
        $service_icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>';
        break;
    case 'meta-ads':
        $service_type = 'meta-ads';
        $service_icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/>';
        break;
}
?>

<!-- Hero Section -->
<section class="hero" style="padding: var(--spacing-16) 0;">
    <div class="container">
        <div class="text-center" style="max-width: 900px; margin: 0 auto;">
            <div class="service-icon" style="margin: 0 auto var(--spacing-6); width: 96px; height: 96px;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 48px; height: 48px;">
                    <?php echo $service_icon; ?>
                </svg>
            </div>
            <h1><?php echo esc_html($service_title); ?></h1>
            <p class="lead"><?php echo esc_html(get_the_excerpt()); ?></p>
            
            <div class="hero-cta-group" style="justify-content: center; margin-top: var(--spacing-8);">
                <a href="#contact" class="btn btn-primary btn-lg">
                    <?php _e( 'Get Free Audit', 'localscale' ); ?>
                </a>
                <a href="#case-studies" class="btn btn-secondary btn-lg">
                    <?php _e( 'View Results', 'localscale' ); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="section">
    <div class="container">
        <div class="grid grid-2">
            <div>
                <?php the_content(); ?>
            </div>
            
            <div class="form-container" id="contact">
                <h3 style="margin-bottom: var(--spacing-6);"><?php _e( 'Get Your Free Audit', 'localscale' ); ?></h3>
                
                <form id="lead-form" class="contact-form" method="post" action="">
                    <input type="hidden" name="service_interest" value="<?php echo esc_attr($service_type); ?>">
                    
                    <div class="form-group">
                        <label for="name" class="form-label"><?php _e( 'Full Name', 'localscale' ); ?> *</label>
                        <input type="text" id="name" name="name" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label"><?php _e( 'Business Email', 'localscale' ); ?> *</label>
                        <input type="email" id="email" name="email" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone" class="form-label"><?php _e( 'Phone Number', 'localscale' ); ?> *</label>
                        <input type="tel" id="phone" name="phone" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="business" class="form-label"><?php _e( 'Business Name', 'localscale' ); ?> *</label>
                        <input type="text" id="business" name="business" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="website" class="form-label"><?php _e( 'Website URL', 'localscale' ); ?></label>
                        <input type="url" id="website" name="website" class="form-input" placeholder="https://">
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg btn-block form-submit">
                        <?php _e( 'Get My Free Audit →', 'localscale' ); ?>
                    </button>
                    
                    <p class="form-help" style="text-align: center; margin-top: var(--spacing-4);">
                        🔒 <?php _e( 'Your information is secure. No spam, ever.', 'localscale' ); ?>
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- What's Included Section -->
<section class="section" style="background-color: var(--color-off-white);">
    <div class="container">
        <div class="text-center" style="max-width: 800px; margin: 0 auto var(--spacing-12);">
            <h2><?php _e( 'What\'s Included', 'localscale' ); ?></h2>
            <p class="lead"><?php _e( 'Everything you need to dominate your local market', 'localscale' ); ?></p>
        </div>
        
        <div class="grid grid-3">
            <div class="service-card">
                <h4 style="margin-bottom: var(--spacing-3);">✓ <?php _e( 'Comprehensive Audit', 'localscale' ); ?></h4>
                <p><?php _e( 'Complete analysis of your current online presence with actionable recommendations.', 'localscale' ); ?></p>
            </div>
            
            <div class="service-card">
                <h4 style="margin-bottom: var(--spacing-3);">✓ <?php _e( 'Strategy Development', 'localscale' ); ?></h4>
                <p><?php _e( 'Custom-tailored strategy based on your business goals and competitive landscape.', 'localscale' ); ?></p>
            </div>
            
            <div class="service-card">
                <h4 style="margin-bottom: var(--spacing-3);">✓ <?php _e( 'Implementation', 'localscale' ); ?></h4>
                <p><?php _e( 'Full-service execution by our team of certified specialists.', 'localscale' ); ?></p>
            </div>
            
            <div class="service-card">
                <h4 style="margin-bottom: var(--spacing-3);">✓ <?php _e( 'Monthly Reporting', 'localscale' ); ?></h4>
                <p><?php _e( 'Transparent reporting with clear metrics that show your ROI.', 'localscale' ); ?></p>
            </div>
            
            <div class="service-card">
                <h4 style="margin-bottom: var(--spacing-3);">✓ <?php _e( 'Continuous Optimization', 'localscale' ); ?></h4>
                <p><?php _e( 'Ongoing testing and optimization to improve results month over month.', 'localscale' ); ?></p>
            </div>
            
            <div class="service-card">
                <h4 style="margin-bottom: var(--spacing-3);">✓ <?php _e( 'Dedicated Support', 'localscale' ); ?></h4>
                <p><?php _e( 'Direct access to your account manager and support team.', 'localscale' ); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Related Case Studies -->
<section class="section" id="case-studies">
    <div class="container">
        <div class="text-center" style="max-width: 800px; margin: 0 auto var(--spacing-12);">
            <h2><?php _e( 'Success Stories', 'localscale' ); ?></h2>
            <p class="lead"><?php _e( 'See how we\'ve helped businesses like yours', 'localscale' ); ?></p>
        </div>
        
        <div class="case-study-grid">
            <?php
            $args = array(
                'post_type'      => 'case_study',
                'posts_per_page' => 3,
                'orderby'        => 'date',
                'order'          => 'DESC',
            );
            
            // If this is a service page, filter by service type taxonomy
            if ($service_type) {
                $args['tax_query'] = array(
                    array(
                        'taxonomy' => 'service_type',
                        'field'    => 'slug',
                        'terms'    => $service_type,
                    ),
                );
            }
            
            $case_studies = new WP_Query( $args );
            
            if ( $case_studies->have_posts() ) :
                while ( $case_studies->have_posts() ) : $case_studies->the_post();
                    $roi = get_post_meta( get_the_ID(), '_case_study_roi', true );
                    $leads = get_post_meta( get_the_ID(), '_case_study_leads', true );
                    ?>
                    <article class="case-study-card">
                        <div class="case-study-image">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'localscale-card' ); ?>
                            <?php else : ?>
                                <div style="background-color: var(--color-gray-light); height: 100%;"></div>
                            <?php endif; ?>
                        </div>
                        <div class="case-study-content">
                            <h3><?php the_title(); ?></h3>
                            
                            <?php if ( $roi || $leads ) : ?>
                            <div class="case-study-metrics">
                                <?php if ( $roi ) : ?>
                                <div class="metric">
                                    <span class="metric-value"><?php echo esc_html( $roi ); ?>%</span>
                                    <span class="metric-label"><?php _e( 'ROI Increase', 'localscale' ); ?></span>
                                </div>
                                <?php endif; ?>
                                
                                <?php if ( $leads ) : ?>
                                <div class="metric">
                                    <span class="metric-value"><?php echo esc_html( $leads ); ?>%</span>
                                    <span class="metric-label"><?php _e( 'More Leads', 'localscale' ); ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                            
                            <a href="<?php the_permalink(); ?>" class="btn btn-secondary btn-block">
                                <?php _e( 'Read Case Study', 'localscale' ); ?>
                            </a>
                        </div>
                    </article>
                    <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section testimonial-section">
    <div class="container">
        <div class="text-center" style="max-width: 800px; margin: 0 auto;">
            <h2 style="color: var(--color-white);"><?php _e( 'Ready to Get Started?', 'localscale' ); ?></h2>
            <p class="lead" style="color: rgba(255,255,255,0.9); margin-bottom: var(--spacing-8);"><?php _e( 'Schedule your free audit today and discover how we can help grow your business.', 'localscale' ); ?></p>
            <a href="#contact" class="btn btn-primary btn-lg">
                <?php _e( 'Claim Your Free Audit', 'localscale' ); ?>
            </a>
        </div>
    </div>
</section>

<?php
get_footer();
