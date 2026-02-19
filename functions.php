<?php

function ramen_theme_scripts()
{
    wp_enqueue_style('ramen-style', get_stylesheet_uri());

    wp_enqueue_style('ramen-main-style', get_template_directory_uri() . '/css/main.css');
    wp_enqueue_script('ramen-main-js', get_template_directory_uri() . '/js/main.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'ramen_theme_scripts');


function create_menu_post_type()
{
    register_post_type(
        'menu',
        array(
            'labels' => array(
                'name' => 'メニュー',
                'singular_name' => 'メニュー'
            ),
            'public' => true,
            'has_archive' => true, // 一覧ページの要否
            'menu_position' => 5, // 管理画面メニューの表示位置 
            'supports' => array('title', 'thumbnail'), // 'title'(商品名)と 'thumbnail'(商品画像) を使う
            'menu_icon' => 'dashicons-food', // アイコン
        )
    );
}
add_action('init', 'create_menu_post_type');

if (function_exists('add_theme_support')) {
    add_theme_support('post-thumbnails');
}
