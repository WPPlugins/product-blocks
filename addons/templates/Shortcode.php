<?php
/**
 * Shortcode Core.
 * 
 * @package WOPB\Shortcode
 * @since v.1.1.0
 */

namespace WOPB;

defined('ABSPATH') || exit;

class Shortcode {
    public function __construct(){
        add_shortcode('product_blocks', array($this, 'shortcode_callback'));
    }

    /**
	 * Shortcode Callback
     * 
     * @since v.1.1.0
	 * @return STRING | HTML of the shortcode
	 */
    function shortcode_callback( $atts = array(), $content = null ) {
        extract(shortcode_atts(array(
         'id' => ''
        ), $atts));

        $content = '';
        if($id){
            $init = new \WOPB\WOPB_Initialization();
            $init->register_scripts_common();
            wopb_function()->set_css_style($id);
            $content_post = get_post($id);
            $content = $content_post->post_content;
            $content = apply_filters('the_content', $content);
            $content = str_replace(']]>', ']]&gt;', $content);
            return '<div class="wopb-shortcode" data-postid="'.$id.'">' . $content . '</div>';
        }
        return '';
    }
    
}