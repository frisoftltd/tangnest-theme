/* Phone menu and desktop submenus. */
( function () {
	'use strict';

	var header = document.querySelector( '.site-header' );
	if ( ! header ) {
		return;
	}

	var toggle = header.querySelector( '.tn-menu-toggle' );
	var panel = header.querySelector( '.tn-panel' );
	var parents = Array.prototype.slice.call( header.querySelectorAll( '.tn-menu .menu-item-has-children' ) );

	function setMenu( open ) {
		panel.classList.toggle( 'is-open', open );
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	}

	function setSubmenu( item, open ) {
		item.classList.toggle( 'is-open', open );
		item.querySelector( '.tn-submenu-toggle' ).setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	}

	if ( toggle && panel ) {
		toggle.addEventListener( 'click', function () {
			setMenu( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
		} );

		// A link to a part of the same page does not load a new page, so close the menu here.
		panel.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( 'a' ) ) {
				setMenu( false );
			}
		} );

		// The panel is always visible on wide screens: forget the phone state there.
		window.matchMedia( '(min-width: 1024px)' ).addEventListener( 'change', function () {
			setMenu( false );
			parents.forEach( function ( item ) {
				setSubmenu( item, false );
			} );
		} );
	}

	parents.forEach( function ( item, index ) {
		var link = item.querySelector( 'a' );
		var submenu = item.querySelector( '.sub-menu' );
		var button = document.createElement( 'button' );
		var text = window.tnNavigation && window.tnNavigation.submenu ? window.tnNavigation.submenu : '%s';

		submenu.id = submenu.id || 'tn-submenu-' + index;
		button.type = 'button';
		button.className = 'tn-submenu-toggle';
		button.setAttribute( 'aria-expanded', 'false' );
		button.setAttribute( 'aria-controls', submenu.id );
		button.setAttribute( 'aria-label', text.replace( '%s', function () {
			return link.textContent.trim();
		} ) );
		item.insertBefore( button, submenu );

		button.addEventListener( 'click', function () {
			setSubmenu( item, ! item.classList.contains( 'is-open' ) );
		} );
		item.addEventListener( 'focusout', function ( event ) {
			if ( ! item.contains( event.relatedTarget ) ) {
				setSubmenu( item, false );
			}
		} );
		item.addEventListener( 'mouseleave', function () {
			item.classList.remove( 'is-dismissed' );
		} );
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( event.key !== 'Escape' ) {
			return;
		}
		parents.forEach( function ( item ) {
			if ( item.classList.contains( 'is-open' ) ) {
				if ( item.querySelector( '.sub-menu' ).contains( document.activeElement ) ) {
					item.querySelector( '.tn-submenu-toggle' ).focus();
				}
				setSubmenu( item, false );
			}
			if ( item.matches( ':hover' ) ) {
				item.classList.add( 'is-dismissed' );
			}
		} );
		if ( toggle && panel && panel.classList.contains( 'is-open' ) ) {
			setMenu( false );
			toggle.focus();
		}
	} );
}() );
