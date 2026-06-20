<?php 
get_header();

get_template_part( "template-parts/shop/banner" );
?>

<section class="product spad">
    <div class="container">
        <div class="row">
        	<div class="col-lg-3 col-md-5">
                <div class="sidebar">
                    <?php get_sidebar(); ?>
                </div>
            </div>
            <div class="col-lg-9 col-md-7">
                <?php 
                    while(have_posts()){
                        the_post();
                        the_content();
                    }
                ?>
            </div>
		</div>
	</div>
</section>

<?php
get_footer();
?>