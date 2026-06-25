<?php
/**
 * Template Name: Homepage
 * Description: High-converting homepage template for LocalScale Partners agency
 */

get_header();
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="grid grid-2">
            <div class="hero-content">
                <h1><?php _e( 'Dominate Your Local Market with Data-Driven Digital Marketing', 'localscale' ); ?></h1>
                <p class="hero-subtitle"><?php _e( 'We help local businesses generate more leads and revenue through strategic Local SEO, Google Ads, and Meta Ads campaigns. Get your free marketing audit today.', 'localscale' ); ?></p>
                
                <div class="hero-cta-group">
                    <a href="#contact" class="btn btn-primary btn-lg">
                        <?php _e( 'Get Free Audit', 'localscale' ); ?>
                    </a>
                    <a href="#case-studies" class="btn btn-secondary btn-lg">
                        <?php _e( 'View Results', 'localscale' ); ?>
                    </a>
                </div>
                
                <div class="hero-trust-badges">
                    <div class="trust-badge">
                        <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                        <span><?php _e( 'Google Partner', 'localscale' ); ?></span>
                    </div>
                    <div class="trust-badge">
                        <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                        <span><?php _e( 'Meta Business Partner', 'localscale' ); ?></span>
                    </div>
                    <div class="trust-badge">
                        <strong>500+</strong>
                        <span><?php _e( 'Clients Helped', 'localscale' ); ?></span>
                    </div>
                    <div class="trust-badge">
                        <strong>$50M+</strong>
                        <span><?php _e( 'Revenue Generated', 'localscale' ); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="hero-image">
                <!-- Placeholder for hero image - replace with actual image -->
                <div style="background: linear-gradient(135deg, #0F4C81 0%, #FF6B35 100%); border-radius: 1rem; min-height: 400px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; font-weight: 600;">
                    <?php _e( 'Hero Image / Video', 'localscale' ); ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section" id="services">
    <div class="container">
        <div class="text-center" style="max-width: 800px; margin: 0 auto var(--spacing-12);">
            <h2><?php _e( 'Our Core Services', 'localscale' ); ?></h2>
            <p class="lead"><?php _e( 'Comprehensive digital marketing solutions designed specifically for local businesses who want to dominate their market.', 'localscale' ); ?></p>
        </div>
        
        <div class="grid grid-3">
            <!-- Local SEO Card -->
            <div class="service-card">
                <div class="service-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3><?php _e( 'Local SEO', 'localscale' ); ?></h3>
                <p><?php _e( 'Rank higher in local search results and Google Maps. We optimize your Google Business Profile, build local citations, and create location-specific content that drives qualified traffic.', 'localscale' ); ?></p>
                <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'local-seo' ) ) ); ?>" class="service-link">
                    <?php _e( 'Learn More', 'localscale' ); ?> →
                </a>
            </div>
            
            <!-- Google Ads Card -->
            <div class="service-card">
                <div class="service-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <h3><?php _e( 'Google Ads', 'localscale' ); ?></h3>
                <p><?php _e( 'Get immediate visibility with targeted PPC campaigns. We manage your Google Ads account to maximize ROI through keyword research, ad copy optimization, and continuous bid management.', 'localscale' ); ?></p>
                <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'google-ads' ) ) ); ?>" class="service-link">
                    <?php _e( 'Learn More', 'localscale' ); ?> →
                </a>
            </div>
            
            <!-- Meta Ads Card -->
            <div class="service-card">
                <div class="service-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>
                </div>
                <h3><?php _e( 'Meta Ads', 'localscale' ); ?></h3>
                <p><?php _e( 'Reach your audience on Facebook and Instagram with compelling social media ads. We create thumb-stopping creatives and target the right people at the right time.', 'localscale' ); ?></p>
                <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'meta-ads' ) ) ); ?>" class="service-link">
                    <?php _e( 'Learn More', 'localscale' ); ?> →
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Case Studies Section -->
<section class="section" id="case-studies" style="background-color: var(--color-off-white);">
    <div class="container">
        <div class="text-center" style="max-width: 800px; margin: 0 auto var(--spacing-12);">
            <h2><?php _e( 'Proven Results for Local Businesses', 'localscale' ); ?></h2>
            <p class="lead"><?php _e( 'See how we\'ve helped businesses like yours achieve remarkable growth through strategic digital marketing.', 'localscale' ); ?></p>
        </div>
        
        <div class="case-study-grid">
            <?php
            $args = array(
                'post_type'      => 'case_study',
                'posts_per_page' => 3,
                'orderby'        => 'date',
                'order'          => 'DESC',
            );
            
            $case_studies = new WP_Query( $args );
            
            if ( $case_studies->have_posts() ) :
                while ( $case_studies->have_posts() ) : $case_studies->the_post();
                    $roi = get_post_meta( get_the_ID(), '_case_study_roi', true );
                    $leads = get_post_meta( get_the_ID(), '_case_study_leads', true );
                    $timeframe = get_post_meta( get_the_ID(), '_case_study_timeframe', true );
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
                            <div class="case-study-category">
                                <?php
                                $terms = get_the_terms( get_the_ID(), 'service_type' );
                                if ( $terms && ! is_wp_error( $terms ) ) {
                                    echo esc_html( $terms[0]->name );
                                }
                                ?>
                            </div>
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
            else :
                ?>
                <p><?php _e( 'Case studies coming soon.', 'localscale' ); ?></p>
                <?php
            endif;
            ?>
        </div>
        
        <div class="text-center" style="margin-top: var(--spacing-12);">
            <a href="<?php echo esc_url( get_post_type_archive_link( 'case_study' ) ); ?>" class="btn btn-primary">
                <?php _e( 'View All Case Studies', 'localscale' ); ?>
            </a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section testimonial-section">
    <div class="container">
        <div class="text-center" style="max-width: 800px; margin: 0 auto var(--spacing-12);">
            <h2 style="color: var(--color-white);"><?php _e( 'What Our Clients Say', 'localscale' ); ?></h2>
            <p class="lead" style="color: rgba(255,255,255,0.9);"><?php _e( 'Don\'t just take our word for it. Hear from business owners who\'ve transformed their marketing with LocalScale.', 'localscale' ); ?></p>
        </div>
        
        <div class="testimonial-grid">
            <!-- Testimonial 1 -->
            <div class="testimonial-card">
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"<?php _e( 'LocalScale transformed our online presence. Within 3 months, we were ranking #1 for our key terms and our phone hasn\'t stopped ringing. Best investment we\'ve made.', 'localscale' ); ?>"</p>
                <div class="testimonial-author">
                    <img src="https://via.placeholder.com/56" alt="Client avatar" class="author-avatar" loading="lazy">
                    <div class="author-info">
                        <h4><?php _e( 'Sarah Johnson', 'localscale' ); ?></h4>
                        <p><?php _e( 'Owner, Johnson Dental Care', 'localscale' ); ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Testimonial 2 -->
            <div class="testimonial-card">
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"<?php _e( 'Our Google Ads ROI went from 2:1 to 5:1 after LocalScale took over. They truly understand local marketing and how to reach customers in our area.', 'localscale' ); ?>"</p>
                <div class="testimonial-author">
                    <img src="https://via.placeholder.com/56" alt="Client avatar" class="author-avatar" loading="lazy">
                    <div class="author-info">
                        <h4><?php _e( 'Mike Chen', 'localscale' ); ?></h4>
                        <p><?php _e( 'CEO, Chen Home Services', 'localscale' ); ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Testimonial 3 -->
            <div class="testimonial-card">
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"<?php _e( 'The team at LocalScale is responsive, knowledgeable, and genuinely cares about our success. Our Meta Ads campaign brought in 50+ new customers in the first month alone.', 'localscale' ); ?>"</p>
                <div class="testimonial-author">
                    <img src="https://via.placeholder.com/56" alt="Client avatar" class="author-avatar" loading="lazy">
                    <div class="author-info">
                        <h4><?php _e( 'Emily Rodriguez', 'localscale' ); ?></h4>
                        <p><?php _e( 'Marketing Director, Rodriguez Realty', 'localscale' ); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section" id="contact">
    <div class="container">
        <div class="grid grid-2">
            <div>
                <h2><?php _e( 'Ready to Grow Your Local Business?', 'localscale' ); ?></h2>
                <p class="lead"><?php _e( 'Get a free, no-obligation marketing audit worth $500. We\'ll analyze your current online presence and show you exactly where you\'re losing customers to competitors.', 'localscale' ); ?></p>
                
                <ul style="margin: var(--spacing-8) 0; padding-left: var(--spacing-6);">
                    <li style="margin-bottom: var(--spacing-3);">✓ <?php _e( 'Complete website SEO analysis', 'localscale' ); ?></li>
                    <li style="margin-bottom: var(--spacing-3);">✓ <?php _e( 'Google Business Profile audit', 'localscale' ); ?></li>
                    <li style="margin-bottom: var(--spacing-3);">✓ <?php _e( 'Competitor analysis report', 'localscale' ); ?></li>
                    <li style="margin-bottom: var(--spacing-3);">✓ <?php _e( 'Custom growth strategy roadmap', 'localscale' ); ?></li>
                    <li style="margin-bottom: var(--spacing-3);">✓ <?php _e( 'No sales pitch – just actionable insights', 'localscale' ); ?></li>
                </ul>
            </div>
            
            <div class="form-container">
                <form id="lead-form" class="contact-form" method="post" action="">
                    <div class="form-group">
                        <label for="name" class="form-label"><?php _e( 'Full Name', 'localscale' ); } *</label>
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
                    
                    <div class="form-group">
                        <label for="service" class="form-label"><?php _e( 'Service Interested In', 'localscale' ); ?> *</label>
                        <select id="service" name="service" class="form-select" required>
                            <option value=""><?php _e( 'Select a service...', 'localscale' ); ?></option>
                            <option value="local-seo"><?php _e( 'Local SEO', 'localscale' ); ?></option>
                            <option value="google-ads"><?php _e( 'Google Ads', 'localscale' ); ?></option>
                            <option value="meta-ads"><?php _e( 'Meta Ads', 'localscale' ); ?></option>
                            <option value="all"><?php _e( 'All Services (Recommended)', 'localscale' ); ?></option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message" class="form-label"><?php _e( 'Tell Us About Your Goals', 'localscale' ); ?></label>
                        <textarea id="message" name="message" class="form-textarea" placeholder="<?php _e( 'What are your main marketing challenges? What goals do you want to achieve?', 'localscale' ); ?>"></textarea>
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

<?php
get_footer();
