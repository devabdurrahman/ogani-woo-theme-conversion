
    <!-- Latest Product Section Begin -->
    <?php if(get_theme_mod("display_latest_products")): ?>
    <section class="latest-product spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="latest-product__text">
                        <h4><?php echo get_theme_mod("display_latest_products_title"); ?></h4>
                        <div class="latest-product__slider owl-carousel">
                            <div class="latest-prdouct__slider__item">
                                <?php 
                                $params = array(
                                    'limit'     => 3,
                                );
                                $products = wc_get_products($params);
                                if ( ! empty($products) ) :
                                    foreach ( $products as $product ) :
                                ?>
                                    <a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" class="latest-product__item">
                                        <div class="latest-product__item__pic">
                                            <?php
                                            echo $product->get_image(
                                                'woocommerce_thumbnail',
                                                array(
                                                    'alt' => $product->get_name(),
                                                )
                                            );
                                            ?>
                                        </div>
                                        <div class="latest-product__item__text">
                                            <h6><?php echo $product->get_name();?></h6>
                                            <span><?php echo $product->get_price_html(); ?></span>
                                        </div>
                                    </a>

                                    <?php endforeach;?>
                                <?php endif; ?>
                            </div>
                            <div class="latest-prdouct__slider__item">
                                <?php 
                                $params = array(
                                    'limit'     => 3,
                                );
                                $products = wc_get_products($params);
                                if ( ! empty($products) ) :
                                    foreach ( $products as $product ) :
                                ?>
                                    <a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" class="latest-product__item">
                                        <div class="latest-product__item__pic">
                                            <?php
                                            echo $product->get_image(
                                                'woocommerce_thumbnail',
                                                array(
                                                    'alt' => $product->get_name(),
                                                )
                                            );
                                            ?>
                                        </div>
                                        <div class="latest-product__item__text">
                                            <h6><?php echo $product->get_name();?></h6>
                                            <span><?php echo $product->get_price_html(); ?></span>
                                        </div>
                                    </a>

                                    <?php endforeach;?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="latest-product__text">
                        <h4><?php echo get_theme_mod("display_latest_products_title"); ?></h4>
                        <div class="latest-product__slider owl-carousel">
                            <div class="latest-prdouct__slider__item">
                                <?php 
                                $params = array(
                                    'limit'     => 3,
                                );
                                $products = wc_get_products($params);
                                if ( ! empty($products) ) :
                                    foreach ( $products as $product ) :
                                ?>
                                    <a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" class="latest-product__item">
                                        <div class="latest-product__item__pic">
                                            <?php
                                            echo $product->get_image(
                                                'woocommerce_thumbnail',
                                                array(
                                                    'alt' => $product->get_name(),
                                                )
                                            );
                                            ?>
                                        </div>
                                        <div class="latest-product__item__text">
                                            <h6><?php echo $product->get_name();?></h6>
                                            <span><?php echo $product->get_price_html(); ?></span>
                                        </div>
                                    </a>

                                    <?php endforeach;?>
                                <?php endif; ?>
                            </div>
                            <div class="latest-prdouct__slider__item">
                                <?php 
                                $params = array(
                                    'limit'     => 3,
                                );
                                $products = wc_get_products($params);
                                if ( ! empty($products) ) :
                                    foreach ( $products as $product ) :
                                ?>
                                    <a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" class="latest-product__item">
                                        <div class="latest-product__item__pic">
                                            <?php
                                            echo $product->get_image(
                                                'woocommerce_thumbnail',
                                                array(
                                                    'alt' => $product->get_name(),
                                                )
                                            );
                                            ?>
                                        </div>
                                        <div class="latest-product__item__text">
                                            <h6><?php echo $product->get_name();?></h6>
                                            <span><?php echo $product->get_price_html(); ?></span>
                                        </div>
                                    </a>

                                    <?php endforeach;?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="latest-product__text">
                        <h4><?php echo get_theme_mod("display_latest_products_title"); ?></h4>
                        <div class="latest-product__slider owl-carousel">
                            <div class="latest-prdouct__slider__item">
                                <?php 
                                $params = array(
                                    'limit'     => 3,
                                );
                                $products = wc_get_products($params);
                                if ( ! empty($products) ) :
                                    foreach ( $products as $product ) :
                                ?>
                                    <a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" class="latest-product__item">
                                        <div class="latest-product__item__pic">
                                            <?php
                                            echo $product->get_image(
                                                'woocommerce_thumbnail',
                                                array(
                                                    'alt' => $product->get_name(),
                                                )
                                            );
                                            ?>
                                        </div>
                                        <div class="latest-product__item__text">
                                            <h6><?php echo $product->get_name();?></h6>
                                            <span><?php echo $product->get_price_html(); ?></span>
                                        </div>
                                    </a>

                                    <?php endforeach;?>
                                <?php endif; ?>
                            </div>
                            <div class="latest-prdouct__slider__item">
                                <?php 
                                $params = array(
                                    'limit'     => 3,
                                );
                                $products = wc_get_products($params);
                                if ( ! empty($products) ) :
                                    foreach ( $products as $product ) :
                                ?>
                                    <a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" class="latest-product__item">
                                        <div class="latest-product__item__pic">
                                            <?php
                                            echo $product->get_image(
                                                'woocommerce_thumbnail',
                                                array(
                                                    'alt' => $product->get_name(),
                                                )
                                            );
                                            ?>
                                        </div>
                                        <div class="latest-product__item__text">
                                            <h6><?php echo $product->get_name();?></h6>
                                            <span><?php echo $product->get_price_html(); ?></span>
                                        </div>
                                    </a>

                                    <?php endforeach;?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="col-lg-4 col-md-6">
                    <div class="latest-product__text">
                        <h4><?php echo get_theme_mod("display_top_rated_products_title"); ?></h4>
                        <div class="latest-product__slider owl-carousel">
                            <div class="latest-prdouct__slider__item">
                                <a href="#" class="latest-product__item">
                                    <div class="latest-product__item__pic">
                                        <img src="<?php echo get_template_directory_uri()?>/assets/img/latest-product/lp-1.jpg" alt="">
                                    </div>
                                    <div class="latest-product__item__text">
                                        <h6>Crab Pool Security</h6>
                                        <span>$30.00</span>
                                    </div>
                                </a>
                                <a href="#" class="latest-product__item">
                                    <div class="latest-product__item__pic">
                                        <img src="<?php echo get_template_directory_uri()?>/assets/img/latest-product/lp-2.jpg" alt="">
                                    </div>
                                    <div class="latest-product__item__text">
                                        <h6>Crab Pool Security</h6>
                                        <span>$30.00</span>
                                    </div>
                                </a>
                                <a href="#" class="latest-product__item">
                                    <div class="latest-product__item__pic">
                                        <img src="<?php echo get_template_directory_uri()?>/assets/img/latest-product/lp-3.jpg" alt="">
                                    </div>
                                    <div class="latest-product__item__text">
                                        <h6>Crab Pool Security</h6>
                                        <span>$30.00</span>
                                    </div>
                                </a>
                            </div>
                            <div class="latest-prdouct__slider__item">
                                <a href="#" class="latest-product__item">
                                    <div class="latest-product__item__pic">
                                        <img src="<?php echo get_template_directory_uri()?>/assets/img/latest-product/lp-1.jpg" alt="">
                                    </div>
                                    <div class="latest-product__item__text">
                                        <h6>Crab Pool Security</h6>
                                        <span>$30.00</span>
                                    </div>
                                </a>
                                <a href="#" class="latest-product__item">
                                    <div class="latest-product__item__pic">
                                        <img src="<?php echo get_template_directory_uri()?>/assets/img/latest-product/lp-2.jpg" alt="">
                                    </div>
                                    <div class="latest-product__item__text">
                                        <h6>Crab Pool Security</h6>
                                        <span>$30.00</span>
                                    </div>
                                </a>
                                <a href="#" class="latest-product__item">
                                    <div class="latest-product__item__pic">
                                        <img src="<?php echo get_template_directory_uri()?>/assets/img/latest-product/lp-3.jpg" alt="">
                                    </div>
                                    <div class="latest-product__item__text">
                                        <h6>Crab Pool Security</h6>
                                        <span>$30.00</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="latest-product__text">
                        <h4><?php echo get_theme_mod("display_review_products_title"); ?></h4>
                        <div class="latest-product__slider owl-carousel">
                            <div class="latest-prdouct__slider__item">
                                <a href="#" class="latest-product__item">
                                    <div class="latest-product__item__pic">
                                        <img src="<?php echo get_template_directory_uri()?>/assets/img/latest-product/lp-1.jpg" alt="">
                                    </div>
                                    <div class="latest-product__item__text">
                                        <h6>Crab Pool Security</h6>
                                        <span>$30.00</span>
                                    </div>
                                </a>
                                <a href="#" class="latest-product__item">
                                    <div class="latest-product__item__pic">
                                        <img src="<?php echo get_template_directory_uri()?>/assets/img/latest-product/lp-2.jpg" alt="">
                                    </div>
                                    <div class="latest-product__item__text">
                                        <h6>Crab Pool Security</h6>
                                        <span>$30.00</span>
                                    </div>
                                </a>
                                <a href="#" class="latest-product__item">
                                    <div class="latest-product__item__pic">
                                        <img src="<?php echo get_template_directory_uri()?>/assets/img/latest-product/lp-3.jpg" alt="">
                                    </div>
                                    <div class="latest-product__item__text">
                                        <h6>Crab Pool Security</h6>
                                        <span>$30.00</span>
                                    </div>
                                </a>
                            </div>
                            <div class="latest-prdouct__slider__item">
                                <a href="#" class="latest-product__item">
                                    <div class="latest-product__item__pic">
                                        <img src="<?php echo get_template_directory_uri()?>/assets/img/latest-product/lp-1.jpg" alt="">
                                    </div>
                                    <div class="latest-product__item__text">
                                        <h6>Crab Pool Security</h6>
                                        <span>$30.00</span>
                                    </div>
                                </a>
                                <a href="#" class="latest-product__item">
                                    <div class="latest-product__item__pic">
                                        <img src="<?php echo get_template_directory_uri()?>/assets/img/latest-product/lp-2.jpg" alt="">
                                    </div>
                                    <div class="latest-product__item__text">
                                        <h6>Crab Pool Security</h6>
                                        <span>$30.00</span>
                                    </div>
                                </a>
                                <a href="#" class="latest-product__item">
                                    <div class="latest-product__item__pic">
                                        <img src="<?php echo get_template_directory_uri()?>/assets/img/latest-product/lp-3.jpg" alt="">
                                    </div>
                                    <div class="latest-product__item__text">
                                        <h6>Crab Pool Security</h6>
                                        <span>$30.00</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </section>
    <?php endif; ?>
    <!-- Latest Product Section End -->