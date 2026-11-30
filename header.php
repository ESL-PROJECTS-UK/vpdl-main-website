<?php
/**
 * Global Header Template: VPDL
 * File: header.php
 *
 * Streamlined Clean Navigation:
 * - Dynamic WordPress Menus (Desktop & Mobile)
 * - Topbar simplified to essential contact & hours
 * - Fixed scroll-pinned header engine
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <!-- MASTER FIXED HEADER -->
  <div class="site-header-master" id="siteHeaderMaster">
    
    <!-- TOPBAR -->
    <aside class="topbar">
      <div class="container topbar-wrapper">
        <div class="topbar-contact">
          <a href="tel:+443333445807"><span>DIRECT</span> +44 (0) 3333 445 807</a>
          <a href="mailto:vpdl.uk@gmail.com"><span>EMAIL</span> vpdl.uk@gmail.com</a>
          <span class="topbar-hours">Mon–Fri · 08:30–17:30 GMT</span>
        </div>
      </div>
    </aside>

    <!-- NAVIGATION DOCK: DYNAMIC MENU -->
    <header class="nav-dock">
      <div class="container">
        <div class="nav-dock-inner">
          <!-- Logo acts as Home -->
          <a class="brand-mark" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('VPDL Homepage', 'vpdl-theme'); ?>">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/logo.png" alt="<?php esc_attr_e('VPDL - Volume Planning and Developments', 'vpdl-theme'); ?>">
          </a>

          <!-- Dynamic Desktop Navigation -->
          <nav class="nav-menu" aria-label="<?php esc_attr_e('Main Navigation', 'vpdl-theme'); ?>">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'vpdl-theme-primary-menu',
                'container'      => false,
                'menu_class'     => 'nav-menu-list',
                'depth'          => 1,
                'fallback_cb'    => false,
            ));
            ?>
          </nav>

          <!-- 60-Second Calculator Action Button & Mobile Toggle -->
          <div class="header-actions">
            <a class="btn-calc-fast" href="<?php echo esc_url(home_url('/quote-calculator')); ?>">
              <span>Calculate in 60s</span>
              <span class="calc-pill-time">Free</span>
              <i>↗</i>
            </a>

            <button class="mobile-menu-btn" id="mobileMenuOpen" aria-label="<?php esc_attr_e('Open mobile navigation menu', 'vpdl-theme'); ?>" aria-controls="mobileDrawer" aria-expanded="false">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
              </svg>
            </button>
          </div>
        </div>
      </div>
    </header>
  </div>

  <!-- MOBILE NAVIGATION DRAWER -->
  <div class="mobile-drawer" id="mobileDrawer" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Mobile Navigation', 'vpdl-theme'); ?>">
    <div class="mobile-drawer-body">
      <div class="mobile-drawer-header">
        <div class="brand-mark">
          <img class="mobile-drawer-logo" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/logo.png" alt="<?php esc_attr_e('VPDL', 'vpdl-theme'); ?>">
        </div>
        <button class="mobile-drawer-close" id="mobileMenuClose" aria-label="<?php esc_attr_e('Close menu', 'vpdl-theme'); ?>">&times;</button>
      </div>

      <!-- Dynamic Mobile Navigation -->
      <nav class="mobile-drawer-nav" aria-label="<?php esc_attr_e('Mobile Navigation Menu', 'vpdl-theme'); ?>">
        <?php
        wp_nav_menu(array(
            'theme_location' => 'vpdl-theme-mobile-menu',
            'container'      => false,
            'menu_class'     => 'mobile-menu-list',
            'depth'          => 1,
            'fallback_cb'    => false,
        ));
        ?>
      </nav>

      <div class="mobile-drawer-footer">
        <a class="btn-calc-fast" href="<?php echo esc_url(home_url('/quote-calculator')); ?>">
          <span>Calculate in 60s</span>
          <span class="calc-pill-time">Free</span>
          <i>↗</i>
        </a>
        <a class="mobile-drawer-phone" href="tel:+443333445807">
          Direct: +44 (0) 3333 445 807
        </a>
      </div>
    </div>
  </div>