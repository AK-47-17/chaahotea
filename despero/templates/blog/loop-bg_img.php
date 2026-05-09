<?php
/**
 * The blog post content
 */

global $post;

wp_enqueue_script('despero_isotope', get_template_directory_uri() . '/assets/js/jquery.isotope.min.js', array('jquery'), false, true);

$despero_featured_image_url 	= wp_get_attachment_url(get_post_thumbnail_id());
?>
 
			<div class="post-content-wrapper">
				<div class="post_format_content">
					<?php if ( $style == 'masonry_bg_img' ) { ?>
						<div class="featured_image_img">
							<img src="<?php echo esc_url( $despero_featured_image_url ); ?>" alt="<?php echo esc_attr( the_title() ); ?>" />
						</div>
					<?php } else { ?>
						<div class="featured_image_bg" style="background-image:url(<?php echo esc_url( $despero_featured_image_url ); ?>);"></div>
					<?php } ?>
				</div>
				<div class="post-descr-wrap text-center">
					<div class="post-meta">
						<span class="post-meta-date"><i><?php the_time('j F, Y'); ?></i></span>
					</div>
					<h2 class="post-title"><a href="<?php the_permalink(); ?>" title="<?php printf( esc_attr__('Permalink to %s', 'despero'), the_title_attribute('echo=0') ); ?>" rel="bookmark"><?php echo esc_html( the_title() ); ?></a></h2>
					<div class="post_likes"><?php echo despero_likes(); ?></div>
					<a class="post_content_readmore" href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html__('Read More','despero'); ?></a>
				</div>
			</div>