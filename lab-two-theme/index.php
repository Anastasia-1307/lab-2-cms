<?php 
get_header();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts</title>
</head>
<body>
    <h1>Ultimele 5 postări</h1>
<?php
// interogare pentru ultimele 5 postari
$args = array('posts_per_page' => 5);
$latest_posts = new WP_Query($args);
if($latest_posts->have_posts()):
    while($latest_posts->have_posts()):
        $latest_posts->the_post();
        ?>
        <div>
            <h2><a href="<?php the_permalink();?>"><?php the_title();?></a></h2>
            <p><?php the_excerpt();?></p>
    </div>
    <?php endwhile;
    wp_reset_postdata(); // reseteaza datele dupa bucla
    else:
        echo "Nu există postări.";
endif;
?>
<?php get_sidebar();?>
</div>
</body>
</html>
<?php
get_footer();
?>