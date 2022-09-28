<?php
namespace WOPB;

defined('ABSPATH') || exit;

class Options_Addons{
    public function __construct() {
        $this->create_admin_page();
    }

    // For Preview Data
    public function wopb_productx_tab_data( $product_data_tabs ) {
        $product_data_tabs['productx'] = array(
            'label'  => __( 'ProductX Preorder', 'product-blocks' ),
            'class'  => array( 'show_if_simple', 'hidden' ),
            'target' => 'productx_tab_data',
        );
        return $product_data_tabs;
    }
    public function wopb_productx_custom_field_simple(){
        global $post;
        echo '<div class="panel woocommerce_options_panel hidden" id="productx_tab_data">';
            echo '<div class="wopb-productx-options-tab-wrap">';
                echo '<div id="wopb-preorder-field-group-pro-instruction">';
                    echo '<a href="https://www.wpxpo.com/productx" target="_blank">';
                        echo '<img style="max-width: 100%;" src="'.esc_url(WOPB_URL.'/assets/img/addons/preorder-pro.png').'">';
                    echo '</a>';
                echo '</div>';
            echo '</div>';
        echo '</div>';
    }


    public static function all_addons(){
        $all_addons = array(
            'wopb_builder' => array(
                'name' => __( 'Builder', 'product-blocks' ),
                'desc' => __( 'Design template for Archive, Category, Custom Taxonomy, Date and Search Page.', 'product-blocks' ),
                'img' => WOPB_URL.'assets/img/addons/builder.svg',
                'is_pro' => false,
                'docs' => 'https://docs.wpxpo.com/docs/productx/woocommerce-builder/',
                'live' => 'https://www.wpxpo.com/productx/addons/woocommerce-builder/'
            ),
            'wopb_compare' => array(
                'name' => __( 'Compare', 'product-blocks' ),
                'desc' => __( 'Add Compare to Your Blocks.', 'product-blocks' ),
                'img' => WOPB_URL.'/assets/img/addons/compare.svg',
                'is_pro' => false,
                'docs' => 'https://docs.wpxpo.com/docs/productx/add-ons/compare-settings/',
                'live' => 'https://www.wpxpo.com/productx/addons/product-comparison/'
            ),
            'wopb_flipimage' => array(
                'name' => __( 'Flip Image', 'product-blocks' ),
                'desc' => __( 'Add Flip Image Option for Blocks.', 'product-blocks' ),
                'img' => WOPB_URL.'/assets/img/addons/imageFlip.svg',
                'is_pro' => false,
                'docs' => 'https://docs.wpxpo.com/docs/productx/add-ons/flip-image-settings/',
                'live' => 'https://www.wpxpo.com/productx/addons/product-image-flipper/'
            ),
            'wopb_quickview' => array(
                'name' => __( 'Quickview', 'product-blocks' ),
                'desc' => __( 'Add Quickview to Your Blocks.', 'product-blocks' ),
                'img' => WOPB_URL.'/assets/img/addons/quickview.svg',
                'is_pro' => false,
                'docs' => 'https://docs.wpxpo.com/docs/productx/add-ons/quickview-settings/',
                'live' => 'https://www.wpxpo.com/productx/addons/quick-view/'
            ),
            'wopb_templates' => array(
                'name' => __( 'Saved Templates', 'product-blocks' ),
                'desc' => __( 'Create Short-codes and use them inside your page or page builder.', 'product-blocks' ),
                'img' => WOPB_URL.'/assets/img/addons/saved-template.svg',
                'is_pro' => false,
                'docs' => 'https://docs.wpxpo.com/docs/productx/add-ons/shortcode-support/',
                'live' => 'https://www.wpxpo.com/productx/addons/save-template/'
            ),
            'wopb_wishlist' => array(
                'name' => __( 'Wishlist', 'product-blocks' ),
                'desc' => __( 'Add Wishlist to Your Blocks.', 'product-blocks' ),
                'img' => WOPB_URL.'/assets/img/addons/wishlist.svg',
                'is_pro' => false,
                'docs' => 'https://docs.wpxpo.com/docs/productx/add-ons/wishlist-settings/',
                'live' => 'https://www.wpxpo.com/productx/addons/wishlist/'
            ),
            'wopb_preorder' => array(
                'name' => __( 'Pre-order', 'product-blocks' ),
                'desc' => __( 'Add Pre-order to WooCommerce.', 'product-blocks' ),
                'img' => WOPB_URL.'/assets/img/addons/pre-order.svg',
                'is_pro' => true,
                'docs' => 'https://docs.wpxpo.com/docs/productx/add-ons/pre-order-addon/',
                'live' => 'https://www.wpxpo.com/productx/addons/pre-order/'
            ),
            'wopb_stock_progress_bar' => array(
                'name' => __( 'Stock Progress Bar', 'product-blocks' ),
                'desc' => __( 'Add Stock Progress Bar to WooCommerce.', 'product-blocks' ),
                'img' => WOPB_URL.'/assets/img/addons/stock-progress-bar.svg',
                'is_pro' => true,
                'docs' => 'https://docs.wpxpo.com/docs/productx/add-ons/stock-progress-bar-addon/',
                'live' => 'https://www.wpxpo.com/productx/addons/stock-progress-bar/'
            ),
            'wopb_call_for_price' => array(
                'name' => __( 'Call for Price', 'product-blocks' ),
                'desc' => __( 'Add Call for Price to WooCommerce.', 'product-blocks' ),
                'img' => WOPB_URL.'/assets/img/addons/call-for-price.svg',
                'is_pro' => true,
                'docs' => 'https://docs.wpxpo.com/docs/productx/add-ons/call-for-price-addon/',
                'live' => 'https://www.wpxpo.com/productx/addons/call-for-price/'
            ),
            'wopb_backorder' => array(
                'name' => __( 'Backorder', 'product-blocks' ),
                'desc' => __( 'Add Backorder Option to WooCommerce.', 'product-blocks' ),
                'img' => WOPB_URL.'/assets/img/addons/backorder.svg',
                'is_pro' => true,
                'docs' => 'https://docs.wpxpo.com/docs/productx/add-ons/back-order-addon/',
                'live' => 'https://www.wpxpo.com/productx/addons/backorder/'
            ),
            'wopb_partial_payment' => array(
                'name' => __( 'Partial Payment', 'product-blocks' ),
                'desc' => __( 'Add Partial Payment to WooCommerce.', 'product-blocks' ),
                'img' => WOPB_URL.'/assets/img/addons/partial-payment.svg',
                'is_pro' => true,
                'docs' => 'https://docs.wpxpo.com/docs/productx/add-ons/partial-payment/',
                'live' => 'https://www.wpxpo.com/productx/addons/partial-payment/'
            ),
            'wopb_variation_swatches' => array(
                'name' => __( 'Variation Swatches', 'product-blocks' ),
                'desc' => __( 'Variation Swatches to Your Blocks.', 'product-blocks' ),
                'img' => WOPB_URL.'/assets/img/addons/variation_switcher.svg',
                'is_pro' => false,
                'docs' => 'https://docs.wpxpo.com/docs/productx/add-ons/variation-swatches-addon/',
                'live' => 'https://www.wpxpo.com/productx/addons/woocommerce-variation-swatches/'
            )
        );
        return apply_filters('wopb_addons_config', $all_addons);
    }

    

    /**
     * Contents of Addons Configure
     */
    public function create_admin_page() { ?>
        <div class="wopb-dashboard-container">

             <!-- addons content -->
                <div class="wopb-dashboard-body wopb-addons-content">

                    <!-- Pro Popup Container -->
                    <?php wopb_function()->pro_popup_html(); ?>

                    <h3 class="wopb-md-heading wopb-mb25">
                        <?php _e('All Addons', 'product-blocks'); ?>
                    </h3>

                    <div class="wopb-addons-grid">
                        <?php
                            $settings = apply_filters('wopb_settings', []);
                            $option_value = wopb_function()->get_setting();
                            $addons_data = self::all_addons();
                            foreach ($addons_data as $key => $val) {
                                $require_plugin = '';
                                if (isset($val['required'])) {
                                    $active_plugins = get_option( 'active_plugins', array() );
                                    if (is_multisite()) {
                                        $active_plugins = array_merge($active_plugins, array_keys(get_site_option( 'active_sitewide_plugins', array() )));
                                    }
                                    if ( !in_array($val['required']['slug'], apply_filters('active_plugins', $active_plugins)) ) {
                                        $require_plugin = $val['required']['name'];
                                    }
                                }
                                ?>
                                <div class="wopb-content-addon wopb-card wopb-p25">
                                    <div class="wopb-content-addon-container">
                                        <div class="wopb-content-meta">
                                            <img src="<?php echo esc_url($val['img']); ?>" alt="<?php echo esc_attr($val['name']); ?>">
                                        </div>
                                        <div class="wopb-addons-option-wrapper">
                                            <div class="wopb-addons-option-control">
                                                <h4 class="wopb-xs-heading"><?php echo esc_html($val['name']); ?></h4>
                                                <div class="wopb-control-option">
                                                    <?php
                                                    if (isset($val['docs'])) { ?>
                                                        <a href="<?php echo esc_url($val['docs']); ?>" class="wopb-option-tooltip" target="_blank">
                                                            <span><?php esc_html_e('Documentation', 'product-blocks'); ?></span>
                                                            <div class="dashicons dashicons-book"></div>
                                                        </a>
                                                    <?php } ?>

                                                    <?php
                                                    if (isset($val['live'])) { ?>
                                                        <a href="<?php echo esc_url($val['live']); ?>" class="wopb-option-tooltip" target="_blank">
                                                            <span><?php esc_html_e('Live View', 'product-blocks'); ?></span>
                                                            <div class="dashicons dashicons-visibility"></div>
                                                        </a>
                                                    <?php } ?>

                                                    <input type="checkbox" data-type="<?php echo esc_attr($key); ?>" class="wopb-addons-enable <?php echo (($val['is_pro'] && (!defined('WOPB_PRO_VER'))) ? 'disabled' : ''); ?>" id="<?php echo esc_attr($key); ?>" <?php echo ( isset($option_value[$key]) && $option_value[$key] == 'true' ? 'checked' : '' ); ?>/>
                                                    <label class="wopb-toggle-switch" for="<?php echo esc_attr($key); ?>">
                                                        <?php if ($val['is_pro'] && (!defined('WOPB_PRO_VER'))) { ?>
                                                            <span class="dashicons dashicons-lock"></span>
                                                        <?php } ?>
                                                    </label>

                                                    <?php
                                                    if (isset($settings[$key])) { ?>
                                                        <span class="wopb-block-settings dashicons dashicons-admin-generic"></span>
                                                        <div class="wopb-popup-container blocks-settings">
                                                            <div class="wopb-unlock-popup">
                                                                <form action="">
                                                                    <?php
                                                                        require_once WOPB_PATH.'classes/options/Settings.php';
                                                                        $obj = new \WOPB\Options_Settings();
                                                                        $obj->get_settings_data($settings[$key]['attr']);
                                                                    ?>
                                                                    <div class="wopb-data-message"></div>
                                                                    <div>
                                                                        <button class="wopb-addons-setting-save"><?php esc_html_e('Save Settings', 'product-blocks'); ?></button>
                                                                    </div>
                                                                </form>
                                                                <button class="wopb-popup-close"></button>
                                                            </div>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                            <div class="wopb-addon-desc wopb-sm-text"><?php echo esc_html($val['desc']); ?></div>
                                        </div>
                                    </div>
                                    <?php if ($require_plugin) { ?>
                                        <div class="wopb-plugin-required">
                                            <?php esc_html_e('This addon required this plugin:', 'product-blocks'); ?> <b><?php echo wp_kses($require_plugin, 'post'); ?></b>
                                        </div>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                    </div>
            </div>
        </div>

    <?php }

}