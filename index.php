<?php
/*
  Plugin Name: Image Hover Effects Ultimate - Caption Hover with Visual Composer
  Plugin URI: https://www.oxilab.org/downloads/image-hover-ultimate-pro/
  Description: Image Hover Effects Ultimate is an impressive, lightweight, responsive Image hover effects. Use modern and elegant CSS hover effects and animations.
  Author: Biplob Adhikari
  Author URI: http://www.oxilab.org/
  Version: 7.5
 */
if (!defined('ABSPATH'))
    exit;

$image_hover_ultimate_version = '7.3';
define('image_hover_ultimate_plugin_url', plugin_dir_path(__FILE__));

add_shortcode('iheu_ultimate_oxi', 'iheu_ultimate_oxi_shortcode');
include image_hover_ultimate_plugin_url . 'public-data.php';

function iheu_ultimate_oxi_shortcode($atts) {
    extract(shortcode_atts(array('id' => ' ',), $atts));
    $styleid = $atts['id'];
    ob_start();
    iheu_ultimate_oxi_shortcode_function($styleid, 'user');
    return ob_get_clean();
}

add_action('admin_menu', 'image_hover_ultimate_menu');

function image_hover_ultimate_menu() {
    add_menu_page('Image Hover', 'Image Hover', 'manage_options', 'image-hover-ultimate', 'image_hover_ultimate_home');
    add_submenu_page('image-hover-ultimate', 'Image Hover Ultimate', 'Image Hover', 'manage_options', 'image-hover-ultimate', 'image_hover_ultimate_home');
    add_submenu_page('image-hover-ultimate', 'General Effects', 'General Effects', 'manage_options', 'image-hover-ultimate-new', 'image_hover_ultimate_new');
    add_submenu_page('image-hover-ultimate', 'Square Effects', 'Square Effects', 'manage_options', 'image-hover-ultimate-square', 'image_hover_ultimate_square');
    add_submenu_page('image-hover-ultimate', 'Button Effects', 'Button Effects', 'manage_options', 'image-hover-ultimate-button', 'image_hover_ultimate_button');
    add_submenu_page('image-hover-ultimate', 'Other Plugins', 'Other Plugins', 'manage_options', 'image-hover-ultimate-other-plugins', 'image_hover_ultimate_other_plugins');
}

function image_hover_ultimate_home() {
    if (!current_user_can('edit_others_pages')) {
        wp_die(__('You do not have sufficient permissions to access this page.'));
    }
    include image_hover_ultimate_plugin_url . 'home.php';
}

function image_hover_ultimate_new() {
    if (!current_user_can('edit_others_pages')) {
        wp_die(__('You do not have sufficient permissions to access this page.'));
    }
    include image_hover_ultimate_plugin_url . 'admin.php';
}

function image_hover_ultimate_square() {
    if (!current_user_can('edit_others_pages')) {
        wp_die(__('You do not have sufficient permissions to access this page.'));
    }
    include image_hover_ultimate_plugin_url . 'square.php';
}

function image_hover_ultimate_button() {
    if (!current_user_can('edit_others_pages')) {
        wp_die(__('You do not have sufficient permissions to access this page.'));
    }
    include image_hover_ultimate_plugin_url . 'button.php';
}

function image_hover_ultimate_other_plugins() {
    if (!current_user_can('edit_others_pages')) {
        wp_die(__('You do not have sufficient permissions to access this page.'));
    }
    include image_hover_ultimate_plugin_url . 'other-plugins/other-plugins.php';
}

add_action('admin_head', 'add_image_hover_ultimate_icons_styles');

function add_image_hover_ultimate_icons_styles() {
    ?>
    <style>
        #adminmenu #toplevel_page_image-hover-ultimate div.wp-menu-image:before {
            content: "\f168";
        }
    </style>

    <?php
}

register_activation_hook(__FILE__, 'image_hover_ultimate_install');

function image_hover_ultimate_install() {
    global $wpdb;
    global $image_hover_ultimate_version;

    $table_name = $wpdb->prefix . 'image_hover_ultimate_style';
    $table_list = $wpdb->prefix . 'image_hover_ultimate_list';

    $charset_collate = $wpdb->get_charset_collate();

    $sql1 = "CREATE TABLE $table_name (
		id mediumint(5) NOT NULL AUTO_INCREMENT,
                name varchar(50) NOT NULL,
		style_name varchar(10) NOT NULL,
                css text NOT NULL,
		PRIMARY KEY  (id)
	) $charset_collate;";

    $sql2 = "CREATE TABLE $table_list (
		id mediumint(5) NOT NULL AUTO_INCREMENT,
                styleid mediumint(6) NOT NULL,
		title varchar(100),
                files varchar(400),
                buttom_text varchar(100),
                link varchar(500),
                image varchar(500),
                hoverimage varchar(500),
                data1 varchar(50),
                data1link varchar(500),
                data2 varchar(50),
                data2link varchar(500),
		PRIMARY KEY  (id)
	) $charset_collate;";

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta($sql1);
    dbDelta($sql2);

    add_option('image_hover_ultimate_version', $image_hover_ultimate_version);
     set_transient('_Iheu_image_hover_welcome_activation_redirect', true, 30);
}
add_action('admin_init', 'Iheu_image_hover_welcome_do_activation_redirect');

function Iheu_image_hover_welcome_do_activation_redirect() {
    if (!get_transient('_Iheu_image_hover_welcome_activation_redirect')) {
        return;
    }
    delete_transient('_Iheu_image_hover_welcome_activation_redirect');
    if (is_network_admin() || isset($_GET['activate-multi'])) {
        return;
    }
    wp_safe_redirect(add_query_arg(array('page' => 'Iheu-image-hover-effects-welcome'), admin_url('index.php')));
}
add_action('admin_menu', 'iheu_image_hover_welcome_pages');

function iheu_image_hover_welcome_pages() {
    add_dashboard_page(
            'Welcome To Image Hover Effects Ultimate', 'Welcome To Image Hover Effects Ultimate', 'read', 'Iheu-image-hover-effects-welcome', 'iheu_image_hover_effects_welcome'
    );
}

function iheu_image_hover_effects_welcome() {
    wp_enqueue_style('iheu-image-welcome-style', plugins_url('css-js/admin-welcome.css', __FILE__));
    ?>
    <div class="wrap about-wrap">

        <h1>Welcome to Image Hover Effects Ultimate</h1>
        <div class="about-text">
            Thank you for choosing image Hover Effects Ultimate - the most friendly WordPress Image Hover plugin. Here's how to get started.
        </div>
        <h2 class="nav-tab-wrapper">
            <a class="nav-tab nav-tab-active">
                Getting Started		
            </a>
        </h2>
        <p class="about-description">
            Use the tips below to get started using Image Hover Effects Ultimate. You will be up and running in no time.	
        </p>
        <div class="feature-section">
            <h3>Creating Your First Hover Effects</h3>
            <p>Image Hover Effects makes it easy to create Hover Effects in WordPress. You can follow the video tutorial on the right or read our how to 
                <a href="http://www.oxilab.org/docs/image-hover-effects-ultimate/getting-started/installing-for-first-time/" target="_blank" rel="noopener">create your first Hover effects guide</a>.					</p>
            <p>But in reality, the process is so intuitive that you can just start by going to <a href="<?php echo admin_url();?>admin.php?page=image-hover-ultimate-new">Image Hover - &gt; General Effects</a>.				</p>
            </br>
            </br>
            <iframe width="560" height="315" src="https://www.youtube.com/embed/fUZ1SC0UAtY" frameborder="0" allowfullscreen></iframe>
        </div>
        <div class="feature-section">
            <h3>See all Image Hover Effects Ultimate Features</h3>
            <p>Image Hover Effects Ultimate is both easy to use and extremely powerful. We have tons of helpful features that allows us to give you everything you need on Image Hover Effects.</p>
            <p>1. Awesome Live Preview Panel</p>
            <p>1. Can Customize with Our Settings</p>
            <p>1. Easy to USE & Builtin Integration for popular Page Builder</p>
            <p><a href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/" target="_blank" rel="noopener" class="iheu-image-features-button button button-primary">See all Features</a></p>

        </div>
        <div class="feature-section">
            <h3>Have any Bugs or Suggestion</h3>
            <p>Your suggestions will make this plugin even better, Even if you get any bugs on SB Image Hover Effects so let us to know, We will try to solved within few hours</p>
            <p><a href="https://www.oxilab.org/contact-us" target="_blank" rel="noopener" class="iheu-image-features-button button button-primary">Contact Us</a>
                <a href="https://wordpress.org/support/plugin/image-hover-effects-ultimate" target="_blank" rel="noopener" class="iheu-image-features-button button button-primary">Support Forum</a></p>

        </div>

    </div>
    <?php
}

add_action('admin_head', 'iheu_image_hover_welcome_screen_remove_menus');

function iheu_image_hover_welcome_screen_remove_menus() {
    remove_submenu_page('index.php', 'Iheu-image-hover-effects-welcome');
}

function iheu_html_special_charecter($data) {
    $data = str_replace("\'", "'", $data);
    $data = str_replace('\"', '"', $data);
    return $data;
}

function iheu_font_familly_special_charecter($data) {
    $data = str_replace('+', ' ', $data);
    $data = explode(':', $data);
    $data = $data[0];
    $data = '"' . $data . '"';
    return $data;
}

if (!function_exists('is_plugin_active')) {
    include_once( ABSPATH . 'wp-admin/includes/plugin.php' );
}
if (is_plugin_active('js_composer/js_composer.php')) {
    add_action('vc_before_init', 'iheu_oxi_VC_extension');
    add_shortcode('iheu_oxi_VC', 'iheu_oxi_VC_shortcode');

    function iheu_oxi_VC_shortcode($atts) {
        extract(shortcode_atts(array(
            'id' => ''
                        ), $atts));
        $styleid = $atts['id'];
        ob_start();
        iheu_ultimate_oxi_shortcode_function($styleid, 'user');
        return ob_get_clean();
    }

    function iheu_oxi_VC_extension() {
        global $wpdb;
        $data = $wpdb->get_results('SELECT * FROM ' . $wpdb->prefix . 'image_hover_ultimate_style ORDER BY id DESC', ARRAY_A);
        $vcdata = array();
        foreach ($data as $value) {
            $vcdata[] = $value['id'];
        }
        vc_map(array(
            "name" => __("Image Hover Ultimate"),
            "base" => "iheu_oxi_VC",
            "category" => __("Content"),
            "params" => array(
                array(
                    "type" => "dropdown",
                    "heading" => "Image Hover Select",
                    "param_name" => "id",
                    "value" => $vcdata,
                    'save_always' => true,
                    "description" => "Select your Image Hover ID",
                    "group" => 'Settings',
                ),
            )
        ));
    }

}


add_filter('widget_text', 'do_shortcode');
include image_hover_ultimate_plugin_url . 'widget.php';

function iheu_video_toturial() {
    ?>
    <div class="iheu-admin-style-settings-div-css">
        <iframe width="100%" height="500" src="https://www.youtube.com/embed/fUZ1SC0UAtY" frameborder="0" allowfullscreen></iframe>
    </div>
    <?php
}

function iheu_promote_free() {
    ?>

    <div class="iheu-admin-wrapper-promote">
        <div class="col-lg-5 col-md-5 hidden-sm hidden-xs">
            <div class="iheu-h1">Image Hover Effects  <span>Ultimate</div>
            <p>If you have any difficulties in using the options, please follow the link to <a href="http://www.oxilab.org/docs/image-hover-effects-ultimate/getting-started/installing-for-first-time/">Documentation</a> </p>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-12 col-xm-12">
            <p><a target="_blank" href="https://www.oxilab.org/downloads/image-hover-ultimate-pro/" class="ctu-admin-wrapper-promote-botton"><i class="fa fa-cart-plus" aria-hidden="true"></i> Upgrade NOW </a> <br> Just click on "Upgrade NOW" to get Pro Version only $10.99.</p>
        </div>
        <div class="col-lg-3 col-md-3  hidden-sm hidden-xs iheu-admin-wrapper-promote-rate">
            <p> <i class="fa fa-heart" aria-hidden="true"></i>  <a target="_blank" href="https://wordpress.org/support/plugin/image-hover-effects-ultimate/reviews/">Rate Us</a></p>
            <p> <i class="fa fa-life-ring" aria-hidden="true"></i>  <a target="_blank" href="https://wordpress.org/support/plugin/image-hover-effects-ultimate/">Support Ticket</a></p>
            <p> <i class="fa fa-envelope" aria-hidden="true"></i>  <a target="_blank" href="https://www.oxilab.org/contact-us/">Contact Oxilab</a></p>
            <p> <i class="fa fa-youtube" aria-hidden="true"></i> <a target="_blank" href="https://youtu.be/fUZ1SC0UAtY">Video Tutorials</a></p>
        </div>
    </div>
    <?php
}

if (!class_exists('VP_IHEB_OXI_AutoLoader')) {
    defined('VP_IHEB_OXI_VERSION') or define('VP_IHEB_OXI_VERSION', '2.0');
    defined('VP_IHEB_OXI_URL') or define('VP_IHEB_OXI_URL', plugin_dir_url(__FILE__));
    defined('VP_IHEB_OXI_DIR') or define('VP_IHEB_OXI_DIR', plugin_dir_path(__FILE__));
    defined('VP_IHEB_OXI_FILE') or define('VP_IHEB_OXI_FILE', __FILE__);

// Looding Bootstrap framework
    require 'framework/bootstrap.php';
}

// Register Custom Post
function iheb_oxi_custom_post_calling() {
    register_post_type('iheb-oxi-hov', array(
        'labels' => array(
            'name' => __('Image Effects'),
            'singular_name' => __('Image Hover Effect'),
            'add_new_item' => __('Add New Item')
        ),
        'public' => true,
        'supports' => array('title'),
        'show_ui' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'iheb-hover-effects'),
        'show_in_menu' => false,
    ));
}

add_action('init', 'iheb_oxi_custom_post_calling');

// Loading Option Framework Main Metaboxes 
new VP_Metabox(array
    (
    'id' => 'iheb_oxi_meta',
    'types' => array('iheb-oxi-hov'),
    'title' => __('Image Hover Effects ', 'vp_textdomain'),
    'priority' => 'high',
    'template' => VP_IHEB_OXI_DIR . '/admin/metabox.php'
        ));
// calling shortcode
require (VP_IHEB_OXI_DIR . 'admin/views.php');
require (VP_IHEB_OXI_DIR . 'admin/shortcode.php');

