/**
 * Formulario "Descubre cómo te ve ChatGPT": envía en JSON al endpoint del theme y muestra
 * el mensaje de éxito solo si el webhook respondió 200. Con 400 marca los campos que faltan.
 */
( function () {
	document.querySelectorAll( '[data-flmm-report]' ).forEach( function ( form ) {
		var msg = form.querySelector( '.flmm-report__msg' );
		var btn = form.querySelector( 'button[type="submit"]' );
		var label = btn ? btn.innerHTML : '';
		var industry = form.elements.rubro;
		var other = form.elements.rubro_otro;

		// "Otro" muestra el campo para escribir el rubro.
		if ( industry && other ) {
			industry.addEventListener( 'change', function () {
				var isOther = '__otro' === industry.value;
				other.hidden = ! isOther;
				if ( isOther ) {
					other.focus();
				} else {
					other.value = '';
				}
			} );
		}

		function fieldLabel( name ) {
			var wrap = form.querySelector( '[data-field="' + name + '"] > span' );
			return wrap ? wrap.childNodes[ 0 ].textContent.trim() : name;
		}

		function mark( names ) {
			form.querySelectorAll( '[data-field]' ).forEach( function ( el ) {
				var bad = names.indexOf( el.getAttribute( 'data-field' ) ) !== -1;
				el.classList.toggle( 'is-invalid', bad );
				var input = el.querySelector( 'input' );
				if ( input ) {
					input.setAttribute( 'aria-invalid', bad ? 'true' : 'false' );
				}
			} );
		}

		function show( text, type ) {
			msg.textContent = text;
			msg.className = 'flmm-report__msg flmm-report__full' + ( type ? ' is-' + type : '' );
		}

		function localCheck( data ) {
			var bad = [];
			if ( ! data.nombre ) { bad.push( 'nombre' ); }
			if ( ! /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test( data.email ) ) { bad.push( 'email' ); }
			if ( ! data.sitio_web ) { bad.push( 'sitio_web' ); }
			if ( ! data.consentimiento ) { bad.push( 'consentimiento' ); }
			if ( industry && '__otro' === industry.value && ! data.rubro ) { bad.push( 'rubro' ); }
			return bad;
		}

		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			var get = function ( n ) {
				var el = form.elements[ n ];
				return el ? el.value.trim() : '';
			};
			var data = {
				nombre: get( 'nombre' ),
				email: get( 'email' ),
				sitio_web: get( 'sitio_web' ),
				rubro: '__otro' === get( 'rubro' ) ? get( 'rubro_otro' ) : get( 'rubro' ),
				competidor_1: get( 'competidor_1' ),
				competidor_2: get( 'competidor_2' ),
				idioma: get( 'idioma' ),
				consentimiento: !! ( form.elements.consentimiento && form.elements.consentimiento.checked ),
				hp: form.elements.hp ? form.elements.hp.value : ''
			};
			var bad = localCheck( data );
			mark( bad );
			if ( bad.length ) {
				show( msg.getAttribute( 'data-missing' ) + ' ' + bad.map( fieldLabel ).join( ', ' ), 'error' );
				return;
			}
			btn.disabled = true;
			btn.textContent = btn.getAttribute( 'data-sending' );
			show( '', '' );
			fetch( form.getAttribute( 'action' ), {
				method: 'POST',
				headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
				body: JSON.stringify( data )
			} ).then( function ( res ) {
				return res.json().catch( function () { return {}; } ).then( function ( body ) {
					return { status: res.status, body: body || {} };
				} );
			} ).then( function ( r ) {
				if ( 200 === r.status ) {
					form.classList.add( 'is-sent' );
					form.querySelectorAll( '.flmm-report__field, .flmm-report__consent, .flmm-report__actions' ).forEach( function ( el ) {
						el.hidden = true;
					} );
					show( msg.getAttribute( 'data-success' ), 'success' );
					if ( window.dataLayer ) {
						window.dataLayer.push( { event: 'ai_report_submit', form_language: data.idioma } );
					}
					return;
				}
				if ( 400 === r.status && r.body.errores && r.body.errores.length ) {
					mark( r.body.errores );
					show( msg.getAttribute( 'data-missing' ) + ' ' + r.body.errores.map( fieldLabel ).join( ', ' ), 'error' );
				} else {
					show( msg.getAttribute( 'data-error' ), 'error' );
				}
				btn.disabled = false;
				btn.innerHTML = label;
			} ).catch( function () {
				show( msg.getAttribute( 'data-error' ), 'error' );
				btn.disabled = false;
				btn.innerHTML = label;
			} );
		} );
	} );
}() );
