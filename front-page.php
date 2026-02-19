<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>九州とんこつうま馬</title>
    <link rel="stylesheet" href="css/main.css">
</head>

<body>
    <?php get_header(); ?>

    <div class="background-fixed"></div>
    <section id="concept" class="concept">
        <!-- <h2>こだわり</h2> -->
        <p>
            <strong>自慢の博多風とんこつスープ</strong><br>
            当店のスープは豚を使用し、野菜の風味を生かしながら（又、獣臭を取り除きながら）二十時間以上煮込んだものです。<br> スープが白くて、とろりとしているのは長時間沸騰状態で煮込む事によって、寸胴に張った水と骨や肉の油が乳化結合する為です。<br> 心をこめて作りあげたとんこつラーメンを是非ご賞味ください。
        </p>
    </section>

    <div class="wood_back">

        <section id="menu" class="menu">
            <h2>お品書き</h2>

            <div class="menu-list"> <?php
                                    // 取得する投稿の条件を指定
                                    $args = array(
                                        'post_type' => 'menu',
                                        'posts_per_page' => 3,
                                        'orderby' => 'date',
                                        'order' => 'ASC',
                                    );

                                    // データベースに問い合わせ
                                    $menu_query = new WP_Query($args);

                                    // 投稿データが1件以上あれば、ループを開始
                                    if ($menu_query->have_posts()) :
                                        while ($menu_query->have_posts()) : $menu_query->the_post();
                                    ?>

                        <div class="menu-item">

                            <?php // ★アイキャッチ画像が設定されているかチェック
                                            if (has_post_thumbnail()) : ?>
                                <div class="menu-image">
                                    <?php // ★アイキャッチ画像を表示 ('medium' サイズを指定)
                                                the_post_thumbnail('medium'); ?>
                                </div>
                            <?php endif; ?>

                            <div class="menu-details">

                                <?php // タイトル (商品名) を表示 
                                ?>
                                <h3><?php the_title(); ?></h3>

                                <?php // ACFで登録した 'price' フィールドの値を取得
                                            $price = get_field('price');

                                            // 価格が入力されている場合のみ表示
                                            if ($price):
                                ?>
                                    <p>¥<?php echo esc_html($price); ?></p>
                                <?php endif; ?>



                            </div>

                        </div>
                    <?php
                                        endwhile; // whileループの終了
                                    else : // 投稿データが1件もなかった場合
                    ?>
                    <p>現在、準備中です。</p>
                <?php
                                    endif; // if文の終了

                                    // 取得した投稿の総件数をチェック
                                    $total_posts = $menu_query->found_posts;

                                    // 総件数が3件より多い場合（4件以上ある場合）にボタンを表示
                                    if ($total_posts > 3) :
                ?>
                    <div class="more-button-wrapper">
                        <a href="<?php echo esc_url(home_url('/menu-archive/')); ?>" class="more-button">
                            もっと見る
                        </a>
                    </div>
                <?php
                                    endif;

                                    // 投稿データをリセット
                                    wp_reset_postdata();
                ?>

            </div>
        </section>

        <section id="info" class="info">
            <h2>店舗情報</h2>

            <div class="info-wrapper">
                <div class="info-photo-content">

                    <figure class="tenpo-img">
                        <img src="http://xs900247.xsrv.jp/umauma_test/wp-content/themes/uma/images/front.jpg">
                    </figure>

                </div>

                <div class="info-text-content">

                    <div class="info-item">
                        <h3>店名</h3>
                        <p>九州とんこつ　うま馬</p>
                    </div>

                    <div class="info-item">
                        <h3>住所</h3>
                        <p>山形県山形市深町2丁目12-14</p>
                    </div>

                    <div class="info-item">
                        <h3>電話番号</h3>
                        <p>090-6348-3578</p>
                    </div>

                    <div class="info-item">
                        <h3>営業時間</h3>
                        <p>
                            [月] 11:00〜14:30
                            <br>
                            [火～金] 11:00〜14:30 / 18:00〜20:30
                            <br>
                            [土] 11:00〜20:30
                            <br>
                            [日] 11:00〜19:30
                            <br>
                            定休日：なし
                        </p>
                    </div>
                </div>
                <div class="info-map-content">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3134.0171628195244!2d140.3118370120038!3d38.232709071756226!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x5f8bb5d469c30297%3A0x28e14a870ea9aec4!2z5Lmd5bee44Go44KT44GT44GkIOOBhuOBvummrA!5e0!3m2!1sja!2sjp!4v1761785987435!5m2!1sja!2sjp" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </section>
    </div>

    <section id="instagram" class="instagram-section">
        <h2>Instagram</h2>
        <div class="instagram-feed">
            <?php
            ?>
            <p></p>
        </div>
    </section>

    <?php get_footer(); ?>
</body>

</html>