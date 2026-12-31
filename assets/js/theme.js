/**
 * AF Echo Bay theme behaviour.
 *
 * Progressive enhancement for the header/navigation, scroll-reveal, the
 * services scope index and the contact form. No external dependencies.
 */
( function () {
	'use strict';

	var theme = {
		version: '1.0.0',
	};

	document.addEventListener( 'DOMContentLoaded', function () {
		initHeader();
		initReveal();
		initBackToTop();
		initServicesIndex();
		initServicesSearch();
		initContactPrefill();
		initContactForm();
	} );

	/* -----------------------------------------------------------------
	   Header — scrolled state, progress bar, mobile nav
	   ----------------------------------------------------------------- */
	function initHeader() {
		var header = document.querySelector( '.site-header' );
		if ( ! header ) {
			return;
		}

		var toggle = header.querySelector( '.nav-toggle' );
		var progress = header.querySelector( '.scroll-progress' );
		var label = toggle ? toggle.querySelector( '.nav-toggle__label' ) : null;
		var body = document.body;

		var scrolled = false;
		var frame = 0;

		function update() {
			frame = 0;
			var scrolledNow = window.scrollY > 24;
			if ( scrolledNow !== scrolled ) {
				scrolled = scrolledNow;
				header.classList.toggle( 'is-scrolled', scrolled );
			}

			var max = document.documentElement.scrollHeight - window.innerHeight;
			var pct = max > 0 ? Math.min( 1, Math.max( 0, window.scrollY / max ) ) : 0;
			if ( progress ) {
				progress.style.transform = 'scaleX(' + pct + ')';
			}
		}

		function onScroll() {
			if ( ! frame ) {
				frame = requestAnimationFrame( update );
			}
		}

		update();
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		window.addEventListener( 'resize', onScroll );

		// Mobile navigation
		function setOpen( open ) {
			header.classList.toggle( 'is-open', open );
			if ( toggle ) {
				toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			}
			if ( label ) {
				label.textContent = open ? 'Close' : 'Menu';
			}
			body.style.overflow = open ? 'hidden' : '';
		}

		if ( toggle ) {
			toggle.addEventListener( 'click', function () {
				setOpen( ! header.classList.contains( 'is-open' ) );
			} );
		}

		// Close on Escape
		document.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' && header.classList.contains( 'is-open' ) ) {
				setOpen( false );
			}
		} );

		// Close after navigating from the mobile menu
		var mobileLinks = header
			? header.querySelectorAll( '.mobile-nav a, .mobile-nav button' )
			: [];
		Array.prototype.forEach.call( mobileLinks, function ( link ) {
			link.addEventListener( 'click', function () {
				setOpen( false );
			} );
		} );

		theme.setOpen = setOpen;
	}

	/* -----------------------------------------------------------------
	   Reveal on scroll
	   ----------------------------------------------------------------- */
	function initReveal() {
		// The main bundle loaded — clear the inline fallback timer so it
		// does not force reveals visible if this script is working.
		if ( window.__afebRevealFallback ) {
			clearTimeout( window.__afebRevealFallback );
			window.__afebRevealFallback = null;
		}

		var reveals = document.querySelectorAll( '.reveal' );
		if ( ! reveals.length ) {
			return;
		}

		function show( node ) {
			node.classList.add( 'is-visible' );
			// Clear any stagger delay once the entrance has played, so
			// later hover transitions on the same element stay snappy.
			if ( node.style.transitionDelay ) {
				window.setTimeout( function () {
					node.style.transitionDelay = '';
				}, 1200 );
			}
		}

		if ( typeof IntersectionObserver === 'undefined' ) {
			Array.prototype.forEach.call( reveals, show );
			return;
		}

		var observer = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					show( entry.target );
					observer.unobserve( entry.target );
				}
			} );
		}, { threshold: 0.08, rootMargin: '0px 0px -5% 0px' } );

		Array.prototype.forEach.call( reveals, function ( node ) {
			// Stagger siblings (grid cards, steps) by their column position
			// so rows cascade in instead of appearing in lockstep.
			var parent = node.parentNode;
			if ( parent ) {
				var idx = Array.prototype.indexOf.call( parent.children, node );
				if ( idx > 0 ) {
					node.style.transitionDelay = Math.min( ( idx % 3 ) * 90, 180 ) + 'ms';
				}
			}
			var rect = node.getBoundingClientRect();
			var viewport = window.innerHeight || document.documentElement.clientHeight;

			// Already in (or above) the first screen — show right away.
			if ( rect.top < viewport * 0.96 || rect.bottom <= 0 ) {
				show( node );
				return;
			}

			observer.observe( node );
			// Safety net: never leave content hidden.
			window.setTimeout( function () {
				show( node );
			}, 6000 );
		} );
	}

	/* -----------------------------------------------------------------
	   Back to top
	   ----------------------------------------------------------------- */
	function initBackToTop() {
		var button = document.querySelector( '.back-to-top' );
		if ( ! button ) {
			return;
		}

		var visible = false;
		var frame = 0;

		function update() {
			frame = 0;
			var nowVisible = window.scrollY > 900;
			if ( nowVisible !== visible ) {
				visible = nowVisible;
				button.classList.toggle( 'is-hidden', ! visible );
			}
		}

		function onScroll() {
			if ( ! frame ) {
				frame = requestAnimationFrame( update );
			}
		}

		update();
		window.addEventListener( 'scroll', onScroll, { passive: true } );

		button.addEventListener( 'click', function () {
			window.scrollTo( { top: 0, behavior: 'smooth' } );
		} );
	}

	/* -----------------------------------------------------------------
	   Services scope index — highlight the active row
	   ----------------------------------------------------------------- */
	function initServicesIndex() {
		var index = document.querySelector( '.scope-bar, .scope-index' );
		if ( ! index ) {
			return;
		}

		var links = Array.prototype.slice.call( index.querySelectorAll( '.scope-bar__link, .scope-index__link' ) );
		var rows = links
			.map( function ( link ) {
				return document.getElementById( link.getAttribute( 'data-target' ) );
			} )
			.filter( function ( node ) {
				return Boolean( node );
			} );

		if ( ! rows.length ) {
			return;
		}

		var activeId = null;
		var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		function setActive( id ) {
			if ( id === activeId ) {
				return;
			}
			activeId = id;
			links.forEach( function ( link ) {
				var isCurrent = link.getAttribute( 'data-target' ) === id;
				link.classList.toggle( 'is-active', isCurrent );
				if ( isCurrent ) {
					link.setAttribute( 'aria-current', 'true' );
					// Keep the active pill visible inside the horizontally
					// scrolling scope bar.
					link.scrollIntoView( { behavior: reduceMotion ? 'auto' : 'smooth', inline: 'center', block: 'nearest' } );
				} else {
					link.removeAttribute( 'aria-current' );
				}
			} );
		}

		var frame = 0;
		function compute() {
			frame = 0;
			var line = window.innerHeight * 0.36;
			var current = rows[0].id;
			for ( var i = 0; i < rows.length; i++ ) {
				if ( rows[i].getBoundingClientRect().top <= line ) {
					current = rows[i].id;
				} else {
					break;
				}
			}
			setActive( current );
		}

		function onScroll() {
			if ( ! frame ) {
				frame = requestAnimationFrame( compute );
			}
		}

		compute();
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		window.addEventListener( 'resize', onScroll );

		// Clicking an index entry scrolls to the matching card, clearing
		// both the fixed header and the sticky scope bar.
		var headerEl = document.querySelector( '.site-header' );
		links.forEach( function ( link ) {
			link.addEventListener( 'click', function () {
				var target = document.getElementById( link.getAttribute( 'data-target' ) );
				if ( target ) {
					var offset = ( headerEl ? headerEl.offsetHeight : 84 ) + index.offsetHeight + 16;
					var top = target.getBoundingClientRect().top + window.pageYOffset - offset;
					window.scrollTo( { top: top, behavior: reduceMotion ? 'auto' : 'smooth' } );
				}
			} );
		} );
	}

	/* -----------------------------------------------------------------
	   Services search — filter the scope cards as you type
	   ----------------------------------------------------------------- */
	function initServicesSearch() {
		var input = document.getElementById( 'svc-search' );
		if ( ! input ) {
			return;
		}

		var grid = document.getElementById( 'services-grid' );
		var empty = document.getElementById( 'svc-empty' );
		var tile = document.getElementById( 'svc-cta-tile' );
		var count = document.getElementById( 'svc-search-count' );
		var fieldClear = input.parentNode ? input.parentNode.querySelector( '[data-svc-clear]' ) : null;
		var cards = grid ? Array.prototype.slice.call( grid.querySelectorAll( '.svc-card' ) ) : [];

		if ( ! cards.length ) {
			return;
		}

		var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		var timer = 0;

		function normalize( value ) {
			return String( value || '' ).toLowerCase().replace( /\s+/g, ' ' ).trim();
		}

		function apply() {
			var query = normalize( input.value );
			var visible = 0;

			cards.forEach( function ( card ) {
				var haystack = normalize( card.getAttribute( 'data-search' ) || card.textContent );
				var match = ! query || haystack.indexOf( query ) !== -1;
				card.hidden = ! match;
				if ( match ) {
					visible++;
					// Filtered-in cards should not stay hidden behind a
					// reveal that already fired while they were hidden.
					card.classList.add( 'is-visible' );
				}
			} );

			if ( tile ) {
				tile.hidden = Boolean( query );
			}
			if ( empty ) {
				empty.hidden = ! ( query && visible === 0 );
			}
			if ( fieldClear ) {
				fieldClear.hidden = ! query;
			}
			if ( count ) {
				count.textContent = query
					? ( visible === 1 ? '1 matching scope' : visible + ' matching scopes' )
					: 'Showing all ' + cards.length + ' scopes';
			}
		}

		input.addEventListener( 'input', function () {
			window.clearTimeout( timer );
			timer = window.setTimeout( apply, reduceMotion ? 0 : 120 );
		} );

		input.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' && input.value ) {
				input.value = '';
				apply();
			}
		} );

		Array.prototype.forEach.call( document.querySelectorAll( '[data-svc-clear]' ), function ( button ) {
			button.addEventListener( 'click', function () {
				input.value = '';
				apply();
				input.focus( { preventScroll: true } );
			} );
		} );

		apply();
	}

	/* -----------------------------------------------------------------
	   Contact prefill — ?service=Name deep links from service cards
	   ----------------------------------------------------------------- */
	function initContactPrefill() {
		var field = document.querySelector( '.contact-form [name="message"]' );
		if ( ! field ) {
			return;
		}

		var params;
		try {
			params = new URLSearchParams( window.location.search );
		} catch ( e ) {
			return;
		}

		var service = params.get( 'service' );
		if ( ! service ) {
			return;
		}

		// Keep the prefill to a tidy single line of plain text.
		service = service.replace( /[<>\r\n]/g, ' ' ).replace( /\s+/g, ' ' ).trim().slice( 0, 90 );
		if ( ! service || field.value ) {
			return;
		}

		field.value = "I'd like to discuss: " + service + ".\n\n";
	}

	/* -----------------------------------------------------------------
	   Contact form — validate, compose mailto, show status
	   ----------------------------------------------------------------- */
	function initContactForm() {
		var form = document.querySelector( '.contact-form' );
		if ( ! form ) {
			return;
		}

		var status = document.querySelector( '.form-status' );
		var mailtoLink = form.querySelector( '[data-mailto-link]' );
		var copyButton = form.querySelector( '[data-copy-button]' );
		var fields = {
			name: form.querySelector( '[name="name"]' ),
			email: form.querySelector( '[name="email"]' ),
			organization: form.querySelector( '[name="organization"]' ),
			role: form.querySelector( '[name="role"]' ),
			message: form.querySelector( '[name="message"]' ),
		};

		function setError( key, message ) {
			var input = fields[ key ];
			if ( ! input ) {
				return;
			}
			var field = input.closest( '.form-field' );
			var errorNode = field ? field.querySelector( '.form-error' ) : null;
			if ( field ) {
				field.classList.toggle( 'has-error', Boolean( message ) );
			}
			if ( errorNode ) {
				errorNode.textContent = message || '';
			}
			input.setAttribute( 'aria-invalid', message ? 'true' : 'false' );
			if ( message ) {
				input.setAttribute( 'aria-describedby', input.id + '-error' );
			} else {
				input.removeAttribute( 'aria-describedby' );
			}
		}

		function composeBody() {
			var lines = [
				'Name: ' + ( fields.name.value || '' ).trim(),
				'Email: ' + ( fields.email.value || '' ).trim(),
			];
			var organization = ( fields.organization.value || '' ).trim();
			if ( organization ) {
				lines.push( 'Organization: ' + organization );
			}
			if ( fields.role.value ) {
				lines.push( "I'm reaching out as: " + fields.role.value );
			}
			lines.push( '' );
			lines.push( ( fields.message.value || '' ).trim() );
			return lines.filter( function ( line ) {
				return line !== '';
			} ).join( '\n' );
		}

		function clearOnInput( key ) {
			var input = fields[ key ];
			if ( input ) {
				input.addEventListener( 'input', function () {
					setError( key, '' );
				} );
			}
		}
		Object.keys( fields ).forEach( clearOnInput );

		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();

			var errors = {};

			if ( ! ( fields.name.value || '' ).trim() ) {
				errors.name = 'Please enter your name.';
			}
			if ( ! /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test( ( fields.email.value || '' ).trim() ) ) {
				errors.email = 'Please enter a valid email address.';
			}
			if ( ! ( fields.message.value || '' ).trim() ) {
				errors.message = 'Please tell us a little about your project.';
			}

			Object.keys( errors ).forEach( function ( key ) {
				setError( key, errors[ key ] );
			} );

			var firstKey = Object.keys( errors )[ 0 ];
			if ( firstKey && fields[ firstKey ] ) {
				fields[ firstKey ].focus();
				return;
			}

			var subject = 'Project enquiry' + ( organizationTrim() ? ' — ' + organizationTrim() : '' );
			var link = 'mailto:' + themeEmail() + '?subject=' + encodeURIComponent( subject ) + '&body=' + encodeURIComponent( composeBody() );

			if ( mailtoLink ) {
				mailtoLink.setAttribute( 'href', link );
			}
			if ( status ) {
				status.hidden = false;
				status.scrollIntoView( { behavior: 'smooth', block: 'center' } );
			}

			window.setTimeout( function () {
				try {
					window.location.href = link;
				} catch ( e ) {
					/* the draft link remains available as a fallback */
				}
			}, 60 );
		} );

		function organizationTrim() {
			return fields.organization ? ( fields.organization.value || '' ).trim() : '';
		}

		function themeEmail() {
			var node = document.querySelector( '[data-theme-email]' );
			return node ? node.getAttribute( 'data-theme-email' ) : 'info@afechobay.ca';
		}

		if ( copyButton ) {
			copyButton.addEventListener( 'click', function () {
				var text = composeBody();
				if ( navigator.clipboard && navigator.clipboard.writeText ) {
					navigator.clipboard.writeText( text ).then(
						function () {
							copyButton.textContent = 'Copied';
							window.setTimeout( function () {
								copyButton.textContent = 'Copy message';
							}, 2600 );
						},
						function () {
							copyButton.textContent = 'Copy message';
						}
					);
				} else {
					copyButton.textContent = 'Copy message';
				}
			} );
		}
	}

	window.AFEBTheme = theme;
} )();
