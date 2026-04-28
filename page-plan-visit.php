<?php
/*
Template Name: Plan Your Visit Page
*/
if (!defined('ABSPATH')) {
    exit;
}

get_header();
the_post();

$hero_eyebrow = get_post_meta(get_the_ID(), '_sanctuary_hero_eyebrow', true) ?: __('We have been expecting you', 'sanctuary-church');
$hero_title   = get_the_title() ?: __('Welcome Home.', 'sanctuary-church');
$hero_excerpt = get_the_excerpt() ?: __('Visiting a new church can be intimidating. We want to make your first visit as seamless as possible. Let us know you are coming and we will roll out the red carpet.', 'sanctuary-church');
?>

<main id="main-content" class="animate-fade-in-up pt-20 bg-stone-50 min-h-screen">

  <!-- Hero: driven by page Title + Excerpt from the editor -->
  <section class="bg-white text-stone-900 py-20 md:py-28 px-6 border-b border-stone-100 relative">
    <div class="max-w-5xl mx-auto text-center relative z-10">
      <p class="text-orange-500 font-bold uppercase tracking-widest text-sm mb-4">
        <?php echo esc_html($hero_eyebrow); ?>
      </p>
      <h1 class="font-serif text-5xl md:text-7xl mb-8">
        <?php echo esc_html($hero_title); ?>
      </h1>
      <p class="text-stone-600 text-xl leading-relaxed max-w-2xl mx-auto font-light">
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

  <!-- Visit Registration Form (always shown, below content) -->
  <section id="visit-form" class="py-24 px-6 bg-stone-900 text-white">
    <div class="max-w-2xl mx-auto">
      <div class="text-center mb-12">
        <p class="text-orange-400 font-bold uppercase tracking-widest text-sm mb-3">
          <?php esc_html_e("Let's make a plan", 'sanctuary-church'); ?>
        </p>
        <h2 class="font-serif text-4xl mb-4">
          <?php esc_html_e('Reserve Your Spot', 'sanctuary-church'); ?>
        </h2>
        <p class="text-stone-400">
          <?php esc_html_e("No pressure, just let us know you're coming so we can welcome you personally.", 'sanctuary-church'); ?>
        </p>
      </div>
      <?php echo sanctuary_church_plan_visit_form(); ?>
    </div>
  </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.lucide && typeof window.lucide.createIcons === 'function') {
    window.lucide.createIcons();
  }
});
</script>

<?php get_footer();
