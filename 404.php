<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="main-content" class="pt-20 min-h-screen bg-stone-50 flex items-center justify-center px-6">
  <div class="max-w-2xl mx-auto text-center py-24">

    <!-- Large 404 number -->
    <div class="relative mb-8">
      <span class="text-[12rem] md:text-[16rem] font-serif font-bold text-stone-100 leading-none select-none">
        404
      </span>
      <div class="absolute inset-0 flex items-center justify-center">
        <div class="w-24 h-24 bg-orange-100 rounded-full flex items-center justify-center">
          <i data-lucide="compass" class="w-12 h-12 text-orange-500"></i>
        </div>
      </div>
    </div>

    <h1 class="font-serif text-4xl md:text-5xl text-stone-900 mb-4">
      <?php esc_html_e('Page Not Found', 'sanctuary-church'); ?>
    </h1>
    <p class="text-stone-600 text-lg mb-10 max-w-md mx-auto leading-relaxed">
      <?php esc_html_e('It looks like this page has moved or no longer exists. Let us help you find your way back.', 'sanctuary-church'); ?>
    </p>

    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-12">
      <a href="<?php echo esc_url(home_url('/')); ?>"
         class="bg-stone-900 text-white px-8 py-3.5 rounded-full font-bold hover:bg-stone-800 transition-all shadow-lg inline-flex items-center gap-2">
        <i data-lucide="home" class="w-4 h-4" aria-hidden="true"></i>
        <?php esc_html_e('Go Home', 'sanctuary-church'); ?>
      </a>
      <a href="<?php echo esc_url(home_url('/#about')); ?>"
         class="bg-white text-stone-900 border border-stone-200 px-8 py-3.5 rounded-full font-bold hover:border-orange-400 transition-all inline-flex items-center gap-2">
        <i data-lucide="map" class="w-4 h-4" aria-hidden="true"></i>
        <?php esc_html_e('Explore', 'sanctuary-church'); ?>
      </a>
    </div>

    <!-- Search -->
    <div class="max-w-md mx-auto">
      <?php get_search_form(); ?>
    </div>

  </div>
</main>

<?php
get_footer();
