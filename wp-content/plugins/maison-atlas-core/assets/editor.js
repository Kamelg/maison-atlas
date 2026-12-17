/**
 * Enregistre les blocs Maison Atlas dans l'éditeur.
 * Aperçu rendu par le serveur, réglages dans la barre latérale. Sans étape de compilation.
 */
( function ( wp, defs ) {
	if ( ! wp || ! defs ) {
		return;
	}
	var el = wp.element.createElement;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var ServerSideRender = wp.serverSideRender;
	var c = wp.components;

	defs.forEach( function ( def ) {
		var attributes = {};
		Object.keys( def.attributes ).forEach( function ( key ) {
			attributes[ key ] = { type: def.attributes[ key ].type, default: def.attributes[ key ].default };
		} );

		wp.blocks.registerBlockType( def.name, {
			apiVersion: 3,
			title: def.title,
			icon: def.icon,
			category: 'widgets',
			attributes: attributes,
			supports: { html: false, align: [ 'wide', 'full' ] },
			edit: function ( props ) {
				var controls = Object.keys( def.attributes ).map( function ( key ) {
					var a = def.attributes[ key ];
					var value = props.attributes[ key ];
					var set = function ( v ) {
						var o = {};
						o[ key ] = v;
						props.setAttributes( o );
					};
					if ( a.options ) {
						return el( c.SelectControl, {
							key: key,
							label: a.label,
							value: value,
							options: Object.keys( a.options ).map( function ( k ) {
								return { value: k, label: a.options[ k ] };
							} ),
							onChange: set,
							__nextHasNoMarginBottom: true,
							__next40pxDefaultSize: true,
						} );
					}
					if ( 'boolean' === a.type ) {
						return el( c.ToggleControl, { key: key, label: a.label, checked: !! value, onChange: set, __nextHasNoMarginBottom: true } );
					}
					return el( c.TextControl, {
						key: key,
						label: a.label,
						type: 'number',
						value: value,
						onChange: function ( v ) {
							set( parseInt( v, 10 ) || 0 );
						},
						__nextHasNoMarginBottom: true,
						__next40pxDefaultSize: true,
					} );
				} );
				return el(
					'div',
					useBlockProps(),
					controls.length
						? el( InspectorControls, null, el( c.PanelBody, { title: def.title }, controls ) )
						: null,
					el( c.Disabled, null, el( ServerSideRender, { block: def.name, attributes: props.attributes } ) ),
					el( 'p', { className: 'ma-editor-hint' }, 'Contenu géré dans Maison Atlas → Réglages.' )
				);
			},
			save: function () {
				return null;
			},
		} );
	} );
} )( window.wp, window.maBlocks );
