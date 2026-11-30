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
 * Limit which blocks editors can insert in the post and page editor.
 *
 * `allowed_block_types_all` returns either `true` (every block) or an array
 * of block names. The second argument tells you which editor is asking, so
 * the Site Editor keeps every block it needs for templates (Query Loop,
 * Navigation, Site Title...) while posts and pages get the short Moon list.
 *
 * Blocks already in a post keep working. They just can't be inserted again.
 *
 * @param bool|string[]           $allowed_blocks Allowed block names, or true for all.
 * @param WP_Block_Editor_Context $context        Which editor is loading.
 * @return bool|string[]
 */
function moon_allowed_block_types( $allowed_blocks, $context ) {
	if ( 'core/edit-post' !== $context->name ) {
		return $allowed_blocks;
	}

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
