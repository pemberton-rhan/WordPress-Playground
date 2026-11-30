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

/**
 * A block variation: Group, pre-filled as a Moon callout.
 *
 * A style variation changes how a block looks (a class). A block variation
 * is a preset starting point: attributes plus inner blocks, with its own
 * name, icon and inserter entry. This one is a Group that starts with the
 * Surface section style, a heading, a paragraph and a button.
 */
wp.domReady( () => {
	wp.blocks.registerBlockVariation( 'core/group', {
		name: 'moon-callout',
		title: 'Callout',
		description: 'A highlighted box with a heading, a short message and a button.',
		icon: 'megaphone',
		scope: [ 'inserter' ],
		attributes: {
			className: 'is-style-section-surface',
			layout: { type: 'constrained' },
		},
		innerBlocks: [
			[ 'core/heading', { level: 3, placeholder: 'Callout heading' } ],
			[ 'core/paragraph', { placeholder: 'Add a short message.' } ],
			[ 'core/buttons', {}, [ [ 'core/button', { placeholder: 'Button text' } ] ] ],
		],
		isActive: ( attributes ) =>
			( attributes.className || '' ).includes( 'is-style-section-surface' ),
	} );
} );
