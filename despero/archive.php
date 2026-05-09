<?php
/**
 * The template for displaying archive pages
 */

get_header();

$despero_sidebar_layout = class_exists('ReduxFrameworkPlugin') ? despero_options('blog_layout') : 'right-sidebar';
if( $despero_sidebar_layout == 'left-sidebar' ) {
	$despero_sidebar_class = 'pull-left ';
	$despero_blog_list_wrap_class = 'left_sidebar ';
	$despero_blog_list_class = 'col-md-8 pull-right';
} elseif( $despero_sidebar_layout == 'right-sidebar' ) {
	$despero_sidebar_class = 'pull-right';
	$despero_blog_list_wrap_class = 'right_sidebar ';
	$despero_blog_list_class = 'col-md-8 pull-left ';
} else {
	$despero_sidebar_class = $despero_blog_list_class = '';
	$despero_blog_list_wrap_class = 'no_sidebar ';
}
?>
		
		<div id="blog_list" class="container default mt0 <?php echo esc_attr( $despero_blog_list_wrap_class ); ?>">
			<div class="row">
			
			<?php
			if( $despero_sidebar_layout != 'no-sidebar' ) {
			echo '
				<div class="' . esc_attr( $despero_blog_list_class ) . '">
					<div class="row">
				';
			}
			?>

						<?php
							while ( have_posts() ) {
								the_post();
						?>
								
								<article id="post-<?php the_ID(); ?>" <?php post_class('col-md-12'); ?>>
									
									<?php get_template_part('templates/blog/loop'); ?>
									
								</article>
								
						<?php 
							}
						?>
					
			<?php
			if( $despero_sidebar_layout != 'no-sidebar' ) {
			echo '
					</div>';
					
					echo despero_pagination( $pages = '' );
					
				echo '
				</div>
				';
			}
			?>
				
				<?php if( $despero_sidebar_layout != 'no-sidebar' ) { ?>
					<div class="col-md-4 <?php echo esc_attr( $despero_sidebar_class ); ?>">
						<?php get_sidebar(); ?>
					</div>
				<?php } ?>
				
				<?php if( $despero_sidebar_layout == 'no-sidebar' ) { ?>
					<?php echo despero_pagination( $pages = '' ); ?>
				<?php } ?>
				
			</div>
			
		</div>

<?php get_footer(); ?>