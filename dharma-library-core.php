<?php
/*
Plugin Name: Dharma Library Core
Description: The core engine for the Digital Dharma Library. Manages all custom post types, taxonomies, and custom fields.
Version: 1.0
Author: Your Name
*/

if (!defined('ABSPATH')) exit;

// 1. Create All Custom Post Types
function dlc_create_post_types() {
    // Texts (Granthas)
    register_post_type('text', [
        'labels' => ['name' => 'Texts', 'singular_name' => 'Text', 'menu_name' => 'Texts (Granthas)'],
        'public' => true, 'has_archive' => true, 'rewrite' => ['slug' => 'texts'],
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt'], 'menu_icon' => 'dashicons-book-alt',
    ]);
    // Discourses (Pravachans)
    register_post_type('discourse', [
        'labels' => ['name' => 'Discourses', 'singular_name' => 'Discourse', 'menu_name' => 'Discourses (Pravachans)'],
        'public' => true, 'has_archive' => true, 'rewrite' => ['slug' => 'discourses'],
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt'], 'menu_icon' => 'dashicons-controls-volumeon',
    ]);
    // Scholars (Vidvans)
    register_post_type('scholar', [
        'labels' => ['name' => 'Scholars', 'singular_name' => 'Scholar', 'menu_name' => 'Scholars (Vidvans)'],
        'public' => true, 'has_archive' => true, 'rewrite' => ['slug' => 'scholars'],
        'supports' => ['title', 'editor', 'thumbnail'], 'menu_icon' => 'dashicons-businessman',
    ]);
    // Events (Satsangs)
    register_post_type('event', [
        'labels' => ['name' => 'Events', 'singular_name' => 'Event', 'menu_name' => 'Events (Satsangs)'],
        'public' => true, 'has_archive' => true, 'rewrite' => ['slug' => 'events'],
        'supports' => ['title', 'editor', 'thumbnail'], 'menu_icon' => 'dashicons-calendar-alt',
    ]);
}
add_action('init', 'dlc_create_post_types');

// 2. Create All Taxonomies
function dlc_create_taxonomies() {
    $cpts = ['text', 'discourse']; // Taxonomies will apply to Texts and Discourses
    register_taxonomy('topic', $cpts, ['label' => 'Topics', 'rewrite' => ['slug' => 'topic'], 'hierarchical' => true]);
    register_taxonomy('language', $cpts, ['label' => 'Languages', 'rewrite' => ['slug' => 'language'], 'hierarchical' => false]);
    register_taxonomy('sampradaya', $cpts, ['label' => 'Lineage (Sampradaya)', 'rewrite' => ['slug' => 'sampradaya'], 'hierarchical' => true]);
}
add_action('init', 'dlc_create_taxonomies');

// 3. Add Custom Meta Boxes for Each Post Type
function dlc_add_meta_boxes() {
    add_meta_box('dlc_text_details', 'Text Details', 'dlc_text_meta_box_html', 'text', 'normal', 'high');
    add_meta_box('dlc_discourse_details', 'Discourse Details', 'dlc_discourse_meta_box_html', 'discourse', 'normal', 'high');
    add_meta_box('dlc_event_details', 'Event Details', 'dlc_event_meta_box_html', 'event', 'normal', 'high');
    add_meta_box('dlc_scholar_details', 'Scholar Details', 'dlc_scholar_meta_box_html', 'scholar', 'side', 'high');
}
add_action('add_meta_boxes', 'dlc_add_meta_boxes');

// 4. HTML for Meta Boxes
function dlc_text_meta_box_html($post) {
    wp_nonce_field('dlc_save_meta_data', 'dlc_nonce');
    // Use the exact same layout as the previous plugin
    $pdf_url = get_post_meta($post->ID, '_dlc_pdf_url', true);
    $buy_url = get_post_meta($post->ID, '_dlc_buy_url', true);
    // ... all other fields from the 'sanskrit-book-manager' plugin go here
    echo '<style>.dlc-field { margin-bottom: 15px; } .dlc-field label { display: block; font-weight: bold; margin-bottom: 5px; } .dlc-field input { width: 100%; }</style>';
    echo '<div class="dlc-field"><label for="dlc_pdf_url">PDF URL (or Upload)</label><input type="text" id="dlc_pdf_url" name="dlc_pdf_url" value="' . esc_url($pdf_url) . '" style="width: 75%; display: inline-block; vertical-align: middle;"><button type="button" id="dlc_upload_btn" class="button">Upload PDF</button></div>';
    echo '<div class="dlc-field"><label for="dlc_buy_url">Buy Now URL</label><input type="text" name="dlc_buy_url" value="' . esc_url($buy_url) . '"></div>';
    // Add all other fields: file_size, pages, year, editor, printer, place, source_name, source_url
    ?> <script> jQuery(document).ready(function($){ $('#dlc_upload_btn').click(function(e){ e.preventDefault(); var u=wp.media({title:'Select PDF',button:{text:'Use this PDF'},multiple:false,library:{type:'application/pdf'}}).on('select',function(){var a=u.state().get('selection').first().toJSON();$('#dlc_pdf_url').val(a.url);}).open();});}); </script> <?php
}

function dlc_discourse_meta_box_html($post) {
    wp_nonce_field('dlc_save_meta_data', 'dlc_nonce');
    $embed_url = get_post_meta($post->ID, '_dlc_embed_url', true);
    $audio_url = get_post_meta($post->ID, '_dlc_audio_url', true);
    echo '<div class="dlc-field"><label for="dlc_embed_url">Video Embed URL (YouTube, Vimeo)</label><input type="text" name="dlc_embed_url" value="' . esc_url($embed_url) . '"></div>';
    echo '<div class="dlc-field"><label for="dlc_audio_url">Audio File URL (MP3)</label><input type="text" name="dlc_audio_url" value="' . esc_url($audio_url) . '"></div>';
}

function dlc_event_meta_box_html($post) {
    wp_nonce_field('dlc_save_meta_data', 'dlc_nonce');
    $start_date = get_post_meta($post->ID, '_dlc_start_date', true);
    $end_date = get_post_meta($post->ID, '_dlc_end_date', true);
    $location = get_post_meta($post->ID, '_dlc_location', true);
    echo '<div class="dlc-field"><label for="dlc_start_date">Start Date & Time</label><input type="datetime-local" name="dlc_start_date" value="' . esc_attr($start_date) . '"></div>';
    echo '<div class="dlc-field"><label for="dlc_end_date">End Date & Time</label><input type="datetime-local" name="dlc_end_date" value="' . esc_attr($end_date) . '"></div>';
    echo '<div class="dlc-field"><label for="dlc_location">Location / Venue</label><input type="text" name="dlc_location" value="' . esc_attr($location) . '"></div>';
}

function dlc_scholar_meta_box_html($post) {
    // This connects scholars to texts and discourses
    wp_nonce_field('dlc_save_meta_data', 'dlc_nonce');
    // For a truly big project, this would be a searchable dropdown. For simplicity, we'll use a text field.
    // We'll link them using taxonomies instead for this project.
    echo '<p>Associate this scholar with Texts and Discourses by adding them as an Author on the respective pages.</p>';
}

// 5. Save All Meta Data
function dlc_save_meta_data($post_id) {
    if (!isset($_POST['dlc_nonce']) || !wp_verify_nonce($_POST['dlc_nonce'], 'dlc_save_meta_data')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $fields = [
        '_dlc_pdf_url'      => 'dlc_pdf_url', '_dlc_buy_url'      => 'dlc_buy_url',
        '_dlc_embed_url'    => 'dlc_embed_url', '_dlc_audio_url'    => 'dlc_audio_url',
        '_dlc_start_date'   => 'dlc_start_date', '_dlc_end_date'     => 'dlc_end_date',
        '_dlc_location'     => 'dlc_location',
    ];

    foreach ($fields as $key => $name) {
        if (isset($_POST[$name])) {
            $value = (strpos($name, '_url') !== false) ? esc_url_raw($_POST[$name]) : sanitize_text_field($_POST[$name]);
            update_post_meta($post_id, $key, $value);
        }
    }
}
add_action('save_post', 'dlc_save_meta_data');

// 6. Enqueue media uploader script
function dlc_enqueue_admin_scripts($hook) {
    if ('post.php' != $hook && 'post-new.php' != $hook) return;
    wp_enqueue_media();
}
add_action('admin_enqueue_scripts', 'dlc_enqueue_admin_scripts');

// 7. Add Custom Taxonomies (Author) to Texts and Discourses
function dlc_add_author_taxonomy_to_posts($post_type, $post) {
    if ($post_type == 'text' || $post_type == 'discourse') {
        $scholars = get_posts(['post_type' => 'scholar', 'numberposts' => -1]);
        if (!empty($scholars)) {
            // This is a simplified linking method. For a huge project, an AJAX searchable box would be better.
            register_taxonomy_for_object_type('author', $post_type);
        }
    }
}
add_action('add_meta_boxes', 'dlc_add_author_taxonomy_to_posts', 10, 2);
