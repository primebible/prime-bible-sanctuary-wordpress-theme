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
      Page Not Found
    </h1>
    <p class="text-stone-600 text-lg mb-10 max-w-md mx-auto leading-relaxed">
      It looks like this page has moved or no longer exists. Let us help you find your way back.
    </p>

    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-12">
      <a href="<?php echo esc_url(home_url('/')); ?>"
         class="bg-stone-900 text-white px-8 py-3.5 rounded-full font-bold hover:bg-stone-800 transition-all shadow-lg inline-flex items-center gap-2">
        <i data-lucide="home" class="w-4 h-4"></i>
        Go Home
      </a>
      <a href="<?php echo esc_url(home_url('/#about')); ?>"
         class="bg-white text-stone-900 border border-stone-200 px-8 py-3.5 rounded-full font-bold hover:border-orange-400 transition-all inline-flex items-center gap-2">
        <i data-lucide="map" class="w-4 h-4"></i>
        Explore
      </a>
    </div>

    <!-- Search -->
    <div class="max-w-md mx-auto">
      <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>"
            class="flex">
        <div class="relative flex-grow">
          <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 w-4 h-4"></i>
          <input
            type="search"
            name="s"
            placeholder="<?php esc_attr_e('Search our site...', 'sanctuary-church'); ?>"
            class="w-full bg-white border border-stone-200 focus:border-orange-500 rounded-l-full py-3 pl-11 pr-4 text-sm outline-none transition-all"
          />
        </div>
        <button type="submit"
                class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-r-full font-bold text-sm transition-colors">
          Search
        </button>
      </form>
    </div>

  </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.lucide && typeof window.lucide.createIcons === 'function') {
    window.lucide.createIcons();
  }
});
</script>

<?php
get_footer();
