<?php
defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
    return;
}

$image_url = wp_get_attachment_image_url(
    $product->get_image_id(),
    'woocommerce_thumbnail'
);

?>
<?php if(is_shop()){ ?>
<div <?php wc_product_class( 'col-lg-4 col-md-4 col-sm-6 mix' ); ?>>
<?php }else{ ?>
<div <?php wc_product_class( 'col-lg-3 col-md-4 col-sm-6 mix' ); ?>>
<?php } ?>

    <div class="featured__item">

        <div class="featured__item__pic set-bg" data-setbg="<?php echo esc_url( $image_url ); ?>">

            <ul class="featured__item__pic__hover">

                <li>
                    <a href="#">
                        <i class="fa fa-heart"></i>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <i class="fa fa-retweet"></i>
                    </a>
                </li>

                <li>
                    <a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>"
				       data-quantity="1"
				       class="add_to_cart_button ajax_add_to_cart"
				       data-product_id="<?php echo esc_attr( $product->get_id() ); ?>"
				       aria-label="<?php echo esc_attr( $product->add_to_cart_description() ); ?>">

				        <i class="fa fa-shopping-cart"></i>

				    </a>
                </li>

            </ul>

        </div>

        <div class="featured__item__text">

            <h6>
                <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </h6>

            <h5>
                <?php echo $product->get_price_html(); ?>
            </h5>

        </div>

    </div>

</div>