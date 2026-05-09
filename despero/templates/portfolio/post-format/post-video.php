<?php

global $post;

$despero_posrtfolio_single_iframe = get_post_meta( $post->ID, 'despero_posrtfolio_single_iframe', true );
?>

		<div class="portfolio_video">
			<?php echo do_shortcode( $despero_posrtfolio_single_iframe ); ?>
		</div>