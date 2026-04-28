<?php
/*
Template Name: Explore Page
*/
if (!defined('ABSPATH')) {
    exit;
}

get_header();

// Pull content from the page itself
the_post();
$hero_eyebrow = get_post_meta(get_the_ID(), '_sanctuary_hero_eyebrow', true) ?: __('Explore Sanctuary', 'sanctuary-church');
$hero_title   = get_the_title() ?: __('More than a building.', 'sanctuary-church');
$hero_excerpt = get_the_excerpt() ?: __('We are a collective of broken people finding wholeness in Jesus. Our story is still being written, and we would love for you to be part of the next chapter.', 'sanctuary-church');
?>

<main id="main-content" class="animate-fade-in-up pt-20">

  <!-- Hero: text driven by page Title + Excerpt in the editor -->
  <section class="bg-stone-50 py-20 md:py-32 px-6 border-b border-stone-200">
    <div class="max-w-4xl mx-auto text-center">
      <p class="text-orange-500 font-bold uppercase tracking-widest text-sm mb-4">
        <?php echo esc_html($hero_eyebrow); ?>
      </p>
      <h1 class="font-serif text-5xl md:text-7xl text-stone-900 mb-8">
        <?php echo esc_html($hero_title); ?>
      </h1>
      <p class="text-stone-600 text-xl leading-relaxed max-w-2xl mx-auto">
        <?php echo esc_html($hero_excerpt); ?>
      </p>
    </div>
  </section>

  <!-- Main Editable Content Area (Block Editor) -->
  <?php if (have_posts()) : // the_post() was already called above, rewind for the loop
      rewind_posts();
      while (have_posts()) : the_post();
  ?>
  <div class="sanctuary-page-content">
    <?php the_content(); ?>
  </div>
  <?php endwhile; endif; ?>

</main>

<?php
// FAQ + Lucide init JS
?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  // FAQ accordion
  var faqToggles = document.querySelectorAll('.faq-toggle');
  function closeAllFaqs() {
    document.querySelectorAll('.faq-item').forEach(function (item) {
      var a = item.querySelector('.faq-answer');
      var i = item.querySelector('.faq-icon');
      if (a) a.classList.add('hidden');
      if (i) i.classList.remove('rotate-180');
    });
  }
  faqToggles.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var item = btn.closest('.faq-item');
      if (!item) return;
      var answer = item.querySelector('.faq-answer');
      var icon   = item.querySelector('.faq-icon');
      var isOpen = answer && !answer.classList.contains('hidden');
      closeAllFaqs();
      if (answer && !isOpen) {
        answer.classList.remove('hidden');
        if (icon) icon.classList.add('rotate-180');
      }
    });
  });

  if (window.lucide && typeof window.lucide.createIcons === 'function') {
    window.lucide.createIcons();
  }
});
</script>

<?php get_footer();
