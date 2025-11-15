<?php
add_action('wp_enqueue_scripts', 'add_styles');
// wp_enqueue_scripts → add_stylesの順で読み込み

function add_styles()
{
    wp_register_style(
        'reset_style',
        get_template_directory_uri() . '/css/reset.css',
        array(),
        '1.0'
    );

    // google fonts
    wp_register_style(
        'google-fonts_style',
        'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;700&display=swap',
        array(),
        '1.0'
    );

    
    // Leaflet CSS
    wp_enqueue_style(
        'leaflet-css',
        'https://unpkg.com/leaflet/dist/leaflet.css',
        array(),
        '1.9.4'
    );
    
    // slick CSS
    wp_enqueue_style(
        'slick-css',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css',
        array(),
        '1.8.1'
    );
    
    wp_enqueue_style(
        'slick-theme-css',
        'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.css',
        array('slick-css'),
        '1.9.0'
    );
    
    // main style
    wp_enqueue_style(   
        'main_style',  //  ハンドル名（識別ID）
        get_template_directory_uri() . '/css/style.css',  // 読み込むCSSのURL
        array('reset_style', 'google-fonts_style', 'leaflet-css', 'slick-theme-css'), // 読み込み順
        '1.0'  // バージョン
    );

    // Leaflet JS
    wp_enqueue_script(
        'leaflet-js',
        'https://unpkg.com/leaflet/dist/leaflet.js',
        array(),
        '1.9.4',
        true
    );

    // slick JS
    wp_enqueue_script(
        'slick-js',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js',
        array('jquery'), // slickはjQuery依存
        '1.8.1',
        true
    );

    // main JS（Leaflet のあとに読み込む）
    wp_enqueue_script(
        'main_script',
        get_template_directory_uri() . '/js/main.js',
        array('leaflet-js', 'slick-js'), // slick-jsも依存に追加してOK
        '1.0',
        true
    );
}
?>
