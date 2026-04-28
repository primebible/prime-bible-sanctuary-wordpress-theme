<?php
/*
Template Name: Sermons & Media Page
*/
if (!defined('ABSPATH')) {
    exit;
}

get_header();
the_post();

$hero_eyebrow = get_post_meta(get_the_ID(), '_sanctuary_hero_eyebrow', true) ?: __('Latest Message', 'sanctuary-church');
$hero_title   = get_the_title() ?: __('Watch & Listen', 'sanctuary-church');
$hero_excerpt = get_the_excerpt() ?: __('Catch up on recent messages, browse our series archive, or subscribe to the podcast.', 'sanctuary-church');
$hero_img     = get_the_post_thumbnail_url(get_the_ID(), 'full') ?: 'https://images.unsplash.com/photo-1519834785169-98be25ec3f84?q=80&w=2000&auto=format&fit=crop';
?>

<main id="main-content" class="animate-fade-in-up pt-20 bg-stone-50 min-h-screen">

  <!-- Hero: driven by page Title, Excerpt, and Featured Image -->
  <section class="bg-stone-950 text-white py-12 md:py-20 px-6 relative overflow-hidden">
    <div class="absolute inset-0 opacity-20">
      <img src="<?php echo esc_url($hero_img); ?>"
           class="w-full h-full object-cover"
           alt="<?php echo esc_attr($hero_title); ?>" />
    </div>
    <div class="absolute inset-0 bg-gradient-to-r from-stone-950 via-stone-950/80 to-transparent z-0"></div>

    <div class="relative z-10 max-w-7xl mx-auto text-center">
      <div class="inline-flex items-center gap-2 bg-orange-500/20 text-orange-400 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest mb-6">
        <span class="w-2 h-2 bg-orange-500 rounded-full animate-pulse-dot"></span>
        <?php echo esc_html($hero_eyebrow); ?>
      </div>
      <h1 class="font-serif text-4xl md:text-6xl font-medium leading-tight mb-4">
        <?php echo esc_html($hero_title); ?>
      </h1>
      <p class="text-stone-300 text-lg font-light max-w-2xl mx-auto">
        <?php echo esc_html($hero_excerpt); ?>
      </p>
    </div>
  </section>

  <!-- Main Editable Content Area (Block Editor) -->
  <?php
  rewind_posts();
  while (have_posts()) : the_post(); ?>
  <div class="sanctuary-page-content">
    <?php the_content(); ?>
  </div>
  <?php endwhile; ?>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
  // Sermon filter tabs
  var filterBtns = document.querySelectorAll('.filter-btn');
  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filterBtns.forEach(function (b) {
        b.classList.remove('bg-stone-900', 'text-white', 'shadow-md');
        b.classList.add('bg-white', 'text-stone-600');
      });
      btn.classList.add('bg-stone-900', 'text-white', 'shadow-md');
      btn.classList.remove('bg-white', 'text-stone-600');
    });
  });

  if (window.lucide && typeof window.lucide.createIcons === 'function') {
    window.lucide.createIcons();
  }
});
</script>

<?php get_footer();
