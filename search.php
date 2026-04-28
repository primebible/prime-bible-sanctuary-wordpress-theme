<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
global $wp_query;
?>

<main id="main-content" class="animate-fade-in-up pt-20 bg-stone-50 min-h-screen">

  <!-- Search Header -->
  <section class="bg-white py-16 md:py-24 px-6 border-b border-stone-100">
    <div class="max-w-3xl mx-auto text-center">
      <p class="text-orange-500 font-bold uppercase tracking-widest text-sm mb-4">
        Search Results
      </p>
      <h1 class="font-serif text-4xl md:text-5xl text-stone-900 mb-8">
        <?php /* translators: %s: search query */ printf(esc_html__('Results for "%s"', 'sanctuary-church'), get_search_query()); ?>
      </h1>

      <!-- Search again -->
      <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>"
            class="flex max-w-xl mx-auto">
        <div class="relative flex-grow">
          <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 w-5 h-5"></i>
          <input
            type="search"
            name="s"
            value="<?php echo esc_attr(get_search_query()); ?>"
            placeholder="<?php esc_attr_e('Search again...', 'sanctuary-church'); ?>"
            class="w-full bg-stone-100 border border-stone-200 focus:bg-white focus:border-orange-500 rounded-l-full py-3 pl-12 pr-4 text-sm outline-none transition-all"
          />
        </div>
        <button type="submit"
                class="bg-stone-900 hover:bg-stone-800 text-white px-8 py-3 rounded-r-full font-bold text-sm transition-colors">
          Search
        </button>
      </form>

      <?php if (have_posts()) : ?>
        <p class="text-stone-500 mt-6 text-sm">
          <?php printf(esc_html__('Found %d result(s)', 'sanctuary-church'), (int) $wp_query->found_posts); ?>
        </p>
      <?php endif; ?>
    </div>
  </section>

  <!-- Results -->
  <section class="max-w-4xl mx-auto px-6 py-16">
    <?php if (have_posts()) : ?>
      <div class="space-y-6">
        <?php while (have_posts()) : the_post(); ?>
          <article class="group bg-white p-6 md:p-8 rounded-xl border border-stone-200 hover:border-orange-200 hover:shadow-lg transition-all">
            <div class="flex flex-col md:flex-row gap-6">
              <?php if (has_post_thumbnail()) : ?>
                <a href="<?php the_permalink(); ?>" class="flex-shrink-0 w-full md:w-40 h-32 rounded-lg overflow-hidden">
                  <?php the_post_thumbnail('medium', array('class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500')); ?>
                </a>
              <?php endif; ?>

              <div class="flex-grow space-y-2">
                <div class="flex items-center gap-2 text-xs text-stone-400">
                  <span class="bg-stone-100 text-stone-600 px-2 py-0.5 rounded font-medium uppercase tracking-wider">
                    <?php echo esc_html(get_post_type_object(get_post_type())->labels->singular_name); ?>
                  </span>
                  <span><?php echo get_the_date(); ?></span>
                </div>

                <h2 class="font-serif text-xl text-stone-900 leading-tight">
                  <a href="<?php the_permalink(); ?>" class="group-hover:text-orange-600 transition-colors">
                    <?php the_title(); ?>
                  </a>
                </h2>

                <p class="text-stone-600 text-sm leading-relaxed line-clamp-2">
                  <?php echo esc_html(wp_trim_words(get_the_excerpt(), 30)); ?>
                </p>
              </div>
            </div>
          </article>
        <?php endwhile; ?>
      </div>

      <!-- Pagination -->
      <nav class="mt-12 flex justify-center gap-2">
        <?php
        echo paginate_links(
            array(
                'prev_text' => '&larr; Previous',
                'next_text' => 'Next &rarr;',
            )
        );
        ?>
      </nav>

    <?php else : ?>
      <div class="text-center py-24">
        <div class="w-24 h-24 bg-stone-100 rounded-full flex items-center justify-center mx-auto mb-8">
          <i data-lucide="search-x" class="w-10 h-10 text-stone-400"></i>
        </div>
        <h2 class="font-serif text-3xl text-stone-900 mb-4">
          No results found
        </h2>
        <p class="text-stone-600 max-w-md mx-auto mb-8">
          We couldn't find anything matching your search. Try different keywords or browse our pages instead.
        </p>
        <a href="<?php echo esc_url(home_url('/')); ?>"
           class="bg-stone-900 text-white px-8 py-3 rounded-full font-bold hover:bg-stone-800 transition-colors inline-block">
          Back to Home
        </a>
      </div>
    <?php endif; ?>
  </section>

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
