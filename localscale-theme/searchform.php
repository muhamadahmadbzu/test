<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <div style="display: flex; gap: var(--spacing-2);">
        <input 
            type="search" 
            class="search-field form-input" 
            placeholder="<?php _e('Search...', 'localscale'); ?>" 
            value="<?php echo get_search_query(); ?>" 
            name="s" 
            aria-label="<?php _e('Search for:', 'localscale'); ?>"
            style="flex: 1;"
        />
        <button type="submit" class="btn btn-primary" style="padding: var(--spacing-3) var(--spacing-6);">
            <?php _e('Search', 'localscale'); ?>
        </button>
    </div>
</form>
