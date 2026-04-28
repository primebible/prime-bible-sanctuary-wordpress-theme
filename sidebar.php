<?php
if (!defined('ABSPATH')) {
    exit;
}

if (!is_active_sidebar('sanctuary-sidebar')) {
    return;
}
?>

<aside class="sidebar space-y-8">
  <?php dynamic_sidebar('sanctuary-sidebar'); ?>
</aside>
