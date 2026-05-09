<?php

global $post;

$despero_width = 1170;
$despero_height = 650;
if( isset($style) && ( $style == 'grid_top_img' || $style == 'masonry_top_img' ) ) {
	if( $columns != 'col1' ) {
		$despero_width = 550;
		$despero_height = 400;
	} else {
		$despero_width = 1170;
		$despero_height = 700;
	}
}
if( isset($style) && ( $style == 'grid_card' || $style == 'masonry_card' ) ) {
	if( $columns != 'col1' ) {
		$despero_width = 670;
		$despero_height = 450;
	} else {
		$despero_width = 1170;
		$despero_height = 610;
	}
}
if( isset($style) && ( $style == 'masonry_top_img' || $style == 'masonry_card' ) ) {
	$despero_height = '';
}

$despero_featured_image_url = wp_get_attachment_url(get_post_thumbnail_id());
?>
	
	<?php if (!empty( $despero_featured_image_url )) { ?>
		<?php if ( !is_single() ) { ?>
			<div class="post-image">
				<a href="<?php the_permalink(); ?>" title="<?php printf( esc_attr__('Permalink to %s', 'despero'), the_title_attribute('echo=0') ); ?>" rel="bookmark">
					<img src="<?php echo esc_url( despero_aq_resize( $despero_featured_image_url, $despero_width, $despero_height, true, true, true ) ); ?>" alt="<?php echo esc_attr( the_title() ); ?>" />
					<div class="play_btn"><span></span><i class="fa fa-music"></i></div>
				</a>
			</div>
		<?php } else { ?>
			<div class="post-audio">
				<?php echo do_shortcode( get_post_meta( $post->ID, 'despero_post_audio_embed', true ) ); ?>
			</div>
		<?php } ?>
	<?php } ?>