( function () {
	'use strict';

	function initializeMobileMenu( menu ) {
		var activeToggle = null;

		function getControlledPanel( button ) {
			var panelId = button.getAttribute( 'aria-controls' );
			return panelId ? document.getElementById( panelId ) : null;
		}

		function closeBranch( button ) {
			var panel = getControlledPanel( button );
			button.setAttribute( 'aria-expanded', 'false' );

			if ( panel ) {
				panel.hidden = true;
				panel.querySelectorAll( '[data-aradz-submenu-toggle]' ).forEach( closeBranch );
			}
		}

		function closeOtherSiblings( button ) {
			var list = button.closest( 'ul' );
			if ( ! list ) {
				return;
			}

			list.querySelectorAll( ':scope > li > [data-aradz-submenu-toggle]' ).forEach( function ( sibling ) {
				if ( sibling !== button ) {
					closeBranch( sibling );
				}
			} );
		}

		function closeAll() {
			menu.querySelectorAll( ':scope > ul > li > [data-aradz-submenu-toggle]' ).forEach( closeBranch );
			activeToggle = null;
		}

		menu.addEventListener( 'click', function ( event ) {
			var button = event.target.closest( '[data-aradz-submenu-toggle]' );
			if ( button && menu.contains( button ) ) {
				event.preventDefault();
				var panel = getControlledPanel( button );
				if ( ! panel ) {
					return;
				}

				var shouldOpen = 'true' !== button.getAttribute( 'aria-expanded' );
				closeOtherSiblings( button );
				if ( shouldOpen ) {
					button.setAttribute( 'aria-expanded', 'true' );
					panel.hidden = false;
				} else {
					closeBranch( button );
				}
				activeToggle = shouldOpen ? button : null;
				return;
			}

			if ( event.target.closest( 'a' ) ) {
				closeAll();
			}
		} );

		document.addEventListener( 'pointerdown', function ( event ) {
			if ( ! menu.contains( event.target ) ) {
				closeAll();
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && activeToggle ) {
				var rootItem = activeToggle.closest( 'li' );
				while ( rootItem && ! rootItem.parentElement.classList.contains( 'aradz-mobile-bottom-menu__items' ) ) {
					rootItem = rootItem.parentElement.closest( 'li' );
				}
				var focusTarget = rootItem ? rootItem.querySelector( ':scope > [data-aradz-submenu-toggle]' ) : activeToggle;
				closeAll();
				if ( focusTarget ) {
					focusTarget.focus();
				}
			}
		} );
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		document.querySelectorAll( '[data-aradz-mobile-menu]' ).forEach( initializeMobileMenu );
	} );
} )();
