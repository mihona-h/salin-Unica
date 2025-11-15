<!DOCTYPE html>
<html lang="jp">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>salon Unica</title>
    <meta name="description" content="完全プライベートサロン、丁寧な施術でくつろげる空間を提供　予約可能">

    <?php wp_head(); ?>
</head>

<body>
    <header>
        <div class="header__inner">
            <h1 class="logo"><a href="<?php echo home_url(); ?>"><span>salon</span>
                                                                    <br>Unica</a></h1>
    
            <div class="hamburger" aria-label="メニューを開閉">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <div class="mask"></div>
            <nav>
                <ul>
                    <li>
                        <a href="#">
                            <p class="nav-list__ruby">トップ</p>
                            <p class="nav-list">Top</p>
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/img/nav_hover.png' ); ?>" alt="">
                        </a>
                    </li>
                    <li>
                        <a href="#philosophy">
                            <p class="nav-list__ruby">Unicaの想い</p>
                            <p class="nav-list">Philosophy</p>
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/img/nav_hover.png' ); ?>" alt="">
                        </a>
                    </li>
                    <li>
                        <a href="#gallery">
                            <p class="nav-list__ruby">ギャラリー</p>
                            <p class="nav-list">Gallery</p>
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/img/nav_hover.png' ); ?>" alt="">
                        </a>
                    </li>
                    <li>
                        <a href="#menu">
                            <p class="nav-list__ruby">メニュー</p>
                            <p class="nav-list">Menu</p>
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/img/nav_hover.png' ); ?>" alt="">
                        </a>
                    </li>
                    <li>
                        <a href="#salon-info">
                            <p class="nav-list__ruby">サロン情報</p>
                            <p class="nav-list">Salon Info</p>
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/img/nav_hover.png' ); ?>" alt="">
                        </a>
                    </li>
                    <li class="nav__item--responsive">
                        <a href="<?php echo get_permalink( get_page_by_path('reservation') ); ?>">
                            <p class="nav-list__ruby">予約</p>
                            <p class="nav-list">reservation</p>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo get_permalink( get_page_by_path('contact') ); ?>">
                            <p class="nav-list__ruby">お問い合わせ</p>
                            <p class="nav-list">Contact</p>
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/img/nav_hover.png' ); ?>" alt="">
                        </a>
                    </li>
                </ul>
            </nav>
        </div> 
    </header>