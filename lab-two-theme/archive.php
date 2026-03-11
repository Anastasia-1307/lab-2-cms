<?php get_header(); ?>
<main>
    <h1>
        <?php 
        if(is_category()) {
            echo 'Categorie: '.single_cat_title('', false);
        } elseif (is_tag()) {
            echo 'Etichetă: '.single_tag_title('', false);
        } elseif (is_author()) {
            echo 'Autor: '.get_the_author();
        } elseif (is_date()) {
            echo 'Arhivă: '.get_the_date('F Y');
        } else {
            echo 'Arhivă postări';
        }
        ?>
        </h1>
        <?php if(have_posts()):?>
            <?php while(have_posts()): the_post();?>
            <article>
                <h2><a href="<?php the_permalink();?>"><?php the_title();?></a></h2>
                      <p>Publicat la: <?php the_date(); ?> de <?php the_author(); ?></p>
                      
                <p><?php the_excerpt();?></p>
            </article>
            <?php endwhile;?>
            <div class="pagination">
            <?php
            the_posts_pagination(array(
                'mid_size' => 2,
                'prev_text' => '« Anterior',
                'next_text' => 'Următor »'
            ));
            ?>
        </div>

    <?php else : ?>
        <p>Nu există postări în această arhivă.</p>
    <?php endif; ?>

</main>

<?php get_sidebar(); ?>
<?php get_footer(); ?>