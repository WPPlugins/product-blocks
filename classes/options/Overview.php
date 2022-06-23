<?php
namespace WOPB;

defined('ABSPATH') || exit;

class Options_Overview{
    public function __construct() {
        add_submenu_page('wopb-settings', __('Overview', 'product-blocks'), __('Overview', 'product-blocks'), 'manage_options', 'wopb-settings', array( self::class, 'create_admin_page'), 0);
    }
    /**
     * Settings page output
     */
    public static function create_admin_page() { ?>
        <style>
            .style-css{
                background-color: #f2f2f2;
                -webkit-font-smoothing: subpixel-antialiased;
            }
        </style>

        <div class="wopb-option-body">
            
            <?php require_once WOPB_PATH . 'classes/options/Heading.php'; ?>
            
            <div class="wopb-tab-wrap">
                <div class="wopb-content-wrap">
                    <div class="wopb-overview-wrap">
                        <div class="wopb-tab-content-wrap">
                            <div class="wopb-overview wopb-admin-card">
                                <iframe width="650" height="350" src="https://www.youtube.com/embed/bR2RPDtrFq4" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                <div class="wopb-overview-btn">
                                    <a href="https://wopb.wpxpo.com/" target="_blank" class="wopb-btn wopb-btn-primary"><?php esc_html_e('Live Demo', 'product-blocks'); ?></a>
                                    <a class="wopb-btn wopb-btn-transparent" target="_blank" href="<?php echo esc_url(wopb_function()->get_premium_link()); ?>"><?php esc_html_e('Plugin Details', 'product-blocks'); ?></a>
                                </div>
                            </div>
                        </div><!--/overview-->
                    </div>
                </div><!--/overview wrapper-->

                <div class="wopb-content-wrap">
                    <div class="wopb-promo-items">
                        <div class="wopb-promo-item wopb-admin-card">
                            <h4><?php esc_html_e('Advanced Query Builder', 'product-blocks'); ?></h4>
                        </div>
                        <div class="wopb-promo-item wopb-admin-card">
                            <h4><?php esc_html_e('Ajax Powered Post Filter', 'product-blocks'); ?></h4>
                        </div>
                        <div class="wopb-promo-item wopb-admin-card">
                            <h4><?php esc_html_e('Quick Query Builder', 'product-blocks'); ?></h4>
                        </div>
                        <div class="wopb-promo-item wopb-admin-card">
                            <h4><?php esc_html_e('Ready Starter Packs', 'product-blocks'); ?></h4>
                        </div>
                        <div class="wopb-promo-item wopb-admin-card">
                            <h4><?php esc_html_e('Premade Block Design', 'product-blocks'); ?></h4>
                        </div>
                    </div>
                </div><!--/Promo-->

                <div class="wopb-content-wrap">
                    <div class="wopb-featured-item wopb-admin-card">
                        <div class="wopb-featured-image">
                            <img src="<?php echo esc_url(WOPB_URL.'assets/img/admin/starter-packs.png'); ?>" alt="Filter Category"/>
                        </div>
                        <div class="wopb-featured-content">
                            <h4><?php esc_html_e('Design Library', 'product-blocks'); ?></h4>
                            <p><?php esc_html_e('ProductX comes with a rich and beautiful readymade starter pack and design library. It helps you to create a beautiful site without design knowledge.', 'product-blocks'); ?></p>
                            <a class="wopb-btn wopb-btn-primary" target="_blank" href="https://wopb.wpxpo.com/starter-packs/"><?php esc_html_e('Explore Details', 'product-blocks'); ?></a>
                        </div>
                    </div>
                </div><!--/wopb-featured-item-->

                <div class="wopb-content-wrap">
                    <div class="wopb-features wopb-admin-card">
                        <div class="wopb-text-center"><h2 class="wopb-admin-title"><?php esc_html_e('Pro Features', 'product-blocks'); ?></h2></div> 

                        <ul class="wopb-dashboard-list">
                            <li><?php esc_html_e('Advanced Query Builder', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Post Filter Ajax Powered', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Smart Image Flip Option', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('AJAX Pagination and Loadmore', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Wishlist Addon', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Compare Addon', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Product Quickview Addon', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Wishlist Addon', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Saved Templates & Shortcode', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Ready-made Starter Packs', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Ready-made Section Library', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Ready-made Design Library', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Action Filter', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Product Carousel', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Product Navigations', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Sales Status', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Feature Tags', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Display Stocks', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Display Review', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Product Deals', 'product-blocks'); ?></li>
                            <li><?php esc_html_e('Lots of Pro Layouts', 'product-blocks'); ?></li>
                        </ul>

                        <div class="wopb-text-center">
                            <a class="wopb-btn wopb-btn-primary" target="_blank" href="<?php echo esc_url(wopb_function()->get_premium_link()); ?>"><?php esc_html_e('More Features', 'product-blocks'); ?></a>
                        </div> 
                    </div>
                </div><!--/features-->

                <?php require_once WOPB_PATH . 'classes/options/Footer.php'; ?>

            </div>
        </div>

    <?php }
}

