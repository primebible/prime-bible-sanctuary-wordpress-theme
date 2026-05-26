<?php
if (!defined('ABSPATH')) {
    exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="theme-color" content="#1c1917" />
<?php
$description = get_bloginfo('description', 'display');
if (is_singular() && has_excerpt()) {
    $description = wp_strip_all_tags(get_the_excerpt());
}
?>
<meta name="description" content="<?php echo esc_attr($description); ?>" />
<?php wp_head(); ?>
</head>
<body <?php body_class('font-sans text-stone-800 bg-stone-50 antialiased overflow-x-hidden min-h-screen'); ?>>
<?php wp_body_open(); ?>

<!-- Skip to Content (Accessibility) -->
<a href="#main-content" class="skip-to-content">
  <?php esc_html_e('Skip to content', 'sanctuary-church'); ?>
</a>

<?php
$header_cta_label = get_theme_mod('sanctuary_church_header_cta_label', __('Plan Your Visit', 'sanctuary-church'));
$header_cta_url   = sanctuary_church_get_header_cta_url();
$events_url       = sanctuary_church_get_template_page_url('page-events.php', home_url('/#events'));
?>

<nav id="site-nav" class="fixed w-full z-50 transition-all duration-500" role="navigation" aria-label="<?php esc_attr_e('Primary navigation', 'sanctuary-church'); ?>">
  <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
    <!-- Logo -->
    <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-2 z-50 no-underline" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?> — <?php esc_attr_e('Home', 'sanctuary-church'); ?>">
      <?php if (function_exists('the_custom_logo') && has_custom_logo()) : ?>
        <div class="site-logo-image">
          <?php the_custom_logo(); ?>
        </div>
      <?php else : ?>
        <div class="w-8 h-8 border-2 flex items-center justify-center rounded-sm site-logo-box">
          <span class="font-serif text-xl leading-none site-logo-letter">S</span>
        </div>
      <?php endif; ?>
      <span class="font-serif text-2xl font-bold tracking-tight site-logo-text">
        <?php echo esc_html(get_bloginfo('name') ?: 'SANCTUARY'); ?>
      </span>
    </a>

    <!-- Desktop Nav -->
    <div class="hidden md:flex items-center space-x-8">
      <?php if (has_nav_menu('primary')) : ?>
        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'primary-menu flex items-center space-x-8 text-sm font-medium tracking-wide',
                'fallback_cb'    => false,
            )
        );
        ?>
      <?php else : ?>
        <a href="<?php echo esc_url(home_url('/#about')); ?>" class="nav-link text-sm font-medium tracking-wide hover:text-orange-400 transition-colors">
          ABOUT
        </a>
        <a href="<?php echo esc_url(home_url('/#ministries')); ?>" class="nav-link text-sm font-medium tracking-wide hover:text-orange-400 transition-colors">
          MINISTRIES
        </a>
        <a href="<?php echo esc_url(home_url('/#sermons')); ?>" class="nav-link text-sm font-medium tracking-wide hover:text-orange-400 transition-colors">
          SERMONS
        </a>
        <a href="<?php echo esc_url($events_url); ?>" class="nav-link text-sm font-medium tracking-wide hover:text-orange-400 transition-colors">
          EVENTS
        </a>
      <?php endif; ?>
      <a href="<?php echo esc_url($header_cta_url); ?>"
         class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2.5 rounded-full font-medium text-sm transition-all transform hover:scale-105 shadow-lg no-underline">
        <?php echo esc_html($header_cta_label); ?>
      </a>
    </div>

    <!-- Mobile Menu Button -->
    <div class="md:hidden z-50">
      <button id="mobile-menu-toggle" type="button" class="nav-toggle-icon p-2 -mr-2" aria-label="<?php esc_attr_e('Toggle mobile menu', 'sanctuary-church'); ?>" aria-expanded="false" aria-controls="mobile-menu">
        <i id="icon-menu" data-lucide="menu" class="w-7 h-7"></i>
        <i id="icon-close" data-lucide="x" class="w-7 h-7 hidden"></i>
      </button>
    </div>
  </div>

  <!-- Mobile Nav Overlay -->
  <div id="mobile-menu" class="fixed inset-0 bg-stone-900/98 z-40 flex flex-col items-center justify-center space-y-8 text-white hidden" role="dialog" aria-modal="true" aria-hidden="true" aria-label="<?php esc_attr_e('Mobile navigation', 'sanctuary-church'); ?>">
    <?php if (has_nav_menu('primary')) : ?>
      <?php
      wp_nav_menu(
          array(
              'theme_location' => 'primary',
              'container'      => false,
              'menu_class'     => 'mobile-primary-menu flex flex-col items-center space-y-8 text-3xl font-serif font-light',
              'fallback_cb'    => false,
          )
      );
      ?>
    <?php else : ?>
      <a href="<?php echo esc_url(home_url('/#about')); ?>" class="text-3xl font-serif font-light hover:text-orange-400 transition-colors">
        About
      </a>
      <a href="<?php echo esc_url(home_url('/#ministries')); ?>" class="text-3xl font-serif font-light hover:text-orange-400 transition-colors">
        Ministries
      </a>
      <a href="<?php echo esc_url(home_url('/#sermons')); ?>" class="text-3xl font-serif font-light hover:text-orange-400 transition-colors">
        Sermons
      </a>
      <a href="<?php echo esc_url($events_url); ?>" class="text-3xl font-serif font-light hover:text-orange-400 transition-colors">
        Events
      </a>
    <?php endif; ?>
    <a href="<?php echo esc_url($header_cta_url); ?>"
       class="bg-orange-500 text-white px-8 py-3 rounded-full font-medium text-lg no-underline hover:bg-orange-600 transition-colors">
      <?php echo esc_html($header_cta_label); ?>
    </a>
  </div>
</nav>
