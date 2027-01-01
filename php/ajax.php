<?php
/**
* @package WordPress Portfolio Theme
* @version 0.5
* @author Aidan Amavi <mail@aidanamavi.com>
* @link https://www.aidanamavi.com Author's Web Site
* @copyright 2012 - 2024, Aidan Amavi
* @license https://www.gnu.org/licenses/agpl.html GNU Affero General Public License
*/

/**
 * Must use global $post to use setup_postdata().
 * Must echo the response, and use wp_die function to complete the callback.
 * This is necessary for wp_ajax to complete the return.
 *
 * This action is open to anonymous visitors and the nonce is public, so every
 * value in the request is untrusted: post types are allow-listed, numbers are
 * cast and post access is checked here.
 *
 * https://codex.wordpress.org/AJAX_in_Plugins
 */

// A request value as a string. Arrays and missing keys become ''.
function portfoliotheme_ajax_input( $key ) {
	return isset( $_POST[ $key ] ) && is_scalar( $_POST[ $key ] ) ? (string) wp_unslash( $_POST[ $key ] ) : '';
}

// Published posts are public; anything else needs permission to read it.
// Password protection is handled by the templates.
function portfoliotheme_ajax_can_view( $post ) {
	if ( in_array( $post->post_status, array( 'trash', 'auto-draft' ), true ) ) {
		return false;
	}
	return 'publish' === $post->post_status || current_user_can( 'read_post', $post->ID );
}

// Sends the 404 template and ends the request.
function portfoliotheme_ajax_not_found() {
	status_header( 404 );
	get_template_part( 'templates/index', '404' );
	// wp_die() would otherwise reset the status to 200.
	wp_die( '', '', array( 'response' => 404 ) );
}

add_action( 'wp_ajax_getAjaxData', 'getAjaxData' );
add_action( 'wp_ajax_nopriv_getAjaxData', 'getAjaxData' );
// Uses AJAX data object {action: fetch-data $_POST[ 'key' ]: value}
function getAjaxData( ) {

	// TODO: change to update key
	// Validate cross-site request forgery security token.
	if (!check_ajax_referer( 'ajax_fetch_nonce', 'token', false )) {
		header($_SERVER['SERVER_PROTOCOL'].' 403 Forbidden');
		get_template_part( 'templates/index', '403' );
		exit(0);
		wp_die();
	}


	/*
	*
	*	Begin methods
	*
	* Views: category, archive, single
	*/

	// input
	$viewType = portfoliotheme_ajax_input( 'viewType' );
	$postType = portfoliotheme_ajax_input( 'postType' );
	$postId = absint( portfoliotheme_ajax_input( 'postId' ) ); // post or category id

	if($viewType === 'archive'){
		if ( ! in_array( $postType, array( 'work', 'blog', 'about' ), true ) ) {
			portfoliotheme_ajax_not_found();
		}
		get_template_part( 'templates/index', $postType );

	} elseif ($viewType === 'category') {
		$category = get_term( $postId, 'category' );
		if ( 'blog' !== $postType || ! $category instanceof WP_Term ) {
			portfoliotheme_ajax_not_found();
		}
		$categoryId = $category->term_id;
		$args = array(
			'posts_per_page'   => 10,
			'offset'           => '',
			'category'         => $categoryId,
			'orderby'          => 'post_date',
			'order'            => 'DESC',
			'include'          => '',
			'exclude'          => '',
			'meta_key'         => '',
			'meta_value'       => '',
			'post_type'        => 'blog',
			'post_mime_type'   => '',
			'post_parent'      => '',
			'post_status'      => 'publish',
			'suppress_filters' => true
		);
		$posts = get_posts( $args );
		?>
		<div id="page_category_<?php echo $categoryId; ?>"  data-page-title="<?php echo esc_attr(strip_tags($category->name)); ?>" data-view-type="category" data-post-type="blog">
			<div class="title_wrapper">
				<div class="title">
					<h2>
						category
					</h2>
				</div>
			</div>
			<?php
			global $post;
			foreach($posts as $post) {
				setup_postdata($post); ?>
				<article class="blog_list">
					<h1 class="blog_title"><a href="<?php the_permalink(); ?>" data-link-type="postNavigation" data-view-type="single" data-post-type="blog" data-post-id="<?php the_ID(); ?>"><?php the_title(); ?></a></h1>
					<h4 class="blog_date_categories_tags"><?php the_time('F j, Y'); ?> • <?php custom_the_category(', ',''); ?><?php the_tags(' • '); ?></h4>
				</article><?php
				wp_reset_postdata();
			} ?>
		</div>
		<?php


	} elseif ($viewType === 'single') {
		$templates = array( 'work' => 'work_post', 'blog' => 'blog_post' );
		$requested = $postId ? get_post( $postId ) : null;
		if ( ! isset( $templates[ $postType ] ) || ! $requested || $requested->post_type !== $postType || ! portfoliotheme_ajax_can_view( $requested ) ) {
			portfoliotheme_ajax_not_found();
		}

		global $post;
		$post = $requested;
		setup_postdata($post);
		get_template_part( 'templates/index', $templates[ $postType ] );
		wp_reset_postdata();
	}

	/*
	*
	*						Infinite scroll
	*
	*/
	elseif (isset($_POST['offsetPosts']) && isset($_POST['category'])) {
		if ( ! in_array( $postType, array( 'work', 'blog' ), true ) ) {
			portfoliotheme_ajax_not_found();
		}
		global $post;
		$offset = absint( portfoliotheme_ajax_input( 'offsetPosts' ) );
		$category = absint( portfoliotheme_ajax_input( 'category' ) );
		$args = array(
			'posts_per_page'   => 10,
			'offset'           => $offset,
			'category'         => $category,
			'orderby'          => 'post_date',
			'order'            => 'DESC',
			'include'          => '',
			'exclude'          => '',
			'meta_key'         => '',
			'meta_value'       => '',
			'post_type'        => $postType,
			'post_mime_type'   => '',
			'post_parent'      => '',
			'post_status'      => 'publish',
			'suppress_filters' => true
		);
		$fetchedPosts = get_posts( $args );
		foreach($fetchedPosts as $post) {
			setup_postdata( $post );
			?>
			<article class="blog_list">
				<h1 class="blog_title"><a href="<?php the_permalink(); ?>" data-link-type="postNavigation" data-view-type="single" data-post-type="<?php echo $postType; ?>" data-post-id="<?php the_ID(); ?>"><?php the_title(); ?></a></h1>
				<h4 class="blog_date_categories_tags"><?php the_time('F j, Y'); ?> • <?php custom_the_category(', ',''); ?><?php the_tags(' • '); ?></h4>
			</article>
			<?php
			wp_reset_postdata();
		}
	}


	/*
	*
	*						404, if not found
	*
	*/
	else {
		portfoliotheme_ajax_not_found();
	}

	wp_die();

}

?>
