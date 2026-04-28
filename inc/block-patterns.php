<?php
/**
 * Sanctuary Church — Block Patterns & Custom Meta
 *
 * Registers named block patterns for each custom page template
 * and the _sanctuary_hero_eyebrow custom field.
 *
 * Staff workflow:
 *   1. Edit the page in WordPress → Pages
 *   2. In the editor, click the blue [+] button → Patterns → "Sanctuary Church"
 *   3. Insert the pattern for that page type
 *   4. Edit headings, paragraphs, and images inline
 */

if (!defined('ABSPATH')) {
    exit;
}

/* ---------- Custom meta field (Hero eyebrow label) ---------- */

function sanctuary_church_register_meta() {
    register_post_meta(
        'page',
        '_sanctuary_hero_eyebrow',
        array(
            'show_in_rest'  => true,
            'single'        => true,
            'type'          => 'string',
            'default'       => '',
            'sanitize_callback' => 'sanitize_text_field',
            'auth_callback' => function () {
                return current_user_can('edit_posts');
            },
            'description'   => __('Small label shown above the page title in the hero. e.g. "Explore Sanctuary"', 'sanctuary-church'),
        )
    );
}
add_action('init', 'sanctuary_church_register_meta');

/* ---------- Block Pattern Category ---------- */

function sanctuary_church_register_pattern_category() {
    if (function_exists('register_block_pattern_category')) {
        register_block_pattern_category(
            'sanctuary-church',
            array(
                'label'       => __('Sanctuary Church', 'sanctuary-church'),
                'description' => __('Pre-built sections that match the Sanctuary Church theme design.', 'sanctuary-church'),
            )
        );
    }
}
add_action('init', 'sanctuary_church_register_pattern_category');

/* ---------- Block Patterns ---------- */

function sanctuary_church_register_block_patterns() {
    if (!function_exists('register_block_pattern')) {
        return;
    }

    // -------------------------------------------------------
    // Home Landing
    // -------------------------------------------------------
    register_block_pattern(
        'sanctuary-church/home-landing',
        array(
            'title'       => __('Home — Full Landing Page', 'sanctuary-church'),
            'description' => __('Hero, about, ministries, sermons, and events sections.', 'sanctuary-church'),
            'categories'  => array('sanctuary-church', 'pages'),
            'content'     => sanctuary_church_get_home_demo_content(),
        )
    );

    // -------------------------------------------------------
    // Explore / About Pattern
    // -------------------------------------------------------
    register_block_pattern(
        'sanctuary-church/explore-layout',
        array(
            'title'       => __('Explore — Our Story, Values & FAQ', 'sanctuary-church'),
            'description' => __('Two-column story section, dark values grid with three cards, and a styled accordion FAQ.', 'sanctuary-church'),
            'categories'  => array('sanctuary-church', 'pages'),
            'postTypes'   => array('page'),
            'content'     => sanctuary_church_pattern_explore(),
        )
    );

    // -------------------------------------------------------
    // Ministries Pattern
    // -------------------------------------------------------
    register_block_pattern(
        'sanctuary-church/ministries-layout',
        array(
            'title'       => __('Ministries — Life Stages & Serving', 'sanctuary-church'),
            'description' => __('Three ministry cards (Kids, Youth, Young Adults) and a Call-to-Action banner.', 'sanctuary-church'),
            'categories'  => array('sanctuary-church', 'pages'),
            'postTypes'   => array('page'),
            'content'     => sanctuary_church_pattern_ministries(),
        )
    );

    // -------------------------------------------------------
    // Plan Your Visit Pattern
    // -------------------------------------------------------
    register_block_pattern(
        'sanctuary-church/plan-visit-layout',
        array(
            'title'       => __('Plan Your Visit — Timeline & FAQ', 'sanctuary-church'),
            'description' => __('Four-step Sunday experience timeline and an accordion FAQ. The visit form always appears below.', 'sanctuary-church'),
            'categories'  => array('sanctuary-church', 'pages'),
            'postTypes'   => array('page'),
            'content'     => sanctuary_church_pattern_plan_visit(),
        )
    );

    // -------------------------------------------------------
    // Sermons Pattern
    // -------------------------------------------------------
    register_block_pattern(
        'sanctuary-church/sermons-layout',
        array(
            'title'       => __('Sermons — Message Grid & Podcast CTA', 'sanctuary-church'),
            'description' => __('Three-column sermon card grid and a podcast subscribe section.', 'sanctuary-church'),
            'categories'  => array('sanctuary-church', 'pages'),
            'postTypes'   => array('page'),
            'content'     => sanctuary_church_pattern_sermons(),
        )
    );

    // -------------------------------------------------------
    // Events Pattern
    // -------------------------------------------------------
    register_block_pattern(
        'sanctuary-church/events-layout',
        array(
            'title'       => __('Events — Featured Event & Upcoming List', 'sanctuary-church'),
            'description' => __('A featured event highlight card and a styled upcoming events list.', 'sanctuary-church'),
            'categories'  => array('sanctuary-church', 'pages'),
            'postTypes'   => array('page'),
            'content'     => sanctuary_church_pattern_events(),
        )
    );
}
add_action('init', 'sanctuary_church_register_block_patterns');

/* ---------- Pattern Content Functions ---------- */

function sanctuary_church_pattern_explore() {
    return '
<!-- wp:group {"tagName":"section","className":"py-24 px-6 bg-white","layout":{"type":"constrained"}} -->
<section class="wp-block-group py-24 px-6 bg-white">
<!-- wp:columns {"className":"max-w-7xl mx-auto gap-16 items-start"} -->
<div class="wp-block-columns max-w-7xl mx-auto gap-16 items-start"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":2,"className":"font-serif text-4xl text-stone-900 mb-6"} --><h2 class="wp-block-heading font-serif text-4xl text-stone-900 mb-6">Our Story</h2><!-- /wp:heading --><!-- wp:paragraph {"className":"text-stone-600 text-lg leading-relaxed mb-4"} --><p class="text-stone-600 text-lg leading-relaxed mb-4">Sanctuary began in a living room in 2014 with just three families and a dream: to create a church that was not just for church people.</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"text-stone-600 text-lg leading-relaxed mb-4"} --><p class="text-stone-600 text-lg leading-relaxed mb-4">Over the last decade, we have seen that dream grow into a vibrant community in the heart of the city. While our location has changed, our heart has not.</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"text-stone-600 text-lg leading-relaxed"} --><p class="text-stone-600 text-lg leading-relaxed">We are not perfect. We do not have all the answers. But we know the One who does, and we are chasing after Him together.</p><!-- /wp:paragraph --></div>
<!-- /wp:column --><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"large","className":"rounded-xl shadow-xl"} --><figure class="wp-block-image size-large rounded-xl shadow-xl"><img src="https://images.unsplash.com/photo-1510590337019-5ef2d3977e2f?q=80&w=800&auto=format&fit=crop" alt="Church community worship" /></figure><!-- /wp:image --><!-- wp:image {"sizeSlug":"large","className":"rounded-xl shadow-xl mt-4"} --><figure class="wp-block-image size-large rounded-xl shadow-xl mt-4"><img src="https://images.unsplash.com/photo-1529070538774-1843cb3265df?q=80&w=800&auto=format&fit=crop" alt="Community gathering" /></figure><!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"py-24 px-6 bg-stone-900 text-white","layout":{"type":"constrained"}} -->
<section class="wp-block-group py-24 px-6 bg-stone-900 text-white">
<!-- wp:heading {"level":2,"textAlign":"center","className":"font-serif text-4xl mb-16"} --><h2 class="wp-block-heading has-text-align-center font-serif text-4xl mb-16">Our Values</h2><!-- /wp:heading -->
<!-- wp:columns {"className":"max-w-7xl mx-auto gap-8"} -->
<div class="wp-block-columns max-w-7xl mx-auto gap-8">
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"text-center p-8 border border-white/10 rounded-2xl bg-white/5 hover:bg-white/10 transition-colors"} --><div class="wp-block-group text-center p-8 border border-white/10 rounded-2xl bg-white/5 hover:bg-white/10 transition-colors"><!-- wp:heading {"level":3,"className":"font-serif text-2xl text-orange-400 mb-4"} --><h3 class="wp-block-heading font-serif text-2xl text-orange-400 mb-4">Radical Hospitality</h3><!-- /wp:heading --><!-- wp:paragraph {"className":"text-stone-300 leading-relaxed"} --><p class="text-stone-300 leading-relaxed">We open our lives, not just our doors. Everyone belongs here.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"text-center p-8 border border-white/10 rounded-2xl bg-white/5 hover:bg-white/10 transition-colors"} --><div class="wp-block-group text-center p-8 border border-white/10 rounded-2xl bg-white/5 hover:bg-white/10 transition-colors"><!-- wp:heading {"level":3,"className":"font-serif text-2xl text-orange-400 mb-4"} --><h3 class="wp-block-heading font-serif text-2xl text-orange-400 mb-4">Unceasing Prayer</h3><!-- /wp:heading --><!-- wp:paragraph {"className":"text-stone-300 leading-relaxed"} --><p class="text-stone-300 leading-relaxed">We believe prayer changes things, so we pray first and act second.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"text-center p-8 border border-white/10 rounded-2xl bg-white/5 hover:bg-white/10 transition-colors"} --><div class="wp-block-group text-center p-8 border border-white/10 rounded-2xl bg-white/5 hover:bg-white/10 transition-colors"><!-- wp:heading {"level":3,"className":"font-serif text-2xl text-orange-400 mb-4"} --><h3 class="wp-block-heading font-serif text-2xl text-orange-400 mb-4">Generous Living</h3><!-- /wp:heading --><!-- wp:paragraph {"className":"text-stone-300 leading-relaxed"} --><p class="text-stone-300 leading-relaxed">We give because He gave. We hold our resources with open hands.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"py-24 px-6 bg-white","layout":{"type":"constrained"}} -->
<section class="wp-block-group py-24 px-6 bg-white">
<!-- wp:heading {"level":2,"textAlign":"center","className":"font-serif text-4xl text-stone-900 mb-12"} --><h2 class="wp-block-heading has-text-align-center font-serif text-4xl text-stone-900 mb-12">Common Questions</h2><!-- /wp:heading -->
<!-- wp:group {"className":"max-w-3xl mx-auto"} -->
<div class="wp-block-group max-w-3xl mx-auto">
<!-- wp:group {"className":"faq-item border-b border-stone-200 pb-4"} --><div class="wp-block-group faq-item border-b border-stone-200 pb-4"><!-- wp:html --><button type="button" class="faq-toggle flex justify-between items-center w-full text-left py-4 focus:outline-none"><span class="font-serif text-xl text-stone-800">What time are services?</span><i data-lucide="chevron-down" class="faq-icon w-5 h-5 text-orange-500 transition-transform duration-300"></i></button><!-- /wp:html --><!-- wp:group {"className":"faq-answer hidden"} --><div class="wp-block-group faq-answer hidden"><!-- wp:paragraph {"className":"text-stone-600 pb-4"} --><p class="text-stone-600 pb-4">We have two services every Sunday morning: 9:00 AM and 11:00 AM.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->
<!-- wp:group {"className":"faq-item border-b border-stone-200 pb-4"} --><div class="wp-block-group faq-item border-b border-stone-200 pb-4"><!-- wp:html --><button type="button" class="faq-toggle flex justify-between items-center w-full text-left py-4 focus:outline-none"><span class="font-serif text-xl text-stone-800">What about my kids?</span><i data-lucide="chevron-down" class="faq-icon w-5 h-5 text-orange-500 transition-transform duration-300"></i></button><!-- /wp:html --><!-- wp:group {"className":"faq-answer hidden"} --><div class="wp-block-group faq-answer hidden"><!-- wp:paragraph {"className":"text-stone-600 pb-4"} --><p class="text-stone-600 pb-4">We have a full kids program for infants through 5th grade during both services. Check-in opens 15 minutes before.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->
<!-- wp:group {"className":"faq-item border-b border-stone-200 pb-4"} --><div class="wp-block-group faq-item border-b border-stone-200 pb-4"><!-- wp:html --><button type="button" class="faq-toggle flex justify-between items-center w-full text-left py-4 focus:outline-none"><span class="font-serif text-xl text-stone-800">What should I wear?</span><i data-lucide="chevron-down" class="faq-icon w-5 h-5 text-orange-500 transition-transform duration-300"></i></button><!-- /wp:html --><!-- wp:group {"className":"faq-answer hidden"} --><div class="wp-block-group faq-answer hidden"><!-- wp:paragraph {"className":"text-stone-600 pb-4"} --><p class="text-stone-600 pb-4">Come as you are! You will see everything from suits to shorts.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
';
}

function sanctuary_church_pattern_ministries() {
    return '
<!-- wp:group {"tagName":"section","className":"py-24 px-6 bg-stone-50","layout":{"type":"constrained"}} -->
<section class="wp-block-group py-24 px-6 bg-stone-50">
<!-- wp:heading {"level":2,"textAlign":"center","className":"font-serif text-4xl text-stone-900 mb-12"} --><h2 class="wp-block-heading has-text-align-center font-serif text-4xl text-stone-900 mb-12">For Every Generation</h2><!-- /wp:heading -->
<!-- wp:columns {"className":"max-w-7xl mx-auto gap-8"} -->
<div class="wp-block-columns max-w-7xl mx-auto gap-8">
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"bg-white p-8 rounded-2xl border border-stone-200 hover:border-orange-200 hover:shadow-xl transition-all"} --><div class="wp-block-group bg-white p-8 rounded-2xl border border-stone-200 hover:border-orange-200 hover:shadow-xl transition-all"><!-- wp:heading {"level":3,"className":"font-serif text-2xl text-stone-900 mb-3"} --><h3 class="wp-block-heading font-serif text-2xl text-stone-900 mb-3">Sanctuary Kids</h3><!-- /wp:heading --><!-- wp:paragraph {"className":"text-stone-600 mb-4 leading-relaxed"} --><p class="text-stone-600 mb-4 leading-relaxed">A safe, fun, and Jesus-centered environment for infants through 5th grade.</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"text-sm text-stone-500"} --><p class="text-sm text-stone-500">🕐 Sundays at 9AM &amp; 11AM<br>📍 Kids Wing (East Entrance)</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"bg-white p-8 rounded-2xl border border-stone-200 hover:border-orange-200 hover:shadow-xl transition-all"} --><div class="wp-block-group bg-white p-8 rounded-2xl border border-stone-200 hover:border-orange-200 hover:shadow-xl transition-all"><!-- wp:heading {"level":3,"className":"font-serif text-2xl text-stone-900 mb-3"} --><h3 class="wp-block-heading font-serif text-2xl text-stone-900 mb-3">Youth Culture</h3><!-- /wp:heading --><!-- wp:paragraph {"className":"text-stone-600 mb-4 leading-relaxed"} --><p class="text-stone-600 mb-4 leading-relaxed">Middle and High School students finding belonging and purpose.</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"text-sm text-stone-500"} --><p class="text-sm text-stone-500">🕐 Wednesdays at 7PM<br>📍 Student Center</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"bg-white p-8 rounded-2xl border border-stone-200 hover:border-orange-200 hover:shadow-xl transition-all"} --><div class="wp-block-group bg-white p-8 rounded-2xl border border-stone-200 hover:border-orange-200 hover:shadow-xl transition-all"><!-- wp:heading {"level":3,"className":"font-serif text-2xl text-stone-900 mb-3"} --><h3 class="wp-block-heading font-serif text-2xl text-stone-900 mb-3">Young Adults</h3><!-- /wp:heading --><!-- wp:paragraph {"className":"text-stone-600 mb-4 leading-relaxed"} --><p class="text-stone-600 mb-4 leading-relaxed">A community for 18-30s navigating life, career, and faith together.</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"text-sm text-stone-500"} --><p class="text-sm text-stone-500">🕐 First Thursdays at 7PM<br>📍 Various Locations</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"py-24 px-6 bg-white","layout":{"type":"constrained"}} -->
<section class="wp-block-group py-24 px-6 bg-white">
<!-- wp:columns {"className":"max-w-7xl mx-auto gap-16 items-center"} -->
<div class="wp-block-columns max-w-7xl mx-auto gap-16 items-center">
<!-- wp:column --><div class="wp-block-column"><!-- wp:image {"sizeSlug":"large","className":"rounded-2xl shadow-2xl"} --><figure class="wp-block-image size-large rounded-2xl shadow-2xl"><img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?q=80&w=800&auto=format&fit=crop" alt="Small Group" /></figure><!-- /wp:image --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:paragraph {"className":"text-orange-500 font-bold uppercase tracking-widest text-sm mb-2"} --><p class="text-orange-500 font-bold uppercase tracking-widest text-sm mb-2">Community</p><!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"font-serif text-4xl text-stone-900 mb-6"} --><h2 class="wp-block-heading font-serif text-4xl text-stone-900 mb-6">Life is better together.</h2><!-- /wp:heading --><!-- wp:paragraph {"className":"text-stone-600 text-lg leading-relaxed mb-8"} --><p class="text-stone-600 text-lg leading-relaxed mb-8">Life Groups are small groups of people who meet weekly in homes, coffee shops, and online to share life and discuss the weekend message.</p><!-- /wp:paragraph --><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"bg-stone-900 text-white px-8 py-3 rounded-full font-bold"} --><div class="wp-block-button"><a class="wp-block-button__link bg-stone-900 text-white px-8 py-3 rounded-full font-bold">Find a Group</a></div><!-- /wp:button --><!-- wp:button {"className":"bg-white text-stone-900 border border-stone-200 px-8 py-3 rounded-full font-bold"} --><div class="wp-block-button"><a class="wp-block-button__link bg-white text-stone-900 border border-stone-200 px-8 py-3 rounded-full font-bold">Lead a Group</a></div><!-- /wp:button --></div>
<!-- /wp:buttons --></div><!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"py-16 px-6 bg-orange-500","layout":{"type":"constrained"}} -->
<section class="wp-block-group py-16 px-6 bg-orange-500">
<!-- wp:group {"className":"max-w-3xl mx-auto text-center"} --><div class="wp-block-group max-w-3xl mx-auto text-center"><!-- wp:heading {"level":2,"className":"font-serif text-4xl text-white mb-4"} --><h2 class="wp-block-heading font-serif text-4xl text-white mb-4">Join the Dream Team</h2><!-- /wp:heading --><!-- wp:paragraph {"className":"text-white/90 text-lg mb-8"} --><p class="text-white/90 text-lg mb-8">Make a difference by serving on one of our teams.</p><!-- /wp:paragraph --><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link has-background has-white-background-color">Sign Up to Serve</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:group -->
</section>
<!-- /wp:group -->
';
}

function sanctuary_church_pattern_plan_visit() {
    return '
<!-- wp:group {"tagName":"section","className":"py-24 px-6 bg-white","layout":{"type":"constrained"}} -->
<section class="wp-block-group py-24 px-6 bg-white">
<!-- wp:heading {"level":2,"textAlign":"center","className":"font-serif text-4xl text-stone-900 mb-4"} --><h2 class="wp-block-heading has-text-align-center font-serif text-4xl text-stone-900 mb-4">The Sunday Experience</h2><!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","className":"text-stone-500 mb-16"} --><p class="has-text-align-center text-stone-500 mb-16">Here is what you can expect when you arrive.</p><!-- /wp:paragraph -->
<!-- wp:columns {"className":"max-w-5xl mx-auto gap-6"} -->
<div class="wp-block-columns max-w-5xl mx-auto gap-6">
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"bg-stone-50 p-6 rounded-2xl text-center border border-stone-100"} --><div class="wp-block-group bg-stone-50 p-6 rounded-2xl text-center border border-stone-100"><!-- wp:paragraph {"className":"text-3xl mb-3"} --><p class="text-3xl mb-3">🚗</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"font-serif text-xl text-stone-900 mb-2"} --><h3 class="wp-block-heading font-serif text-xl text-stone-900 mb-2">1. Arrival</h3><!-- /wp:heading --><!-- wp:paragraph {"className":"text-stone-500 text-sm"} --><p class="text-stone-500 text-sm">Our parking team has a reserved spot for first-time guests right up front.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"bg-stone-50 p-6 rounded-2xl text-center border border-stone-100"} --><div class="wp-block-group bg-stone-50 p-6 rounded-2xl text-center border border-stone-100"><!-- wp:paragraph {"className":"text-3xl mb-3"} --><p class="text-3xl mb-3">☕</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"font-serif text-xl text-stone-900 mb-2"} --><h3 class="wp-block-heading font-serif text-xl text-stone-900 mb-2">2. Coffee</h3><!-- /wp:heading --><!-- wp:paragraph {"className":"text-stone-500 text-sm"} --><p class="text-stone-500 text-sm">Grab a free coffee in the lobby and meet our welcome team.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"bg-stone-50 p-6 rounded-2xl text-center border border-stone-100"} --><div class="wp-block-group bg-stone-50 p-6 rounded-2xl text-center border border-stone-100"><!-- wp:paragraph {"className":"text-3xl mb-3"} --><p class="text-3xl mb-3">🎵</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"font-serif text-xl text-stone-900 mb-2"} --><h3 class="wp-block-heading font-serif text-xl text-stone-900 mb-2">3. Worship</h3><!-- /wp:heading --><!-- wp:paragraph {"className":"text-stone-500 text-sm"} --><p class="text-stone-500 text-sm">Enjoy live contemporary worship led by our talented team.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"bg-stone-50 p-6 rounded-2xl text-center border border-stone-100"} --><div class="wp-block-group bg-stone-50 p-6 rounded-2xl text-center border border-stone-100"><!-- wp:paragraph {"className":"text-3xl mb-3"} --><p class="text-3xl mb-3">📖</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"font-serif text-xl text-stone-900 mb-2"} --><h3 class="wp-block-heading font-serif text-xl text-stone-900 mb-2">4. Message</h3><!-- /wp:heading --><!-- wp:paragraph {"className":"text-stone-500 text-sm"} --><p class="text-stone-500 text-sm">A practical, life-applicable message from the Bible.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"py-24 px-6 bg-stone-50","layout":{"type":"constrained"}} -->
<section class="wp-block-group py-24 px-6 bg-stone-50">
<!-- wp:heading {"level":2,"textAlign":"center","className":"font-serif text-4xl text-stone-900 mb-12"} --><h2 class="wp-block-heading has-text-align-center font-serif text-4xl text-stone-900 mb-12">Common Questions</h2><!-- /wp:heading -->
<!-- wp:group {"className":"max-w-3xl mx-auto"} --><div class="wp-block-group max-w-3xl mx-auto">
<!-- wp:group {"className":"faq-item border-b border-stone-200 pb-4"} --><div class="wp-block-group faq-item border-b border-stone-200 pb-4"><!-- wp:html --><button type="button" class="faq-toggle flex justify-between items-center w-full text-left py-4 focus:outline-none"><span class="font-serif text-xl text-stone-800">What time are services?</span><i data-lucide="chevron-down" class="faq-icon w-5 h-5 text-orange-500 transition-transform duration-300"></i></button><!-- /wp:html --><!-- wp:group {"className":"faq-answer hidden"} --><div class="wp-block-group faq-answer hidden"><!-- wp:paragraph {"className":"text-stone-600 pb-4"} --><p class="text-stone-600 pb-4">We have two services every Sunday morning: 9:00 AM and 11:00 AM.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->
<!-- wp:group {"className":"faq-item border-b border-stone-200 pb-4"} --><div class="wp-block-group faq-item border-b border-stone-200 pb-4"><!-- wp:html --><button type="button" class="faq-toggle flex justify-between items-center w-full text-left py-4 focus:outline-none"><span class="font-serif text-xl text-stone-800">What about my kids?</span><i data-lucide="chevron-down" class="faq-icon w-5 h-5 text-orange-500 transition-transform duration-300"></i></button><!-- /wp:html --><!-- wp:group {"className":"faq-answer hidden"} --><div class="wp-block-group faq-answer hidden"><!-- wp:paragraph {"className":"text-stone-600 pb-4"} --><p class="text-stone-600 pb-4">We have a full kids program for infants through 5th grade during both services.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->
<!-- wp:group {"className":"faq-item border-b border-stone-200 pb-4"} --><div class="wp-block-group faq-item border-b border-stone-200 pb-4"><!-- wp:html --><button type="button" class="faq-toggle flex justify-between items-center w-full text-left py-4 focus:outline-none"><span class="font-serif text-xl text-stone-800">Where do I park?</span><i data-lucide="chevron-down" class="faq-icon w-5 h-5 text-orange-500 transition-transform duration-300"></i></button><!-- /wp:html --><!-- wp:group {"className":"faq-answer hidden"} --><div class="wp-block-group faq-answer hidden"><!-- wp:paragraph {"className":"text-stone-600 pb-4"} --><p class="text-stone-600 pb-4">We have a main lot directly in front with overflow parking next door.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->
<!-- wp:group {"className":"faq-item border-b border-stone-200 pb-4"} --><div class="wp-block-group faq-item border-b border-stone-200 pb-4"><!-- wp:html --><button type="button" class="faq-toggle flex justify-between items-center w-full text-left py-4 focus:outline-none"><span class="font-serif text-xl text-stone-800">What should I wear?</span><i data-lucide="chevron-down" class="faq-icon w-5 h-5 text-orange-500 transition-transform duration-300"></i></button><!-- /wp:html --><!-- wp:group {"className":"faq-answer hidden"} --><div class="wp-block-group faq-answer hidden"><!-- wp:paragraph {"className":"text-stone-600 pb-4"} --><p class="text-stone-600 pb-4">Come as you are! You will see everything from suits to shorts.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->
</div><!-- /wp:group -->
</section>
<!-- /wp:group -->
';
}

function sanctuary_church_pattern_sermons() {
    return '
<!-- wp:group {"tagName":"section","className":"py-16 px-6 bg-white","layout":{"type":"constrained"}} -->
<section class="wp-block-group py-16 px-6 bg-white">
<!-- wp:heading {"level":2,"className":"font-serif text-3xl text-stone-900 mb-10"} --><h2 class="wp-block-heading font-serif text-3xl text-stone-900 mb-10">Recent Messages</h2><!-- /wp:heading -->
<!-- wp:columns {"className":"max-w-7xl mx-auto gap-8"} -->
<div class="wp-block-columns max-w-7xl mx-auto gap-8">
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"bg-stone-50 rounded-2xl overflow-hidden border border-stone-100 hover:shadow-xl transition-all"} --><div class="wp-block-group bg-stone-50 rounded-2xl overflow-hidden border border-stone-100 hover:shadow-xl transition-all"><!-- wp:image {"sizeSlug":"medium","className":"w-full h-48 object-cover m-0"} --><figure class="wp-block-image size-medium w-full h-48 object-cover m-0"><img src="https://images.unsplash.com/photo-1478147427282-58a87a120781?q=80&w=800&auto=format&fit=crop" alt="The Art of Waiting sermon" /></figure><!-- /wp:image --><!-- wp:group {"className":"p-6"} --><div class="wp-block-group p-6"><!-- wp:paragraph {"className":"text-orange-500 text-xs font-bold uppercase tracking-widest mb-1"} --><p class="text-orange-500 text-xs font-bold uppercase tracking-widest mb-1">Series: Advent</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"font-serif text-xl text-stone-900 mb-2"} --><h3 class="wp-block-heading font-serif text-xl text-stone-900 mb-2">The Art of Waiting</h3><!-- /wp:heading --><!-- wp:paragraph {"className":"text-stone-500 text-sm"} --><p class="text-stone-500 text-sm">Pastor Michael Ross · Nov 19, 2023 · 38 min</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"bg-stone-50 rounded-2xl overflow-hidden border border-stone-100 hover:shadow-xl transition-all"} --><div class="wp-block-group bg-stone-50 rounded-2xl overflow-hidden border border-stone-100 hover:shadow-xl transition-all"><!-- wp:image {"sizeSlug":"medium","className":"w-full h-48 object-cover m-0"} --><figure class="wp-block-image size-medium w-full h-48 object-cover m-0"><img src="https://images.unsplash.com/photo-1438232992991-995b7058bbb3?q=80&w=800&auto=format&fit=crop" alt="Walking in Grace sermon" /></figure><!-- /wp:image --><!-- wp:group {"className":"p-6"} --><div class="wp-block-group p-6"><!-- wp:paragraph {"className":"text-orange-500 text-xs font-bold uppercase tracking-widest mb-1"} --><p class="text-orange-500 text-xs font-bold uppercase tracking-widest mb-1">Series: Walking in Grace</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"font-serif text-xl text-stone-900 mb-2"} --><h3 class="wp-block-heading font-serif text-xl text-stone-900 mb-2">Walking in Grace Pt. 1</h3><!-- /wp:heading --><!-- wp:paragraph {"className":"text-stone-500 text-sm"} --><p class="text-stone-500 text-sm">Pastor Michael Ross · Nov 5, 2023 · 42 min</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:group {"className":"bg-stone-50 rounded-2xl overflow-hidden border border-stone-100 hover:shadow-xl transition-all"} --><div class="wp-block-group bg-stone-50 rounded-2xl overflow-hidden border border-stone-100 hover:shadow-xl transition-all"><!-- wp:image {"sizeSlug":"medium","className":"w-full h-48 object-cover m-0"} --><figure class="wp-block-image size-medium w-full h-48 object-cover m-0"><img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?q=80&w=800&auto=format&fit=crop" alt="Walking in Grace Pt 2" /></figure><!-- /wp:image --><!-- wp:group {"className":"p-6"} --><div class="wp-block-group p-6"><!-- wp:paragraph {"className":"text-orange-500 text-xs font-bold uppercase tracking-widest mb-1"} --><p class="text-orange-500 text-xs font-bold uppercase tracking-widest mb-1">Series: Walking in Grace</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"font-serif text-xl text-stone-900 mb-2"} --><h3 class="wp-block-heading font-serif text-xl text-stone-900 mb-2">Walking in Grace Pt. 2</h3><!-- /wp:heading --><!-- wp:paragraph {"className":"text-stone-500 text-sm"} --><p class="text-stone-500 text-sm">Pastor Michael Ross · Oct 29, 2023 · 39 min</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group --></div><!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"py-16 px-6 bg-stone-900 text-white","layout":{"type":"constrained"}} -->
<section class="wp-block-group py-16 px-6 bg-stone-900 text-white">
<!-- wp:group {"className":"max-w-3xl mx-auto text-center"} --><div class="wp-block-group max-w-3xl mx-auto text-center"><!-- wp:heading {"level":2,"className":"font-serif text-4xl mb-4"} --><h2 class="wp-block-heading font-serif text-4xl mb-4">Listen Anywhere</h2><!-- /wp:heading --><!-- wp:paragraph {"className":"text-stone-400 text-lg mb-8"} --><p class="text-stone-400 text-lg mb-8">Subscribe to the Sanctuary podcast and take the message with you wherever you go.</p><!-- /wp:paragraph --><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link">Subscribe on Spotify</a></div><!-- /wp:button --><!-- wp:button {"className":"is-style-outline"} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link">Apple Podcasts</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:group -->
</section>
<!-- /wp:group -->
';
}

function sanctuary_church_pattern_events() {
    return '
<!-- wp:group {"tagName":"section","className":"py-16 px-6","layout":{"type":"constrained"}} -->
<section class="wp-block-group py-16 px-6">
<!-- wp:heading {"level":2,"className":"font-serif text-3xl text-stone-900 mb-10"} --><h2 class="wp-block-heading font-serif text-3xl text-stone-900 mb-10">Upcoming Events</h2><!-- /wp:heading -->

<!-- wp:group {"className":"max-w-5xl mx-auto space-y-6"} --><div class="wp-block-group max-w-5xl mx-auto space-y-6">

<!-- wp:group {"className":"bg-white border border-stone-200 rounded-2xl p-6 flex flex-col md:flex-row gap-6 hover:shadow-lg hover:border-orange-200 transition-all"} --><div class="wp-block-group bg-white border border-stone-200 rounded-2xl p-6 flex flex-col md:flex-row gap-6 hover:shadow-lg hover:border-orange-200 transition-all"><!-- wp:group {"className":"text-center bg-stone-50 rounded-xl p-4 min-w-[80px] flex flex-col items-center justify-center"} --><div class="wp-block-group text-center bg-stone-50 rounded-xl p-4 min-w-[80px] flex flex-col items-center justify-center"><!-- wp:paragraph {"className":"text-orange-500 font-bold uppercase text-xs tracking-wider"} --><p class="text-orange-500 font-bold uppercase text-xs tracking-wider">Dec</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"font-serif text-4xl text-stone-900 leading-none"} --><p class="font-serif text-4xl text-stone-900 leading-none">24</p><!-- /wp:paragraph --></div><!-- /wp:group --><!-- wp:group {"className":"flex-grow"} --><div class="wp-block-group flex-grow"><!-- wp:paragraph {"className":"text-orange-500 text-xs font-bold uppercase tracking-widest mb-1"} --><p class="text-orange-500 text-xs font-bold uppercase tracking-widest mb-1">Worship</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"font-serif text-2xl text-stone-900 mb-2"} --><h3 class="wp-block-heading font-serif text-2xl text-stone-900 mb-2">Christmas Eve Service</h3><!-- /wp:heading --><!-- wp:paragraph {"className":"text-stone-500 text-sm mb-3"} --><p class="text-stone-500 text-sm mb-3">🕐 5:00 PM &amp; 11:00 PM &nbsp; 📍 Main Sanctuary</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"text-stone-600 text-sm"} --><p class="text-stone-600 text-sm">Join us for a beautiful candlelight Christmas Eve service, a beloved annual tradition.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->

<!-- wp:group {"className":"bg-white border border-stone-200 rounded-2xl p-6 flex flex-col md:flex-row gap-6 hover:shadow-lg hover:border-orange-200 transition-all"} --><div class="wp-block-group bg-white border border-stone-200 rounded-2xl p-6 flex flex-col md:flex-row gap-6 hover:shadow-lg hover:border-orange-200 transition-all"><!-- wp:group {"className":"text-center bg-stone-50 rounded-xl p-4 min-w-[80px] flex flex-col items-center justify-center"} --><div class="wp-block-group text-center bg-stone-50 rounded-xl p-4 min-w-[80px] flex flex-col items-center justify-center"><!-- wp:paragraph {"className":"text-orange-500 font-bold uppercase text-xs tracking-wider"} --><p class="text-orange-500 font-bold uppercase text-xs tracking-wider">Jan</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"font-serif text-4xl text-stone-900 leading-none"} --><p class="font-serif text-4xl text-stone-900 leading-none">7</p><!-- /wp:paragraph --></div><!-- /wp:group --><!-- wp:group {"className":"flex-grow"} --><div class="wp-block-group flex-grow"><!-- wp:paragraph {"className":"text-orange-500 text-xs font-bold uppercase tracking-widest mb-1"} --><p class="text-orange-500 text-xs font-bold uppercase tracking-widest mb-1">Community</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"font-serif text-2xl text-stone-900 mb-2"} --><h3 class="wp-block-heading font-serif text-2xl text-stone-900 mb-2">New Year, New You Kickoff</h3><!-- /wp:heading --><!-- wp:paragraph {"className":"text-stone-500 text-sm mb-3"} --><p class="text-stone-500 text-sm mb-3">🕐 6:00 PM &nbsp; 📍 Fellowship Hall</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"text-stone-600 text-sm"} --><p class="text-stone-600 text-sm">Kick off the new year with our church family. Dinner provided.</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->

</div><!-- /wp:group -->
</section>
<!-- /wp:group -->
';
}
