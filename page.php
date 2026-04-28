<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="main-content" class="animate-fade-in-up pt-20 bg-stone-50 min-h-screen">

  <!-- Page Header -->
  <section class="bg-white py-20 md:py-28 px-6 border-b border-stone-100">
    <div class="max-w-4xl mx-auto text-center">
      <h1 class="font-serif text-5xl md:text-6xl text-stone-900 mb-6">
        <?php the_title(); ?>
      </h1>
      <?php if (has_excerpt()) : ?>
        <p class="text-stone-600 text-xl leading-relaxed max-w-2xl mx-auto font-light">
          <?php echo esc_html(get_the_excerpt()); ?>
        </p>
      <?php endif; ?>
    </div>
  </section>

  <!-- Page Content -->
  <section class="py-16 px-6">
    <div class="max-w-3xl mx-auto">
      <?php
      if (have_posts()) {
          while (have_posts()) {
              the_post();
              ?>
              <article class="prose prose-stone prose-lg max-w-none
                prose-headings:font-serif prose-headings:text-stone-900
                prose-a:text-orange-600 prose-a:no-underline hover:prose-a:text-orange-700
                prose-blockquote:border-l-orange-300 prose-blockquote:text-stone-600
                prose-img:rounded-xl prose-img:shadow-lg">
                <?php the_content(); ?>
              </article>
              <?php
              // Page navigation for paginated pages
              wp_link_pages(
                  array(
                      'before' => '<nav class="flex justify-center gap-2 mt-12 pt-8 border-t border-stone-200">',
                      'after'  => '</nav>',
                      'link_before' => '<span class="px-4 py-2 bg-stone-100 rounded-full text-sm font-medium text-stone-700 hover:bg-orange-100 transition-colors">',
                      'link_after'  => '</span>',
                  )
              );
          }
      }
      ?>
    </div>
  </section>

  <?php if (comments_open() || get_comments_number()) : ?>
  <section class="py-16 px-6 bg-white border-t border-stone-100">
    <div class="max-w-3xl mx-auto">
      <?php comments_template(); ?>
    </div>
  </section>
  <?php endif; ?>

</main>

<?php
get_footer();
