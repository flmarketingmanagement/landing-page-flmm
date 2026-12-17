/**
 * Formularios de descargables: envían en JSON a flmm/v1/lead-magnet y, si responde bien,
 * abren el PDF y dejan un botón para descargarlo de nuevo.
 */
( function () {
	'use strict';
	document.querySelectorAll( '[data-lead-form]' ).forEach( function ( form ) {
		var status = form.querySelector( '.flmm-lead__status' );
		var btn = form.querySelector( '.flmm-lead__submit' );
		var label = btn ? btn.innerHTML : '';
		var fields = [ 'email', 'nombre', 'apellido', 'empresa', 'tamano', 'cargo', 'pais' ];

		function labelOf( name ) {
			var el = form.elements[ name ];
			var lab = el && el.id ? form.querySelector( 'label[for="' + el.id + '"]' ) : null;
			return lab ? lab.textContent.trim() : name;
		}

		function mark( bad ) {
			fields.concat( [ 'consentimiento' ] ).forEach( function ( n ) {
				var el = form.elements[ n ];
				if ( el ) {
					el.setAttribute( 'aria-invalid', bad.indexOf( n ) !== -1 ? 'true' : 'false' );
				}
			} );
		}

		function show( text, type ) {
			status.textContent = text;
			status.className = 'flmm-lead__status' + ( type ? ' is-' + type : '' );
		}

		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			var data = {};
			fields.forEach( function ( n ) {
				data[ n ] = form.elements[ n ] ? form.elements[ n ].value.trim() : '';
			} );
			data.consentimiento = !! ( form.elements.consentimiento && form.elements.consentimiento.checked );
			data.recurso = form.elements.recurso.value;
			data.idioma = form.elements.idioma.value;
			data.origen = window.location.href.split( '#' )[ 0 ];
			data.hp = form.elements.hp ? form.elements.hp.value : '';

			var bad = fields.filter( function ( n ) { return ! data[ n ]; } );
			if ( data.email && ! /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test( data.email ) && bad.indexOf( 'email' ) === -1 ) {
				bad.push( 'email' );
			}
			if ( ! data.consentimiento ) {
				bad.push( 'consentimiento' );
			}
			mark( bad );
			if ( bad.length ) {
				show( form.getAttribute( 'data-missing' ) + ' ' + bad.map( function ( n ) {
					return 'consentimiento' === n ? form.getAttribute( 'data-consent' ) : labelOf( n );
				} ).join( ', ' ), 'error' );
				return;
			}

			btn.disabled = true;
			btn.textContent = form.getAttribute( 'data-sending' );
			show( '', '' );
			fetch( form.getAttribute( 'action' ), {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify( data ),
				credentials: 'omit'
			} )
				.then( function ( r ) {
					return r.json().then( function ( j ) { return { status: r.status, body: j }; } );
				} )
				.then( function ( res ) {
					if ( 200 === res.status && res.body && res.body.ok && res.body.url ) {
						if ( window.dataLayer ) {
							window.dataLayer.push( { event: 'generate_lead', lead_type: 'download', resource: data.recurso, language: data.idioma } );
						}
						form.querySelector( '.flmm-lead__grid' ).hidden = true;
						form.querySelector( '.flmm-lead__consent' ).hidden = true;
						show( form.getAttribute( 'data-success' ), 'ok' );
						var link = document.createElement( 'a' );
						link.className = 'flmm-btn flmm-btn--primary flmm-lead__submit';
						link.href = res.body.url;
						link.target = '_blank';
						link.rel = 'noopener';
						link.textContent = form.getAttribute( 'data-again' );
						btn.replaceWith( link );
						window.open( res.body.url, '_blank', 'noopener' );
						return;
					}
					var errs = res.body && res.body.errores ? res.body.errores : [];
					mark( errs );
					show( errs.length ? form.getAttribute( 'data-missing' ) + ' ' + errs.map( labelOf ).join( ', ' ) : form.getAttribute( 'data-error' ), 'error' );
					btn.disabled = false;
					btn.innerHTML = label;
				} )
				.catch( function () {
					show( form.getAttribute( 'data-error' ), 'error' );
					btn.disabled = false;
					btn.innerHTML = label;
				} );
		} );
	} );
} )();
