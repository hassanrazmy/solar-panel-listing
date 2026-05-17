<?php
/**
 * Plugin Name: Solar Panel Listings
 * Plugin URI: https://example.com/solar-panel-listings
 * Description: A production-ready plugin to manage and display Solar Panel listings with technical specifications.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: solar-panel-listings
 * Domain Path: /languages
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('SPL_VERSION', '1.0.0');
define('SPL_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SPL_PLUGIN_URL', plugin_dir_url(__FILE__));
define('SPL_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Main Plugin Class
 */
final class Solar_Panel_Listings {

    /**
     * Single instance of the class
     */
    private static $instance = null;

    /**
     * Get instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->init_hooks();
    }

    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Activation/Deactivation
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));

        // Load text domain
        add_action('plugins_loaded', array($this, 'load_textdomain'));

        // Include required files
        add_action('init', array($this, 'includes'), 0);

        // Register CPT and Taxonomy
        add_action('init', array($this, 'register_cpt'));
        add_action('init', array($this, 'register_taxonomy'));

        // Meta boxes
        add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
        add_action('save_post_solar-panel', array($this, 'save_meta_boxes'), 10, 2);

        // Enqueue scripts and styles
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));

        // Shortcode
        add_shortcode('solar_listing', array($this, 'solar_listing_shortcode'));

        // Template routing for single post
        add_filter('single_template', array($this, 'load_single_template'));
        add_filter('archive_template', array($this, 'load_archive_template'));
    }

    /**
     * Activation hook
     */
    public function activate() {
        $this->register_cpt();
        $this->register_taxonomy();
        flush_rewrite_rules();
    }

    /**
     * Deactivation hook
     */
    public function deactivate() {
        flush_rewrite_rules();
    }

    /**
     * Load text domain
     */
    public function load_textdomain() {
        load_plugin_textdomain('solar-panel-listings', false, dirname(SPL_PLUGIN_BASENAME) . '/languages');
    }

    /**
     * Include required files
     */
    public function includes() {
        // Include additional files if needed
    }

    /**
     * Register Custom Post Type
     */
    public function register_cpt() {
        $labels = array(
            'name'                  => _x('Solar Panels', 'Post Type General Name', 'solar-panel-listings'),
            'singular_name'         => _x('Solar Panel', 'Post Type Singular Name', 'solar-panel-listings'),
            'menu_name'             => __('Solar Panels', 'solar-panel-listings'),
            'name_admin_bar'        => __('Solar Panel', 'solar-panel-listings'),
            'archives'              => __('Solar Panel Archives', 'solar-panel-listings'),
            'attributes'            => __('Solar Panel Attributes', 'solar-panel-listings'),
            'parent_item_colon'     => __('Parent Solar Panel:', 'solar-panel-listings'),
            'all_items'             => __('All Solar Panels', 'solar-panel-listings'),
            'add_new_item'          => __('Add New Solar Panel', 'solar-panel-listings'),
            'add_new'               => __('Add New', 'solar-panel-listings'),
            'new_item'              => __('New Solar Panel', 'solar-panel-listings'),
            'edit_item'             => __('Edit Solar Panel', 'solar-panel-listings'),
            'update_item'           => __('Update Solar Panel', 'solar-panel-listings'),
            'view_item'             => __('View Solar Panel', 'solar-panel-listings'),
            'view_items'            => __('View Solar Panels', 'solar-panel-listings'),
            'search_items'          => __('Search Solar Panels', 'solar-panel-listings'),
            'not_found'             => __('Not found', 'solar-panel-listings'),
            'not_found_in_trash'    => __('Not found in Trash', 'solar-panel-listings'),
            'featured_image'        => __('Featured Image', 'solar-panel-listings'),
            'set_featured_image'    => __('Set featured image', 'solar-panel-listings'),
            'remove_featured_image' => __('Remove featured image', 'solar-panel-listings'),
            'use_featured_image'    => __('Use as featured image', 'solar-panel-listings'),
            'insert_into_item'      => __('Insert into solar panel', 'solar-panel-listings'),
            'uploaded_to_this_item' => __('Uploaded to this solar panel', 'solar-panel-listings'),
            'items_list'            => __('Solar Panels list', 'solar-panel-listings'),
            'items_list_navigation' => __('Solar Panels list navigation', 'solar-panel-listings'),
            'filter_items_list'     => __('Filter Solar Panels list', 'solar-panel-listings'),
        );

        $args = array(
            'label'                 => __('Solar Panel', 'solar-panel-listings'),
            'description'           => __('Solar Panel listings with technical specifications', 'solar-panel-listings'),
            'labels'                => $labels,
            'supports'              => array('title', 'editor', 'thumbnail'),
            'taxonomies'            => array('sp_brand'),
            'hierarchical'          => false,
            'public'                => true,
            'show_ui'               => true,
            'show_in_menu'          => true,
            'menu_position'         => 20,
            'menu_icon'             => 'dashicons-sos',
            'show_in_admin_bar'     => true,
            'show_in_nav_menus'     => true,
            'can_export'            => true,
            'has_archive'           => true,
            'exclude_from_search'   => false,
            'publicly_queryable'    => true,
            'capability_type'       => 'post',
            'show_in_rest'          => true,
            'rewrite'               => array('slug' => 'solar-panels'),
        );

        register_post_type('solar-panel', $args);
    }

    /**
     * Register Custom Taxonomy
     */
    public function register_taxonomy() {
        $labels = array(
            'name'                       => _x('Panel Brands', 'Taxonomy General Name', 'solar-panel-listings'),
            'singular_name'              => _x('Panel Brand', 'Taxonomy Singular Name', 'solar-panel-listings'),
            'menu_name'                  => __('Panel Brands', 'solar-panel-listings'),
            'all_items'                  => __('All Panel Brands', 'solar-panel-listings'),
            'parent_item'                => __('Parent Panel Brand', 'solar-panel-listings'),
            'parent_item_colon'          => __('Parent Panel Brand:', 'solar-panel-listings'),
            'new_item_name'              => __('New Panel Brand Name', 'solar-panel-listings'),
            'add_new_item'               => __('Add New Panel Brand', 'solar-panel-listings'),
            'edit_item'                  => __('Edit Panel Brand', 'solar-panel-listings'),
            'update_item'                => __('Update Panel Brand', 'solar-panel-listings'),
            'view_item'                  => __('View Panel Brand', 'solar-panel-listings'),
            'separate_items_with_commas' => __('Separate Panel Brands with commas', 'solar-panel-listings'),
            'add_or_remove_items'        => __('Add or remove Panel Brands', 'solar-panel-listings'),
            'choose_from_most_used'      => __('Choose from the most used Panel Brands', 'solar-panel-listings'),
            'popular_items'              => __('Popular Panel Brands', 'solar-panel-listings'),
            'search_items'               => __('Search Panel Brands', 'solar-panel-listings'),
            'not_found'                  => __('Not Found', 'solar-panel-listings'),
            'no_terms'                   => __('No Panel Brands', 'solar-panel-listings'),
            'items_list'                 => __('Panel Brands list', 'solar-panel-listings'),
            'items_list_navigation'      => __('Panel Brands list navigation', 'solar-panel-listings'),
        );

        $args = array(
            'labels'                     => $labels,
            'hierarchical'               => true,
            'public'                     => true,
            'show_ui'                    => true,
            'show_admin_column'          => true,
            'show_in_nav_menus'          => true,
            'show_tagcloud'              => true,
            'show_in_rest'               => true,
            'rewrite'                    => array('slug' => 'panel-brand'),
        );

        register_taxonomy('sp_brand', array('solar-panel'), $args);
    }

    /**
     * Add Meta Boxes
     */
    public function add_meta_boxes() {
        add_meta_box(
            'sp_technical_data',
            __('Technical Specifications', 'solar-panel-listings'),
            array($this, 'render_meta_box'),
            'solar-panel',
            'normal',
            'high'
        );

        add_meta_box(
            'sp_gallery',
            __('Image Gallery', 'solar-panel-listings'),
            array($this, 'render_gallery_box'),
            'solar-panel',
            'side',
            'default'
        );
    }

    /**
     * Render Technical Data Meta Box
     */
    public function render_meta_box($post) {
        wp_nonce_field('sp_save_meta_data', 'sp_meta_nonce');

        $serial_number = get_post_meta($post->ID, '_sp_serial_number', true);
        $grade = get_post_meta($post->ID, '_sp_grade', true);
        $voc = get_post_meta($post->ID, '_sp_voc', true);
        $vmp = get_post_meta($post->ID, '_sp_vmp', true);
        $output_power = get_post_meta($post->ID, '_sp_output_power', true);
        $imp = get_post_meta($post->ID, '_sp_imp', true);
        $isc = get_post_meta($post->ID, '_sp_isc', true);
        $ff = get_post_meta($post->ID, '_sp_ff', true);

        $grades = array('Grade A', 'Grade B', 'Grade C', 'Grade D');
        ?>
        <table class="form-table">
            <tr>
                <th><label for="sp_serial_number"><?php esc_html_e('Serial Number', 'solar-panel-listings'); ?></label></th>
                <td><input type="text" id="sp_serial_number" name="sp_serial_number" value="<?php echo esc_attr($serial_number); ?>" class="regular-text"></td>
            </tr>
            <tr>
                <th><label for="sp_grade"><?php esc_html_e('Grade', 'solar-panel-listings'); ?></label></th>
                <td>
                    <select id="sp_grade" name="sp_grade">
                        <option value=""><?php esc_html_e('Select Grade', 'solar-panel-listings'); ?></option>
                        <?php foreach ($grades as $g) : ?>
                            <option value="<?php echo esc_attr($g); ?>" <?php selected($grade, $g); ?>><?php echo esc_html($g); ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="sp_voc"><?php esc_html_e('VOC (Open Circuit Voltage)', 'solar-panel-listings'); ?></label></th>
                <td><input type="text" id="sp_voc" name="sp_voc" value="<?php echo esc_attr($voc); ?>" class="regular-text" placeholder="e.g., 49.5 V"></td>
            </tr>
            <tr>
                <th><label for="sp_vmp"><?php esc_html_e('VMP (Max Power Voltage)', 'solar-panel-listings'); ?></label></th>
                <td><input type="text" id="sp_vmp" name="sp_vmp" value="<?php echo esc_attr($vmp); ?>" class="regular-text" placeholder="e.g., 41.2 V"></td>
            </tr>
            <tr>
                <th><label for="sp_output_power"><?php esc_html_e('Output Power', 'solar-panel-listings'); ?></label></th>
                <td><input type="text" id="sp_output_power" name="sp_output_power" value="<?php echo esc_attr($output_power); ?>" class="regular-text" placeholder="e.g., 588.91 W"></td>
            </tr>
            <tr>
                <th><label for="sp_imp"><?php esc_html_e('IMP (Max Power Current)', 'solar-panel-listings'); ?></label></th>
                <td><input type="text" id="sp_imp" name="sp_imp" value="<?php echo esc_attr($imp); ?>" class="regular-text" placeholder="e.g., 14.29 A"></td>
            </tr>
            <tr>
                <th><label for="sp_isc"><?php esc_html_e('ISC (Short Circuit Current)', 'solar-panel-listings'); ?></label></th>
                <td><input type="text" id="sp_isc" name="sp_isc" value="<?php echo esc_attr($isc); ?>" class="regular-text" placeholder="e.g., 15.12 A"></td>
            </tr>
            <tr>
                <th><label for="sp_ff"><?php esc_html_e('FF (Fill Factor)', 'solar-panel-listings'); ?></label></th>
                <td><input type="text" id="sp_ff" name="sp_ff" value="<?php echo esc_attr($ff); ?>" class="regular-text" placeholder="e.g., 0.78"></td>
            </tr>
        </table>
        <?php
    }

    /**
     * Render Gallery Meta Box
     */
    public function render_gallery_box($post) {
        wp_nonce_field('sp_save_gallery_data', 'sp_gallery_nonce');

        $gallery_images = get_post_meta($post->ID, '_sp_gallery_images', true);
        if (!is_array($gallery_images)) {
            $gallery_images = array();
        }
        ?>
        <div id="sp-gallery-container">
            <div id="sp-gallery-images" style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 10px;">
                <?php foreach ($gallery_images as $image_id) : 
                    $img_src = wp_get_attachment_thumb_url($image_id);
                    if ($img_src) : ?>
                        <div class="sp-gallery-item" style="position: relative;">
                            <img src="<?php echo esc_url($img_src); ?>" alt="" style="width: 80px; height: 80px; object-fit: cover; border: 1px solid #ddd;">
                            <button type="button" class="sp-remove-image dashicons dashicons-no-alt" data-id="<?php echo esc_attr($image_id); ?>" style="position: absolute; top: -5px; right: -5px; background: #fff; border: 1px solid #ccc; cursor: pointer; padding: 2px;"></button>
                        </div>
                    <?php endif;
                endforeach; ?>
            </div>
            <input type="hidden" id="sp_gallery_images" name="sp_gallery_images" value="<?php echo esc_attr(implode(',', array_map('absint', $gallery_images))); ?>">
            <button type="button" id="sp-add-gallery-image" class="button"><?php esc_html_e('Add to Gallery', 'solar-panel-listings'); ?></button>
        </div>

        <script>
        jQuery(document).ready(function($) {
            var mediaUploader;
            
            $('#sp-add-gallery-image').click(function(e) {
                e.preventDefault();
                
                if (mediaUploader) {
                    mediaUploader.open();
                    return;
                }
                
                mediaUploader = wp.media({
                    title: '<?php esc_html_e('Choose Images', 'solar-panel-listings'); ?>',
                    button: {
                        text: '<?php esc_html_e('Add to Gallery', 'solar-panel-listings'); ?>'
                    },
                    multiple: true
                });
                
                mediaUploader.on('select', function() {
                    var attachments = mediaUploader.state().get('selection').toJSON();
                    var currentImages = $('#sp_gallery_images').val().split(',').filter(Boolean);
                    
                    attachments.forEach(function(attachment) {
                        if (currentImages.indexOf(String(attachment.id)) === -1) {
                            currentImages.push(String(attachment.id));
                            
                            var imgHtml = '<div class="sp-gallery-item" style="position: relative;">';
                            imgHtml += '<img src="' + attachment.sizes.thumbnail.url + '" alt="" style="width: 80px; height: 80px; object-fit: cover; border: 1px solid #ddd;">';
                            imgHtml += '<button type="button" class="sp-remove-image dashicons dashicons-no-alt" data-id="' + attachment.id + '" style="position: absolute; top: -5px; right: -5px; background: #fff; border: 1px solid #ccc; cursor: pointer; padding: 2px;"></button>';
                            imgHtml += '</div>';
                            
                            $('#sp-gallery-images').append(imgHtml);
                        }
                    });
                    
                    $('#sp_gallery_images').val(currentImages.join(','));
                });
                
                mediaUploader.open();
            });
            
            $(document).on('click', '.sp-remove-image', function() {
                var id = $(this).data('id');
                $(this).closest('.sp-gallery-item').remove();
                
                var currentImages = $('#sp_gallery_images').val().split(',').filter(function(img) {
                    return img !== String(id);
                });
                
                $('#sp_gallery_images').val(currentImages.join(','));
            });
        });
        </script>
        <?php
    }

    /**
     * Save Meta Boxes
     */
    public function save_meta_boxes($post_id, $post) {
        // Verify nonce for technical data
        if (!isset($_POST['sp_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sp_meta_nonce'])), 'sp_save_meta_data')) {
            return;
        }

        // Check autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        // Check permissions
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        // Save technical data fields
        $fields = array(
            'sp_serial_number' => '_sp_serial_number',
            'sp_grade'         => '_sp_grade',
            'sp_voc'           => '_sp_voc',
            'sp_vmp'           => '_sp_vmp',
            'sp_output_power'  => '_sp_output_power',
            'sp_imp'           => '_sp_imp',
            'sp_isc'           => '_sp_isc',
            'sp_ff'            => '_sp_ff',
        );

        foreach ($fields as $field => $meta_key) {
            if (isset($_POST[$field])) {
                $value = sanitize_text_field(wp_unslash($_POST[$field]));
                update_post_meta($post_id, $meta_key, $value);
            }
        }

        // Verify nonce for gallery
        if (!isset($_POST['sp_gallery_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sp_gallery_nonce'])), 'sp_save_gallery_data')) {
            return;
        }

        // Save gallery images
        if (isset($_POST['sp_gallery_images'])) {
            $gallery_string = sanitize_text_field(wp_unslash($_POST['sp_gallery_images']));
            $gallery_images = array_filter(array_map('absint', explode(',', $gallery_string)));
            update_post_meta($post_id, '_sp_gallery_images', $gallery_images);
        }
    }

    /**
     * Enqueue Frontend Assets
     */
    public function enqueue_frontend_assets() {
        wp_enqueue_style(
            'spl-frontend-style',
            SPL_PLUGIN_URL . 'assets/css/frontend.css',
            array(),
            SPL_VERSION
        );
    }

    /**
     * Enqueue Admin Assets
     */
    public function enqueue_admin_assets($hook) {
        global $post_type;
        
        if ('solar-panel' === $post_type) {
            wp_enqueue_media();
            wp_enqueue_script(
                'spl-admin-script',
                SPL_PLUGIN_URL . 'assets/js/admin.js',
                array('jquery', 'media-upload', 'thickbox'),
                SPL_VERSION,
                true
            );
        }
    }

    /**
     * Shortcode: [solar_listing view="grid"]
     */
    public function solar_listing_shortcode($atts) {
        $atts = shortcode_atts(array(
            'view' => 'grid',
            'posts_per_page' => -1,
            'brand' => '',
        ), $atts, 'solar_listing');

        $args = array(
            'post_type'      => 'solar-panel',
            'posts_per_page' => intval($atts['posts_per_page']),
            'orderby'        => 'date',
            'order'          => 'DESC',
        );

        if (!empty($atts['brand'])) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'sp_brand',
                    'field'    => 'slug',
                    'terms'    => sanitize_text_field($atts['brand']),
                ),
            );
        }

        $query = new WP_Query($args);

        if (!$query->have_posts()) {
            return '<p>' . esc_html__('No solar panels found.', 'solar-panel-listings') . '</p>';
        }

        ob_start();
        ?>
        <div class="spl-listing-container spl-view-<?php echo esc_attr($atts['view']); ?>">
            <?php while ($query->have_posts()) : $query->the_post(); 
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
        </div>
        <?php
        wp_reset_postdata();
        return ob_get_clean();
    }

    /**
     * Load Single Template
     */
    public function load_single_template($template) {
        global $post;

        if ('solar-panel' === $post->post_type) {
            $custom_template = locate_template(array('single-solar-panel.php'));
            
            if ($custom_template) {
                return $custom_template;
            }

            return SPL_PLUGIN_DIR . 'templates/single-solar-panel.php';
        }

        return $template;
    }

    /**
     * Load Archive Template
     */
    public function load_archive_template($template) {
        if (is_post_type_archive('solar-panel') || is_tax('sp_brand')) {
            $custom_template = locate_template(array('archive-solar-panel.php'));
            
            if ($custom_template) {
                return $custom_template;
            }

            return SPL_PLUGIN_DIR . 'templates/archive-solar-panel.php';
        }

        return $template;
    }
}

// Initialize the plugin
Solar_Panel_Listings::get_instance();
