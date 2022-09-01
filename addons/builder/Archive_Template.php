<?php
defined( 'ABSPATH' ) || exit;

get_header();

do_action( 'wopb_before_content' );

$page_id = wopb_function()->conditions('return');

$width = get_post_meta($page_id, '__wopb_container_width', true);

if ($width) {
    echo '<div class="wopb-builder-container product" style="max-width: '.esc_attr($width).'px; margin: 0 auto;">';
}
if( is_checkout()) {
    $checkout = WC()->checkout();
    // do_action( 'woocommerce_before_checkout_form', $checkout );

    // If checkout registration is disabled and not logged in, the user cannot checkout.
    if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
        echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
        return;
    }

    echo '<form name="checkout" method="post" class="checkout woocommerce-checkout wopb-checkout-form" action="'. esc_url( wc_get_checkout_url() ).'" enctype="multipart/form-data">
    ';
}


if ($page_id) {
    if ( have_posts() ) :
        the_post();
        if ($page_id) {
            $content_post = get_post($page_id);
            $content = $content_post->post_content;
            if (has_blocks($content)) {
                $blocks = parse_blocks( $content );
                foreach ( $blocks as $block ) {
                    echo do_shortcode(render_block( $block ));
                }
            } else {
                the_content();
            }
        }
    endif;
}
if( is_checkout()) {
    echo '</form>';
    do_action( 'woocommerce_after_checkout_form', $checkout ); 
}

if ($width) {
    echo '</div>';
}

do_action( 'wopb_after_content' );

get_footer();