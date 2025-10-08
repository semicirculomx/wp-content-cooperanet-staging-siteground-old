<?php
/**
 * Plugin Name:       Translation Importer
 * Plugin URI:        https://purethemes.net/
 * Description:       Downloads and installs the latest translation files for PureThemes themes (Listeo & WorkScout).
 * Version:           1.1.0
 * Author:            PureThemes
 * Author URI:        https://purethemes.net/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       pt-translation-importer
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}

define( 'PT_IMPORTER_VERSION', '1.1.0' );
define( 'PT_IMPORTER_PATH', plugin_dir_path( __FILE__ ) );

/**
 * The core plugin class.
 */
final class PT_Translation_Importer_Core {

    private static $instance;

    public function __construct() {
        $this->includes();
        add_action( 'plugins_loaded', [ $this, 'init' ] );
    }

    public static function instance() {
        if ( ! isset( self::$instance ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    private function includes() {
        require_once PT_IMPORTER_PATH . 'includes/class-pt-theme-config.php';
        require_once PT_IMPORTER_PATH . 'includes/class-pt-language-list.php';
        require_once PT_IMPORTER_PATH . 'includes/class-pt-importer.php';
        require_once PT_IMPORTER_PATH . 'includes/class-pt-admin-page.php';
    }

    public function init() {
        $current_theme = wp_get_theme();
        
        // Get both stylesheet (child theme) and template (parent theme) directory names
        $stylesheet_slug = $current_theme->get_stylesheet();
        $template_slug = $current_theme->get_template();
        
        $supported_themes = ['listeo', 'workscout'];
        $active_theme_slug = null;
        
        // Check both stylesheet and template slugs (case-insensitive)
        // This handles child themes, theme variations, and case differences
        foreach ($supported_themes as $supported_theme) {
            if (stripos($template_slug, $supported_theme) !== false || 
                stripos($stylesheet_slug, $supported_theme) !== false ||
                strtolower($template_slug) === $supported_theme ||
                strtolower($stylesheet_slug) === $supported_theme) {
                $active_theme_slug = $supported_theme;
                break;
            }
        }
        
        // Additional fallback: check theme name
        if (!$active_theme_slug) {
            $theme_name = strtolower($current_theme->get('Name'));
            foreach ($supported_themes as $supported_theme) {
                if (stripos($theme_name, $supported_theme) !== false) {
                    $active_theme_slug = $supported_theme;
                    break;
                }
            }
        }

        $theme_config = PT_Theme_Config::get_config( $active_theme_slug );
        
        if ( is_admin() ) {
            new PT_Admin_Page( $active_theme_slug, $theme_config );
        }
    }
}

PT_Translation_Importer_Core::instance();