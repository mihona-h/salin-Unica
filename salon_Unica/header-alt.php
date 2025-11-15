<!DOCTYPE html>
<html lang="jp">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>salon Unica</title>
    <meta name="description" content="完全プライベートサロン、丁寧な施術でくつろげる空間を提供　予約可能">

    <?php wp_head(); ?>
</head>

<body class="form-page">
    
    <header>
        <div class="header__inner">
            <h1 class="logo"><a href="<?php echo home_url("/"); ?>"><span>salon</span>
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
                        <a href="<?php echo home_url( '/' ); ?>">
                            <p class="nav-list__ruby">トップ</p>
                            <p class="nav-list">Top</p>
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/img/nav_hover.png' ); ?>" alt="">
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url( home_url( '/' ) . '#philosophy' ); ?>">
                            <p class="nav-list__ruby">Unicaの想い</p>
                            <p class="nav-list">Philosophy</p>
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/img/nav_hover.png' ); ?>" alt="">
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url( home_url( '/' ) . '#gallery' ); ?>">
                            <p class="nav-list__ruby">ギャラリー</p>
                            <p class="nav-list">Gallery</p>
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/img/nav_hover.png' ); ?>" alt="">
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url( home_url( '/' ) . '#menu' ); ?>">
                            <p class="nav-list__ruby">メニュー</p>
                            <p class="nav-list">Menu</p>
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/img/nav_hover.png' ); ?>" alt="">
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url( home_url( '/' ) . '#salon-info' ); ?>">
                            <p class="nav-list__ruby">サロン情報</p>
                            <p class="nav-list">Salon Info</p>
                            <img src="<?php echo esc_url( get_template_directory_uri() . '/img/nav_hover.png' ); ?>" alt="">
                        </a>
                    </li>
                </ul>
            </nav>
        </div> 
    </header>