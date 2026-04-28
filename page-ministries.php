<?php
/*
Template Name: Ministries Page
*/
if (!defined('ABSPATH')) {
    exit;
}

get_header();
the_post();

$hero_eyebrow = get_post_meta(get_the_ID(), '_sanctuary_hero_eyebrow', true) ?: __('Serve & Grow', 'sanctuary-church');
$hero_title   = get_the_title() ?: __('Find Your Place', 'sanctuary-church');
$hero_excerpt = get_the_excerpt() ?: __('We are not a church of consumers, but contributors. Everyone has a part to play.', 'sanctuary-church');
$hero_img     = get_the_post_thumbnail_url(get_the_ID(), 'full') ?: 'https://images.unsplash.com/photo-1529070538774-1843cb3265df?q=80&w=2070&auto=format&fit=crop';
?>

<main id="main-content" class="animate-fade-in-up pt-20 bg-stone-50 min-h-screen">

  <!-- Hero: Title from page title, description from excerpt, image from Featured Image -->
  <section class="bg-stone-900 text-white py-20 md:py-32 px-6 relative overflow-hidden">
    <div class="absolute inset-0">
      <img src="<?php echo esc_url($hero_img); ?>"
           class="w-full h-full object-cover opacity-40"
           alt="<?php echo esc_attr($hero_title); ?>" />
    </div>
    <div class="relative z-10 max-w-4xl mx-auto text-center">
      <p class="text-orange-500 font-bold uppercase tracking-widest text-sm mb-4">
        <?php echo esc_html($hero_eyebrow); ?>
      </p>
      <h1 class="font-serif text-5xl md:text-7xl mb-6">
        <?php echo esc_html($hero_title); ?>
      </h1>
      <p class="text-stone-300 text-xl leading-relaxed max-w-2xl mx-auto font-light">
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
  if (window.lucide && typeof window.lucide.createIcons === 'function') {
    window.lucide.createIcons();
  }
});
</script>

<?php get_footer();
