<?php
defined('ABSPATH') || exit;

get_header();
$width = wopb_function()->get_setting('container_width');
$width = $width ? $width : '1140';
?>
<div class="wopb-template-container" style="margin:0 auto;max-width:<?php esc_attr_e($width); ?>px; padding: 0 15px; width: -webkit-fill-available; width: -moz-available;">
	<?php
		while ( have_posts() ) : the_post();
			the_content();

			if (comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
	?>
<div>
<?php
get_footer();