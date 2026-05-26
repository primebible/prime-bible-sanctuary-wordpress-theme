<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="main-content" class="animate-fade-in-up pt-20 bg-stone-50 min-h-screen">

  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

  <!-- Post Hero -->
  <section class="bg-stone-900 text-white py-16 md:py-24 px-6 relative overflow-hidden">
    <?php if (has_post_thumbnail()) : ?>
      <div class="absolute inset-0 opacity-30">
        <?php the_post_thumbnail('full', array('class' => 'w-full h-full object-cover')); ?>
      </div>
      <div class="absolute inset-0 bg-gradient-to-t from-stone-950 via-stone-950/70 to-stone-900/50"></div>
    <?php endif; ?>

    <div class="relative z-10 max-w-3xl mx-auto text-center">
      <!-- Categories -->
      <?php
      $categories = get_the_category();
      if (!empty($categories)) :
      ?>
        <div class="flex flex-wrap justify-center gap-2 mb-6">
          <?php foreach ($categories as $cat) : ?>
            <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>"
               class="bg-orange-500/20 text-orange-300 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest hover:bg-orange-500/30 transition-colors">
              <?php echo esc_html($cat->name); ?>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl font-medium leading-tight mb-6">
        <?php the_title(); ?>
      </h1>

      <div class="flex items-center justify-center gap-4 text-stone-300 text-sm">
        <span><?php echo get_the_date(); ?></span>
        <span class="w-1 h-1 bg-stone-500 rounded-full"></span>
        <span><?php echo esc_html(get_the_author()); ?></span>
        <span class="w-1 h-1 bg-stone-500 rounded-full"></span>
        <span><?php echo sanctuary_church_reading_time(); ?> min read</span>
      </div>
    </div>
  </section>

  <!-- Post Content -->
  <section class="py-16 px-6">
    <div class="max-w-3xl mx-auto">
      <article id="post-<?php the_ID(); ?>" <?php post_class('prose prose-stone prose-lg max-w-none prose-headings:font-serif prose-headings:text-stone-900 prose-a:text-orange-600 prose-a:no-underline hover:prose-a:text-orange-700 prose-blockquote:border-l-orange-300 prose-blockquote:text-stone-600 prose-img:rounded-xl prose-img:shadow-lg prose-hr:border-stone-200'); ?>>
        <?php the_content(); ?>
      </article>

      <?php
      wp_link_pages(
          array(
              'before' => '<nav class="flex justify-center gap-2 mt-12 pt-8 border-t border-stone-200">',
              'after'  => '</nav>',
              'link_before' => '<span class="px-4 py-2 bg-stone-100 rounded-full text-sm font-medium text-stone-700 hover:bg-orange-100 transition-colors">',
              'link_after'  => '</span>',
          )
      );
      ?>

      <!-- Tags -->
      <?php
      $tags = get_the_tags();
      if (!empty($tags)) :
      ?>
        <div class="mt-12 pt-8 border-t border-stone-200">
          <div class="flex flex-wrap gap-2">
            <?php foreach ($tags as $tag) : ?>
              <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
                 class="px-4 py-1.5 bg-stone-100 text-stone-600 rounded-full text-xs font-medium hover:bg-orange-100 hover:text-orange-700 transition-colors">
                #<?php echo esc_html($tag->name); ?>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <!-- Author Box -->
      <div class="mt-12 bg-white border border-stone-200 rounded-2xl p-8 flex flex-col sm:flex-row gap-6 items-center sm:items-start">
        <div class="w-20 h-20 rounded-full overflow-hidden flex-shrink-0 border-2 border-stone-100">
          <?php echo get_avatar(get_the_author_meta('ID'), 80, '', '', array('class' => 'w-full h-full object-cover')); ?>
        </div>
        <div>
          <p class="text-xs text-orange-500 font-bold uppercase tracking-widest mb-1">Written by</p>
          <h3 class="font-serif text-xl text-stone-900 mb-2">
            <?php echo esc_html(get_the_author()); ?>
          </h3>
          <?php if (get_the_author_meta('description')) : ?>
            <p class="text-stone-600 text-sm leading-relaxed">
              <?php echo esc_html(get_the_author_meta('description')); ?>
            </p>
          <?php endif; ?>
        </div>
      </div>

      <!-- Post Navigation -->
      <nav class="mt-12 grid grid-cols-1 sm:grid-cols-2 gap-4">
        <?php
        $prev_post = get_previous_post();
        $next_post = get_next_post();
        ?>
        <?php if ($prev_post) : ?>
          <a href="<?php echo esc_url(get_permalink($prev_post)); ?>"
             class="group bg-white border border-stone-200 rounded-xl p-6 hover:border-orange-200 hover:shadow-lg transition-all">
            <span class="text-xs text-stone-400 uppercase tracking-wider font-bold">Previous</span>
            <h4 class="font-serif text-lg text-stone-900 group-hover:text-orange-600 transition-colors mt-1">
              <?php echo esc_html(get_the_title($prev_post)); ?>
            </h4>
          </a>
        <?php else : ?>
          <div></div>
        <?php endif; ?>

        <?php if ($next_post) : ?>
          <a href="<?php echo esc_url(get_permalink($next_post)); ?>"
             class="group bg-white border border-stone-200 rounded-xl p-6 hover:border-orange-200 hover:shadow-lg transition-all text-right">
            <span class="text-xs text-stone-400 uppercase tracking-wider font-bold">Next</span>
            <h4 class="font-serif text-lg text-stone-900 group-hover:text-orange-600 transition-colors mt-1">
              <?php echo esc_html(get_the_title($next_post)); ?>
            </h4>
          </a>
        <?php endif; ?>
      </nav>
    </div>
  </section>

  <?php if (comments_open() || get_comments_number()) : ?>
  <section class="py-16 px-6 bg-white border-t border-stone-100">
    <div class="max-w-3xl mx-auto sanctuary-comments">
      <?php comments_template(); ?>
    </div>
  </section>
  <?php endif; ?>

  <?php endwhile; endif; ?>

</main>

<?php
get_footer();
