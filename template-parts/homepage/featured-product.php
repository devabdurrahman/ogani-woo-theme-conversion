<!-- Featured Section Begin -->
<?php if(get_theme_mod('display_featured_products')): ?>
    <section class="featured spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2><?php echo get_theme_mod("display_featured_products_title"); ?></h2>
                    </div>
                </div>
            </div>
            <?php echo do_shortcode( '[products limit="8"]' ); ?>
        </div>
    </section>
<?php endif; ?>
    <!-- Featured Section End -->