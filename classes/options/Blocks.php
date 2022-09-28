<?php
namespace WOPB;

defined('ABSPATH') || exit;

class Option_Blocks{
    public function __construct() {
        $this->create_admin_page();
    }

    public static function get_blocks_settings() {
        $arr = array(
            'product_grid' => array(
                'label' => __('Product Grid Blocks', 'product-blocks'),
                'attr' => array(
                    'product_grid_1' => array(
                        'label' => __('Product Grid #1', 'product-blocks'),
                        'default' => true,
                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'assets/img/blocks/product-grid-1.svg'
                    ),
                    'product_grid_2' => array(
                        'label' => __('Product Grid #2', 'product-blocks'),
                        'default' => true,
                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid425',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'assets/img/blocks/product-grid-2.svg'
                    ),
                    'product_grid_3' => array(
                        'label' => __('Product Grid #3', 'product-blocks'),
                        'default' => true,
                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid424',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'assets/img/blocks/product-grid-3.svg'
                    ),
                    'product_grid_4' => array(
                        'label' => __('Product Grid #4', 'product-blocks'),
                        'default' => true,
                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid503',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'assets/img/blocks/product-grid-4.svg'
                    ),
                )
            ),
            'product_list' => array(
                'label' => __('Product List Blocks', 'product-blocks'),
                'attr' => array(
                    'product_list_1' => array(
                        'label' => __('Product List #1', 'product-blocks'),
                        'default' => true,
                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid426',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'assets/img/blocks/product-list-1.svg'
                    ),
                    
                )
            ),
            'product_category' => array(
                'label' => __('Product Category', 'product-blocks'),
                'attr' => array(
                    'product_category_1' => array(
                        'label' => __('Product Category #1', 'product-blocks'),
                        'default' => true,
                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid427',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'assets/img/blocks/product-category-1.svg'
                    ),
                    'product_category_2' => array(
                        'label' => __('Product Category #2', 'product-blocks'),
                        'default' => true,
                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid504',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'assets/img/blocks/product-category-2.svg'
                    ),

                )
            ),
            'single_product_builder' => array(
                'label' => __('Single Product Builder', 'product-blocks'),
                'attr' => array(
                    'builder_product_title' => array(
                        'label' => __('Product Title', 'product-blocks'),
                        'default' => true,
//                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/builder/title.svg'
                    ),
                    'builder_product_short_description' => array(
                        'label' => __('Product Short Description', 'product-blocks'),
                        'default' => true,
//                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/builder/short_desc.svg'
                    ),
                    'builder_product_description' => array(
                        'label' => __('Product Description', 'product-blocks'),
                        'default' => true,
//                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/builder/description.svg'
                    ),
                    'builder_product_stock' => array(
                        'label' => __('Product Stock', 'product-blocks'),
                        'default' => true,
//                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/builder/stock.svg'
                    ),
                    'builder_product_price' => array(
                        'label' => __('Product Price', 'product-blocks'),
                        'default' => true,
//                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/builder/pricing.svg'
                    ),
                    'builder_product_rating' => array(
                        'label' => __('Product Rating', 'product-blocks'),
                        'default' => true,
//                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/builder/rating.svg'
                    ),
                    'builder_product_meta' => array(
                        'label' => __('Product Meta', 'product-blocks'),
                        'default' => true,
//                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/builder/meta.svg'
                    ),
                    'builder_product_breadcrumb' => array(
                        'label' => __('Product Breadcrumb', 'product-blocks'),
                        'default' => true,
//                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/builder/breadcrumb.svg'
                    ),
                    'builder_product_image' => array(
                        'label' => __('Product Image', 'product-blocks'),
                        'default' => true,
//                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/builder/image.svg'
                    ),
                    'builder_product_cart' => array(
                        'label' => __('Product Add To Cart', 'product-blocks'),
                        'default' => true,
//                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/builder/cart.svg'
                    ),
                    'builder_product_additional_info' => array(
                        'label' => __('Product Additional Info', 'product-blocks'),
                        'default' => true,
//                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/builder/info.svg'
                    ),
                    'builder_product_tab' => array(
                        'label' => __('Product Tab', 'product-blocks'),
                        'default' => true,
//                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/builder/tab.svg'
                    ),
                    'builder_product_review' => array(
                        'label' => __('Product Review', 'product-blocks'),
                        'default' => true,
//                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/builder/review.svg'
                    ),
                )
            ),
            'cart_builder' => array(
                'label' => __('Cart Builder', 'product-blocks'),
                'attr' => array(
                    'builder_cart_table' => array(
                        'label' => __('Cart Table', 'product-blocks'),
                        'default' => true,
//                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/cart_table.svg'
                    ),
                    'builder_cart_total' => array(
                        'label' => __('Cart Total', 'product-blocks'),
                        'default' => true,
//                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/cart_total.svg'
                    ),
                    'builder_free_shipping_progress_bar' => array(
                        'label' => __('Free Shipping Progress Bar', 'product-blocks'),
                        'default' => true,
//                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/freeshipping_progress_bar.svg'
                    ),
                )
            ),
//            'checkout_builder' => array(
//                'label' => __('Checkout Builder', 'product-blocks'),
//                'attr' => array(
//                    'builder_checkout_login' => array(
//                        'label' => __('Checkout Login', 'product-blocks'),
//                        'default' => true,
////                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
////                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
//                        'icon' => WOPB_URL.'/assets/img/blocks/builder/checkout_login.svg'
//                    ),
//                    'builder_checkout_billing' => array(
//                        'label' => __('Billing Address', 'product-blocks'),
//                        'default' => true,
////                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
////                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
//                        'icon' => WOPB_URL.'/assets/img/blocks/builder/checkout_billing_address.svg'
//                    ),
//                    'builder_checkout_shipping' => array(
//                        'label' => __('Shipping Address', 'product-blocks'),
//                        'default' => true,
////                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
////                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
//                        'icon' => WOPB_URL.'/assets/img/blocks/builder/checkout_shipping_address.svg'
//                    ),
//                    'builder_checkout_additional_information' => array(
//                        'label' => __('Additional Information', 'product-blocks'),
//                        'default' => true,
////                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
////                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
//                        'icon' => WOPB_URL.'/assets/img/blocks/builder/checkout_additional_information.svg'
//                    ),
//                    'builder_checkout_coupon' => array(
//                        'label' => __('Coupon', 'product-blocks'),
//                        'default' => true,
////                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
////                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
//                        'icon' => WOPB_URL.'/assets/img/blocks/builder/checkout_coupon.svg'
//                    ),
//                    'builder_checkout_payment_method' => array(
//                        'label' => __('Payment Method', 'product-blocks'),
//                        'default' => true,
////                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
////                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
//                        'icon' => WOPB_URL.'/assets/img/blocks/builder/checkout_payment_method.svg'
//                    ),
//                    'builder_checkout_order_review' => array(
//                        'label' => __('Order Review', 'product-blocks'),
//                        'default' => true,
////                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
////                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
//                        'icon' => WOPB_URL.'/assets/img/blocks/builder/checkout_order_review.svg'
//                    ),
//                )
//            ),
            'other' => array(
                'label' => __('Others Product Blocks', 'product-blocks'),
                'attr' => array(
                    'heading' => array(
                        'label' => __('Heading', 'product-blocks'),
                        'default' => true,
                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid409',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/heading.svg'
                    ),
                    'image' => array(
                        'label' => __('Image', 'product-blocks'),
                        'default' => true,
                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid422',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/image.svg'
                    ),
//                    'product_search' => array(
//                        'label' => __('Search', 'product-blocks'),
//                        'default' => true,
////                        'live' => 'https://www.wpxpo.com/postx/blocks/#demoid6825',
////                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
//                        'icon' => WOPB_URL.'/assets/img/blocks/search.svg'
//                    ),
                    'wrapper' => array(
                        'label' => __('Wrapper', 'product-blocks'),
                        'default' => true,
                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid428',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/wrapper.svg'
                    ),
                    'builder_archive_title' => array(
                        'label' => __('Archive Title', 'product-blocks'),
                        'default' => true,
//                        'live' => 'https://www.wpxpo.com/productx/blocks/#demoid353',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/builder/archive-title.svg'
                    ),
                    'product_filter' => array(
                        'label' => __('Product Filtering', 'product-blocks'),
                        'default' => true,
//                        'live' => 'https://www.wpxpo.com/postx/blocks/#demoid6825',
//                        'docs' => 'https://docs.wpxpo.com/docs/productx/all-blocks/',
                        'icon' => WOPB_URL.'/assets/img/blocks/product-filter.svg'
                    ),
                )
            ),
        );

        return $arr;
    }
  

    public static function create_admin_page() { ?>
        <div class="wopb-dashboard-container wopb-block-option">
            
            <div class="wopb-dashboard-body">
                <?php
                $option_data = wopb_function()->get_setting();
                $blocks_settings = self::get_blocks_settings();

                foreach ($blocks_settings as $blocks) { ?>
                    <h6 class="wopb-sm-heading wopb-mb25"><?php echo esc_html($blocks['label']); ?></h6>
                    <div class="wopb-block-grid-content">
                        <?php foreach ($blocks['attr'] as $key => $val) { ?>
                                <div class="wopb-card wopb-p15">
                                    <div class="wopb-control-meta">
                                        <img src="<?php echo esc_url($val['icon']); ?>" alt="overview content">
                                        <div><?php echo esc_html($val['label']); ?></div>
                                    </div>
                                    <div class="wopb-control-option">
                                        <?php 
                                        if (isset($val['docs'])) { ?>
                                            <a href="<?php echo esc_url($val['docs']); ?>"  target="_blank" class="wopb-option-tooltip">
                                                <span><?php esc_html_e('Documentation', 'product-blocks'); ?></span>
                                                <div class="dashicons dashicons-book"></div>
                                            </a>
                                        <?php } ?>
                                        <?php 
                                        if (isset($val['live'])) { ?>
                                            <a href="<?php echo esc_url($val['live']); ?>" target="_blank" class="wopb-option-tooltip">
                                                <span><?php esc_html_e('Live View', 'product-blocks'); ?></span>
                                                <div class="dashicons dashicons-visibility"></div>
                                            </a>
                                        <?php } ?>
                                        <?php
                                            $output = $val['default'] ? 'checked' : '';
                                            if (isset($option_data[$key])) {
                                                $output = $option_data[$key] == 'yes' ? 'checked' : '';
                                            }
                                        ?>
                                        <input type="checkbox" data-type="blocks" class="wopb-addons-enable" id="<?php echo esc_attr($key); ?>" <?php echo esc_attr($output); ?>/>
                                        <label class="wopb-toggle-switch" for="<?php echo esc_attr($key); ?>">Toggle</label>
                                    </div>
                                </div>
                        <?php } ?>
                    </div>
                <?php } ?>
                    
            </div>
        </div>
        <?php
    }
}