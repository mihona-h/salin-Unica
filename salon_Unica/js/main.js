jQuery(function($) {
  // =============== ハンバーガーメニュー ===============
  // ハンバーガーメニューのクリックイベント
  $('.hamburger').on('click', function() {
    // headerにopenクラスが存在する場合
    if ($('body').hasClass('open')) {
      // openクラスを削除
      // openクラスを削除すると、openクラスのCSSがはずれるため、
      // メニューが非表示になる
      $('body').removeClass('open');

    // headerにopenクラスが存在しない場合
    } else {
      // openクラスを追加
      // openクラスを追加すると、openクラスのCSSが適応されるため、
      // メニューが表示される
      $('body').addClass('open');
    }

    $('header nav a').on('click', function() {
      $('body').removeClass('open'); // メニューを閉じる
    });
  });
  
  // ================ ページ内スクロール ===============
  $('a[href^="#"]').click(function () {
    // クリックしたaタグのリンクを取得
    let href = $(this).attr("href");
    // ジャンプ先のid名をセット hrefの中身が#もしくは空欄なら,htmlタグをセット
    let target = $(href == "#" || href == "" ? "html" : href);
    // ページトップからジャンプ先の要素までの距離を取得
    let position = target.offset().top;
    // animateでスムーススクロールを行う   ページトップからpositionだけスクロールする
    // 600はスクロール速度で単位はミリ秒  swingはイージングのひとつ
    $("html, body").animate({ scrollTop: position }, 900, "swing");
    // urlが変化しないようにfalseを返す
    return false; 
  });
  
  // =============== gallery ===============
  // .slide__innerでラップでslickにtransformの影響を与えない
  $('.slide').each(function(){
    if(!$(this).children('.slide__inner').length){
      $(this).children().wrapAll('<div class="slide__inner"></div>');
    }
  });

  // slick 初期化（ブレイクポイント無し）
  $('.slide-items').slick({
    autoplay: true,
    arrows: false,
    dots: true,
    slidesToShow: 3,
    slidesToScroll: 1,
    centerMode: true,
    variableWidth: true,
    infinite: true,
  });

// hover / click 用 transform + z-index（clone対応）
function activateSlide(target){
  const $target = $(target);
  const slickIndex = $target.data('slick-index');

  // 元スライドと clone スライドに適用
  $('.slide').filter(function(){
    return $(this).data('slick-index') === slickIndex;
  }).each(function(){
    $(this).find('.slide__inner').css({
      transform: 'scale(1.05)',
      zIndex: 10
    });
    $(this).find('.background_img').css('transform','translate(calc(-50% - 25%), -50%)');
    $(this).find('.main').css('transform','translate(calc(-50% + 25%), -50%)');
  });
}

// 元スライドと clone スライドをリセット
function resetSlide(target){
  const $target = $(target);
  const slickIndex = $target.data('slick-index');

  $('.slide').filter(function(){
    return $(this).data('slick-index') === slickIndex;
  }).each(function(){
    $(this).find('.slide__inner').css({
      transform: 'scale(1)',
      zIndex: 1
    });
    $(this).find('.background_img').css('transform','translate(-50%, -50%)');
    $(this).find('.main').css('transform','translate(-50%, -50%)');
  });
}

// hover / click イベント（クリック範囲は .slide）
  $('.slide__inner').on('mouseenter', function(){
    activateSlide($(this).closest('.slide'));
    }).on('mouseleave', function(){
    resetSlide($(this).closest('.slide'));
  });

$('.slide__inner').on('click', function(){
  const $slide = $(this).closest('.slide');
  let scale = $(this).css('transform');
  if(scale.includes('1.05')) resetSlide($slide);
  else activateSlide($slide);
});

// slick 初期化後 & resize で全スライドリセット
function resetAllSlides(){
  $('.slide').each(function(){ resetSlide(this); });
}

$('.slide-items').on('setPosition', resetAllSlides);
$(window).on('resize', function(){
  resetAllSlides();
});

//  スライド切り替え時の安定化処理（2枚目問題解消）
$('.slide-items')
  .on('beforeChange', function(event, slick, currentSlide, nextSlide){
    resetAllSlides();
  })
  .on('afterChange', function(event, slick, currentSlide){
    setTimeout(function(){
      slick.setPosition();
      resetAllSlides();
    }, 50);
  });
});








document.addEventListener("DOMContentLoaded", function () {
  // 🔹 document         今開いているHTML全体
  // 🔹 addEventListener 指定した イベント が発生したときに
  // 🔹 DOMContentLoaded ページの HTML が全て読み込まれた時点
  // 🔹 function         処理の本体

  // =============== fade-Up ===============
  const faders = document.querySelectorAll('.fade-up, .fade-opacity, .slide-down, .fade-right');

  const appearOptions = {
    threshold: 0, // 画面に一部見えたら発火
    rootMargin: "0px 0px -100px 0px" // 下から100pxで発火
  };

  const appearOnScroll = new IntersectionObserver(function (entries, observer) {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('active');
      observer.unobserve(entry.target); // 一度表示したら監視終了
    });
  }, appearOptions);

  faders.forEach(fader => {
    appearOnScroll.observe(fader);
  });

  // ================ aside お問い合わせbutton fade-up ===============
    // aside 内の contact__button を取得
    const contactBtn = document.querySelector('.contact__button');

    // スクロールイベント
    window.addEventListener('scroll', () => {
      const scrollY = window.scrollY;

      // 例：スクロールが 500px を超えたら表示
      if (scrollY > 4300) {
        contactBtn.classList.add('active');
      } else {
        contactBtn.classList.remove('active');
      }
    });

  // // =============== scrollbar ===============
 const scissor = document.getElementById('scissor-icon');
const scrollBar = document.getElementById('scroll-bar');
const bottomButton = document.getElementById('bottom-button');

window.addEventListener('scroll', () => {
  const scrollTop = window.scrollY || document.documentElement.scrollTop;
  const docHeight = document.documentElement.scrollHeight - window.innerHeight;
  const scrollPercent = scrollTop / docHeight;

  const barHeight = scrollBar.offsetHeight;
  const buttonHeight = bottomButton.offsetHeight;

  // ハサミ位置（バー + ボタン分まで移動可能）
  const moveMultiplier = 1.1;
  let scissorPos = barHeight * scrollPercent * moveMultiplier;

  const maxPos = barHeight + buttonHeight * 0.5;
  if (scissorPos > maxPos) scissorPos = maxPos;

  // スケール計算
  let scale;
  const buttonThreshold = maxPos / (barHeight + buttonHeight * 0.9); // ボタン付近のスクロール率

  if (scrollPercent < 0.05) {
    scale = 1; // 上部
  } else if (scrollPercent < buttonThreshold) {
    scale = 0.7; // 中間
  } else {
    scale = 0.6; // ボタン付近
  }

  scissor.style.transform = `translate(-50%, ${scissorPos}px) scale(${scale})`;
  scissor.style.transformOrigin = 'center center';
});


// =============== menu ===============
 // アコーディオン矢印クリックで開閉
document.querySelectorAll('details').forEach(details => {
  details.addEventListener('toggle', () => {
    const flex = details.querySelector('.summary-flex');
    const arrow = details.querySelector('.arrow');

    if (details.open) {
      // 今開いた details の flex/arrow に open クラス付与
      flex?.classList.add('open');
      arrow?.classList.add('open');

      //他の details を閉じる
      document.querySelectorAll('details').forEach(other => {
        if (other !== details) {
          other.open = false;
          const otherFlex = other.querySelector('.summary-flex');
          const otherArrow = other.querySelector('.arrow');

          otherFlex?.classList.remove('open');
          otherArrow?.classList.remove('open');
        }
      });

    } else {
      // 🔹 閉じたときは open クラスを外す
      flex?.classList.remove('open');
      arrow?.classList.remove('open');
    }
  });
});



  // =============== Salon Info ===============
  // 🔹 map
  const lat = 34.6536993;
  const lng = 135.5091487;

  const map = L.map('customMap', {
      zoomControl: false,
      attributionControl: false
  }).setView([lat, lng], 16);

  // 地図タイル（淡いブラウン系）
  L.tileLayer('https://{s}.tile.openstreetmap.fr/hot/{z}/{x}/{y}.png', {
      maxZoom: 19
  }).addTo(map);

  // カスタムピン（ブラウン系 #BFA46F に合わせる）
  const brownPin = L.icon({
    iconUrl: 'data:image/svg+xml;base64,' + btoa(`
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="32" viewBox="0 0 24 32">
        <path d="M12 0C5.372 0 0 5.372 0 12c0 9 12 20 12 20s12-11 12-20c0-6.628-5.372-12-12-12z" fill="#BFA46F"/>
        <circle cx="12" cy="12" r="5" fill="#fff"/>
      </svg>
    `),
    iconSize: [24, 32],
    iconAnchor: [12, 32],
  });

  // マーカー設置
  const marker = L.marker([lat, lng], { icon: brownPin }).addTo(map);

  // クリックで Google Map に飛ぶ
  marker.on('click', function() {
    window.open(`https://www.google.com/maps?q=${lat},${lng}`, '_blank');
  });
});


