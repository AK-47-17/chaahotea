<?php 

$featured_image_url = wp_get_attachment_url(get_post_thumbnail_id());
?>
	
	<?php if ( !empty( $featured_image_url )) { ?>
		<div class="portfolio_image">
			<img src="<?php echo esc_url( $featured_image_url ); ?>'" alt="<?php echo esc_attr( get_the_title() ); ?>" />
		</div>
	<?php } ?>