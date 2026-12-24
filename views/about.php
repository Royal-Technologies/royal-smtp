<?php
/**
 * About Tab (Powered by Royal Hub API)
 *
 * @package RoyalSMTP
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once ROYAL_SMTP_PATH . 'includes/royal-hub/class-royal-hub-client.php';
require_once ROYAL_SMTP_PATH . 'includes/royal-hub/class-royal-hub-about.php';

Royal_Hub_About::render( array(
    'slug'       => 'royal-smtp',
    'name'       => 'Royal SMTP',
    'version'    => defined( 'ROYAL_SMTP_VERSION' ) ? ROYAL_SMTP_VERSION : '1.0',
    'logo_url'   => ROYAL_SMTP_URL . 'includes/royal-hub/royal-logo.png',
    'plugin_url' => 'https://www.royaltechbd.com/plugins/',
    'license'    => 'free',
) );
