/**
 * Moon editor tweaks.
 *
 * The PHP allow-list works on whole blocks. It can't touch variations: the
 * Embed block alone shows up as 30+ inserter items (X, Spotify, TikTok...),
 * each a variation of core/embed. Core defines those in JavaScript, so
 * removing them has to happen in JavaScript too.
 */
const MOON_ALLOWED_EMBEDS = [ 'youtube', 'vimeo' ];

/*
 * Main route: the `blocks.registerBlockType` filter runs as each block is
 * registered, so Embed arrives already trimmed, whatever order the editor
 * loads things in.
 */
wp.hooks.addFilter(
	'blocks.registerBlockType',
	'moon/trim-embed-variations',
	( settings, name ) => {
		if ( 'core/embed' !== name || ! Array.isArray( settings.variations ) ) {
			return settings;
		}
		return {
			...settings,
			variations: settings.variations.filter( ( variation ) =>
				MOON_ALLOWED_EMBEDS.includes( variation.name )
			),
		};
	}
);

/*
 * Fallback: if Embed was registered before this script ran, the filter
 * above was too late, so remove the extra variations directly.
 */
wp.domReady( () => {
	( wp.blocks.getBlockVariations( 'core/embed' ) || [] ).forEach( ( variation ) => {
		if ( ! MOON_ALLOWED_EMBEDS.includes( variation.name ) ) {
			wp.blocks.unregisterBlockVariation( 'core/embed', variation.name );
		}
	} );
} );
