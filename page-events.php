<?php
/*
Template Name: Events Page
*/
if (!defined('ABSPATH')) {
    exit;
}

get_header();
the_post();

$hero_eyebrow = get_post_meta(get_the_ID(), '_sanctuary_hero_eyebrow', true) ?: __('Upcoming Highlights', 'sanctuary-church');
$hero_title   = get_the_title() ?: __('Gather with us.', 'sanctuary-church');
$hero_excerpt = get_the_excerpt() ?: __('From worship nights to community service, there is always a way to get involved and find your place.', 'sanctuary-church');
$hero_img     = get_the_post_thumbnail_url(get_the_ID(), 'full') ?: 'https://images.unsplash.com/photo-1511649475669-e288648b2339?q=80&w=2832&auto=format&fit=crop';
?>

<main id="main-content" class="animate-fade-in-up pt-20 bg-stone-50 min-h-screen">

  <!-- Hero: driven by page Title, Excerpt, and Featured Image -->
  <section class="bg-stone-900 text-white py-16 md:py-24 relative overflow-hidden">
    <div class="absolute inset-0 opacity-20">
      <img src="<?php echo esc_url($hero_img); ?>"
           class="w-full h-full object-cover"
           alt="<?php echo esc_attr($hero_title); ?>" />
    </div>
    <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">
      <div class="flex items-center justify-center gap-2 text-orange-400 mb-4">
        <i data-lucide="calendar" class="w-4 h-4"></i>
        <span class="uppercase tracking-widest text-xs font-bold">
          <?php echo esc_html($hero_eyebrow); ?>
        </span>
      </div>
      <h1 class="font-serif text-5xl md:text-6xl mb-4">
        <?php echo esc_html($hero_title); ?>
      </h1>
      <p class="text-stone-300 max-w-xl text-lg font-light mx-auto">
        <?php echo esc_html($hero_excerpt); ?>
      </p>
    </div>
  </section>

  <!-- Main Editable Content Area (Block Editor) -->
  <?php
  rewind_posts();
  while (have_posts()) : the_post(); ?>
  <div class="sanctuary-page-content max-w-5xl mx-auto px-6 py-16">
    <?php the_content(); ?>
  </div>
  <?php endwhile; ?>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
  // Filter button UI
  var filterBtns = document.querySelectorAll('.filter-btn');
  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filterBtns.forEach(function (b) {
        b.classList.remove('bg-stone-900', 'text-white', 'shadow-md', 'border-stone-400');
        b.classList.add('bg-white', 'text-stone-600', 'border-stone-200');
      });
      btn.classList.add('bg-stone-900', 'text-white', 'shadow-md', 'border-stone-400');
      btn.classList.remove('bg-white', 'text-stone-600', 'border-stone-200');
      var filter = btn.getAttribute('data-filter');
      document.querySelectorAll('[data-category]').forEach(function (card) {
        card.style.display = (filter === 'All' || card.getAttribute('data-category') === filter) ? '' : 'none';
      });
    });
  });

  if (window.lucide && typeof window.lucide.createIcons === 'function') {
    window.lucide.createIcons();
  }
});
</script>

<?php get_footer();
