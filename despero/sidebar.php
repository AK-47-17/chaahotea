<?php
/**
 * The sidebar containing the main widget area
 */
 
global $post;

$despero_sidebar = get_post_meta( $post->ID, 'despero_sidebar', true );

if(is_home() || is_singular('post') || is_archive() || is_category() || is_tag() || is_search() || is_day() || is_month() || is_year()) {
	$despero_sidebar = 'blog-sidebar';
}

if( despero_woo_enabled() && get_post_type() == 'product' ) {
    $despero_sidebar = 'shop-sidebar';
}
?>
	<div id="blog_sidebar" class="<?php echo esc_html( $despero_sidebar ); ?>">
		
		<?php
			if ( is_active_sidebar( $despero_sidebar ) ) {
				dynamic_sidebar( $despero_sidebar );
			}
		?>
		
	</div>