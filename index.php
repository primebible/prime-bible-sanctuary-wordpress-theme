<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="main-content" class="py-16 px-6">
  <div class="max-w-3xl mx-auto">
    <?php
    if (have_posts()) {
        while (have_posts()) {
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('prose max-w-none'); ?>>
              <?php
              the_title('<h1 class="font-serif text-3xl mb-4">', '</h1>');
              the_content();
              ?>
            </article>
            <?php
        }
    } else {
        echo '<p>No content found.</p>';
    }
    ?>
  </div>
</main>

<?php
get_footer();
