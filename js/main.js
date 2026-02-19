document.addEventListener('DOMContentLoaded', function () {

    // アニメーションさせたい要素（.menu-item）をすべて取得
    const targets = document.querySelectorAll('.menu-item');

    // 画面内に入ったかどうかを判定するコールバック関数
    function callback(entries, observer) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // 画面内に入った要素に 'is-visible' クラスを追加
                entry.target.classList.add('is-visible');

                observer.unobserve(entry.target);
            }
        });
    }

    const options = {
        root: null, // root: null はビューポート（画面全体）を指す
        rootMargin: '0px 0px -10% 0px',
        threshold: 0 // ほんの少しでも見えたら判定
    };

    const observer = new IntersectionObserver(callback, options);

    targets.forEach(target => {
        observer.observe(target);
    });

});

const hamburgerBtn = document.querySelector('.hamburger-btn');
const globalNav = document.querySelector('.global-nav');

// ボタンがクリックされたら
if (hamburgerBtn) {
    hamburgerBtn.addEventListener('click', function () {
        // ボタンとナビに 'is-active' クラスをトグル（付け外し）する
        this.classList.toggle('is-active');
        globalNav.classList.toggle('is-active');
    });
}

// メニュー内のリンクがクリックされたら閉じる
const navLinks = document.querySelectorAll('.global-nav a');
navLinks.forEach(link => {
    link.addEventListener('click', function () {
        hamburgerBtn.classList.remove('is-active');
        globalNav.classList.remove('is-active');
    });
});