/**
 * Moon editor tweaks.
 *
 * The PHP allow-list works on whole blocks. It can't touch variations: the
 * Embed block alone shows up as 30+ inserter items (X, Spotify, TikTok...),
 * each a variation of core/embed. Removing variations has to happen in
 * JavaScript, after the editor has registered them.
 */
wp.domReady( () => {
	const allowedEmbeds = [ 'youtube', 'vimeo' ];

	wp.blocks.getBlockVariations( 'core/embed' ).forEach( ( variation ) => {
		if ( ! allowedEmbeds.includes( variation.name ) ) {
			wp.blocks.unregisterBlockVariation( 'core/embed', variation.name );
		}
	} );
} );
