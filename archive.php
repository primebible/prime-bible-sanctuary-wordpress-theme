<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="main-content" class="animate-fade-in-up pt-20 bg-stone-50 min-h-screen">

  <!-- Archive Header -->
  <section class="bg-stone-900 text-white py-16 md:py-24 px-6 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-1/2 h-full bg-stone-800/20 skew-x-12 transform translate-x-32"></div>
    <div class="relative z-10 max-w-4xl mx-auto text-center">
      <p class="text-orange-400 font-bold uppercase tracking-widest text-sm mb-4">
        <?php
        if (is_category()) {
            esc_html_e('Category', 'sanctuary-church');
        } elseif (is_tag()) {
            esc_html_e('Tagged', 'sanctuary-church');
        } elseif (is_author()) {
            esc_html_e('Author', 'sanctuary-church');
        } elseif (is_date()) {
            esc_html_e('Archive', 'sanctuary-church');
        } else {
            esc_html_e('Blog', 'sanctuary-church');
        }
        ?>
      </p>
      <h1 class="font-serif text-4xl md:text-6xl mb-4">
        <?php the_archive_title('', ''); ?>
      </h1>
      <?php if (get_the_archive_description()) : ?>
        <p class="text-stone-300 text-lg font-light max-w-2xl mx-auto leading-relaxed">
          <?php echo wp_kses_post(get_the_archive_description()); ?>
        </p>
      <?php endif; ?>
    </div>
  </section>

  <!-- Post Grid -->
  <section class="max-w-7xl mx-auto px-6 py-16">
    <?php if (have_posts()) : ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php while (have_posts()) : the_post(); ?>
          <article class="group bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-sm hover:shadow-xl hover:border-orange-200 transition-all">
            <!-- Thumbnail -->
            <a href="<?php the_permalink(); ?>" class="block relative aspect-video bg-stone-100 overflow-hidden">
              <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('medium_large', array('class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500')); ?>
              <?php else : ?>
                <div class="w-full h-full flex items-center justify-center bg-stone-100">
                  <i data-lucide="image" class="w-10 h-10 text-stone-300"></i>
                </div>
              <?php endif; ?>
            </a>

            <!-- Content -->
            <div class="p-6 space-y-3">
              <?php
              $categories = get_the_category();
              if (!empty($categories)) :
              ?>
                <div class="flex gap-2 flex-wrap">
                  <?php foreach (array_slice($categories, 0, 2) as $cat) : ?>
                    <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>"
                       class="text-xs font-bold uppercase tracking-wider text-orange-500 hover:text-orange-600 transition-colors">
                      <?php echo esc_html($cat->name); ?>
                    </a>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>

              <h2 class="font-serif text-xl text-stone-900 leading-tight">
                <a href="<?php the_permalink(); ?>" class="group-hover:text-orange-600 transition-colors">
                  <?php the_title(); ?>
                </a>
              </h2>

              <?php if (has_excerpt()) : ?>
                <p class="text-stone-600 text-sm leading-relaxed line-clamp-3">
                  <?php echo esc_html(get_the_excerpt()); ?>
                </p>
              <?php endif; ?>

              <div class="flex items-center gap-3 text-xs text-stone-400 pt-2">
                <span><?php echo get_the_date(); ?></span>
                <span class="w-1 h-1 bg-stone-300 rounded-full"></span>
                <span><?php echo esc_html(get_the_author()); ?></span>
              </div>
            </div>
          </article>
        <?php endwhile; ?>
      </div>

      <!-- Pagination -->
      <nav class="mt-16 flex justify-center">
        <?php
        echo paginate_links(
            array(
                'prev_text' => '<span class="inline-flex items-center gap-1"><i data-lucide="chevron-left" class="w-4 h-4"></i> Previous</span>',
                'next_text' => '<span class="inline-flex items-center gap-1">Next <i data-lucide="chevron-right" class="w-4 h-4"></i></span>',
                'before_page_number' => '<span class="px-3 py-2 rounded-full text-sm font-medium">',
                'after_page_number'  => '</span>',
            )
        );
        ?>
      </nav>
    <?php else : ?>
      <div class="text-center py-24">
        <i data-lucide="search" class="w-16 h-16 text-stone-300 mx-auto mb-6"></i>
        <h2 class="font-serif text-3xl text-stone-900 mb-4">Nothing here yet</h2>
        <p class="text-stone-600 mb-8">We haven't published any posts in this category yet. Check back soon!</p>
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
