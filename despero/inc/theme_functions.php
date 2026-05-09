<?php
/**
 * Custom functions and definitions
 */

//	Theme Options
function despero_options($index1, $index2 = false) {
    $options = get_option('despero_option');
    if ($index2) {
        $output = isset($options[$index1][$index2]) ? $options[$index1][$index2] : false;
        return $output;
    }
    $output = isset($options[$index1]) ? $options[$index1] : false;
    return $output;
}

//	Add specific CSS class by filter
add_filter( 'body_class', 'despero_body_class' );
function despero_body_class( $classes ) {
	
	global $post, $despero_options;
	
	$despero_postId = ( isset( $post->ID ) ? get_the_ID() : NULL );
	
	//	If Site Boxed
	if ( isset( $despero_postId ) && get_post_meta( $despero_postId, 'despero_page_layout', true ) ) {
		$despero_options_theme_layout = class_exists('ReduxFrameworkPlugin') ? despero_options('theme_layout') : 'full-width';
		$despero_theme_layout = ( get_post_meta( $despero_postId, 'despero_page_layout', true ) ? get_post_meta( $despero_postId, 'despero_page_layout', true ) : $despero_options_theme_layout );
	} else {
		$despero_theme_layout = class_exists('ReduxFrameworkPlugin') ? despero_options('theme_layout') : 'full-width';
	}
	if ($despero_theme_layout == 'boxed') {
		$classes[] = 'boxed';
	} else {
		$classes[] = 'full-width';
	}
	
	//	Header Layout
	$despero_header_style = 'header-top';
	$classes[] = $despero_header_style;
	
	//	Header has BG
	$despero_header_bg_style = class_exists('ReduxFrameworkPlugin') ? despero_options('header_bg_style') : 'bgcolor';
	$despero_header_page_bg_style = get_post_meta( $despero_postId, 'despero_header_page_bg_style', true );
	$despero_header_bg_style = !empty( $despero_header_page_bg_style ) ? $despero_header_page_bg_style : $despero_header_bg_style;
	$classes[] = 'header_' . $despero_header_bg_style;
	
	//	Header has BG with Opacity
	$despero_header_bgcolor_opacity = class_exists('ReduxFrameworkPlugin') ? despero_options('header_bgcolor_opacity') : '90';
	if ( isset( $despero_header_bg_style ) && $despero_header_bgcolor_opacity != '99' ) {
		$classes[] = 'header_opacity';
	}
	
	//	Page Title show/hide
	$despero_options_pagetitle = class_exists('ReduxFrameworkPlugin') ? despero_options('pagetitle') : 'show';
	$despero_pagetitle = ( get_post_meta( $despero_postId, 'despero_pagetitle', true ) ? get_post_meta( $despero_postId, 'despero_pagetitle', true ) : $despero_options_pagetitle );
	if ( is_home() || is_singular('post') || is_category() || is_tag() || is_search() || is_day() || is_month() || is_year() ) {
		$despero_pagetitle = class_exists('ReduxFrameworkPlugin') ? despero_options('blog_pagetitle') : 'hide';
	} else if ( is_singular('portfolio') ) {
		$despero_pagetitle = class_exists('ReduxFrameworkPlugin') ? despero_options('portfolio_single_pagetitle') : 'show';
	} else if( class_exists('WooCommerce') && ( is_shop() || is_product_category() || is_product_tag() || is_cart() || is_checkout() || is_account_page() ) ) {
		$despero_shop_pagetitle = class_exists('ReduxFrameworkPlugin') ? despero_options('shop_pagetitle') : 'show';
		$despero_pagetitle = $despero_shop_pagetitle;
	} else if( class_exists('WooCommerce') && is_singular('product') ) {
		$despero_pagetitle = 'hide';
	}
	
	$classes[] = 'pagetitle_' . $despero_pagetitle;
	
	//	Page Title show/hide
	$despero_options_breadcrumbs = class_exists('ReduxFrameworkPlugin') ? despero_options('breadcrumbs') : 'show';
	$despero_breadcrumbs = ( get_post_meta( $despero_postId, 'despero_breadcrumbs', true ) ? get_post_meta( $despero_postId, 'despero_breadcrumbs', true ) : $despero_options_breadcrumbs );
	$classes[] = 'breadcrumbs_' . $despero_breadcrumbs;
	
	//	Footer Fixed
	if( class_exists('ReduxFrameworkPlugin') && despero_options('footer_fixed') != '0' ) {
		$classes[] = 'footer_fixed';
	}
	
	if ( class_exists( 'woocommerce' ) ) {
		if( class_exists('ReduxFrameworkPlugin') && despero_options('products_no_padding') != 0 ) {
			$classes[] = 'woo_no_paddings';
		}
	}
	
	return $classes;
}


//	if WooCommerce Plugin Active
function despero_woo_enabled() {
    if ( class_exists( 'woocommerce' ) )
        return true;
    return false;
}


/**
 * Insert social metadata into the header
 */
if ( ! function_exists( 'despero_social_meta' ) ) {
	function despero_social_meta() {

		global $post, $despero_options;

		if ( is_singular() ) {

	        echo '<meta property="og:title" content="' . get_the_title() . '"/>';
	        echo '<meta property="og:type" content="article"/>';
	        echo '<meta property="og:url" content="' . get_permalink() . '"/>';
	        echo '<meta property="og:site_name" content="' . get_bloginfo( 'name' ) . '"/>';

			if ( has_post_thumbnail( $post->ID ) ) {
				$despero_thumb = get_post_thumbnail_id();
				$despero_img_url = wp_get_attachment_image_src( $despero_thumb, 'large' );
				$despero_img_url = $despero_img_url[0];
			} else {
				$despero_img_url = class_exists('ReduxFrameworkPlugin') ? despero_options('header-logo', 'url') : get_template_directory_uri() . '/assets/images/logo.png';
			}

			echo '<meta itemprop="image" content="' . $despero_img_url . '"> ';
			echo '<meta name="twitter:image:src" content="' . $despero_img_url . '">';
			echo '<meta property="og:image" content="' . $despero_img_url . '" />';

		}
	}
}


//	Theme Logo
if ( ! function_exists( 'despero_logo' ) ) { 
	function despero_logo() {
		
		global $despero_options;
		
		if ( ! class_exists( 'ReduxFrameworkPlugin' ) ) {
			$despero_logo_src 			= get_template_directory_uri() . '/assets/images/logo.png';
			$despero_logo_retina_src 	= '';
		} else {
			$despero_logo_src 			= class_exists('ReduxFrameworkPlugin') ? despero_options('header-logo', 'url') : '';
			$despero_logo_retina_src 	= class_exists('ReduxFrameworkPlugin') ? despero_options('header-logo-retina', 'url') : '';
			$despero_logo_width 		= class_exists('ReduxFrameworkPlugin') ? despero_options('header-logo-width') : '';
		}
		
		echo '<div class="cstheme-logo">';
			if ( $despero_logo_src != '' || $despero_logo_retina_src != '' ) {
				echo '<a class="logo" href="' . esc_url( home_url( '/' ) ) . '">';
					if( $despero_logo_retina_src != '' ) {
						echo '<img class="logo-img retina" src="' . esc_url( $despero_logo_retina_src ) . '" style="width:' . esc_attr( $despero_logo_width ) . 'px" alt="' . get_bloginfo( 'name' ) . '" />';
					} else {
						echo '<img class="logo-img" src="' . esc_url( $despero_logo_src ) . '" alt="' . get_bloginfo( 'name' ) . '" />';
					}
				echo '</a>';
			} else {
				echo '<h1 class="site-name">';
					echo '<a class="logo" href="'. esc_url( home_url( '/' ) ) .'">';
						bloginfo('name');
					echo '</a>';
				echo '</h1>';
			}
		echo '</div>';
	}
}


//	Theme Favicon
function despero_favicon() {
	
	global $despero_options;
	
	if ( ! function_exists( 'has_site_icon' ) || ! has_site_icon() ) {
		if( class_exists('ReduxFrameworkPlugin') && despero_options('favicon', 'url') ) {
			echo '<link rel="shortcut icon" href="' . esc_url( despero_options('favicon', 'url') ) . '"/>';
		} else {
			echo '<link rel="shortcut icon" href="'. get_template_directory_uri() . '/assets/images/favicon.png" />';
		}
		
		if( class_exists('ReduxFrameworkPlugin') && despero_options('favicon-retina', 'url') ) {
			echo '<link rel="apple-touch-icon" href="' . esc_url( despero_options('favicon-retina', 'url') ) . '">';
		}
		if( class_exists('ReduxFrameworkPlugin') && despero_options('apple_icons_57x57', 'url') ) {
			echo '<link rel="apple-touch-icon" sizes="57x57" href="' . esc_url( despero_options('apple_icons_57x57', 'url') ) . '">';
		}
		if( class_exists('ReduxFrameworkPlugin') && despero_options('apple_icons_72x72', 'url') ) {
			echo '<link rel="apple-touch-icon" sizes="72x72" href="' . esc_url( despero_options('apple_icons_72x72', 'url') ) . '">';
		}
		if( class_exists('ReduxFrameworkPlugin') && despero_options('apple_icons_114x114', 'url') ) {
			echo '<link rel="apple-touch-icon" sizes="114x114" href="' . esc_url( despero_options('apple_icons_114x114', 'url') ) . '">';
		}
		
	}
	
}


//	Theme Preloader
function despero_preloader() {
	
	global $despero_options;
	
	$despero_preloader = class_exists('ReduxFrameworkPlugin') ? despero_options('preloader') : 0;
	
	if( $despero_preloader != 0 ) {
		echo '<div id="loader"><div class="loader_wrap"><span>' . esc_attr__( 'Loading', 'despero' ) . '</span><div class="bar_wrap"><div class="bar"></div></div></div></div>';
	}
}


//	Social Links
if ( ! function_exists( 'despero_social_links' ) ) { 

	function despero_social_links() {	
	
		global $despero_options;
		
		$output = '';
		$despero_social_links = array();
		
		if( class_exists('ReduxFrameworkPlugin') && despero_options('facebook_link') ) {
			$despero_social_links['facebook'] = despero_options('facebook_link');
		}
		
		if( class_exists('ReduxFrameworkPlugin') && despero_options('twitter_link') ) {
			$despero_social_links['twitter'] = despero_options('twitter_link');
		}
		
		if( class_exists('ReduxFrameworkPlugin') && despero_options('linkedin_link') ) {
			$despero_social_links['linkedin'] = despero_options('linkedin_link');
		}
		
		if( class_exists('ReduxFrameworkPlugin') && despero_options('pinterest_link') ) {
			$despero_social_links['pinterest'] = despero_options('pinterest_link');
		}
		
		if( class_exists('ReduxFrameworkPlugin') && despero_options('googleplus_link') ) {
			$despero_social_links['google-plus'] = despero_options('googleplus_link');
		}
		
		if( class_exists('ReduxFrameworkPlugin') && despero_options('youtube_link') ) {
			$despero_social_links['youtube'] = despero_options('youtube_link');
		}
		
		if( class_exists('ReduxFrameworkPlugin') && despero_options('rss_link') ) {
			$despero_social_links['rss'] = despero_options('rss_link');
		}
		
		if( class_exists('ReduxFrameworkPlugin') && despero_options('tumblr_link') ) {
			$despero_social_links['tumblr'] = despero_options('tumblr_link');
		}
		
		if( class_exists('ReduxFrameworkPlugin') && despero_options('reddit_link') ) {
			$despero_social_links['reddit'] = despero_options('reddit_link');
		}
		
		if( class_exists('ReduxFrameworkPlugin') && despero_options('dribbble_link') ) {
			$despero_social_links['dribbble'] = despero_options('dribbble_link');
		}
		
		if( class_exists('ReduxFrameworkPlugin') && despero_options('digg_link') ) {
			$despero_social_links['digg'] = despero_options('digg_link');
		}
		
		if( class_exists('ReduxFrameworkPlugin') && despero_options('flickr_link') ) {
			$despero_social_links['flickr'] = despero_options('flickr_link');
		}
		
		if( class_exists('ReduxFrameworkPlugin') && despero_options('instagram_link') ) {
			$despero_social_links['instagram'] = despero_options('instagram_link');
		}
		
		if( class_exists('ReduxFrameworkPlugin') && despero_options('vimeo_link') ) {
			$despero_social_links['vimeo'] = despero_options('vimeo_link');
		}
		
		if( class_exists('ReduxFrameworkPlugin') && despero_options('skype_link') ) {
			$despero_social_links['skype'] = despero_options('skype_link');
		}
		
		if( class_exists('ReduxFrameworkPlugin') && despero_options('yahoo_link') ) {
			$despero_social_links['yahoo'] = despero_options('yahoo_link');
		}
		
		$despero_icon_class = '';
		$despero_social_link = '';
		
		if( isset( $despero_social_links ) && is_array( $despero_social_links ) ) {
			foreach( $despero_social_links as $despero_icon => $despero_link ) {
				$despero_icon_class = $despero_icon;
				
				$despero_icon = 'fa fa-' . $despero_icon;
				
				$despero_social_link .= '<a class="social_link" href="' . esc_url( $despero_link ) . '" target="_blank"><i class="' . esc_attr( $despero_icon ) . '"></i><i class="' . esc_attr( $despero_icon ) . '"></i></a>';
			}
		}
		
		if( isset( $despero_social_link ) && $despero_social_link != '' ) {
			$output .= $despero_social_link;
		}

		return $output;
	}
}


/**
 * Post excerpt
 */
if (!function_exists('despero_smarty_modifier_truncate')) {
    function despero_smarty_modifier_truncate($string, $length = 80, $etc = '... ',
		$break_words = false)
    {
        if ($length == 0)
            return '';

        if (mb_strlen($string, 'utf8') > $length) {
            $length -= mb_strlen($etc, 'utf8');
            if (!$break_words) {
                $string = preg_replace('/\s+\S+\s*$/su', '', mb_substr($string, 0, $length + 1, 'utf8'));
            }
            return mb_substr($string, 0, $length, 'utf8') . $etc;
        } else {
            return $string;
        }
    }
}

//	Comments Count
if (!function_exists('despero_comment_count')) {
	function despero_comment_count() {
		$despero_comment_count = get_comments_number('0', '1', '%');
		if ($despero_comment_count == 0) {
			$despero_comment_trans = esc_attr__('No comment', 'despero');
		} elseif ($despero_comment_count == 1) {
			$despero_comment_trans = esc_attr__('1 Comment', 'despero');
		} else {
			$despero_comment_trans = $despero_comment_count . ' ' . esc_attr__('Comments', 'despero');
		}
		return '<a class="cstheme_comment_count" href="' . get_comments_link() . '" title="' . $despero_comment_trans . '"><i class="icon Evatheme-Icon-Fonts-thin-0274_chat_message_comment_bubble"></i>' . $despero_comment_trans . '</a>';
	}
}

/**
 * Single Post Comments List
 */

if (!function_exists('despero_comment')) {
    function despero_comment( $comment, $args, $depth ) {
		$GLOBALS['comment'] = $comment; ?>
	
		<li <?php comment_class(); ?> id="li-comment-<?php comment_ID() ?>">
			<div id="comment-<?php comment_ID(); ?>" class="comment-body clearfix">
				<div class="comment-avatar">
					<?php echo get_avatar($comment, $size = '70'); ?>
				</div>
				<div class="comment-content">
					<div class="comment-meta clearfix">
						<span><?php echo esc_html__('author','despero'); ?></span>
						<span class="comment_author"><?php comment_author(); ?></span>
						<span><?php echo esc_html__('posted','despero'); ?></span>
						<span class="comment-date"><?php comment_date('F jS Y. g:i a'); ?></span>
						<?php comment_reply_link(array_merge( $args, array( 'depth' => $depth, 'max_depth' => $args['max_depth'], 'reply_text' => '<i class="fa fa-reply"></i>' . esc_attr__('Reply', 'despero') ))); ?>
						<?php edit_comment_link( esc_html__( 'Edit', 'despero'),' ','' ); ?>
					</div>
					<div class="comment-text clearfix">
						<?php comment_text(); ?>
						<?php if ( $comment->comment_approved == '0' ) : ?>
							<em><?php esc_html_e( 'Your comment is awaiting moderation.', 'despero'); ?></em>
							<br>
						<?php endif; ?>
					</div>
				</div>
			</div>
	<?php
	}
}


//	Display navigation to next/previous set of posts when applicable.
if ( ! function_exists( 'despero_pagination' ) ) { 

	function despero_pagination( $pages = '' ) {
		
		global $wp_query, $wp_rewrite;
		
		$compile = '';
		
		$pages = ($pages) ? $pages : $wp_query->max_num_pages;

		// Don't print empty markup if there's only one page.
		if ( $pages < 2 ) {
			return;
		}

		$paged        = get_query_var( 'paged' ) ? intval( get_query_var( 'paged' ) ) : 1;
		$pagenum_link = html_entity_decode( get_pagenum_link() );
		$query_args   = array();
		$url_parts    = explode( '?', $pagenum_link );
	
		if ( isset( $url_parts[1] ) ) {
			wp_parse_str( $url_parts[1], $query_args );
		}
	
		$pagenum_link = esc_url ( remove_query_arg( array_keys( $query_args ), $pagenum_link ) );
		$pagenum_link = trailingslashit( $pagenum_link ) . '%_%';
	
		$format  = $wp_rewrite->using_index_permalinks() && ! strpos( $pagenum_link, 'index.php' ) ? 'index.php/' : '';
		$format .= $wp_rewrite->using_permalinks() ? user_trailingslashit( $wp_rewrite->pagination_base . '/%#%', 'paged' ) : '?paged=%#%';
		
		$prev_arrow = 'fa fa-angle-left';
		$next_arrow = 'fa fa-angle-right';
		
		// Set up paginated links.
		$links = paginate_links( array(
			'base'     				=> $pagenum_link,
			'format'   				=> $format,
			'total'    				=> $pages,
			'current'  				=> $paged,
			'show_all' 				=> false,
			'mid_size' 				=> 2,
			'type' 					=> 'array',
			'add_args' 				=> array_map( 'urlencode', $query_args ),
			'prev_text' 			=> '<i class="'. $prev_arrow .'"></i>',
			'next_text' 			=> '<i class="'. $next_arrow .'"></i>',
		) );

		if ( !empty($links) ) {
			$compile .= '<div class="eva-pagination">';
			foreach( $links as $link ) {
				$compile .= $link;
			}
			$compile .= '</div>';
		}

		return $compile;
	}
}


/**
 *	Load More button
 */

if (!function_exists('despero_infinite_scroll')) {
	function despero_infinite_scroll( $pages = "" ) {
		
		global $paged, $despero_wp_query_in_shortcodes;
		
		$compile = '';

        if (empty($paged)) {
            $paged = (get_query_var('page')) ? get_query_var('page') : 1;
        }
		$pages = intval($despero_wp_query_in_shortcodes->max_num_pages);
		if (empty($pages)) {
			$pages = 1;
		}
		if (1 != $pages) {
			$compile .= '<div class="text-center">';
				$compile .= '<div class="eva-infinite-scroll" data-has-next="' . ( $paged === $pages ? 'false' : 'true' ) . '">';
					$compile .= '<a class="btn btn-infinite-scroll no-more hide" href="#">' . esc_html__('No more posts', 'despero') . '</a>';
					$compile .= '<a class="btn btn-infinite-scroll loading" href="#"><i class="fa fa-refresh"></i></a>';
					$compile .= '<a class="btn btn-infinite-scroll next" href="' . get_pagenum_link( $paged + 1 ) . '">' . esc_html__('Load more posts', 'despero') . '</a>';
				$compile .= '</div>';
			$compile .= '</div>';
		}
		
		return $compile; 
	}
}



//	Post Likes
function despero_enqueue_script() {
	wp_enqueue_script('despero_ajaxurl', get_template_directory_uri() . '/assets/js/jquery.cookie.js', array('jquery'), false, true);
	wp_add_inline_script( 'despero_ajaxurl', 'var despero_ajaxurl = "' . admin_url("admin-ajax.php") . '";' );
}
add_action( 'wp_enqueue_scripts', 'despero_enqueue_script' );

function despero_likes() {
	
	wp_enqueue_script('despero_cookie', get_template_directory_uri() . '/assets/js/jquery.cookie.js', array('jquery'), false, true);
    $despero_all_likes = get_post_meta(get_the_ID(), 'despero_likes', true);
    if (!isset($despero_all_likes) || absint($despero_all_likes) < 1) {
        $despero_all_likes = 0;
    }
    echo '
    <span class="cstheme_likes ' . (isset($_COOKIE['like' . get_the_ID()]) ? "already_liked" : "despero_add_like") . '" data-postid="' . get_the_ID() . '">
        <i class="fa fa-heart-o"></i>
        <span class="likes_count">' . esc_html( $despero_all_likes ) . '</span>
    </span>
    ';
}

add_action('wp_ajax_add_like_post', 'despero_add_like_post');
add_action('wp_ajax_nopriv_add_like_post', 'despero_add_like_post');
function despero_add_like_post()
{
    $despero_post_id = absint($_POST['post_id']);
    $despero_all_likes = get_post_meta($despero_post_id, 'despero_likes', true);
    $despero_all_likes = (isset($despero_all_likes) ? $despero_all_likes : 0) + 1;
    update_post_meta($despero_post_id, 'despero_likes', $despero_all_likes);
    echo ' ' . $despero_all_likes;
    die();
}



//	Posts per author posts page
add_filter( 'pre_option_posts_per_page', 'despero_author_posts_per_page' );
function despero_author_posts_per_page( $posts_per_page ) {
	global $wp_query;
	if ( is_author() ) {
		return 9;
	}
	
	if ( is_search() ) {
		return 500;
	} 

	return $posts_per_page;
}


//	Array of social profiles for team members
function despero_staff_social_array() {
	return apply_filters( 'despero_staff_social_array', array(
		'twitter'        => array (
			'key'        => 'twitter',
			'meta'       => 'despero_staff_twitter',
			'icon_class' => 'fa fa-twitter',
			'label'      => esc_attr__('Twitter', 'despero'),
		),
		'facebook'        => array (
			'key'        => 'facebook',
			'meta'       => 'despero_staff_facebook',
			'icon_class' => 'fa fa-facebook',
			'label'      => esc_attr__('Facebook', 'despero'),
		),
		'instagram'      => array (
			'key'        => 'instagram',
			'meta'       => 'despero_staff_instagram',
			'icon_class' => 'fa fa-instagram',
			'label'      => esc_attr__('Instagram', 'despero'),
		),
		'google-plus'    => array (
			'key'        => 'google-plus',
			'meta'       => 'despero_staff_google-plus',
			'icon_class' => 'fa fa-google-plus',
			'label'      => esc_attr__('Google Plus', 'despero'),
		),
		'linkedin'       => array (
			'key'        => 'linkedin',
			'meta'       => 'despero_staff_linkedin',
			'icon_class' => 'fa fa-linkedin',
			'label'      => esc_attr__('Linkedin', 'despero'),
		),
		'dribbble'       => array (
			'key'        => 'dribbble',
			'meta'       => 'despero_staff_dribbble',
			'icon_class' => 'fa fa-dribbble',
			'label'      => esc_attr__('Dribbble', 'despero'),
		),
		'vk'             => array (
			'key'        => 'vk',
			'meta'       => 'despero_staff_vk',
			'icon_class' => 'fa fa-vk',
			'label'      => esc_attr__('VK', 'despero'),
		),
		'skype'          => array (
			'key'        => 'skype',
			'meta'       => 'despero_staff_skype',
			'icon_class' => 'fa fa-skype',
			'label'      => esc_attr__('Skype', 'despero'),
		),
		'phone_number'   => array (
			'key'        => 'phone_number',
			'meta'       => 'despero_staff_phone_number',
			'icon_class' => 'fa fa-phone',
			'label'      => esc_attr__( 'Phone Number', 'despero' ),
		),
		'email'          => array (
			'key'        => 'email',
			'meta'       => 'despero_staff_email',
			'icon_class' => 'fa fa-envelope',
			'label'      => esc_attr__( 'Email', 'despero' ),
		),
		'website'        => array (
			'key'        => 'website',
			'meta'       => 'despero_staff_website',
			'icon_class' => 'fa fa-external-link-square',
			'label'      => esc_attr__( 'Website', 'despero' ),
		),
	) );
}

//	Creates an array for adding the team social options to the metaboxes
function despero_staff_social_meta_array() {
	$profiles = despero_staff_social_array();
	$array = array();
	foreach ( $profiles as $profile ) {
		$array[] = array(
				'title' => '<span class="'. $profile['icon_class'] .'"></span>' . $profile['label'],
				'id'    => $profile['meta'],
				'type'  => 'text',
				'std'   => '',
		);
	}
	return $array;
}


//	Portfolio Filter
if (!function_exists('despero_portfolio_filter')) {
    function despero_portfolio_filter($post_type_terms = "")
    {
        if (!isset($term_list)) {
            $term_list = '';
        }
        $permalink = get_permalink();
        $args = array('taxonomy' => 'Category', 'include' => $post_type_terms);
        $terms = get_terms('portfolio_category', $args);
        $count = count($terms);
        $i = 0;
        $iterm = 1;
		
		$compile = '';
		
        if ($count > 0) {
            $cape_list = '';
            if ($count > 1) {
                $term_list .= '<li class="' . (!isset($_GET['slug']) ? 'selected' : '') . '">';

                $args_for_count_all_terms = array(
                    'post_type' => 'portfolio',
                    'post_status' => 'publish'
                );
                $query_for_count_all_terms = new WP_Query($args_for_count_all_terms);

                $term_list .= '<a href="#filter" data-option-value="*" data-catname="all" data-title="' . $query_for_count_all_terms->post_count . '">' . esc_html__('All', 'despero') . '</a>
				</li>';
            }
            $termcount = count($terms);
            if (is_array($terms)) {
                foreach ($terms as $term) {

                    $args_for_count_all_terms = array(
                        'post_type' => 'portfolio',
                        'post_status' => 'publish',
                        'tax_query' => array(
                            array(
                                'taxonomy' => 'portfolio_category',
                                'field' => 'id',
                                'terms' => $term->term_id
                            )
                        )
                    );
                    $query_for_count_all_terms = new WP_Query($args_for_count_all_terms);

                    $i++;
                    $permalink = esc_url(add_query_arg("slug", $term->term_id, $permalink));
                    $term_list .= '<li ';
                    if (isset($_GET['slug'])) {
                        $getslug = $_GET['slug'];
                    } else {
                        $getslug = '';
                    }

                    if (strnatcasecmp($getslug, $term->term_id) == 0) $term_list .= 'class="selected"';

                    $tempname = strtr($term->name, array(
                        ' ' => '-',
                    ));
                    $tempname = strtolower($tempname);
                    $term_list .= '><a data-option-value=".' . $tempname . '" data-catname="' . $tempname . '" href="#filter"  data-title="' . $query_for_count_all_terms->post_count . '">' . $term->name . '</a>
                </li>';
                    if ($count != $i) $term_list .= ' '; else $term_list .= '';

                    $iterm++;
                }
            }
            
			$compile .= '<div class="filter_block"><ul data-option-key="filter" class="optionset">' . $term_list . '</ul></div>';
			
			return $compile;
			
        }
    }
}