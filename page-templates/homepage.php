<?php  
/*
*
* Template Name: Homepage
*
*/
get_header();

?>
    
    <?php get_template_part( "template-parts/homepage/banner" ); ?>
    <?php get_template_part( "template-parts/homepage/cat-slider" ); ?>
    <?php get_template_part( "template-parts/homepage/featured-product" ); ?>
    <?php get_template_part( "template-parts/homepage/promo-banner" ); ?> 
    <?php get_template_part( "template-parts/homepage/latest-products" ); ?>
    <?php get_template_part( "template-parts/homepage/blog" ); ?>


    <?php  
    get_footer();
    ?>
</body>

</html>