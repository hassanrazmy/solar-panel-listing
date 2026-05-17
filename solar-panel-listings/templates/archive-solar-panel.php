<?php
/**
 * Archive Solar Panel Template
 * 
 * This template is used to display the solar panel archive page.
 * It can be overridden by copying this file to your theme's root directory
 * as 'archive-solar-panel.php'.
 * 
 * @package Solar_Panel_Listings
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<div class="spl-listing-container spl-view-grid">
    <header class="spl-archive-header" style="grid-column: 1 / -1;">
        <?php if (is_tax('sp_brand')) : ?>
            <h1 class="spl-archive-title">
                <?php single_term_title('', true); ?>
            </h1>
            <?php $term_description = term_description(); ?>
            <?php if ($term_description) : ?>
                <div class="spl-archive-description"><?php echo wp_kses_post($term_description); ?></div>
            <?php endif; ?>
        <?php else : ?>
            <h1 class="spl-archive-title"><?php esc_html_e('Solar Panels', 'solar-panel-listings'); ?></h1>
            <p class="spl-archive-description"><?php esc_html_e('Browse our collection of solar panels with detailed technical specifications.', 'solar-panel-listings'); ?></p>
        <?php endif; ?>
    </header>

    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); 
            $output_power = get_post_meta(get_the_ID(), '_sp_output_power', true);
            $grade = get_post_meta(get_the_ID(), '_sp_grade', true);
            $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'medium');
        ?>
            <article class="spl-panel-card">
                <?php if ($thumbnail) : ?>
                    <a href="<?php the_permalink(); ?>" class="spl-panel-thumbnail">
                        <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php the_title_attribute(); ?>">
                    </a>
                <?php endif; ?>
                <div class="spl-panel-content">
                    <h3 class="spl-panel-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h3>
                    <?php if ($output_power) : ?>
                        <p class="spl-panel-power">
                            <span class="spl-label"><?php esc_html_e('Output Power:', 'solar-panel-listings'); ?></span>
                            <span class="spl-value"><?php echo esc_html($output_power); ?></span>
                        </p>
                    <?php endif; ?>
                    <?php if ($grade) : ?>
                        <p class="spl-panel-grade">
                            <span class="spl-label"><?php esc_html_e('Grade:', 'solar-panel-listings'); ?></span>
                            <span class="spl-value"><?php echo esc_html($grade); ?></span>
                        </p>
                    <?php endif; ?>
                    <a href="<?php the_permalink(); ?>" class="spl-panel-link"><?php esc_html_e('View Details', 'solar-panel-listings'); ?></a>
                </div>
            </article>
        <?php endwhile; ?>

        <!-- Pagination -->
        <?php if (function_exists('the_posts_pagination')) : ?>
            <div style="grid-column: 1 / -1; margin-top: 2rem;">
                <?php the_posts_pagination(array(
                    'mid_size'  => 2,
                    'prev_text' => __('Previous', 'solar-panel-listings'),
                    'next_text' => __('Next', 'solar-panel-listings'),
                )); ?>
            </div>
        <?php endif; ?>

    <?php else : ?>
        <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem;">
            <h2><?php esc_html_e('No Solar Panels Found', 'solar-panel-listings'); ?></h2>
            <p><?php esc_html_e('Sorry, but no solar panels were found matching your criteria.', 'solar-panel-listings'); ?></p>
        </div>
    <?php endif; ?>
</div>

<?php
get_footer();
