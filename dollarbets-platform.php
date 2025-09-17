<?php
/**
 * Plugin Name: DollarBets Platform
 * Plugin URI: https://github.com/ai2gopalram/dollarbets-platform
 * Description: A WordPress plugin for managing dollar-based bets and challenges with Ultimate Member integration
 * Version: 1.0.0
 * Author: ai2gopalram
 * Author URI: https://github.com/ai2gopalram
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: dollarbets-platform
 * Domain Path: /languages
 * Requires PHP: 7.4
 */

// Prevent direct access to this file
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('DOLLARBETS_VERSION', '1.0.0');
define('DOLLARBETS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('DOLLARBETS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('DOLLARBETS_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Require the autoloader
require_once DOLLARBETS_PLUGIN_DIR . 'includes/class-dollarbets-autoloader.php';

// Initialize the main plugin class
function dollarbets_init() {
    // Check if Ultimate Member is active
    if (!class_exists('UM')) {
        add_action('admin_notices', function() {
            echo '<div class="error"><p>' . 
                 esc_html__('DollarBets Platform requires Ultimate Member to be installed and activated.', 'dollarbets-platform') . 
                 '</p></div>';
        });
        return;
    }
    
    // Initialize the plugin
    $plugin = new DollarBets\Core\Plugin();
    $plugin->init();
}
add_action('plugins_loaded', 'dollarbets_init');

// Activation hook
register_activation_hook(__FILE__, function() {
    // Create necessary database tables
    require_once DOLLARBETS_PLUGIN_DIR . 'includes/class-dollarbets-activator.php';
    DollarBets\Core\Activator::activate();
});

// Deactivation hook
register_deactivation_hook(__FILE__, function() {
    require_once DOLLARBETS_PLUGIN_DIR . 'includes/class-dollarbets-deactivator.php';
    DollarBets\Core\Deactivator::deactivate();
});