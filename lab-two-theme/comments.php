<?php
if(post_password_required()) {
    return;
}
 ?>

 <div id="comments">
    <h3>Comentarii</h3>
    <?php if(have_comments()):?>
        <ul class="comment-list">
<?php wp_list_comments(array(
    'style' => 'ul',
    'short_ping' => true,
));
?>
    </ul>
    <?php endif; ?>
    <?php comment_form(); ?>
</div>

