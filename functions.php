<?php
if (!defined('ABSPATH')) {
    exit;
}

function sanctuary_church_theme_setup() {
    load_theme_textdomain('sanctuary-church', get_template_directory() . '/languages');

    add_theme_support('title-tag');
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 64,
            'width'       => 64,
            'flex-width'  => true,
            'flex-height' => true,
        )
    );
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');
    add_theme_support('editor-styles');
    add_editor_style('editor-style.css');

    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
            'navigation-widgets',
        )
    );

    add_theme_support(
        'custom-header',
        array(
            'default-image'      => '',
            'width'              => 1920,
            'height'             => 600,
            'flex-width'         => true,
            'flex-height'        => true,
            'header-text'        => false,
            'uploads'            => true,
            'video'              => false,
        )
    );

    add_theme_support(
        'custom-background',
        array(
            'default-color' => 'fafaf9',
            'default-image' => '',
        )
    );

    register_nav_menus(
        array(
            'primary'           => __('Primary Menu', 'sanctuary-church'),
            'footer_links'      => __('Footer Links', 'sanctuary-church'),
            'footer_ministries' => __('Footer Ministries', 'sanctuary-church'),
        )
    );
}
add_action('after_setup_theme', 'sanctuary_church_theme_setup');

function sanctuary_church_register_block_styles() {
    if (!function_exists('register_block_style')) {
        return;
    }

    register_block_style(
        'core/quote',
        array(
            'name'  => 'sanctuary-accent',
            'label' => __('Sanctuary Accent', 'sanctuary-church'),
        )
    );

    register_block_style(
        'core/button',
        array(
            'name'  => 'sanctuary-pill',
            'label' => __('Sanctuary Pill', 'sanctuary-church'),
        )
    );

    register_block_style(
        'core/group',
        array(
            'name'  => 'sanctuary-card',
            'label' => __('Sanctuary Card', 'sanctuary-church'),
        )
    );
}
add_action('init', 'sanctuary_church_register_block_styles');

function sanctuary_church_enqueue_assets() {
    // Main stylesheet (also holds theme header)
    wp_enqueue_style(
        'sanctuary-style',
        get_stylesheet_uri(),
        array(),
        '1.0.0'
    );

    // Tailwind CDN (used for all utility classes from your React code)
    wp_enqueue_script(
        'sanctuary-tailwind',
        'https://cdn.tailwindcss.com',
        array(),
        null,
        false
    );

    // Lucide icon library via CDN (vanilla JS)
    wp_enqueue_script(
        'sanctuary-lucide',
        'https://unpkg.com/lucide@latest',
        array(),
        null,
        true
    );

    // Main JS for scroll behavior, mobile menu, countdown, and lucide init
    wp_enqueue_script(
        'sanctuary-main',
        get_template_directory_uri() . '/js/main.js',
        array('sanctuary-lucide'),
        '1.0.0',
        true
    );

    wp_localize_script(
        'sanctuary-main',
        'SanctuaryChurch',
        array(
            'nextService' => sanctuary_church_get_next_service_config(),
        )
    );

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'sanctuary_church_enqueue_assets');
// Enqueue Tailwind CSS for the block editor
function sanctuary_church_enqueue_editor_assets() {
    // Enqueue Tailwind CDN for the block editor
    wp_enqueue_script(
        'sanctuary-tailwind-editor',
        'https://cdn.tailwindcss.com',
        array(),
        null,
        false
    );
}
add_action('enqueue_block_editor_assets', 'sanctuary_church_enqueue_editor_assets');

function sanctuary_church_sanitize_weekday($value) {
    return min(6, max(0, absint($value)));
}

function sanctuary_church_sanitize_hour($value) {
    return min(23, max(0, absint($value)));
}

function sanctuary_church_sanitize_minute($value) {
    return min(59, max(0, absint($value)));
}

function sanctuary_church_get_template_page($template) {
    $pages = get_posts(
        array(
            'post_type'              => 'page',
            'meta_key'               => '_wp_page_template',
            'meta_value'             => $template,
            'posts_per_page'         => 1,
            'post_status'            => 'publish',
            'no_found_rows'          => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        )
    );

    return !empty($pages) ? $pages[0] : null;
}

function sanctuary_church_get_template_page_url($template, $fallback = '') {
    $page = sanctuary_church_get_template_page($template);
    if ($page instanceof WP_Post) {
        return get_permalink($page->ID);
    }

    return $fallback ?: home_url('/');
}

function sanctuary_church_get_plan_visit_url() {
    return sanctuary_church_get_template_page_url('page-plan-visit.php', home_url('/plan-visit/'));
}

function sanctuary_church_get_sermons_url() {
    return sanctuary_church_get_template_page_url('page-sermons-media.php', home_url('/sermons-media/'));
}

function sanctuary_church_get_header_cta_url() {
    $custom_url = get_theme_mod('sanctuary_church_header_cta_url', '');

    // Return the raw URL — templates wrap output with esc_url(). Escaping here
    // would double-encode entities in any URL that survives both passes.
    return $custom_url ? $custom_url : sanctuary_church_get_plan_visit_url();
}

function sanctuary_church_get_next_service_config() {
    return array(
        'weekday'  => sanctuary_church_sanitize_weekday(get_theme_mod('sanctuary_church_countdown_weekday', 0)),
        'hour'     => sanctuary_church_sanitize_hour(get_theme_mod('sanctuary_church_countdown_hour', 10)),
        'minute'   => sanctuary_church_sanitize_minute(get_theme_mod('sanctuary_church_countdown_minute', 0)),
        'timeZone' => wp_timezone_string(),
    );
}

function sanctuary_church_get_starter_content_for_template($template) {
    switch ($template) {
        case 'page-explore.php':
            return sanctuary_church_pattern_explore();
        case 'page-ministries.php':
            return sanctuary_church_pattern_ministries();
        case 'page-plan-visit.php':
            return sanctuary_church_pattern_plan_visit();
        case 'page-sermons-media.php':
            return sanctuary_church_pattern_sermons();
        case 'page-events.php':
            return sanctuary_church_pattern_events();
        default:
            return '';
    }
}

function sanctuary_church_ensure_demo_page($title, $slug, $template) {
    $starter_content = sanctuary_church_get_starter_content_for_template($template);

    $existing = get_posts(
        array(
            'post_type'      => 'page',
            'meta_key'       => '_wp_page_template',
            'meta_value'     => $template,
            'posts_per_page' => 1,
            'post_status'    => 'any',
        )
    );

    if (!empty($existing)) {
        if ('' === trim($existing[0]->post_content) && $starter_content) {
            wp_update_post(
                array(
                    'ID'           => $existing[0]->ID,
                    'post_content' => $starter_content,
                )
            );
        }

        return $existing[0]->ID;
    }

    $existing_by_slug = get_page_by_path($slug);
    if ($existing_by_slug instanceof WP_Post) {
        update_post_meta($existing_by_slug->ID, '_wp_page_template', $template);
        if ('' === trim($existing_by_slug->post_content) && $starter_content) {
            wp_update_post(
                array(
                    'ID'           => $existing_by_slug->ID,
                    'post_content' => $starter_content,
                )
            );
        }

        return $existing_by_slug->ID;
    }

    $page_id = wp_insert_post(
        array(
            'post_title'   => $title,
            'post_name'    => $slug,
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_content' => $starter_content,
        )
    );

    if (is_wp_error($page_id) || !$page_id) {
        return 0;
    }

    update_post_meta($page_id, '_wp_page_template', $template);

    return $page_id;
}

function sanctuary_church_create_default_menu() {
    if (!function_exists('wp_get_nav_menu_items')) {
        return;
    }

    $locations = (array) get_theme_mod('nav_menu_locations', array());
    if (isset($locations['primary']) && $locations['primary']) {
        return;
    }

    $menu_name     = __('Sanctuary Primary', 'sanctuary-church');
    $existing_menu = wp_get_nav_menu_object($menu_name);
    if ($existing_menu) {
        $menu_id = $existing_menu->term_id;
    } else {
        $menu_id = wp_create_nav_menu($menu_name);
        if (is_wp_error($menu_id) || !$menu_id) {
            return;
        }
    }

    // Home
    wp_update_nav_menu_item(
        $menu_id,
        0,
        array(
            'menu-item-title'  => __('Home', 'sanctuary-church'),
            'menu-item-url'    => home_url('/'),
            'menu-item-status' => 'publish',
            'menu-item-type'   => 'custom',
        )
    );

    $explore_id    = sanctuary_church_ensure_demo_page(__('Explore', 'sanctuary-church'), 'explore', 'page-explore.php');
    $ministries_id = sanctuary_church_ensure_demo_page(__('Ministries', 'sanctuary-church'), 'ministries', 'page-ministries.php');
    $sermons_id    = sanctuary_church_ensure_demo_page(__('Sermons & Media', 'sanctuary-church'), 'sermons-media', 'page-sermons-media.php');
    $events_id     = sanctuary_church_ensure_demo_page(__('Events', 'sanctuary-church'), 'events', 'page-events.php');
    sanctuary_church_ensure_demo_page(__('Plan Your Visit', 'sanctuary-church'), 'plan-visit', 'page-plan-visit.php');

    if ($explore_id) {
        wp_update_nav_menu_item(
            $menu_id,
            0,
            array(
                'menu-item-title'     => get_the_title($explore_id),
                'menu-item-object-id' => $explore_id,
                'menu-item-object'    => 'page',
                'menu-item-type'      => 'post_type',
                'menu-item-status'    => 'publish',
            )
        );
    }

    if ($ministries_id) {
        wp_update_nav_menu_item(
            $menu_id,
            0,
            array(
                'menu-item-title'     => get_the_title($ministries_id),
                'menu-item-object-id' => $ministries_id,
                'menu-item-object'    => 'page',
                'menu-item-type'      => 'post_type',
                'menu-item-status'    => 'publish',
            )
        );
    }

    if ($sermons_id) {
        wp_update_nav_menu_item(
            $menu_id,
            0,
            array(
                'menu-item-title'     => __('Sermons', 'sanctuary-church'),
                'menu-item-object-id' => $sermons_id,
                'menu-item-object'    => 'page',
                'menu-item-type'      => 'post_type',
                'menu-item-status'    => 'publish',
            )
        );
    }

    // Events: prefer events page, otherwise link to front-page #events section
    if ($events_id) {
        wp_update_nav_menu_item(
            $menu_id,
            0,
            array(
                'menu-item-title'     => get_the_title($events_id),
                'menu-item-object-id' => $events_id,
                'menu-item-object'    => 'page',
                'menu-item-type'      => 'post_type',
                'menu-item-status'    => 'publish',
            )
        );
    } else {
        wp_update_nav_menu_item(
            $menu_id,
            0,
            array(
                'menu-item-title'  => __('Events', 'sanctuary-church'),
                'menu-item-url'    => home_url('/#events'),
                'menu-item-status' => 'publish',
                'menu-item-type'   => 'custom',
            )
        );
    }

    $locations['primary'] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
}
add_action('after_switch_theme', 'sanctuary_church_create_default_menu');
add_action('after_setup_theme', 'sanctuary_church_create_default_menu');

function sanctuary_church_ensure_starter_pages() {
    sanctuary_church_ensure_demo_page(__('Explore', 'sanctuary-church'), 'explore', 'page-explore.php');
    sanctuary_church_ensure_demo_page(__('Ministries', 'sanctuary-church'), 'ministries', 'page-ministries.php');
    sanctuary_church_ensure_demo_page(__('Sermons & Media', 'sanctuary-church'), 'sermons-media', 'page-sermons-media.php');
    sanctuary_church_ensure_demo_page(__('Events', 'sanctuary-church'), 'events', 'page-events.php');
    sanctuary_church_ensure_demo_page(__('Plan Your Visit', 'sanctuary-church'), 'plan-visit', 'page-plan-visit.php');
}
add_action('after_switch_theme', 'sanctuary_church_ensure_starter_pages');

function sanctuary_church_get_home_demo_content() {
    $content = <<<'HTML'
<!-- wp:cover {"url":"https://images.unsplash.com/photo-1438232992991-995b7058bbb3?q=80&w=2673&auto=format&fit=crop","dimRatio":65,"minHeight":700,"minHeightUnit":"px","align":"full","className":"relative h-screen min-h-[700px] flex items-center justify-center overflow-hidden"} -->
<div class="wp-block-cover alignfull relative h-screen min-h-[700px] flex items-center justify-center overflow-hidden"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-65 has-black-background-color"></span><img class="wp-block-cover__image-background" alt="Worship Background" src="https://images.unsplash.com/photo-1438232992991-995b7058bbb3?q=80&w=2673&auto=format&fit=crop" data-object-fit="cover" /><div class="wp-block-cover__inner-container">
<!-- wp:group {"layout":{"type":"constrained"},"className":"relative z-10 text-center px-4 max-w-5xl mx-auto mt-16"} -->
<div class="wp-block-group relative z-10 text-center px-4 max-w-5xl mx-auto mt-16"><!-- wp:paragraph {"className":"text-orange-200 font-medium tracking-[0.2em] uppercase mb-6"} -->
<p class="text-orange-200 font-medium tracking-[0.2em] uppercase mb-6">Welcome Home</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":1,"className":"font-serif text-5xl md:text-7xl lg:text-8xl font-bold text-white mb-8 leading-tight shadow-sm"} -->
<h1 class="wp-block-heading has-text-align-center font-serif text-5xl md:text-7xl lg:text-8xl font-bold text-white mb-8 leading-tight shadow-sm">Belong. Believe.<br /><span class="italic font-light text-orange-100">Become.</span></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"text-stone-200 text-lg md:text-xl max-w-2xl mx-auto mb-10 leading-relaxed font-light"} -->
<p class="text-stone-200 text-lg md:text-xl max-w-2xl mx-auto mb-10 leading-relaxed font-light">A community dedicated to loving God and loving people. Join us as we walk this journey of faith together in the heart of the city.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"className":"flex flex-col md:flex-row gap-4 justify-center items-center"} -->
<div class="wp-block-buttons flex flex-col md:flex-row gap-4 justify-center items-center"><!-- wp:button {"className":"bg-white text-stone-900 px-8 py-3.5 rounded-full font-semibold hover:bg-orange-50 transition-colors min-w-[180px]"} -->
<div class="wp-block-button"><a href="{{sermons_url}}" class="wp-block-button__link has-text-color has-background bg-white text-stone-900 px-8 py-3.5 rounded-full font-semibold hover:bg-orange-50 transition-colors min-w-[180px]">Watch Live</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"border border-white/30 text-white hover:bg-white/10 px-8 py-3.5 rounded-full font-semibold backdrop-blur-sm transition-colors min-w-[180px]"} -->
<div class="wp-block-button"><a href="{{plan_visit_url}}#visit-form" class="wp-block-button__link has-text-color border border-white/30 text-white hover:bg-white/10 px-8 py-3.5 rounded-full font-semibold backdrop-blur-sm transition-colors min-w-[180px]">Service Times</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"absolute bottom-0 left-0 w-full border-t border-white/10 bg-stone-900/40 backdrop-blur-md hidden md:block","layout":{"type":"default"}} -->
<div class="wp-block-group absolute bottom-0 left-0 w-full border-t border-white/10 bg-stone-900/40 backdrop-blur-md hidden md:block"><!-- wp:columns {"className":"max-w-7xl mx-auto py-6 px-6 text-white"} -->
<div class="wp-block-columns max-w-7xl mx-auto py-6 px-6 text-white"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"flex items-center gap-4"} -->
<div class="wp-block-group flex items-center gap-4"><p class="m-0"><i data-lucide="map-pin" class="text-orange-400" size="20"></i></p><div><p class="text-xs text-stone-300 uppercase tracking-wider m-0">Location</p><p class="font-medium m-0">1024 Grace Ave, Metro City</p></div></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"flex items-center gap-4"} -->
<div class="wp-block-group flex items-center gap-4"><p class="m-0"><i data-lucide="clock" class="text-orange-400" size="20"></i></p><div><p class="text-xs text-stone-300 uppercase tracking-wider m-0">Service Times</p><p class="font-medium m-0">Sundays at 9:00 AM &amp; 11:00 AM</p></div></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"flex items-center gap-6 bg-stone-800/50 px-6 py-2 rounded-full border border-white/5"} -->
<div class="wp-block-group flex items-center gap-6 bg-stone-800/50 px-6 py-2 rounded-full border border-white/5"><span class="text-xs text-stone-300 uppercase tracking-wider">Next Service In:</span><div class="font-mono text-orange-400 font-bold"><span>0</span>d <span>0</span>h <span>0</span>m</div></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
<!-- wp:group {"tagName":"section","className":"py-24 px-6 bg-white","anchor":"about"} -->
<section id="about" class="py-24 px-6 bg-white"><!-- wp:columns {"className":"max-w-7xl mx-auto gap-16 items-center"} -->
<div class="wp-block-columns max-w-7xl mx-auto gap-16 items-center"><!-- wp:column {"width":"50%","className":"relative"} -->
<div class="wp-block-column relative"><!-- wp:html -->
<div class="absolute -top-4 -left-4 w-24 h-24 bg-orange-100 rounded-full mix-blend-multiply filter blur-xl opacity-70"></div>
<!-- /wp:html -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"rounded-2xl shadow-2xl w-full object-cover relative z-10 aspect-[4/3]"} -->
<figure class="wp-block-image size-full rounded-2xl shadow-2xl w-full object-cover relative z-10 aspect-[4/3]"><img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?q=80&w=2070&auto=format&fit=crop" alt="Community gathering" /></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"absolute -bottom-6 -right-6 bg-white p-6 rounded-xl shadow-xl z-20 max-w-xs hidden lg:block border border-stone-100"} -->
<div class="wp-block-group absolute -bottom-6 -right-6 bg-white p-6 rounded-xl shadow-xl z-20 max-w-xs hidden lg:block border border-stone-100"><p class="font-serif text-xl italic text-stone-800 mb-2">"Come as you are, leave changed."</p><p class="text-xs text-stone-500 font-bold tracking-wider uppercase">- Pastor John Doe</p></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column"><!-- wp:group {"className":"space-y-8"} -->
<div class="wp-block-group space-y-8"><div><p class="text-orange-500 font-bold uppercase tracking-widest text-sm mb-2">Who We Are</p><h2 class="font-serif text-4xl md:text-5xl text-stone-900 mb-6 leading-tight">We exist to connect people to <span class="italic text-stone-500">purpose.</span></h2></div><p class="text-stone-600 text-lg leading-relaxed">At Sanctuary, we believe church is not just a building you walk into, but a family you belong to. Whether you have been following Jesus for years or you are just curious about faith, there is a place for you here.</p><!-- wp:columns {"className":"pt-4"} -->
<div class="wp-block-columns pt-4"><!-- wp:column -->
<div class="wp-block-column"><div class="bg-stone-50 p-4 rounded-lg border border-stone-100"><p class="m-0"><i data-lucide="heart" class="text-orange-400 mb-3" size="24"></i></p><h4 class="font-bold text-stone-800">Authentic Community</h4><p class="text-sm text-stone-500 mt-1">Real people, real life.</p></div></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><div class="bg-stone-50 p-4 rounded-lg border border-stone-100"><p class="m-0"><i data-lucide="play" class="text-orange-400 mb-3" size="24"></i></p><h4 class="font-bold text-stone-800">Relevant Teaching</h4><p class="text-sm text-stone-500 mt-1">Biblical truth for today.</p></div></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:paragraph {"className":"pt-4"} -->
<p class="pt-4"><a class="inline-flex items-center text-stone-900 font-semibold border-b-2 border-orange-400 hover:text-orange-500 transition-colors pb-1" href="{{explore_url}}">Learn more about our vision <i data-lucide="arrow-right" class="ml-2 w-4 h-4"></i></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"py-24 px-6 bg-stone-100","anchor":"ministries"} -->
<section id="ministries" class="py-24 px-6 bg-stone-100"><div class="text-center mb-16 max-w-3xl mx-auto"><h2 class="font-serif text-4xl text-stone-900 mb-4">Connect &amp; Grow</h2><p class="text-stone-600">Life is better together. Find a group or ministry where you can grow in your faith and build lasting relationships.</p></div><!-- wp:columns {"className":"max-w-7xl mx-auto gap-8"} -->
<div class="wp-block-columns max-w-7xl mx-auto gap-8"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"url":"https://images.unsplash.com/photo-1485546246426-74dc88dec4d9?q=80&w=2069&auto=format&fit=crop","dimRatio":30,"minHeight":384,"minHeightUnit":"px","className":"group relative overflow-hidden rounded-2xl h-96 cursor-pointer shadow-lg"} -->
<div class="wp-block-cover group relative overflow-hidden rounded-2xl h-96 cursor-pointer shadow-lg"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-30 has-black-background-color"></span><img class="wp-block-cover__image-background" alt="Sanctuary Kids" src="https://images.unsplash.com/photo-1485546246426-74dc88dec4d9?q=80&w=2069&auto=format&fit=crop" data-object-fit="cover" /><div class="wp-block-cover__inner-container"><div class="absolute bottom-0 left-0 w-full p-8 z-20 bg-gradient-to-t from-stone-900/90 to-transparent"><h3 class="text-white font-serif text-2xl mb-2">Sanctuary Kids</h3><p class="text-stone-300 text-sm mb-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform translate-y-2 group-hover:translate-y-0">Safe, fun, and Jesus-centered environment for ages 0-11.</p><div class="flex items-center text-white text-sm font-bold tracking-wide uppercase group-hover:text-orange-300 transition-colors">Explore <i data-lucide="chevron-right" class="ml-1 w-4 h-4"></i></div></div></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"url":"https://images.unsplash.com/photo-1523580494863-6f3031224c94?q=80&w=2070&auto=format&fit=crop","dimRatio":30,"minHeight":384,"minHeightUnit":"px","className":"group relative overflow-hidden rounded-2xl h-96 cursor-pointer shadow-lg"} -->
<div class="wp-block-cover group relative overflow-hidden rounded-2xl h-96 cursor-pointer shadow-lg"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-30 has-black-background-color"></span><img class="wp-block-cover__image-background" alt="Youth Culture" src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?q=80&w=2070&auto=format&fit=crop" data-object-fit="cover" /><div class="wp-block-cover__inner-container"><div class="absolute bottom-0 left-0 w-full p-8 z-20 bg-gradient-to-t from-stone-900/90 to-transparent"><h3 class="text-white font-serif text-2xl mb-2">Youth Culture</h3><p class="text-stone-300 text-sm mb-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform translate-y-2 group-hover:translate-y-0">Middle and High school students meeting Wednesdays at 7pm.</p><div class="flex items-center text-white text-sm font-bold tracking-wide uppercase group-hover:text-orange-300 transition-colors">Explore <i data-lucide="chevron-right" class="ml-1 w-4 h-4"></i></div></div></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"url":"https://images.unsplash.com/photo-1593113598332-cd288d649433?q=80&w=2070&auto=format&fit=crop","dimRatio":30,"minHeight":384,"minHeightUnit":"px","className":"group relative overflow-hidden rounded-2xl h-96 cursor-pointer shadow-lg"} -->
<div class="wp-block-cover group relative overflow-hidden rounded-2xl h-96 cursor-pointer shadow-lg"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-30 has-black-background-color"></span><img class="wp-block-cover__image-background" alt="Outreach" src="https://images.unsplash.com/photo-1593113598332-cd288d649433?q=80&w=2070&auto=format&fit=crop" data-object-fit="cover" /><div class="wp-block-cover__inner-container"><div class="absolute bottom-0 left-0 w-full p-8 z-20 bg-gradient-to-t from-stone-900/90 to-transparent"><h3 class="text-white font-serif text-2xl mb-2">Outreach</h3><p class="text-stone-300 text-sm mb-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform translate-y-2 group-hover:translate-y-0">Serving our city and partnering with global missions.</p><div class="flex items-center text-white text-sm font-bold tracking-wide uppercase group-hover:text-orange-300 transition-colors">Explore <i data-lucide="chevron-right" class="ml-1 w-4 h-4"></i></div></div></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"py-24 px-6 bg-stone-900 text-white relative overflow-hidden","anchor":"sermons"} -->
<section id="sermons" class="py-24 px-6 bg-stone-900 text-white relative overflow-hidden"><div class="absolute top-0 right-0 w-1/2 h-full bg-stone-800/20 skew-x-12 transform translate-x-32"></div><div class="max-w-7xl mx-auto relative z-10"><div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6"><div><p class="text-orange-500 font-bold uppercase tracking-widest text-sm mb-2">Latest Messages</p><h2 class="font-serif text-4xl md:text-5xl mb-2">Watch &amp; Listen</h2></div><a class="text-white border border-stone-600 px-6 py-2 rounded-full hover:bg-white hover:text-stone-900 transition-all inline-flex items-center" href="{{sermons_url}}">View Sermon Archive</a></div><!-- wp:columns {"className":"gap-12"} -->
<div class="wp-block-columns gap-12"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"url":"https://images.unsplash.com/photo-1478147427282-58a87a120781?q=80&w=2070&auto=format&fit=crop","dimRatio":50,"minHeight":360,"minHeightUnit":"px","className":"relative rounded-2xl overflow-hidden shadow-2xl border border-white/10"} -->
<div class="wp-block-cover relative rounded-2xl overflow-hidden shadow-2xl border border-white/10"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-50 has-black-background-color"></span><img class="wp-block-cover__image-background" alt="Sermon Thumbnail" src="https://images.unsplash.com/photo-1478147427282-58a87a120781?q=80&w=2070&auto=format&fit=crop" data-object-fit="cover" /><div class="wp-block-cover__inner-container"><div class="flex items-center justify-center"><div class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center pl-1"><i data-lucide="play" class="text-white w-6 h-6"></i></div></div></div></div>
<!-- /wp:cover -->

<!-- wp:group {"className":"mt-6 space-y-2"} -->
<div class="wp-block-group mt-6 space-y-2"><p class="flex items-center gap-3 text-orange-400 text-sm font-medium"><i data-lucide="calendar" class="w-4 h-4"></i><span>Nov 19, 2023</span></p><h3 class="text-3xl font-serif font-medium">The Art of Waiting</h3><p class="text-stone-400">Pastor Michael Ross • Series: Advent</p></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"space-y-4"} -->
<div class="wp-block-group space-y-4"><!-- wp:group {"className":"flex gap-6 items-center group p-4 rounded-xl hover:bg-white/5 transition-colors"} -->
<div class="wp-block-group flex gap-6 items-center group p-4 rounded-xl hover:bg-white/5 transition-colors"><div class="w-32 h-20 rounded-lg overflow-hidden flex-shrink-0 relative"><img src="https://images.unsplash.com/photo-1438232992991-995b7058bbb3?q=80&w=400&auto=format&fit=crop" alt="Walking in Grace Part 1" class="w-full h-full object-cover" /><div class="absolute inset-0 bg-black/20 flex items-center justify-center"><i data-lucide="play" class="opacity-0 group-hover:opacity-100 transition-opacity w-4 h-4 text-white"></i></div></div><div><h4 class="font-serif text-xl mb-1 group-hover:text-orange-300 transition-colors">Walking in Grace Part 1</h4><p class="text-sm text-stone-500">Pastor Michael Ross</p></div></div>
<!-- /wp:group -->

<!-- wp:group {"className":"flex gap-6 items-center group p-4 rounded-xl hover:bg-white/5 transition-colors"} -->
<div class="wp-block-group flex gap-6 items-center group p-4 rounded-xl hover:bg-white/5 transition-colors"><div class="w-32 h-20 rounded-lg overflow-hidden flex-shrink-0 relative"><img src="https://images.unsplash.com/photo-1438232992991-995b7058bbb3?q=80&w=400&auto=format&fit=crop&1" alt="Walking in Grace Part 2" class="w-full h-full object-cover" /><div class="absolute inset-0 bg-black/20 flex items-center justify-center"><i data-lucide="play" class="opacity-0 group-hover:opacity-100 transition-opacity w-4 h-4 text-white"></i></div></div><div><h4 class="font-serif text-xl mb-1 group-hover:text-orange-300 transition-colors">Walking in Grace Part 2</h4><p class="text-sm text-stone-500">Pastor Michael Ross</p></div></div>
<!-- /wp:group -->

<!-- wp:group {"className":"flex gap-6 items-center group p-4 rounded-xl hover:bg-white/5 transition-colors"} -->
<div class="wp-block-group flex gap-6 items-center group p-4 rounded-xl hover:bg-white/5 transition-colors"><div class="w-32 h-20 rounded-lg overflow-hidden flex-shrink-0 relative"><img src="https://images.unsplash.com/photo-1438232992991-995b7058bbb3?q=80&w=400&auto=format&fit=crop&2" alt="Walking in Grace Part 3" class="w-full h-full object-cover" /><div class="absolute inset-0 bg-black/20 flex items-center justify-center"><i data-lucide="play" class="opacity-0 group-hover:opacity-100 transition-opacity w-4 h-4 text-white"></i></div></div><div><h4 class="font-serif text-xl mb-1 group-hover:text-orange-300 transition-colors">Walking in Grace Part 3</h4><p class="text-sm text-stone-500">Pastor Michael Ross</p></div></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"py-24 px-6 bg-orange-50"} -->
<section class="py-24 px-6 bg-orange-50"><div class="max-w-4xl mx-auto text-center"><p><i data-lucide="heart" class="text-orange-500 mx-auto mb-6 w-12 h-12"></i></p><h2 class="font-serif text-4xl md:text-5xl text-stone-900 mb-6">Generosity Changes Lives</h2><p class="text-stone-600 text-lg mb-10">Your giving helps us continue our mission of reaching people with the life-giving message of Jesus.</p><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"className":"flex flex-col sm:flex-row justify-center gap-4"} -->
<div class="wp-block-buttons flex flex-col sm:flex-row justify-center gap-4"><!-- wp:button {"className":"bg-stone-900 text-white px-10 py-4 rounded-full font-bold shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all"} -->
<div class="wp-block-button"><a href="{{give_url}}" class="wp-block-button__link has-text-color has-background bg-stone-900 text-white px-10 py-4 rounded-full font-bold shadow-lg hover:shadow-xl hover:-translate-y-1 transition-all">Give Online</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"bg-white text-stone-900 border border-stone-200 px-10 py-4 rounded-full font-bold shadow-sm hover:shadow-md hover:-translate-y-1 transition-all"} -->
<div class="wp-block-button"><a href="{{give_url}}" class="wp-block-button__link has-text-color has-background bg-white text-stone-900 border border-stone-200 px-10 py-4 rounded-full font-bold shadow-sm hover:shadow-md hover:-translate-y-1 transition-all">Ways to Give</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"py-16 px-6 bg-white","anchor":"events"} -->
<section id="events" class="py-16 px-6 bg-white"><div class="max-w-5xl mx-auto text-center"><h2 class="font-serif text-3xl md:text-4xl text-stone-900 mb-4">Upcoming Events</h2><p class="text-stone-600">Use this space to highlight upcoming events, special services, or conferences. You can replace this section with dynamic content later.</p></div></section>
<!-- /wp:group -->
HTML;

    return strtr(
        $content,
        array(
            '{{explore_url}}'    => esc_url(home_url('/explore/')),
            '{{give_url}}'       => esc_url(home_url('/give/')),
            '{{plan_visit_url}}' => esc_url(home_url('/plan-visit/')),
            '{{sermons_url}}'    => esc_url(home_url('/sermons-media/')),
        )
    );
}

// Block patterns, custom meta, and per-template starter content
require_once get_template_directory() . '/inc/block-patterns.php';

function sanctuary_church_ensure_home_demo_page() {
    // Do not override an existing static front page configuration.
    if (get_option('show_on_front') === 'page' && get_option('page_on_front')) {
        return;
    }

    $home_page = get_page_by_path('home');

    if ($home_page instanceof WP_Post) {
        $home_page_id      = $home_page->ID;
        $existing_content  = $home_page->post_content;
        $trimmed_content   = trim($existing_content);
        $contains_blocks   = strpos($existing_content, '<!-- wp:') !== false;
        $looks_legacy_demo = strpos($existing_content, '<header class="relative h-screen') !== false;

        if ($home_page->post_status !== 'publish') {
            wp_update_post(
                array(
                    'ID'          => $home_page_id,
                    'post_status' => 'publish',
                )
            );
        }

        if ('' === $trimmed_content || (!$contains_blocks && $looks_legacy_demo)) {
            wp_update_post(
                array(
                    'ID'           => $home_page_id,
                    'post_content' => sanctuary_church_get_home_demo_content(),
                )
            );
        }
    } else {
        $home_page_id = wp_insert_post(
            array(
                'post_title'   => __('Home', 'sanctuary-church'),
                'post_name'    => 'home',
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_content' => sanctuary_church_get_home_demo_content(),
            )
        );

        if (is_wp_error($home_page_id) || !$home_page_id) {
            return;
        }
    }

    update_option('show_on_front', 'page');
    update_option('page_on_front', $home_page_id);
}
add_action('after_setup_theme', 'sanctuary_church_ensure_home_demo_page');

/* ---------- Reading Time Helper ---------- */

function sanctuary_church_reading_time() {
    $content = get_post_field('post_content', get_the_ID());
    $word_count = str_word_count(wp_strip_all_tags($content));
    $minutes = max(1, ceil($word_count / 250));
    return $minutes;
}

/* ---------- Comment Callback ---------- */

function sanctuary_church_comment_callback($comment, $args, $depth) {
    $tag = ('div' === $args['style']) ? 'div' : 'li';
    ?>
    <<?php echo $tag; ?> id="comment-<?php comment_ID(); ?>" <?php comment_class('bg-white border border-stone-200 rounded-xl p-6'); ?>>
        <div class="flex gap-4">
            <div class="flex-shrink-0">
                <?php echo get_avatar($comment, 48, '', '', array('class' => 'rounded-full')); ?>
            </div>
            <div class="flex-grow">
                <div class="flex items-center gap-2 mb-2">
                    <span class="font-bold text-stone-900 text-sm"><?php echo esc_html(get_comment_author()); ?></span>
                    <span class="text-xs text-stone-400">
                        <?php
                        printf(
                            /* translators: 1: comment date, 2: comment time */
                            esc_html__('%1$s at %2$s', 'sanctuary-church'),
                            esc_html(get_comment_date()),
                            esc_html(get_comment_time())
                        );
                        ?>
                    </span>
                </div>
                <?php if ('0' == $comment->comment_approved) : ?>
                    <p class="text-orange-600 text-sm italic mb-2"><?php esc_html_e('Your comment is awaiting moderation.', 'sanctuary-church'); ?></p>
                <?php endif; ?>
                <div class="text-stone-600 text-sm leading-relaxed">
                    <?php comment_text(); ?>
                </div>
                <div class="mt-3">
                    <?php
                    comment_reply_link(
                        array_merge(
                            $args,
                            array(
                                'depth'     => $depth,
                                'max_depth' => $args['max_depth'],
                                'before'    => '<span class="text-xs font-bold text-stone-500 hover:text-orange-600 transition-colors">',
                                'after'     => '</span>',
                            )
                        )
                    );
                    ?>
                </div>
            </div>
        </div>
    <?php
}

/* ---------- Widget Area ---------- */

function sanctuary_church_widgets_init() {
    register_sidebar(
        array(
            'name'          => __('Sidebar', 'sanctuary-church'),
            'id'            => 'sanctuary-sidebar',
            'description'   => __('Widgets displayed in the sidebar.', 'sanctuary-church'),
            'before_widget' => '<div class="bg-white border border-stone-200 rounded-xl p-6 mb-6">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="font-serif text-lg text-stone-900 mb-4">',
            'after_title'   => '</h3>',
        )
    );
}
add_action('widgets_init', 'sanctuary_church_widgets_init');

/* ---------- Customizer ---------- */

function sanctuary_church_customize_register($wp_customize) {

    // -------------------------------------------------------
    // Panel: Church Information
    // -------------------------------------------------------
    $wp_customize->add_panel('sanctuary_church_panel', array(
        'title'       => __('Sanctuary Church Settings', 'sanctuary-church'),
        'description' => __('Manage your church\'s contact details, social media links, and footer content. Changes appear live in the preview on the right.', 'sanctuary-church'),
        'priority'    => 30,
    ));

    // Section: Church Info
    $wp_customize->add_section('sanctuary_church_info', array(
        'title'       => __('Church Information', 'sanctuary-church'),
        'description' => __('This information is shown in the site footer and on various pages. Keep it accurate so first-time visitors can find you.', 'sanctuary-church'),
        'panel'       => 'sanctuary_church_panel',
        'priority'    => 10,
    ));

    $wp_customize->add_setting('sanctuary_church_service_times', array(
        'default'           => 'Sundays at 9:00 AM & 11:00 AM',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('sanctuary_church_service_times', array(
        'label'       => __('Service Times', 'sanctuary-church'),
        'description' => __('e.g. "Sundays at 9:00 AM & 11:00 AM" — shown in the Plan Your Visit page and footer.', 'sanctuary-church'),
        'section'     => 'sanctuary_church_info',
        'type'        => 'text',
        'priority'    => 10,
    ));

    $wp_customize->add_setting('sanctuary_church_address', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sanctuary_church_address', array(
        'label'       => __('Church Address', 'sanctuary-church'),
        'description' => __('Your full street address. Shown in the footer with a map pin icon.', 'sanctuary-church'),
        'section'     => 'sanctuary_church_info',
        'type'        => 'text',
        'priority'    => 20,
    ));

    $wp_customize->add_setting('sanctuary_church_phone', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sanctuary_church_phone', array(
        'label'       => __('Phone Number', 'sanctuary-church'),
        'description' => __('e.g. (555) 123-4567 — shown in the footer and is clickable on mobile phones.', 'sanctuary-church'),
        'section'     => 'sanctuary_church_info',
        'type'        => 'text',
        'priority'    => 30,
    ));

    $wp_customize->add_setting('sanctuary_church_email', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('sanctuary_church_email', array(
        'label'       => __('Contact Email', 'sanctuary-church'),
        'description' => __('Visitor form submissions will be emailed to the WordPress admin address (set under Settings → General). Enter a different address here to override it.', 'sanctuary-church'),
        'section'     => 'sanctuary_church_info',
        'type'        => 'email',
        'priority'    => 40,
    ));

    $wp_customize->add_setting('sanctuary_church_countdown_weekday', array(
        'default'           => 0,
        'sanitize_callback' => 'sanctuary_church_sanitize_weekday',
    ));
    $wp_customize->add_control('sanctuary_church_countdown_weekday', array(
        'label'       => __('Countdown Service Day', 'sanctuary-church'),
        'description' => __('Controls the "Next Service In" countdown on the homepage.', 'sanctuary-church'),
        'section'     => 'sanctuary_church_info',
        'type'        => 'select',
        'choices'     => array(
            0 => __('Sunday', 'sanctuary-church'),
            1 => __('Monday', 'sanctuary-church'),
            2 => __('Tuesday', 'sanctuary-church'),
            3 => __('Wednesday', 'sanctuary-church'),
            4 => __('Thursday', 'sanctuary-church'),
            5 => __('Friday', 'sanctuary-church'),
            6 => __('Saturday', 'sanctuary-church'),
        ),
        'priority'    => 50,
    ));

    $wp_customize->add_setting('sanctuary_church_countdown_hour', array(
        'default'           => 10,
        'sanitize_callback' => 'sanctuary_church_sanitize_hour',
    ));
    $wp_customize->add_control('sanctuary_church_countdown_hour', array(
        'label'       => __('Countdown Service Hour', 'sanctuary-church'),
        'description' => __('Use 24-hour time in the site timezone. Example: 10 for 10:00 AM, 18 for 6:00 PM.', 'sanctuary-church'),
        'section'     => 'sanctuary_church_info',
        'type'        => 'number',
        'input_attrs' => array(
            'min' => 0,
            'max' => 23,
        ),
        'priority'    => 60,
    ));

    $wp_customize->add_setting('sanctuary_church_countdown_minute', array(
        'default'           => 0,
        'sanitize_callback' => 'sanctuary_church_sanitize_minute',
    ));
    $wp_customize->add_control('sanctuary_church_countdown_minute', array(
        'label'       => __('Countdown Service Minute', 'sanctuary-church'),
        'description' => __('Use the site timezone from Settings > General.', 'sanctuary-church'),
        'section'     => 'sanctuary_church_info',
        'type'        => 'number',
        'input_attrs' => array(
            'min' => 0,
            'max' => 59,
        ),
        'priority'    => 70,
    ));

    $wp_customize->add_section('sanctuary_church_header_cta', array(
        'title'       => __('Header Button', 'sanctuary-church'),
        'description' => __('Customize the main button shown in the header and mobile menu.', 'sanctuary-church'),
        'panel'       => 'sanctuary_church_panel',
        'priority'    => 15,
    ));

    $wp_customize->add_setting('sanctuary_church_header_cta_label', array(
        'default'           => __('Plan Your Visit', 'sanctuary-church'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sanctuary_church_header_cta_label', array(
        'label'    => __('Button Label', 'sanctuary-church'),
        'section'  => 'sanctuary_church_header_cta',
        'type'     => 'text',
        'priority' => 10,
    ));

    $wp_customize->add_setting('sanctuary_church_header_cta_url', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('sanctuary_church_header_cta_url', array(
        'label'       => __('Button URL', 'sanctuary-church'),
        'description' => __('Leave blank to link to the Plan Your Visit page automatically.', 'sanctuary-church'),
        'section'     => 'sanctuary_church_header_cta',
        'type'        => 'url',
        'priority'    => 20,
    ));

    // Section: Social Media
    $wp_customize->add_section('sanctuary_church_social', array(
        'title'       => __('Social Media Links', 'sanctuary-church'),
        'description' => __('Paste the full URL to each of your social media pages (e.g. https://facebook.com/mychurch). Leave a field blank to hide that icon in the footer.', 'sanctuary-church'),
        'panel'       => 'sanctuary_church_panel',
        'priority'    => 20,
    ));

    $social_links = array(
        'facebook'  => array(
            'label' => __('Facebook Page URL', 'sanctuary-church'),
            'desc'  => __('e.g. https://facebook.com/mychurchname', 'sanctuary-church'),
        ),
        'instagram' => array(
            'label' => __('Instagram Profile URL', 'sanctuary-church'),
            'desc'  => __('e.g. https://instagram.com/mychurchname', 'sanctuary-church'),
        ),
        'youtube'   => array(
            'label' => __('YouTube Channel URL', 'sanctuary-church'),
            'desc'  => __('e.g. https://youtube.com/@mychurchname', 'sanctuary-church'),
        ),
        'twitter'   => array(
            'label' => __('X / Twitter Profile URL', 'sanctuary-church'),
            'desc'  => __('e.g. https://x.com/mychurchname', 'sanctuary-church'),
        ),
    );

    $priority = 10;
    foreach ($social_links as $key => $data) {
        $setting_id = 'sanctuary_church_footer_' . $key . '_url';
        $wp_customize->add_setting($setting_id, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        $wp_customize->add_control($setting_id, array(
            'label'       => $data['label'],
            'description' => $data['desc'],
            'section'     => 'sanctuary_church_social',
            'type'        => 'url',
            'priority'    => $priority,
        ));
        $priority += 10;
    }

    // Section: Footer
    $wp_customize->add_section('sanctuary_church_footer_section', array(
        'title'       => __('Footer Text', 'sanctuary-church'),
        'description' => __('Customize the text shown in the bottom section of every page.', 'sanctuary-church'),
        'panel'       => 'sanctuary_church_panel',
        'priority'    => 30,
    ));

    $wp_customize->add_setting('sanctuary_church_footer_tagline', array(
        'default'           => 'A church for the city. Helping people find their way back to God.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sanctuary_church_footer_tagline', array(
        'label'       => __('Footer Tagline', 'sanctuary-church'),
        'description' => __('A short one-line description of your church shown under the logo in the footer.', 'sanctuary-church'),
        'section'     => 'sanctuary_church_footer_section',
        'type'        => 'text',
        'priority'    => 10,
    ));

    $wp_customize->add_setting('sanctuary_church_footer_newsletter_text', array(
        'default'           => 'Stay up to date with events and news.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('sanctuary_church_footer_newsletter_text', array(
        'label'       => __('Newsletter Signup Text', 'sanctuary-church'),
        'description' => __('The small line of text shown above the email signup box in the footer.', 'sanctuary-church'),
        'section'     => 'sanctuary_church_footer_section',
        'type'        => 'text',
        'priority'    => 20,
    ));

    // Section: Contact Form
    $wp_customize->add_section('sanctuary_church_contact_form', array(
        'title'       => __('Plan Your Visit Form', 'sanctuary-church'),
        'description' => __('If you have the free "Contact Form 7" plugin installed, you can use a custom form. Otherwise, the built-in form will be used and submissions will be emailed to you automatically.', 'sanctuary-church'),
        'panel'       => 'sanctuary_church_panel',
        'priority'    => 40,
    ));

    $wp_customize->add_setting('sanctuary_church_cf7_form_id', array(
        'default'           => '',
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('sanctuary_church_cf7_form_id', array(
        'label'       => __('Contact Form 7 — Form ID (Optional)', 'sanctuary-church'),
        'description' => __('Find the ID by going to Contact → Contact Forms in the WordPress dashboard. The ID is shown in the ID column. Leave blank to use the built-in form.', 'sanctuary-church'),
        'section'     => 'sanctuary_church_contact_form',
        'type'        => 'number',
        'priority'    => 10,
    ));
}
add_action('customize_register', 'sanctuary_church_customize_register');

/* ---------- First-Time Setup Admin Notice ---------- */

function sanctuary_church_setup_notice() {
    if (!current_user_can('manage_options')) {
        return;
    }
    // Only show for 14 days after activation
    $activated = get_option('sanctuary_church_activated_time');
    if (!$activated) {
        update_option('sanctuary_church_activated_time', time());
        $activated = time();
    }
    if ((time() - $activated) > (14 * DAY_IN_SECONDS)) {
        return;
    }
    $customizer_url = admin_url('customize.php?autofocus[panel]=sanctuary_church_panel');
    $setup_url      = admin_url('themes.php?page=sanctuary-church-setup');
    $dismiss_url    = wp_nonce_url(admin_url('?sanctuary_dismiss_notice=1'), 'sanctuary_dismiss');
    ?>
    <div class="notice notice-info is-dismissible" style="border-left-color:#f97316;padding:12px 16px;">
        <p>
            <strong>🏛️ Welcome to Sanctuary Church!</strong>
            Your theme is active. To get started, please
            <a href="<?php echo esc_url($customizer_url); ?>" style="color:#ea580c;font-weight:600;">open the Customizer</a>
            and fill in your church's name, address, service times, and social media links.
            &nbsp;<a href="<?php echo esc_url($setup_url); ?>" style="color:#ea580c;font-weight:600;">View setup guide</a>
            &nbsp;<a href="<?php echo esc_url($dismiss_url); ?>" style="color:#78716c;font-size:12px;">Dismiss</a>
        </p>
    </div>
    <?php
}
add_action('admin_notices', 'sanctuary_church_setup_notice');

function sanctuary_church_admin_menu() {
    add_theme_page(
        __('Sanctuary Setup Guide', 'sanctuary-church'),
        __('Sanctuary Setup', 'sanctuary-church'),
        'edit_theme_options',
        'sanctuary-church-setup',
        'sanctuary_church_render_setup_page'
    );
}
add_action('admin_menu', 'sanctuary_church_admin_menu');

function sanctuary_church_render_setup_page() {
    if (!current_user_can('edit_theme_options')) {
        return;
    }

    $customizer_url = admin_url('customize.php?autofocus[panel]=sanctuary_church_panel');
    $menus_url      = admin_url('nav-menus.php');
    $pages_url      = admin_url('edit.php?post_type=page');
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Sanctuary Church Setup Guide', 'sanctuary-church'); ?></h1>
        <p><?php esc_html_e('Use this checklist to update the site without touching code.', 'sanctuary-church'); ?></p>

        <div style="max-width:880px;display:grid;gap:16px;margin-top:24px;">
            <div class="card" style="max-width:none;">
                <h2><?php esc_html_e('1. Edit Church Details', 'sanctuary-church'); ?></h2>
                <p><?php esc_html_e('Open the Customizer to update service times, countdown time, address, phone, email, social links, footer text, and the header button.', 'sanctuary-church'); ?></p>
                <p><a class="button button-primary" href="<?php echo esc_url($customizer_url); ?>"><?php esc_html_e('Open Customizer', 'sanctuary-church'); ?></a></p>
            </div>

            <div class="card" style="max-width:none;">
                <h2><?php esc_html_e('2. Edit Pages Visually', 'sanctuary-church'); ?></h2>
                <p><?php esc_html_e('Go to Pages, choose a page, and use the block editor to edit headings, text, buttons, images, and sections. The theme creates starter pages for Home, Explore, Ministries, Sermons & Media, Events, and Plan Your Visit.', 'sanctuary-church'); ?></p>
                <p><a class="button" href="<?php echo esc_url($pages_url); ?>"><?php esc_html_e('View Pages', 'sanctuary-church'); ?></a></p>
            </div>

            <div class="card" style="max-width:none;">
                <h2><?php esc_html_e('3. Update Navigation', 'sanctuary-church'); ?></h2>
                <p><?php esc_html_e('Use Menus to reorder links or add new pages. The orange header button is controlled separately in the Customizer.', 'sanctuary-church'); ?></p>
                <p><a class="button" href="<?php echo esc_url($menus_url); ?>"><?php esc_html_e('Edit Menus', 'sanctuary-church'); ?></a></p>
            </div>

            <div class="card" style="max-width:none;">
                <h2><?php esc_html_e('4. Collect Visitor Forms', 'sanctuary-church'); ?></h2>
                <p><?php esc_html_e('The Plan Your Visit form and newsletter form email submissions to the contact email set in the Customizer. You can also enter a Contact Form 7 form ID if you prefer using that plugin.', 'sanctuary-church'); ?></p>
            </div>
        </div>
    </div>
    <?php
}

function sanctuary_church_handle_dismiss() {
    if (!current_user_can('manage_options')) {
        return;
    }

    if (isset($_GET['sanctuary_dismiss_notice']) && check_admin_referer('sanctuary_dismiss')) {
        update_option('sanctuary_church_activated_time', time() - (15 * DAY_IN_SECONDS));
        wp_safe_redirect(admin_url());
        exit;
    }
}
add_action('admin_init', 'sanctuary_church_handle_dismiss');

/* ---------- Plan Your Visit Fallback Form — with Email Delivery ---------- */

function sanctuary_church_handle_newsletter_signup() {
    $referer = wp_get_referer() ?: home_url('/');
    $referer = remove_query_arg('newsletter_signup', $referer);
    $status  = 'error';
    $nonce   = isset($_POST['sanctuary_newsletter_nonce']) ? sanitize_text_field(wp_unslash($_POST['sanctuary_newsletter_nonce'])) : '';
    $email   = isset($_POST['newsletter_email']) ? sanitize_email(wp_unslash($_POST['newsletter_email'])) : '';
    $honeypot = isset($_POST['newsletter_website']) ? trim((string) wp_unslash($_POST['newsletter_website'])) : '';

    // Honeypot trip: silently report success so bots can't tell.
    if ('' !== $honeypot) {
        wp_safe_redirect(add_query_arg('newsletter_signup', 'success', $referer));
        exit;
    }

    if (wp_verify_nonce($nonce, 'sanctuary_newsletter_signup') && is_email($email)) {
        $admin_email = sanitize_email(get_theme_mod('sanctuary_church_email', ''));
        if (!is_email($admin_email)) {
            $admin_email = get_option('admin_email');
        }

        $church_name = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
        $sent = wp_mail(
            $admin_email,
            /* translators: %s: church name */
            sprintf(__('[%s] New newsletter signup', 'sanctuary-church'), $church_name),
            sprintf(
                /* translators: %s: subscriber email address */
                __('Please add this person to your newsletter list: %s', 'sanctuary-church'),
                $email
            )
        );

        $status = $sent ? 'success' : 'error';
    }

    wp_safe_redirect(add_query_arg('newsletter_signup', $status, $referer));
    exit;
}
add_action('admin_post_sanctuary_newsletter_signup', 'sanctuary_church_handle_newsletter_signup');
add_action('admin_post_nopriv_sanctuary_newsletter_signup', 'sanctuary_church_handle_newsletter_signup');

function sanctuary_church_get_service_options($service_times) {
    $service_times = (string) $service_times;
    $service_times = preg_replace('/^sundays?\s+at\s+/i', '', $service_times);
    $parts         = array_filter(array_map('trim', preg_split('/[,&]/', $service_times)));
    $options       = array();

    foreach ($parts as $part) {
        $value = sanitize_key(str_replace(array(' ', ':', '.'), array('_', '', ''), strtolower($part)));
        if ($value) {
            $options[$value] = $part;
        }
    }

    if (empty($options)) {
        $options = array(
            '9am'  => __('9:00 AM', 'sanctuary-church'),
            '11am' => __('11:00 AM', 'sanctuary-church'),
        );
    }

    return $options;
}

function sanctuary_church_plan_visit_form() {
    $cf7_id = get_theme_mod('sanctuary_church_cf7_form_id', '');

    if ($cf7_id && shortcode_exists('contact-form-7')) {
        return do_shortcode('[contact-form-7 id="' . absint($cf7_id) . '" title="Plan Your Visit"]');
    }

    $success_message = '';
    $error_message   = '';
    $service_times = get_theme_mod('sanctuary_church_service_times', 'Sundays at 9:00 AM & 11:00 AM');
    $service_options = sanctuary_church_get_service_options($service_times);
    $default_service = array_key_first($service_options);

    $posted_name    = isset($_POST['visit_name']) ? sanitize_text_field(wp_unslash($_POST['visit_name'])) : '';
    $posted_email   = isset($_POST['visit_email']) ? sanitize_email(wp_unslash($_POST['visit_email'])) : '';
    $posted_service = isset($_POST['visit_service']) ? sanitize_key(wp_unslash($_POST['visit_service'])) : $default_service;
    $posted_guests  = isset($_POST['visit_guests']) ? absint(wp_unslash($_POST['visit_guests'])) : 1;
    $posted_kids    = isset($_POST['visit_kids']) ? sanitize_key(wp_unslash($_POST['visit_kids'])) : 'no';
    $posted_notes   = isset($_POST['visit_notes']) ? sanitize_textarea_field(wp_unslash($_POST['visit_notes'])) : '';
    $posted_guests  = min(20, max(1, $posted_guests));

    if (!isset($service_options[$posted_service])) {
        $posted_service = $default_service;
    }

    $kids_labels = array(
        'no'         => __('No kids', 'sanctuary-church'),
        'infant'     => __('Yes - Infants (0-2)', 'sanctuary-church'),
        'preschool'  => __('Yes - Preschool (3-5)', 'sanctuary-church'),
        'elementary' => __('Yes - Elementary (K-5th grade)', 'sanctuary-church'),
        'multiple'   => __('Yes - Multiple ages', 'sanctuary-church'),
    );

    if (!isset($kids_labels[$posted_kids])) {
        $posted_kids = 'no';
    }

    if (isset($_POST['sanctuary_visit_submit'])) {
        $nonce = isset($_POST['sanctuary_visit_nonce']) ? sanitize_text_field(wp_unslash($_POST['sanctuary_visit_nonce'])) : '';

        if (!wp_verify_nonce($nonce, 'sanctuary_visit_form')) {
            $error_message = __('Sorry, your form session expired. Please refresh the page and try again.', 'sanctuary-church');
        } elseif (!empty(wp_unslash($_POST['visit_website'] ?? ''))) {
            $success_message = __('You\'re all set! Check your email for a confirmation. We can\'t wait to meet you this Sunday.', 'sanctuary-church');
        } elseif ($posted_name && is_email($posted_email)) {
            $admin_email = sanitize_email(get_theme_mod('sanctuary_church_email', ''));
            if (!is_email($admin_email)) {
                $admin_email = get_option('admin_email');
            }

            $church_name   = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
            $service_label = $service_options[$posted_service];
            $kids_text     = $kids_labels[$posted_kids];

            $body  = "New visitor inquiry from {$church_name}\n\n";
            $body .= "Name: {$posted_name}\n";
            $body .= "Email: {$posted_email}\n";
            $body .= "Preferred Service: {$service_label}\n";
            $body .= "Number of Guests: {$posted_guests}\n";
            $body .= "Kids: {$kids_text}\n";
            if ($posted_notes) {
                $body .= "Notes: {$posted_notes}\n";
            }

            $headers = array('Reply-To: ' . $posted_name . ' <' . $posted_email . '>');
            $sent    = wp_mail(
                $admin_email,
                /* translators: 1: church name, 2: visitor name */
                sprintf(__('[%1$s] New Plan Your Visit Request from %2$s', 'sanctuary-church'), $church_name, $posted_name),
                $body,
                $headers
            );

            if ($sent) {
                $confirm_body  = "Hi {$posted_name},\n\n";
                $confirm_body .= "Thanks for reaching out to {$church_name}! We're so excited to meet you.\n\n";
                $confirm_body .= "Here's a summary of your visit plan:\n";
                $confirm_body .= "  Service: {$service_label}\n";
                $confirm_body .= "  Guests: {$posted_guests}\n";
                $confirm_body .= "\nWe meet {$service_times}.\n\n";

                $address = get_theme_mod('sanctuary_church_address', '');
                if ($address) {
                    $confirm_body .= "Address: {$address}\n\n";
                }

                $confirm_body .= "See you Sunday!\n- The {$church_name} Team\n";

                wp_mail(
                    $posted_email,
                    /* translators: %s: church name */
                    sprintf(__('We\'ll see you Sunday! - %s', 'sanctuary-church'), $church_name),
                    $confirm_body
                );

                $success_message = __('You\'re all set! Check your email for a confirmation. We can\'t wait to meet you this Sunday.', 'sanctuary-church');
            } else {
                $error_message = __('We could not send your request right now. Please try again or contact the church directly.', 'sanctuary-church');
            }
        } else {
            $error_message = __('Please enter your name and a valid email address.', 'sanctuary-church');
        }
    }

    ob_start();
    if ($success_message) : ?>
    <div class="bg-green-500/20 border border-green-400/30 rounded-2xl p-8 text-center">
        <div class="w-16 h-16 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
            <i data-lucide="check-circle" class="w-8 h-8 text-green-400"></i>
        </div>
        <h3 class="font-serif text-2xl text-white mb-2"><?php esc_html_e('See you Sunday!', 'sanctuary-church'); ?></h3>
        <p class="text-stone-300"><?php echo esc_html($success_message); ?></p>
    </div>
    <?php else : ?>
    <?php if ($error_message) : ?>
    <div class="bg-red-500/20 border border-red-400/30 rounded-xl p-4 mb-6">
        <p class="text-red-300 text-sm flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
            <?php echo esc_html($error_message); ?>
        </p>
    </div>
    <?php endif; ?>
    <form method="post" action="<?php echo esc_url(get_permalink(get_queried_object_id())); ?>#visit-form" class="space-y-6" id="sanctuary-visit-form">
        <?php wp_nonce_field('sanctuary_visit_form', 'sanctuary_visit_nonce'); ?>
        <div class="hidden" aria-hidden="true">
            <label for="visit-website"><?php esc_html_e('Website', 'sanctuary-church'); ?></label>
            <input type="text" id="visit-website" name="visit_website" tabindex="-1" autocomplete="off" />
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="visit-name" class="block text-sm font-medium text-stone-200 mb-2"><?php esc_html_e('Your Name', 'sanctuary-church'); ?> *</label>
                <input type="text" id="visit-name" name="visit_name" required autocomplete="name"
                       value="<?php echo esc_attr($posted_name); ?>"
                       class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white text-sm placeholder-stone-400 outline-none focus:border-orange-500 transition-colors"
                       placeholder="<?php esc_attr_e('John Smith', 'sanctuary-church'); ?>" />
            </div>
            <div>
                <label for="visit-email" class="block text-sm font-medium text-stone-200 mb-2"><?php esc_html_e('Email Address', 'sanctuary-church'); ?> *</label>
                <input type="email" id="visit-email" name="visit_email" required autocomplete="email"
                       value="<?php echo esc_attr($posted_email); ?>"
                       class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white text-sm placeholder-stone-400 outline-none focus:border-orange-500 transition-colors"
                       placeholder="<?php esc_attr_e('john@example.com', 'sanctuary-church'); ?>" />
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="visit-service" class="block text-sm font-medium text-stone-200 mb-2"><?php esc_html_e('Preferred Service', 'sanctuary-church'); ?></label>
                <select id="visit-service" name="visit_service"
                        class="w-full bg-stone-800 border border-white/20 rounded-xl px-4 py-3 text-white text-sm outline-none focus:border-orange-500 transition-colors">
                    <?php foreach ($service_options as $value => $label) : ?>
                    <option value="<?php echo esc_attr($value); ?>" class="text-stone-900" <?php selected($posted_service, $value); ?>>
                        <?php echo esc_html($label); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="visit-guests" class="block text-sm font-medium text-stone-200 mb-2"><?php esc_html_e('Number in Your Party', 'sanctuary-church'); ?></label>
                <input type="number" id="visit-guests" name="visit_guests" min="1" max="20" value="<?php echo esc_attr($posted_guests); ?>"
                       class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white text-sm outline-none focus:border-orange-500 transition-colors" />
            </div>
        </div>
        <div>
            <label for="visit-kids" class="block text-sm font-medium text-stone-200 mb-2"><?php esc_html_e('Will kids be joining you?', 'sanctuary-church'); ?></label>
            <select id="visit-kids" name="visit_kids"
                    class="w-full bg-stone-800 border border-white/20 rounded-xl px-4 py-3 text-white text-sm outline-none focus:border-orange-500 transition-colors">
                <?php foreach ($kids_labels as $value => $label) : ?>
                <option value="<?php echo esc_attr($value); ?>" class="text-stone-900" <?php selected($posted_kids, $value); ?>>
                    <?php echo esc_html($label); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="visit-notes" class="block text-sm font-medium text-stone-200 mb-2"><?php esc_html_e('Anything you\'d like us to know? (Optional)', 'sanctuary-church'); ?></label>
            <textarea id="visit-notes" name="visit_notes" rows="3"
                      class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white text-sm placeholder-stone-400 outline-none focus:border-orange-500 transition-colors resize-y"
                      placeholder="<?php esc_attr_e('Special needs, mobility requirements, questions, etc.', 'sanctuary-church'); ?>"><?php echo esc_textarea($posted_notes); ?></textarea>
        </div>
        <button type="submit" name="sanctuary_visit_submit"
                class="w-full bg-orange-500 hover:bg-orange-600 text-white py-4 rounded-full font-bold text-lg transition-colors shadow-lg shadow-orange-900/20">
            <?php esc_html_e('Reserve My Spot', 'sanctuary-church'); ?>
        </button>
        <p class="text-center text-stone-400 text-xs"><?php esc_html_e("We'll send a confirmation email to the address you provide.", 'sanctuary-church'); ?></p>
    </form>
    <?php endif;
    return ob_get_clean();
}
