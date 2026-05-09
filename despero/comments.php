<div id="comments">
	
	<?php
	
		if ( post_password_required() ) { ?>
			<?php echo '<div class="comments_pass_note">' . esc_html__('This post is password protected. Enter the password to view comments.', 'despero') . '</div></div>'; ?>
		<?php
			return;
		}
	?>
	
	<?php if ( have_comments() ) : ?>
	
		<div class="commentlist_wrap">
			<div class="comments_title">
				<h2 class="comments-count">
					<?php echo esc_html__('Comments', 'despero'); ?>
					<i class="theme_color fa fa-commenting-o"></i>
					<span>
						<?php printf( number_format_i18n(get_comments_number())	);
					?>
					</span>
				</h2>
			</div>
		
			<div class="comments_navigation clearfix text-center mb30">
				<div class="next-comments pull-left"><?php previous_comments_link(); ?></div>
				<div class="prev-comments pull-right"><?php next_comments_link(); ?></div>
			</div>
		
			<ol class="commentlist clearfix">
				<?php wp_list_comments(array('callback' => 'despero_comment' )); ?>
			</ol>
		
			<div class="comments_navigation clearfix text-center mb30">
				<div class="next-comments pull-left"><?php previous_comments_link(); ?></div>
				<?php paginate_comments_links(); ?> 
				<div class="prev-comments pull-right"><?php next_comments_link(); ?></div>
			</div>
		</div>
		
	<?php else : // this is displayed if there are no comments so far ?>
	
		<?php if ( comments_open() ) : ?>
			<!-- If comments are open, but there are no comments. -->
	
		 <?php else : // comments are closed ?>
			<p class="hidden"><?php esc_html_e('Comments are closed.', 'despero'); ?></p>
	
		<?php endif; ?>
		
	<?php endif; ?>

	<?php if ( comments_open() ) : ?>

		<?php
		
			$req = get_option( 'require_name_email' );
			$aria_req = ( $req ? " aria-required='true'" : '' );

			//Custom Fields
			$fields =  array(
				'author'=> '<div id="respond-inputs" class="clearfix"><div class="comment-form-author"><label for="author">' . esc_html__( 'Name', 'despero' ) . '<i class="theme_color">*</i></label><input id="author" name="author" type="text" value="" size="30"' . $aria_req . ' /></div>',
				'email' => '<div class="comment-form-email"><label for="email">' . esc_html__( 'E-mail', 'despero' ) . '<i class="theme_color">*</i></label><input id="email" name="email" type="text" value="" size="30"'. $aria_req .' /></div></div>',
			);

			//Comment Form Args
			$comments_args = array(
				'fields' => $fields,
				'title_reply' => esc_html__('Leave A Comment', 'despero'),
				'comment_field' => '<div id="respond-textarea"><label for="comment">' . esc_html__( 'Comment', 'despero' ) . '<i class="theme_color">*</i></label><textarea id="comment" name="comment" placeholder="'. esc_html__('Your comment','despero') .'" aria-required="true" cols="58" rows="10" tabindex="4"></textarea></div>',
				'comment_notes_after' => '',
				'label_submit' => esc_html__('Post comment','despero')
			);
			
			// Show Comment Form
			comment_form($comments_args); 
		?>


	<?php endif; // if you delete this the sky will fall on your head ?>

</div>