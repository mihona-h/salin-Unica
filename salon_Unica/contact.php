<?php get_header("alt"); ?>

<main>
    <section id="contact">
        <div class="form__inner">
            <div class="form__frame">
                <img src="<?php echo get_template_directory_uri(); ?>/img/contact_flame.png" alt="インデックスタブ">
                <a href="<?php echo home_url('/reservation'); ?>" class="reservation__index-label">Reservation / 予約</a>
                <p class="contact__index-label index-label-bold">Contact / お問い合わせ</p>
            </div>

            <!-- Contact Form 7 問い合わせフォームを表示 -->
            <div class="form__text cf7-wrapper">
                <?php
                    // CF7 フォームのショートコード
                    echo do_shortcode('[contact-form-7 id="96b3d2c" title="Contact"]');
                ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>



<!-- JS：画像ボタンでCF7送信 -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('customBookingBtn');
    if(!btn) return;

    btn.addEventListener('click', function(e){
        e.preventDefault();

        // 最初のCF7フォームを取得
        const form = document.querySelector('.wpcf7 form');
        if(!form) return;

        // CF7公式の submit ボタンを取得
        const submit = form.querySelector('input[type="submit"]');
        if(!submit) return;

        // CF7の公式 submit click を発火
        submit.click();
    });
});
</script>