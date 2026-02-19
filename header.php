<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>九州とんこつうま馬</title> <?php // ※タイトルは後で動的に変更可能 
                                ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kiwi+Maru&family=Shippori+Mincho&display=swap" rel="stylesheet">
    <?php // WordPressがCSSやJSを読み込むために必須 
    ?>
    <?php wp_head(); ?>
</head>

<?php // ページごとにクラスを付けるとCSSで便利 
?>

<body <?php body_class(); ?>>
    <div id="wrapper"> <?php // サイト全体を囲う 
                        ?>

        <header class="site-header">
            <div class="header-inner">

                <?php // ロゴは直接書き込み 
                ?>
                <h1 class="site-logo">
                    <?php // トップページへのリンク 
                    ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>">
                        <?php // ロゴ画像を /images/logo.png などに配置する場合 
                        ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/images/logo.png" alt="うま馬">
                    </a>
                </h1>

                <button class="hamburger-btn" aria-label="メニューを開く">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <?php // ナビゲーションも直接書き込み 
                ?>
                <nav class="global-nav">
                    <ul>
                        <li><a href="#concept">こだわり</a></li>
                        <li><a href="#menu">お品書き</a></li>
                        <li><a href="#info">店舗情報</a></li>
                        <li><a href="#instagram">Instagram</a></li>
                    </ul>
                </nav>

            </div>
        </header>

        <main> <?php // メインコンテンツ開始 (footer.phpで閉じます) 
                ?>