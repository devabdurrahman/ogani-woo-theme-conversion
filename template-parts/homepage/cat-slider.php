<!-- Categories Section Begin -->
<?php if(get_theme_mod('display_categories_slider')): ?>
    <section class="categories">
        <div class="container">
            <div class="row">
                <div class="categories__slider owl-carousel">
                    <?php
                    $product_categories = get_terms(
                        array(
                            'taxonomy'   => 'product_cat',
                            'hide_empty' => true,
                        )
                    );
                    if ( ! empty( $product_categories ) && ! is_wp_error( $product_categories ) ) :

                        foreach ( $product_categories as $category ) :

                            $thumbnail_id = get_term_meta(
                                $category->term_id,
                                'thumbnail_id',
                                true
                            );

                            $image_url = wp_get_attachment_url( $thumbnail_id );

                            $category_link = get_term_link( $category );
                    ?>
                    <div class="col-lg-3">
                        <div class="categories__item set-bg" data-setbg="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $category->name ); ?>">
                            <h5><a href="<?php echo esc_url( $category_link ); ?>"><?php echo esc_html( $category->name ); ?></a></h5>
                        </div>
                    </div>
                    <?php

                    endforeach;

                    endif;
                    ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
    <!-- Categories Section End -->