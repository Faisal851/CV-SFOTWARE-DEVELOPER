<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package prime_english_classes
 */

$prime_english_classes_footer_background = get_theme_mod('prime_english_classes_footer_background_image');
$prime_english_classes_footer_background_url = '';
if(!empty($prime_english_classes_footer_background)){
    $prime_english_classes_footer_background = absint($prime_english_classes_footer_background);
    $prime_english_classes_footer_background_url = wp_get_attachment_url($prime_english_classes_footer_background);
}

$prime_english_classes_footer_background_color = get_theme_mod('prime_english_classes_footer_background_color', 'var(--primary-color)'); // New line

$prime_english_classes_footer_background_style = '';
if (!empty($prime_english_classes_footer_background_url)) {
    $prime_english_classes_footer_background_style = ' style="background-image: url(\'' . esc_url($prime_english_classes_footer_background_url) . '\'); background-repeat: no-repeat; background-size: cover;"';
} else {
    $prime_english_classes_footer_background_style = ' style="background-color: ' . esc_attr($prime_english_classes_footer_background_color) . ';"'; // Updated line
}
?>

</div>
</div>
</div>
</div>

<footer class="site-footer"<?php echo $prime_english_classes_footer_background_style  ?>>
    <?php if( is_active_sidebar( 'footer-one' ) || is_active_sidebar( 'footer-two' ) || is_active_sidebar( 'footer-three' ) || is_active_sidebar( 'footer-four' ) ){ ?>
        <div class="footer-t">
            <div class="container">
                <div class="row">
                    <?php 
                    if( is_active_sidebar( 'footer-one') ) {
                        echo '<div class="col">';
                        dynamic_sidebar( 'footer-one' ); 
                        echo '</div>';
                    }
                    
                    if( is_active_sidebar( 'footer-two') ) {
                        echo '<div class="col">';
                        dynamic_sidebar( 'footer-two' );
                        echo '</div>';
                    }
                    
                    if( is_active_sidebar( 'footer-three') ) {
                        echo '<div class="col">';
                        dynamic_sidebar( 'footer-three' );
                        echo '</div>';
                    }
                    
                    if( is_active_sidebar( 'footer-four' ) ) {
                        echo '<div class="col">';
                        dynamic_sidebar( 'footer-four' );
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="footer-t">
            <div class="container">
                <div class="row">
                    <!-- Archive -->
                    <aside id="archive" class="widget widget_archive col" role="complementary" aria-label="<?php esc_attr_e('secondsidebar', 'prime-english-classes'); ?>">
                        <h2 class="widget-title"><?php esc_html_e('Archive List', 'prime-english-classes'); ?></h2>
                        <ul>
                            <?php wp_get_archives('type=monthly'); ?>
                        </ul>
                    </aside>
                    <!-- Recent Posts -->
                    <aside id="recent-posts" class="widget widget_recent_posts col" role="complementary" aria-label="<?php esc_attr_e('thirdsidebar', 'prime-english-classes'); ?>">
                        <h2 class="widget-title"><?php esc_html_e('Recent Posts', 'prime-english-classes'); ?></h2>
                        <ul>
                            <?php
                            $args = array(
                                'post_type'      => 'post',
                                'posts_per_page' => 5,
                            );
                            $prime_english_classes_recent_posts = new WP_Query($args);

                            while ($prime_english_classes_recent_posts->have_posts()) : $prime_english_classes_recent_posts->the_post();
                            ?>
                                <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
                            <?php endwhile; ?>
                            <?php wp_reset_postdata(); ?>
                        </ul>
                    </aside>
                    <!-- Categories -->
                    <aside id="categories" class="widget widget_categories col" role="complementary"  aria-label="<?php esc_attr_e('fourthsidebar', 'prime-english-classes'); ?>">
                        <h2 class="widget-title"><?php esc_html_e('Categories', 'prime-english-classes'); ?></h2>
                        <ul>
                            <?php
                            $args = array(
                                'title_li' => '',
                            );
                            wp_list_categories($args);
                            ?>
                        </ul>
                    </aside>
                    <!-- Tags Widget -->
                    <aside id="tags" class="widget widget_tags col" role="complementary" aria-label="<?php esc_attr_e('fifthsidebar', 'prime-english-classes'); ?>">
                        <h2 class="widget-title"><?php esc_html_e('Tags', 'prime-english-classes'); ?></h2>
                        <div class="tag-cloud">
                            <?php wp_tag_cloud(); ?>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    <?php } 
    do_action( 'prime_english_classes_footer' );
    ?>
    <?php if( get_theme_mod( 'prime_english_classes_scroll_to_top',true) == 1 || get_theme_mod( 'prime_english_classes_resp_scroll_top',true) == 1) { ?>
        <a id="button"><i class="<?php echo esc_attr(get_theme_mod('prime_english_classes_scroll_icon','fas fa-arrow-up')); ?>"></i></a>
    <?php } ?>
</footer>
</div>
</div>

<?php wp_footer(); ?>

</body>
</html>