<?php

/**
 * Plugin Name: bChart
 * Description: Create beautiful, interactive, and responsive data charts with bChart. A powerful WordPress chart plugin and Gutenberg block for data visualization.
 * Version: 1.0.2
 * Requires at least: 6.5
 * Tested up to: 7.0
 * Requires PHP: 7.4
 * Author: bPlugins
 * Author URI: https://bplugins.com
 * License: GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: b-chart
 */

// ABS PATH
if (!defined('ABSPATH')) {
    exit;
}

if (function_exists('bc_fs')) {
    bc_fs()->set_basename(true, __FILE__);
} else {
    // Constant
    define('BPBCB_VERSION', isset($_SERVER['HTTP_HOST']) && 'localhost' === $_SERVER['HTTP_HOST'] ? time() : '1.0.2');
    define('BPBCB_DIR_URL', plugin_dir_url(__FILE__));
    define('BPBCB_DIR_PATH', plugin_dir_path(__FILE__));
    define('BPBCB_HAS_PRO', (plugin_basename(__FILE__) === 'b-chart/b-chart.php'));


    if (! function_exists('bc_fs')) {
        function bc_fs()
        {
            global $bc_fs;

            if (! isset($bc_fs)) {
                require_once BPBCB_DIR_PATH . 'vendor/freemius-lite/start.php';
                $bc_fs = fs_lite_dynamic_init([
                    'id'                  => '28502',
                    'slug'                => 'b-chart',
                    '__FILE__'            => BPBCB_DIR_PATH . 'b-chart.php',
                    'premium_slug'        => 'b-chart-pro',
                    'type'                => 'plugin',
                    'public_key'          => 'pk_971a02ed883c8692c41cf1e4cb112',
                    'is_premium'          => false,
                    'premium_suffix'      => 'Pro',
                    'has_premium_version' => true,
                    'has_addons'          => false,
                    'has_paid_plans'      => true,
                    'is_org_compliant'    => true,
                    'menu'                => array(
                        'slug'           => 'edit.php?post_type=bpbcb_chart',
                        'first-path'     => 'edit.php?post_type=bpbcb_chart&page=block-dashboard#/welcome',
                        'contact'        => false,
                        'support'        => false,
                    ),
                ]);
            }
            return $bc_fs;
        }
        // Init Freemius.
        bc_fs();
        // Signal that SDK was initiated.
        do_action('bc_fs_loaded');
    }
    // ... Your plugin's main file logic ...
    require_once BPBCB_DIR_PATH . 'includes/class-bpbcb-Block.php';
    new BPBCB_BChart();
}
