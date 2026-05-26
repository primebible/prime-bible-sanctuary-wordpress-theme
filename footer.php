<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<footer class="bg-stone-950 text-stone-400 py-16 px-6 border-t border-stone-900" role="contentinfo">
  <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
    <div class="space-y-4">
      <div class="flex items-center gap-2 text-white mb-4">
        <div class="w-6 h-6 border border-white flex items-center justify-center rounded-sm">
          <span class="font-serif text-sm leading-none">S</span>
        </div>
        <span class="font-serif text-xl font-bold"><?php echo esc_html(get_bloginfo('name') ?: 'SANCTUARY'); ?></span>
      </div>
      <p class="text-sm leading-relaxed">
        <?php echo esc_html(get_theme_mod('sanctuary_church_footer_tagline', __('A church for the city. Helping people find their way back to God.', 'sanctuary-church'))); ?>
      </p>
      <?php
      $address = get_theme_mod('sanctuary_church_address', '');
      $phone   = get_theme_mod('sanctuary_church_phone', '');
      ?>
      <?php if ($address) : ?>
        <p class="text-xs text-stone-500 flex items-start gap-2">
          <i data-lucide="map-pin" class="w-3.5 h-3.5 mt-0.5 flex-shrink-0"></i>
          <?php echo esc_html($address); ?>
        </p>
      <?php endif; ?>
      <?php if ($phone) : ?>
        <p class="text-xs text-stone-500 flex items-center gap-2">
          <i data-lucide="phone" class="w-3.5 h-3.5 flex-shrink-0"></i>
          <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>" class="hover:text-white transition-colors"><?php echo esc_html($phone); ?></a>
        </p>
      <?php endif; ?>
      <div class="flex gap-4 pt-2">
        <?php
        $social = array(
            'facebook'  => 'facebook',
            'instagram' => 'instagram',
            'youtube'   => 'youtube',
            'twitter'   => 'twitter',
        );
        foreach ($social as $key => $icon) :
            $url = get_theme_mod('sanctuary_church_footer_' . $key . '_url', '#');
            if ($url && $url !== '#') :
        ?>
          <a href="<?php echo esc_url($url); ?>"
             class="hover:text-white cursor-pointer transition-colors w-5 h-5"
             aria-label="<?php echo esc_attr(ucfirst($key)); ?>"
             target="_blank" rel="noopener noreferrer">
            <i data-lucide="<?php echo esc_attr($icon); ?>" class="w-5 h-5"></i>
          </a>
        <?php
            endif;
        endforeach;
        ?>
      </div>
    </div>

    <div>
      <h4 class="text-white font-bold uppercase tracking-wider mb-6 text-sm">Links</h4>
      <?php if (has_nav_menu('footer_links')) : ?>
        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'footer_links',
                'container'      => false,
                'menu_class'     => 'space-y-3 text-sm',
                'depth'          => 1,
            )
        );
        ?>
      <?php else : ?>
        <ul class="space-y-3 text-sm">
          <li><a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-orange-400 transition-colors">Home</a></li>
          <li><a href="<?php echo esc_url(home_url('/#about')); ?>" class="hover:text-orange-400 transition-colors">About Us</a></li>
          <li><a href="<?php echo esc_url(home_url('/#ministries')); ?>" class="hover:text-orange-400 transition-colors">Ministries</a></li>
          <li><a href="<?php echo esc_url(home_url('/#sermons')); ?>" class="hover:text-orange-400 transition-colors">Sermons</a></li>
        </ul>
      <?php endif; ?>
    </div>

    <div>
      <h4 class="text-white font-bold uppercase tracking-wider mb-6 text-sm">Ministries</h4>
      <?php if (has_nav_menu('footer_ministries')) : ?>
        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'footer_ministries',
                'container'      => false,
                'menu_class'     => 'space-y-3 text-sm',
                'depth'          => 1,
            )
        );
        ?>
      <?php else : ?>
        <ul class="space-y-3 text-sm">
          <li><a href="<?php echo esc_url(home_url('/#ministries')); ?>" class="hover:text-orange-400 transition-colors">Sanctuary Kids</a></li>
          <li><a href="<?php echo esc_url(home_url('/#ministries')); ?>" class="hover:text-orange-400 transition-colors">Youth</a></li>
          <li><a href="<?php echo esc_url(home_url('/#ministries')); ?>" class="hover:text-orange-400 transition-colors">Small Groups</a></li>
          <li><a href="<?php echo esc_url(home_url('/#ministries')); ?>" class="hover:text-orange-400 transition-colors">Missions</a></li>
        </ul>
      <?php endif; ?>
    </div>

    <div>
      <h4 class="text-white font-bold uppercase tracking-wider mb-6 text-sm">Weekly Newsletter</h4>
      <p class="text-xs mb-4"><?php echo esc_html(get_theme_mod('sanctuary_church_footer_newsletter_text', __('Stay up to date with events and news.', 'sanctuary-church'))); ?></p>
      <?php $newsletter_status = isset($_GET['newsletter_signup']) ? sanitize_key(wp_unslash($_GET['newsletter_signup'])) : ''; ?>
      <form id="newsletter-form" class="space-y-3" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="sanctuary_newsletter_signup" />
        <?php wp_nonce_field('sanctuary_newsletter_signup', 'sanctuary_newsletter_nonce'); ?>
        <div class="hidden sr-only screen-reader-text" aria-hidden="true">
          <label for="newsletter-website"><?php esc_html_e('Website', 'sanctuary-church'); ?></label>
          <input type="text" id="newsletter-website" name="newsletter_website" tabindex="-1" autocomplete="off" value="" />
        </div>
        <div class="flex gap-2">
          <label for="newsletter-email" class="sr-only screen-reader-text"><?php esc_html_e('Email Address', 'sanctuary-church'); ?></label>
          <input
            id="newsletter-email"
            name="newsletter_email"
            type="email"
            required
            placeholder="<?php esc_attr_e('Email Address', 'sanctuary-church'); ?>"
            class="bg-stone-900 border border-stone-800 rounded-lg px-4 py-2.5 text-sm w-full focus:outline-none focus:border-orange-500 transition-colors placeholder-stone-600 text-white"
          />
          <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white p-2.5 rounded-lg transition-colors flex-shrink-0" aria-label="<?php esc_attr_e('Subscribe', 'sanctuary-church'); ?>">
            <i data-lucide="send" class="w-4 h-4"></i>
          </button>
        </div>
        <?php if ('success' === $newsletter_status) : ?>
        <p class="text-green-400 text-xs">
          <i data-lucide="check-circle" class="w-3 h-3 inline mr-1"></i>
          <?php esc_html_e("Thanks! You're subscribed.", 'sanctuary-church'); ?>
        </p>
        <?php elseif ('error' === $newsletter_status) : ?>
        <p class="text-red-300 text-xs">
          <i data-lucide="alert-circle" class="w-3 h-3 inline mr-1"></i>
          <?php esc_html_e('Please enter a valid email address.', 'sanctuary-church'); ?>
        </p>
        <?php endif; ?>
      </form>
    </div>
  </div>

  <div class="max-w-7xl mx-auto pt-8 border-t border-stone-900 flex flex-col md:flex-row justify-between items-center text-xs gap-4">
    <p>&copy; <?php echo esc_html(wp_date('Y')); ?> <?php echo esc_html(get_bloginfo('name') ?: 'Sanctuary Church'); ?>. <?php esc_html_e('All rights reserved.', 'sanctuary-church'); ?></p>
    <div class="flex gap-6">
      <?php if (get_privacy_policy_url()) : ?>
        <a href="<?php echo esc_url(get_privacy_policy_url()); ?>" class="hover:text-white transition-colors"><?php esc_html_e('Privacy Policy', 'sanctuary-church'); ?></a>
      <?php endif; ?>
    </div>
  </div>
</footer>

<!-- Back to Top Button -->
<button id="back-to-top"
        class="fixed bottom-8 right-8 z-50 bg-stone-900 hover:bg-stone-800 text-white w-12 h-12 rounded-full shadow-xl flex items-center justify-center opacity-0 pointer-events-none translate-y-4 transition-all"
        aria-label="<?php esc_attr_e('Back to top', 'sanctuary-church'); ?>">
  <i data-lucide="chevron-up" class="w-5 h-5"></i>
</button>

<?php wp_footer(); ?>
</body>
</html>
