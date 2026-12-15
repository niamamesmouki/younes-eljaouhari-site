/* Blocs dynamiques Younes El Jaouhari — éditeur (sans compilation). */
( function ( wp, cfg ) {
	if ( ! wp || ! cfg ) {
		return;
	}
	var el = wp.element.createElement;
	var be = wp.blockEditor;
	var C = wp.components;
	var SSR = wp.serverSideRender;

	Object.keys( cfg ).forEach( function ( name ) {
		var b = cfg[ name ];
		var full = 'yej/' + name;
		if ( wp.blocks.getBlockType( full ) ) {
			wp.blocks.unregisterBlockType( full );
		}
		var attributes = { className: { type: 'string' } };
		Object.keys( b.attrs ).forEach( function ( k ) {
			attributes[ k ] = { type: b.attrs[ k ].type, default: b.attrs[ k ].default };
		} );

		wp.blocks.registerBlockType( full, {
			apiVersion: 3,
			title: b.title,
			description: b.desc,
			icon: b.icon,
			category: 'yej',
			attributes: attributes,
			supports: { html: false, align: [ 'wide', 'full' ] },
			edit: function ( props ) {
				var controls = Object.keys( b.attrs ).map( function ( k ) {
					var a = b.attrs[ k ];
					var val = props.attributes[ k ];
					var set = function ( v ) {
						var o = {};
						o[ k ] = v;
						props.setAttributes( o );
					};
					if ( a.control === 'toggle' ) {
						return el( C.ToggleControl, { key: k, label: a.label, checked: !! val, onChange: set, __nextHasNoMarginBottom: true } );
					}
					if ( a.control === 'number' ) {
						return el( C.TextControl, { key: k, type: 'number', label: a.label, value: val, onChange: function ( v ) { set( parseInt( v, 10 ) || 0 ); }, __nextHasNoMarginBottom: true } );
					}
					if ( a.control === 'select' ) {
						var opts = Object.keys( a.options ).map( function ( o ) {
							return { value: o, label: a.options[ o ] };
						} );
						return el( C.SelectControl, { key: k, label: a.label, value: String( val ), options: opts, onChange: set, __nextHasNoMarginBottom: true } );
					}
					if ( a.control === 'textarea' ) {
						return el( C.TextareaControl, { key: k, label: a.label, value: val, onChange: set, __nextHasNoMarginBottom: true } );
					}
					return el( C.TextControl, { key: k, label: a.label, value: val, onChange: set, __nextHasNoMarginBottom: true } );
				} );
				var blockProps = be.useBlockProps ? be.useBlockProps( { className: 'yej-editor-block' } ) : {};
				return el(
					'div',
					blockProps,
					controls.length ? el( be.InspectorControls, null, el( C.PanelBody, { title: 'Réglages', initialOpen: true }, controls ) ) : null,
					el( 'div', { className: 'yej-editor-label' }, b.title ),
					el( SSR, { block: full, attributes: props.attributes } )
				);
			},
			save: function () {
				return null;
			},
		} );
	} );
} )( window.wp, window.YEJ_BLOCKS );
