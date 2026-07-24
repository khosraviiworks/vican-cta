/**
 * Vican CTA — Frontend behaviour.
 *
 * The menu's visibility is fully controlled by CSS (hidden by default,
 * no layout footprint). This script only toggles the `active` class
 * and keeps ARIA state / keyboard & outside-click handling in sync.
 */
( function () {
	'use strict';

	function initVicanCta() {
		var container = document.querySelector( '.vican-fab-container' );

		if ( ! container ) {
			return;
		}

		var button = container.querySelector( '.vican-fab-button' );
		var menu = container.querySelector( '.vican-fab-menu' );
		var backdrop = container.querySelector( '.vican-fab-backdrop' );

		if ( ! button || ! menu ) {
			return;
		}

		function isOpen() {
			return menu.classList.contains( 'active' );
		}

		function openMenu() {
			menu.classList.add( 'active' );
			menu.setAttribute( 'aria-hidden', 'false' );
			button.setAttribute( 'aria-expanded', 'true' );

			if ( backdrop ) {
				backdrop.classList.add( 'active' );
			}

			document.addEventListener( 'keydown', onKeydown );
			document.addEventListener( 'click', onDocumentClick, true );
		}

		function closeMenu() {
			menu.classList.remove( 'active' );
			menu.setAttribute( 'aria-hidden', 'true' );
			button.setAttribute( 'aria-expanded', 'false' );

			if ( backdrop ) {
				backdrop.classList.remove( 'active' );
			}

			document.removeEventListener( 'keydown', onKeydown );
			document.removeEventListener( 'click', onDocumentClick, true );
		}

		function toggleMenu() {
			if ( isOpen() ) {
				closeMenu();
			} else {
				openMenu();
			}
		}

		function onKeydown( event ) {
			if ( event.key === 'Escape' || event.key === 'Esc' ) {
				closeMenu();
				button.focus();
			}
		}

		function onDocumentClick( event ) {
			if ( ! container.contains( event.target ) ) {
				closeMenu();
			}
		}

		button.setAttribute( 'aria-expanded', 'false' );
		menu.setAttribute( 'aria-hidden', 'true' );

		button.addEventListener( 'click', function ( event ) {
			event.preventDefault();
			toggleMenu();
		} );

		if ( backdrop ) {
			backdrop.addEventListener( 'click', closeMenu );
		}
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initVicanCta );
	} else {
		initVicanCta();
	}
} )();
