<?php get_header("alt");?>

<main>
    <section id="reservation">
        <div class="form__inner">
            <div class="form__frame">
                <img class="responsive__frame" src="<?php echo get_template_directory_uri(); ?>/img/reservation_flame.png" alt="インデックスタブ">
                <img class="reservation__frame" src="<?php echo get_template_directory_uri(); ?>/img/reservation_sp-frame.png" alt="インデックスタブ">
                <p class="reservation__index-label index-label-bold">Reservation / 予約</p>
                <a href="<?php echo home_url('/contact'); ?>" class="contact__index-label">Contact / お問い合わせ</a>
            </div>
        
            <div class="form__text">
                <div class="form__reservation">
                  <?php echo do_shortcode('[booking_package id=3]'); ?>
                </div>

            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>


