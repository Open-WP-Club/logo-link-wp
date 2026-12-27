<?php

/**
 * Logo Link for WP - Core
 */

// Prevent direct access
if (!defined('ABSPATH')) {
  exit;
}

class WP_Logo_Link
{
  public ?WP_Logo_Link_Admin $admin = null;
  public ?WP_Logo_Link_Frontend $frontend = null;

  /**
   * Constructor
   */
  public function __construct()
  {
    $this->init_components();
  }

  /**
   * Initialize components
   */
  private function init_components(): void
  {
    // Initialize admin
    if (is_admin()) {
      $this->admin = new WP_Logo_Link_Admin();
    }

    // Initialize frontend
    if (!is_admin()) {
      $this->frontend = new WP_Logo_Link_Frontend();
    }
  }

  /**
   * Plugin deactivation
   */
  public static function deactivate(): void
  {
    delete_transient('wpll_logo_selector_cache');
  }

  /**
   * Get plugin version
   */
  public function get_version(): string
  {
    return WPLL_VERSION;
  }
}
