<?php
/**
 * Moon theme functions.
 *
 * A block theme doesn't need this file at all. It exists from phase 2 on
 * because curating blocks needs a couple of hooks that theme.json can't express.
 *
 * @package Moon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Blocks that are ready to use anywhere: posts, pages and templates.
 *
 * This is the single source of truth. A block that isn't on a list in this
 * file is "not ready" and can't be inserted in any editor.
 *
 * @return string[]
 */
function moon_content_blocks() {
	return array(
		// Text.
		'core/paragraph',
		'core/heading',
		'core/list',
		'core/list-item',
		'core/quote',
		'core/pullquote',
		'core/table',
		'core/details',
		'core/code',

		// Media.
		'core/image',
		'core/gallery',
		'core/video',
		'core/cover',
		'core/media-text',
		'core/file',
		'core/embed', // Trimmed to YouTube and Vimeo in assets/js/editor.js.

		// Design and layout. Row, Stack and Grid are variations of Group.
		'core/group',
		'core/columns',
		'core/column',
		'core/buttons',
		'core/button',
		'core/separator',
		'core/spacer',

		// Patterns. Needed for synced patterns in phase 5.
		'core/block',
		'core/pattern',
	);
}

/**
 * Blocks that only make sense in templates and template parts.
 *
 * These pull data from the site or the current post (Site Title, Query
 * Loop, Post Title...). Dropped into a page they'd just repeat the page's
 * own title or list posts in odd places, so editors don't get them.
 * Each one here is ready: Moon's templates use it.
 *
 * @return string[]
 */
function moon_template_blocks() {
	return array(
		// Site identity and navigation.
		'core/site-title',
		'core/template-part',
		'core/navigation',
		'core/navigation-link',
		'core/navigation-submenu',
		'core/page-list',
		'core/page-list-item',
		'core/home-link',

		// Single post or page.
		'core/post-title',
		'core/post-content',
		'core/post-excerpt',

		// Lists of posts.
		'core/query',
		'core/post-template',
		'core/query-pagination',
		'core/query-pagination-previous',
		'core/query-pagination-numbers',
		'core/query-pagination-next',
		'core/query-no-results',
	);
}

/**
 * Limit which blocks can be inserted, in every editor.
 *
 * `allowed_block_types_all` returns either `true` (every block) or an array
 * of block names. The second argument tells you which editor is asking:
 * `core/edit-site` is Appearance → Editor, `core/edit-post` is posts and
 * pages. The Site Editor gets the content blocks plus the template blocks;
 * everywhere else gets content blocks only. Nothing outside the two lists
 * appears anywhere.
 *
 * Blocks already saved in content keep rendering. They just can't be
 * inserted again.
 *
 * @param bool|string[]           $allowed_blocks Allowed block names, or true for all.
 * @param WP_Block_Editor_Context $context        Which editor is loading.
 * @return string[]
 */
function moon_allowed_block_types( $allowed_blocks, $context ) {
	if ( 'core/edit-site' === $context->name ) {
		return array_merge( moon_content_blocks(), moon_template_blocks() );
	}

	return moon_content_blocks();
}
add_filter( 'allowed_block_types_all', 'moon_allowed_block_types', 10, 2 );

/**
 * Load the editor-only script that removes block variations.
 *
 * `enqueue_block_editor_assets` runs in every block editor (post and site)
 * and never on the front end. No build step: the script uses the global
 * `wp` object, and the dependency array makes WordPress load
 * `wp-blocks` and `wp-dom-ready` first.
 */
function moon_enqueue_editor_assets() {
	$path = get_theme_file_path( 'assets/js/editor.js' );

	wp_enqueue_script(
		'moon-editor',
		get_theme_file_uri( 'assets/js/editor.js' ),
		array( 'wp-blocks', 'wp-dom-ready' ),
		(string) filemtime( $path ),
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'moon_enqueue_editor_assets' );

/**
 * Mark Button links that point to another site.
 *
 * `render_block_{name}` filters one block's HTML on the front end, after
 * it's saved. Nothing in the database changes, so the rule applies to
 * every button, old and new. WP_HTML_Tag_Processor is core's safe way to
 * edit HTML attributes without regular expressions.
 *
 * The arrow itself comes from the `css` for core/button in theme.json.
 *
 * @param string $block_content The block's HTML.
 * @return string
 */
function moon_mark_external_button_links( $block_content ) {
	$processor = new WP_HTML_Tag_Processor( $block_content );

	if ( ! $processor->next_tag( 'a' ) ) {
		return $block_content;
	}

	$href      = (string) $processor->get_attribute( 'href' );
	$link_host = wp_parse_url( $href, PHP_URL_HOST );
	$site_host = wp_parse_url( home_url(), PHP_URL_HOST );

	if ( $link_host && $link_host !== $site_host ) {
		$processor->add_class( 'is-external' );
	}

	return $processor->get_updated_html();
}
add_filter( 'render_block_core/button', 'moon_mark_external_button_links' );
