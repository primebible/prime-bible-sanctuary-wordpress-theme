<?php
if (!defined('ABSPATH')) {
    exit;
}

$sanctuary_search_id = 'sanctuary-search-' . wp_unique_id();
?>
<form role="search" method="get" class="sanctuary-search-form flex max-w-xl mx-auto" action="<?php echo esc_url(home_url('/')); ?>">
  <label for="<?php echo esc_attr($sanctuary_search_id); ?>" class="screen-reader-text">
    <?php esc_html_e('Search for:', 'sanctuary-church'); ?>
  </label>
  <div class="relative flex-grow">
    <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 w-5 h-5" aria-hidden="true"></i>
    <input
      type="search"
      id="<?php echo esc_attr($sanctuary_search_id); ?>"
      name="s"
      value="<?php echo esc_attr(get_search_query()); ?>"
      placeholder="<?php esc_attr_e('Search...', 'sanctuary-church'); ?>"
      class="w-full bg-stone-100 border border-stone-200 focus:bg-white focus:border-orange-500 rounded-l-full py-3 pl-12 pr-4 text-sm outline-none transition-all"
    />
  </div>
  <button type="submit"
          class="bg-stone-900 hover:bg-stone-800 text-white px-8 py-3 rounded-r-full font-bold text-sm transition-colors">
    <?php esc_html_e('Search', 'sanctuary-church'); ?>
  </button>
</form>
