<?php
namespace WOPB;

defined('ABSPATH') || exit;

class Options_Features{
    public function __construct() {
        if (!wopb_function()->isActive()) {
            add_submenu_page('wopb-settings', 'Pro Features', 'Pro Features', 'manage_options', 'wopb-features', array( $this, 'create_admin_page'), 5);
        }
    }

    /**
     * Settings page output
     */
    public static function create_admin_page() { ?>
        <div class="wopb-option-body">
            
            <?php require_once WOPB_PATH . 'classes/options/Heading.php'; ?>

            <div class="wopb-content-wrap">
                <div class="wopb-features wopb-admin-card">
                    <div class="wopb-text-center"><h2 class="wopb-admin-title"><?php _e('Pro Features', 'product-blocks'); ?></h2></div> 

                    <ul class="wopb-dashboard-list">
                        <li><?php _e('Advanced Query Builder', 'product-blocks'); ?></li>
                        <li><?php _e('Post Filter Ajax Powered', 'product-blocks'); ?></li>
                        <li><?php _e('Smart Image Flip Option', 'product-blocks'); ?></li>
                        <li><?php _e('AJAX Pagination and Loadmore', 'product-blocks'); ?></li>
                        <li><?php _e('Wishlist Addon', 'product-blocks'); ?></li>
                        <li><?php _e('Compare Addon', 'product-blocks'); ?></li>
                        <li><?php _e('Product Quickview Addon', 'product-blocks'); ?></li>
                        <li><?php _e('Wishlist Addon', 'product-blocks'); ?></li>
                        <li><?php _e('Saved Templates & Shortcode', 'product-blocks'); ?></li>
                        <li><?php _e('Ready-made Starter Packs', 'product-blocks'); ?></li>
                        <li><?php _e('Ready-made Section Library', 'product-blocks'); ?></li>
                        <li><?php _e('Ready-made Design Library', 'product-blocks'); ?></li>
                        <li><?php _e('Action Filter', 'product-blocks'); ?></li>
                        <li><?php _e('Product Carousel', 'product-blocks'); ?></li>
                        <li><?php _e('Product Navigations', 'product-blocks'); ?></li>
                        <li><?php _e('Sales Status', 'product-blocks'); ?></li>
                        <li><?php _e('Feature Tags', 'product-blocks'); ?></li>
                        <li><?php _e('Display Stocks', 'product-blocks'); ?></li>
                        <li><?php _e('Display Review', 'product-blocks'); ?></li>
                        <li><?php _e('Product Deals', 'product-blocks'); ?></li>
                        <li><?php _e('Lots of Pro Layouts', 'product-blocks'); ?></li>
                    </ul>

                    <div class="wopb-text-center">
                        <a class="wopb-btn wopb-btn-primary" target="_blank" href="<?php echo wopb_function()->get_premium_link(); ?>"><?php esc_html_e('More Features', 'product-blocks'); ?></a>
                    </div> 
                </div>
            </div><!--/features-->

            <div class="wopb-content-wrap wopb-testimonial">
                <div class="wopb-text-center"><h2 class="wopb-admin-title"><?php _e('Reviews & Testimonials', 'product-blocks'); ?></h2></div> 
                <div class="wopb-testimonial-items">
                    <div class="wopb-testimonial-item">
                        <div class="wopb-admin-card">
                            <div><?php _e('Custommer support replied very quickly and this for a free plugin…! Many options to customize, looking forward for upcoming updates, which hopefully add some more extra features.', 'product-blocks'); ?></div>
                            <h3><?php _e('@falconx82 – Excellent Plugin', 'product-blocks'); ?></h3>
                            <div class="wopb-reviews-rating"><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span></div>
                        </div>
                        <div class="wopb-admin-card">
                            <div><?php _e('The plugin is just awesome!! Thank you for such wonderful blocks plugin for WooCommerce. This is one of the my favorite Blocks plugins.', 'product-blocks'); ?></div>
                            <h3><?php _e('@laursen299 – A Needed Extension for WooCommerce', 'product-blocks'); ?></h3>
                            <div class="wopb-reviews-rating"><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span></div>
                        </div>
                    </div>
                    <div class="wopb-testimonial-item">
                        <div class="wopb-admin-card">
                            <div><?php _e('I come back here to rate this plugin, few mth ago to address multisite support and this plugin accept my suggestion and have this support. I have seen this plugin has larger potential for development as I search the rest of woo Gutenberg plugin this one is most supportive and useful, simple! Keep good work, and looking for your Pro version if you guy have it!', 'product-blocks'); ?></div>
                            <h3><?php _e('@ivanli2020 – Good Listener of Developer and Potential Plugin!', 'product-blocks'); ?></h3>
                            <div class="wopb-reviews-rating"><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span></div>
                        </div>
                        <div class="wopb-admin-card">
                            <div><?php _e('I would not go without it. Highly recommended plugins out there.', 'product-blocks'); ?></div>
                            <h3><?php _e('@sajib2seo – Excellent WooCommerce Extension.', 'product-blocks'); ?></h3>
                            <div class="wopb-reviews-rating"><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span><span class="dashicons dashicons-star-filled"></span></div>
                        </div>
                    </div>
                </div>
            </div><!--/testimonials-->

            <div class="wopb-content-wrap wopb-compare-table">
                <div class="wopb-text-center"><h2 class="wopb-admin-title"><?php _e('Free Vs Pro Comparison', 'product-blocks'); ?></h2></div> 
                <div class="wopb-compare-table-content">
                    <table>
                        <tbody>
                            <tr>
                                <th colspan="2"><?php _e('Core Features', 'product-blocks');?></th>
                                <th colspan="2"><?php _e('Free', 'product-blocks');?></th>
                                <th colspan="2"><?php _e('Pro', 'product-blocks');?></th>
                            </tr>

                            <tr>
                                <td colspan="2"><?php _e('Starter Packs', 'product-blocks');?></td>
                                <td colspan="2">Only Few</td>
                                <td colspan="2">All Access</td>
                            </tr>
                            <tr>
                                <td colspan="2"><?php _e('Readymade Sections', 'product-blocks');?></td>
                                <td colspan="2">Only Few</td>
                                <td colspan="2">All Access</td>
                            </tr>
                            <tr>
                                <td colspan="2"><?php _e('Quick Query Builder', 'product-blocks');?></td>
                                <td colspan="2"><i class="dashicons dashicons-no-alt"></i></td>
                                <td colspan="2"><i class="dashicons dashicons-yes"></i></td>
                            </tr>
                            <tr>
                                <td colspan="2"><?php _e('Wishlist Addon', 'product-blocks');?></td>
                                <td colspan="2"><i class="dashicons dashicons-no-alt"></i></td>
                                <td colspan="2"><i class="dashicons dashicons-yes"></i></td>
                            </tr>
                            <tr>
                                <td colspan="2"><?php _e('Compare Addon', 'product-blocks');?></td>
                                <td colspan="2"><i class="dashicons dashicons-no-alt"></i></td>
                                <td colspan="2"><i class="dashicons dashicons-yes"></i></td>
                            </tr>
                            <tr>
                                <td colspan="2"><?php _e('Quickview Addon', 'product-blocks');?></td>
                                <td colspan="2"><i class="dashicons dashicons-no-alt"></i></td>
                                <td colspan="2"><i class="dashicons dashicons-yes"></i></td>
                            </tr>
                            <tr>
                                <td colspan="2"><?php _e('Image Flip Addon', 'product-blocks');?></td>
                                <td colspan="2"><i class="dashicons dashicons-no-alt"></i></td>
                                <td colspan="2"><i class="dashicons dashicons-yes"></i></td>
                            </tr>
                            <tr>
                                <td colspan="2"><?php _e('Save Template Addon', 'product-blocks');?></td>
                                <td colspan="2"><i class="dashicons dashicons-no-alt"></i></td>
                                <td colspan="2"><i class="dashicons dashicons-yes"></i></td>
                            </tr>
                            <tr>
                                <td colspan="2"><?php _e('Priority Support', 'product-blocks');?></td>
                                <td colspan="2"><i class="dashicons dashicons-no-alt"></i></td>
                                <td colspan="2"><i class="dashicons dashicons-yes"></i></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="wopb-compare-button">
                        <a class="wopb-btn wopb-btn-transparent" href="http://wopb.wpxpo.com/" target="_blank" rel="noopener noreferrer"><?php _e('Live Demo', 'product-blocks'); ?></a>
                        <a class="wopb-btn wopb-btn-primary" href="<?php echo wopb_function()->get_premium_link(); ?>"><?php _e('Buy Now', 'product-blocks'); ?></a>
                    </div>
                </div>
            </div><!--/compare-->

            <div class="wopb-money-back">
                <div class="wopb-content-wrap">
                    <div class="wopb-money-back-item">
                        <div class="wopb-money-back-image">
                            <img loading="lazy" src="<?php echo WOPB_URL.'assets/img/admin/money-back.svg'; ?>" alt="<?php _e('Money Back', 'product-blocks'); ?>">
                        </div>
                        <div class="wopb-money-back-content">
                            <h3><?php _e('100% No-Risk Money Back Guarantee! <span>(No questions asked!)</span>', 'product-blocks'); ?></h3>
                            <div><?php _e('You are fully protected by our 100% No-Risk Double-Guarantee. If you don’t like  plugins over the next 14 days, then we will happily refund 100% of your money.', 'product-blocks'); ?></div>
                            <img loading="lazy" src="<?php echo WOPB_URL.'assets/img/admin/credit-cards.svg'; ?>" alt="<?php _e('Credit Cards', 'product-blocks'); ?>">
                        </div>
                    </div>
                </div>
            </div><!--/money back-->

            <?php require_once WOPB_PATH . 'classes/options/Footer.php'; ?>

        </div>

    <?php }
}

