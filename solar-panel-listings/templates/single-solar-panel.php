<?php
/**
 * Single Solar Panel Template
 * 
 * This template is used to display individual solar panel posts.
 * It can be overridden by copying this file to your theme's root directory
 * as 'single-solar-panel.php'.
 * 
 * @package Solar_Panel_Listings
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) : the_post();
    // Get meta values
    $serial_number = get_post_meta(get_the_ID(), '_sp_serial_number', true);
    $grade = get_post_meta(get_the_ID(), '_sp_grade', true);
    $voc = get_post_meta(get_the_ID(), '_sp_voc', true);
    $vmp = get_post_meta(get_the_ID(), '_sp_vmp', true);
    $output_power = get_post_meta(get_the_ID(), '_sp_output_power', true);
    $imp = get_post_meta(get_the_ID(), '_sp_imp', true);
    $isc = get_post_meta(get_the_ID(), '_sp_isc', true);
    $ff = get_post_meta(get_the_ID(), '_sp_ff', true);
    $gallery_images = get_post_meta(get_the_ID(), '_sp_gallery_images', true);

    // Get brands
    $brands = get_the_terms(get_the_ID(), 'sp_brand');
?>

<div class="spl-single-container">
    <header class="spl-single-header">
        <h1 class="spl-single-title"><?php the_title(); ?></h1>
        <?php if ($brands && !is_wp_error($brands)) : ?>
            <div class="spl-single-brands">
                <?php foreach ($brands as $brand) : ?>
                    <a href="<?php echo esc_url(get_term_link($brand)); ?>" class="spl-single-brand">
                        <?php echo esc_html($brand->name); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </header>

    <div class="spl-single-content">
        <!-- Featured Image -->
        <?php if (has_post_thumbnail()) : ?>
            <div class="spl-single-featured-image">
                <?php the_post_thumbnail('large', array(
                    'alt' => get_the_title(),
                    'loading' => 'eager'
                )); ?>
            </div>
        <?php endif; ?>

        <!-- Technical Specifications -->
        <div class="spl-tech-specs">
            <h2><?php esc_html_e('Technical Specifications', 'solar-panel-listings'); ?></h2>
            <table class="spl-tech-table">
                <?php if ($serial_number) : ?>
                <tr>
                    <td><?php esc_html_e('Serial Number', 'solar-panel-listings'); ?></td>
                    <td><?php echo esc_html($serial_number); ?></td>
                </tr>
                <?php endif; ?>

                <?php if ($grade) : ?>
                <tr>
                    <td><?php esc_html_e('Grade', 'solar-panel-listings'); ?></td>
                    <td><?php echo esc_html($grade); ?></td>
                </tr>
                <?php endif; ?>

                <?php if ($output_power) : ?>
                <tr>
                    <td><?php esc_html_e('Output Power', 'solar-panel-listings'); ?></td>
                    <td><?php echo esc_html($output_power); ?></td>
                </tr>
                <?php endif; ?>

                <?php if ($voc) : ?>
                <tr>
                    <td><?php esc_html_e('VOC (Open Circuit Voltage)', 'solar-panel-listings'); ?></td>
                    <td><?php echo esc_html($voc); ?></td>
                </tr>
                <?php endif; ?>

                <?php if ($vmp) : ?>
                <tr>
                    <td><?php esc_html_e('VMP (Max Power Voltage)', 'solar-panel-listings'); ?></td>
                    <td><?php echo esc_html($vmp); ?></td>
                </tr>
                <?php endif; ?>

                <?php if ($imp) : ?>
                <tr>
                    <td><?php esc_html_e('IMP (Max Power Current)', 'solar-panel-listings'); ?></td>
                    <td><?php echo esc_html($imp); ?></td>
                </tr>
                <?php endif; ?>

                <?php if ($isc) : ?>
                <tr>
                    <td><?php esc_html_e('ISC (Short Circuit Current)', 'solar-panel-listings'); ?></td>
                    <td><?php echo esc_html($isc); ?></td>
                </tr>
                <?php endif; ?>

                <?php if ($ff) : ?>
                <tr>
                    <td><?php esc_html_e('FF (Fill Factor)', 'solar-panel-listings'); ?></td>
                    <td><?php echo esc_html($ff); ?></td>
                </tr>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <!-- Description -->
    <?php if (get_the_content()) : ?>
        <section class="spl-single-description">
            <h2><?php esc_html_e('Description', 'solar-panel-listings'); ?></h2>
            <div class="spl-description-content">
                <?php the_content(); ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Image Gallery -->
    <?php if (!empty($gallery_images) && is_array($gallery_images)) : ?>
        <section class="spl-gallery-section">
            <h2><?php esc_html_e('Image Gallery', 'solar-panel-listings'); ?></h2>
            <div class="spl-gallery-grid">
                <?php foreach ($gallery_images as $image_id) : 
                    $img_src = wp_get_attachment_image_src($image_id, 'medium');
                    $img_full = wp_get_attachment_image_src($image_id, 'full');
                    $img_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
                    
                    if ($img_src) : ?>
                        <div class="spl-gallery-item" data-full="<?php echo esc_url($img_full[0]); ?>">
                            <img src="<?php echo esc_url($img_src[0]); ?>" alt="<?php echo esc_attr($img_alt ?: get_the_title()); ?>" loading="lazy">
                        </div>
                    <?php endif;
                endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Lightbox -->
    <div class="spl-lightbox" id="spl-lightbox">
        <button class="spl-lightbox-close" aria-label="<?php esc_attr_e('Close', 'solar-panel-listings'); ?>">&times;</button>
        <button class="spl-lightbox-nav spl-lightbox-prev" aria-label="<?php esc_attr_e('Previous', 'solar-panel-listings'); ?>">&#8249;</button>
        <div class="spl-lightbox-content">
            <img src="" alt="">
        </div>
        <button class="spl-lightbox-nav spl-lightbox-next" aria-label="<?php esc_attr_e('Next', 'solar-panel-listings'); ?>">&#8250;</button>
    </div>

</div>

<script>
jQuery(document).ready(function($) {
    'use strict';

    var $lightbox = $('#spl-lightbox');
    var $lightboxImg = $lightbox.find('img');
    var $galleryItems = $('.spl-gallery-item');
    var currentIndex = 0;
    var images = [];

    // Collect all gallery images
    $galleryItems.each(function(index) {
        images.push($(this).data('full'));
    });

    // Open lightbox on click
    $galleryItems.on('click', function() {
        currentIndex = $(this).index('.spl-gallery-item');
        openLightbox(currentIndex);
    });

    function openLightbox(index) {
        if (images[index]) {
            $lightboxImg.attr('src', images[index]);
            $lightbox.addClass('active');
            $('body').css('overflow', 'hidden');
        }
    }

    function closeLightbox() {
        $lightbox.removeClass('active');
        $('body').css('overflow', '');
    }

    function showImage(index) {
        if (index >= 0 && index < images.length) {
            currentIndex = index;
            $lightboxImg.attr('src', images[currentIndex]);
        }
    }

    // Close button
    $lightbox.find('.spl-lightbox-close').on('click', closeLightbox);

    // Navigation
    $lightbox.find('.spl-lightbox-next').on('click', function(e) {
        e.stopPropagation();
        var nextIndex = (currentIndex + 1) % images.length;
        showImage(nextIndex);
    });

    $lightbox.find('.spl-lightbox-prev').on('click', function(e) {
        e.stopPropagation();
        var prevIndex = (currentIndex - 1 + images.length) % images.length;
        showImage(prevIndex);
    });

    // Keyboard navigation
    $(document).on('keydown', function(e) {
        if (!$lightbox.hasClass('active')) return;

        if (e.key === 'Escape') {
            closeLightbox();
        } else if (e.key === 'ArrowRight') {
            var nextIndex = (currentIndex + 1) % images.length;
            showImage(nextIndex);
        } else if (e.key === 'ArrowLeft') {
            var prevIndex = (currentIndex - 1 + images.length) % images.length;
            showImage(prevIndex);
        }
    });

    // Click outside to close
    $lightbox.on('click', function(e) {
        if ($(e.target).is($lightbox)) {
            closeLightbox();
        }
    });
});
</script>

<?php
endwhile;

get_footer();
