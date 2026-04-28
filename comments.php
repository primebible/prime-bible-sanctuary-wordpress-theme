<?php
if (!defined('ABSPATH')) {
    exit;
}

if (post_password_required()) {
    return;
}
?>

<div id="comments" class="sanctuary-comments">

  <?php if (have_comments()) : ?>
    <h2 class="font-serif text-2xl text-stone-900 mb-8">
      <?php
      $comment_count = get_comments_number();
      printf(
          esc_html(_n('%d Comment', '%d Comments', $comment_count, 'sanctuary-church')),
          (int) $comment_count
      );
      ?>
    </h2>

    <ol class="space-y-8 list-none p-0 m-0">
      <?php
      wp_list_comments(
          array(
              'style'       => 'ol',
              'short_ping'  => true,
              'avatar_size' => 48,
              'callback'    => 'sanctuary_church_comment_callback',
          )
      );
      ?>
    </ol>

    <?php if (get_comment_pages_count() > 1 && get_option('page_comments')) : ?>
      <nav class="flex justify-between mt-8 pt-8 border-t border-stone-200 text-sm">
        <div class="text-stone-600 hover:text-orange-600 transition-colors">
          <?php previous_comments_link(esc_html__('Older comments', 'sanctuary-church')); ?>
        </div>
        <div class="text-stone-600 hover:text-orange-600 transition-colors">
          <?php next_comments_link(esc_html__('Newer comments', 'sanctuary-church')); ?>
        </div>
      </nav>
    <?php endif; ?>

  <?php endif; ?>

  <?php if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) : ?>
    <p class="text-stone-500 text-sm italic bg-stone-100 px-6 py-4 rounded-xl">
      <?php esc_html_e('Comments are closed.', 'sanctuary-church'); ?>
    </p>
  <?php endif; ?>

  <?php
  comment_form(
      array(
          'class_form'         => 'space-y-6 mt-12 pt-12 border-t border-stone-200',
          'title_reply_before' => '<h3 class="font-serif text-2xl text-stone-900 mb-6">',
          'title_reply_after'  => '</h3>',
          'title_reply'        => esc_html__('Leave a Reply', 'sanctuary-church'),
          'comment_notes_before' => '<p class="text-sm text-stone-500 mb-4">' . esc_html__('Your email address will not be published.', 'sanctuary-church') . '</p>',
          'label_submit'       => esc_html__('Post Comment', 'sanctuary-church'),
          'class_submit'       => 'bg-stone-900 hover:bg-stone-800 text-white px-8 py-3 rounded-full font-bold transition-colors cursor-pointer',
          'comment_field'      => '<div class="mb-4"><label for="comment" class="block text-sm font-medium text-stone-700 mb-2">' . esc_html__('Comment', 'sanctuary-church') . '</label><textarea id="comment" name="comment" rows="5" required class="w-full bg-white border border-stone-200 rounded-xl p-4 text-sm outline-none focus:border-orange-500 transition-colors resize-y"></textarea></div>',
          'fields'             => array(
              'author' => '<div class="grid grid-cols-1 md:grid-cols-2 gap-4"><div><label for="author" class="block text-sm font-medium text-stone-700 mb-2">' . esc_html__('Name', 'sanctuary-church') . ' *</label><input id="author" name="author" type="text" required class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-sm outline-none focus:border-orange-500 transition-colors" /></div>',
              'email'  => '<div><label for="email" class="block text-sm font-medium text-stone-700 mb-2">' . esc_html__('Email', 'sanctuary-church') . ' *</label><input id="email" name="email" type="email" required class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-sm outline-none focus:border-orange-500 transition-colors" /></div></div>',
              'url'    => '<div><label for="url" class="block text-sm font-medium text-stone-700 mb-2">' . esc_html__('Website', 'sanctuary-church') . '</label><input id="url" name="url" type="url" class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-sm outline-none focus:border-orange-500 transition-colors" /></div>',
          ),
      )
  );
  ?>

</div>
