<?php get_header(); // header.php を読み込む 
?>

<main>
    <section class="page-hero-section">
        <div class="hero-title">
            <h2><?php the_title(); ?></h2>
        </div>
    </section>

    <section id="menu" class="menu-section page-menu-list">

        <div class="menu-list">

            <?php
            // 取得する投稿の条件を指定
            $args = array(
                'post_type' => 'menu',      // 投稿タイプが 'menu'
                'posts_per_page' => -1,     // ★★★「-1」で全件取得 ★★★
                'orderby' => 'date',      // 登録した日付順
                'order' => 'ASC',         // 昇順 (古い順)
            );

            // データベースに問い合わせ
            $menu_query = new WP_Query($args);

            if ($menu_query->have_posts()) :
                while ($menu_query->have_posts()) : $menu_query->the_post();
            ?>

                    <div class="menu-item">

                        <?php if (has_post_thumbnail()) : ?>
                            <div class="menu-image">
                                <?php the_post_thumbnail('medium'); ?>
                            </div>
                        <?php endif; ?>

                        <div class="menu-details">
                            <h3><?php the_title(); ?></h3>
                            <?php $price = get_field('price');
                            if ($price): ?>
                                <p>¥<?php echo esc_html($price); ?></p>
                            <?php endif; ?>
                        </div>

                    </div>
                <?php
                endwhile;
            else :
                ?>
                <p>現在、準備中です。</p>
            <?php
            endif;
            wp_reset_postdata();
            ?>

        </div>
    </section>

</main>

<?php get_footer(); // footer.php を読み込む 
?>