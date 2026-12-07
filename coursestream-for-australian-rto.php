<?php
/**
 * Plugin Name:       CourseStream for Australian RTO
 * Plugin URI:        https://abinrimal.github.io
 * Description:       An enterprise-grade, high-performance integration engine designed to connect WordPress natively with upstream training systems via an Open API framework.
 * Version:           1.1.0
 * Requires at least: 5.6
 * Requires PHP:      8.0
 * Author:            Abin Rimal
 * License:           GPLv2 or later
 * Text Domain:       coursestream-for-australian-rto
 */

if (!defined('ABSPATH')) {
    exit;
}
define('CSAR_PLUGIN_FILE', __FILE__);

spl_autoload_register('csar_autoloader');

function csar_autoloader(string $class): void
{
    $prefix = 'CourseStream\\AustralianRto\\';
    $len    = strlen($prefix);

    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative = substr($class, $len);
    $file     = plugin_dir_path(__FILE__) . 'includes/classes/' . str_replace('\\', '/', $relative) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
}

\CourseStream\AustralianRto\Plugin::boot();