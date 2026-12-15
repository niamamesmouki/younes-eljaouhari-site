/* Thème : navigation mobile, en-tête, animations discrètes, copie de lien. */
( function () {
	'use strict';
	var header = document.querySelector( '[data-yej-header]' );
	var burger = document.querySelector( '[data-yej-burger]' );
	var menu = document.querySelector( '[data-yej-menu]' );

	if ( burger && menu ) {
		var close = function () {
			burger.setAttribute( 'aria-expanded', 'false' );
			document.documentElement.classList.remove( 'yej-menu-open' );
		};
		burger.addEventListener( 'click', function () {
			var open = burger.getAttribute( 'aria-expanded' ) !== 'true';
			burger.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			document.documentElement.classList.toggle( 'yej-menu-open', open );
			if ( open ) {
				var first = menu.querySelector( 'a' );
				if ( first ) { first.focus(); }
			}
		} );
		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' && burger.getAttribute( 'aria-expanded' ) === 'true' ) {
				close();
				burger.focus();
			}
		} );
		window.matchMedia( '(min-width: 1080px)' ).addEventListener( 'change', close );
	}

	if ( header ) {
		var onScroll = function () {
			header.classList.toggle( 'is-scrolled', window.scrollY > 12 );
		};
		onScroll();
		window.addEventListener( 'scroll', onScroll, { passive: true } );
	}

	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var items = document.querySelectorAll( '.yej-reveal, .yej-composed-content > .wp-block-group > *' );
	if ( 'IntersectionObserver' in window && ! reduce ) {
		document.documentElement.classList.add( 'yej-anim' );
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( en ) {
				if ( en.isIntersecting ) {
					en.target.classList.add( 'is-visible' );
					io.unobserve( en.target );
				}
			} );
		}, { rootMargin: '0px 0px -8% 0px' } );
		items.forEach( function ( el ) { io.observe( el ); } );
	}

	document.addEventListener( 'click', function ( e ) {
		var b = e.target.closest( '.yej-share__copy' );
		if ( ! b || ! navigator.clipboard ) { return; }
		navigator.clipboard.writeText( b.dataset.copy ).then( function () {
			var t = b.textContent;
			b.textContent = b.dataset.done;
			setTimeout( function () { b.textContent = t; }, 2000 );
		} );
	} );
} )();
