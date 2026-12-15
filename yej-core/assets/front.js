/* Front : formulaires, consentement cookies, mesure d'audience. */
( function () {
	'use strict';
	var C = window.YEJ || {};
	var qs = function ( s, r ) { return ( r || document ).querySelector( s ); };
	var qsa = function ( s, r ) { return Array.prototype.slice.call( ( r || document ).querySelectorAll( s ) ); };

	/* ---------- UTM (session) ---------- */
	var utm = {};
	try {
		var p = new URLSearchParams( location.search );
		[ 'utm_source', 'utm_medium', 'utm_campaign' ].forEach( function ( k ) {
			if ( p.get( k ) ) { sessionStorage.setItem( 'yej_' + k, p.get( k ).slice( 0, 190 ) ); }
			utm[ k ] = sessionStorage.getItem( 'yej_' + k ) || '';
		} );
	} catch ( e ) {}

	/* ---------- Formulaires ---------- */
	function setError( form, name, msg ) {
		var f = qs( '[data-field="' + name + '"]', form );
		if ( ! f ) { return; }
		var err = qs( '.yej-form__error', f );
		var input = qs( 'input,select,textarea', f );
		f.classList.toggle( 'has-error', !! msg );
		if ( err ) { err.textContent = msg || ''; }
		if ( input ) { input.setAttribute( 'aria-invalid', msg ? 'true' : 'false' ); }
	}

	function validate( form ) {
		var errors = {};
		qsa( '[required]', form ).forEach( function ( el ) {
			var name = el.name;
			if ( el.type === 'checkbox' ) {
				if ( ! el.checked ) { errors[ name ] = name === 'privacy' ? C.i18n.consent : C.i18n.required; }
			} else if ( ! el.value.trim() ) {
				errors[ name ] = C.i18n.required;
			}
		} );
		var email = qs( 'input[name="email"]', form );
		if ( email && email.value.trim() && ! /^[^\s@]+@[^\s@]+\.[a-z]{2,}$/i.test( email.value.trim() ) ) {
			errors.email = C.i18n.email;
		}
		return errors;
	}

	qsa( 'form[data-yej-form]' ).forEach( function ( form ) {
		var src = qs( 'input[name="source_url"]', form );
		if ( src ) { src.value = location.href.split( '#' )[ 0 ]; }
		Object.keys( utm ).forEach( function ( k ) {
			var i = qs( 'input[name="' + k + '"]', form );
			if ( i ) { i.value = utm[ k ]; }
		} );
		qsa( 'input,select,textarea', form ).forEach( function ( el ) {
			el.addEventListener( 'blur', function () {
				if ( form.dataset.tried ) {
					var errs = validate( form );
					setError( form, el.name, errs[ el.name ] || '' );
				}
			} );
		} );

		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			form.dataset.tried = '1';
			var status = qs( '.yej-form__status', form );
			var errs = validate( form );
			qsa( '[data-field]', form ).forEach( function ( f ) { setError( form, f.dataset.field, errs[ f.dataset.field ] || '' ); } );
			if ( Object.keys( errs ).length ) {
				status.innerHTML = '<p class="yej-form__alert">' + C.i18n.form + '</p>';
				var first = qs( '[aria-invalid="true"]', form );
				if ( first ) { first.focus(); }
				return;
			}
			var btn = qs( 'button[type="submit"]', form );
			btn.disabled = true;
			btn.textContent = btn.dataset.sending;
			status.innerHTML = '';
			var data = new FormData( form );
			var body = {};
			data.forEach( function ( v, k ) { body[ k ] = v; } );

			fetch( C.rest + 'submit', {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify( body ),
				credentials: 'same-origin',
			} ).then( function ( r ) {
				return r.json();
			} ).then( function ( res ) {
				if ( res && res.ok ) {
					var html = '<div class="yej-form__success" role="status" tabindex="-1"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg><p class="yej-form__success-title"></p>' + ( res.help ? '<p class="yej-form__help"></p>' : '' ) + '</div>';
					form.innerHTML = html;
					qs( '.yej-form__success-title', form ).textContent = res.message;
					if ( res.help ) { qs( '.yej-form__help', form ).textContent = res.help; }
					qs( '.yej-form__success', form ).focus();
					if ( window.gtag ) { window.gtag( 'event', body.form === 'lead' ? 'generate_lead' : 'contact', { form: body.form } ); }
					if ( window.fbq ) { window.fbq( 'track', 'Lead' ); }
					if ( window.dataLayer ) { window.dataLayer.push( { event: 'yej_form_submit', form: body.form } ); }
					return;
				}
				btn.disabled = false;
				btn.textContent = btn.dataset.label;
				if ( res && res.errors ) {
					Object.keys( res.errors ).forEach( function ( k ) { setError( form, k, res.errors[ k ] ); } );
				}
				status.innerHTML = '<p class="yej-form__alert"></p>';
				qs( '.yej-form__alert', status ).textContent = ( res && res.message ) || C.i18n.generic;
			} ).catch( function () {
				btn.disabled = false;
				btn.textContent = btn.dataset.label;
				status.innerHTML = '<p class="yej-form__alert"></p>';
				qs( '.yej-form__alert', status ).textContent = C.i18n.generic;
			} );
		} );
	} );

	/* ---------- Consentement cookies ---------- */
	var KEY = 'yej_consent';
	function getConsent() {
		try { return JSON.parse( localStorage.getItem( KEY ) || 'null' ); } catch ( e ) { return null; }
	}
	function load( src, cb ) {
		var s = document.createElement( 'script' );
		s.async = true; s.src = src; if ( cb ) { s.onload = cb; }
		document.head.appendChild( s );
	}
	var loaded = {};
	function apply( c ) {
		if ( ! c ) { return; }
		if ( c.analytics && C.ga4 && ! loaded.ga ) {
			loaded.ga = 1;
			window.dataLayer = window.dataLayer || [];
			window.gtag = function () { window.dataLayer.push( arguments ); };
			window.gtag( 'js', new Date() );
			window.gtag( 'config', C.ga4, { anonymize_ip: true } );
			load( 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent( C.ga4 ) );
		}
		if ( ( c.analytics || c.marketing ) && C.gtm && ! loaded.gtm ) {
			loaded.gtm = 1;
			window.dataLayer = window.dataLayer || [];
			window.dataLayer.push( { 'gtm.start': Date.now(), event: 'gtm.js', consent_analytics: !! c.analytics, consent_marketing: !! c.marketing } );
			load( 'https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent( C.gtm ) );
		}
		if ( c.marketing && C.pixel && ! loaded.px ) {
			loaded.px = 1;
			/* eslint-disable */
			!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
			/* eslint-enable */
			window.fbq( 'init', C.pixel );
			window.fbq( 'track', 'PageView' );
		}
	}
	function save( c ) {
		c.date = new Date().toISOString();
		try { localStorage.setItem( KEY, JSON.stringify( c ) ); } catch ( e ) {}
		document.cookie = KEY + '=' + ( c.analytics ? 'a' : '' ) + ( c.marketing ? 'm' : '' ) + '-; max-age=' + 60 * 60 * 24 * 180 + '; path=/; SameSite=Lax';
		apply( c );
	}
	var banner = qs( '#yej-cookies' );
	function openBanner( custom ) {
		if ( ! banner ) { return; }
		banner.hidden = false;
		var c = getConsent() || {};
		qs( 'input[name="analytics"]', banner ).checked = !! c.analytics;
		qs( 'input[name="marketing"]', banner ).checked = !! c.marketing;
		toggleCustom( !! custom );
	}
	function toggleCustom( on ) {
		qs( '.yej-cookies__prefs', banner ).hidden = ! on;
		qs( '[data-yej-cookies="save"]', banner ).hidden = ! on;
		qs( '[data-yej-cookies="custom"]', banner ).hidden = on;
	}
	if ( banner ) {
		var current = getConsent();
		if ( current ) { apply( current ); } else if ( banner.dataset.autoshow === '1' ) { openBanner( false ); }
		banner.addEventListener( 'click', function ( e ) {
			var b = e.target.closest( '[data-yej-cookies]' );
			if ( ! b ) { return; }
			var a = b.dataset.yejCookies;
			if ( a === 'accept' ) { save( { analytics: true, marketing: true } ); banner.hidden = true; }
			if ( a === 'refuse' ) { save( { analytics: false, marketing: false } ); banner.hidden = true; }
			if ( a === 'custom' ) { toggleCustom( true ); }
			if ( a === 'save' ) {
				save( { analytics: qs( 'input[name="analytics"]', banner ).checked, marketing: qs( 'input[name="marketing"]', banner ).checked } );
				banner.hidden = true;
			}
		} );
		document.addEventListener( 'click', function ( e ) {
			var o = e.target.closest( '[data-yej-cookies-open]' );
			if ( o ) { e.preventDefault(); openBanner( true ); }
		} );
	}

	/* ---------- Statistiques internes (sans cookie) ---------- */
	if ( C.stats && navigator.sendBeacon ) {
		var visit = 0;
		try {
			if ( ! sessionStorage.getItem( 'yej_v' ) ) { visit = 1; sessionStorage.setItem( 'yej_v', '1' ); }
		} catch ( e ) {}
		var payload = {
			post: C.postId || 0,
			path: location.href,
			ref: document.referrer || '',
			w: window.innerWidth,
			lang: C.lang,
			visit: visit,
			utm: visit ? ( utm.utm_source || '' ) : '',
		};
		try {
			navigator.sendBeacon( C.rest + 'hit', new Blob( [ JSON.stringify( payload ) ], { type: 'application/json' } ) );
		} catch ( e ) {}
	}
} )();
