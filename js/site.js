/* Small enhancements only: the phone menu and the gallery's large view.
   Navigation between pages uses normal links and needs no JavaScript. */
( function () {
	"use strict";

	/* ---------- phone menu ---------- */
	var menuBtn = document.getElementById( "menu-btn" );
	var siteNav = document.getElementById( "site-nav" );
	function setMenu( open ) {
		siteNav.setAttribute( "data-open", String( open ) );
		menuBtn.setAttribute( "aria-expanded", String( open ) );
	}
	if ( menuBtn && siteNav ) {
		menuBtn.addEventListener( "click", function () {
			setMenu( menuBtn.getAttribute( "aria-expanded" ) !== "true" );
		} );
		document.addEventListener( "keydown", function ( e ) {
			if ( e.key === "Escape" && menuBtn.getAttribute( "aria-expanded" ) === "true" ) {
				setMenu( false );
				menuBtn.focus();
			}
		} );
	}

	/* ---------- gallery large view (archive-artwork.php only) ---------- */
	var lb = document.getElementById( "lightbox" );
	var pieces = document.querySelectorAll( "[data-work]" );
	if ( !lb || pieces.length === 0 ) {
		return;
	}

	var media = document.getElementById( "lb-media" );
	var title = document.getElementById( "lb-title" );
	var rok = document.getElementById( "lb-rok" );
	var technikaRow = document.getElementById( "lb-technika-row" );
	var technika = document.getElementById( "lb-technika" );
	var wymiaryRow = document.getElementById( "lb-wymiary-row" );
	var wymiary = document.getElementById( "lb-wymiary" );
	var index = 0;

	/* a fact row with no value is hidden rather than shown as "Do uzupełnienia" */
	function fillFact( row, cell, value ) {
		if ( !row || !cell ) {
			return;
		}
		row.hidden = !value;
		cell.textContent = value || "";
	}
	function fill() {
		var piece = pieces[ index ];
		var frame = piece.querySelector( ".frame" );
		media.innerHTML = frame ? frame.innerHTML : "";
		title.textContent = piece.getAttribute( "data-title" ) || "";
		if ( rok ) {
			rok.textContent = piece.getAttribute( "data-rok" ) || "Do uzupełnienia";
		}
		fillFact( technikaRow, technika, piece.getAttribute( "data-technika" ) );
		fillFact( wymiaryRow, wymiary, piece.getAttribute( "data-wymiary" ) );
		var single = pieces.length < 2;
		document.getElementById( "lb-prev" ).disabled = single;
		document.getElementById( "lb-next" ).disabled = single;
	}
	function open( i ) {
		index = i;
		fill();
		if ( typeof lb.showModal === "function" ) {
			lb.showModal();
		} else {
			lb.setAttribute( "open", "" );
		}
		document.getElementById( "lb-close" ).focus();
	}
	function close() {
		if ( typeof lb.close === "function" ) {
			lb.close();
		} else {
			lb.removeAttribute( "open" );
		}
	}
	function step( d ) {
		index = ( index + d + pieces.length ) % pieces.length;
		fill();
	}

	/* A piece with a real photo is a plain <a href> to its full-size file (see archive-artwork.php).
	   On a phone-sized screen that link is left alone so it opens the browser's own image view,
	   where visitors can pinch-zoom the actual file — the dialog only replaces it on wider screens.
	   A placeholder piece (<button>, no photo yet) always opens the dialog: there's no file to zoom. */
	function isMobile() {
		return window.matchMedia( "(max-width: 767px)" ).matches;
	}
	Array.prototype.forEach.call( pieces, function ( piece, i ) {
		piece.addEventListener( "click", function ( e ) {
			if ( piece.tagName === "A" && isMobile() ) {
				return;
			}
			e.preventDefault();
			open( i );
		} );
	} );
	/* on close, focus returns to the work that is shown last */
	lb.addEventListener( "close", function () {
		pieces[ index ].focus();
	} );
	document.getElementById( "lb-close" ).addEventListener( "click", close );
	document.getElementById( "lb-prev" ).addEventListener( "click", function () {
		step( -1 );
	} );
	document.getElementById( "lb-next" ).addEventListener( "click", function () {
		step( 1 );
	} );
	lb.addEventListener( "click", function ( e ) {
		if ( e.target === lb ) {
			close();
		}
	} );
	lb.addEventListener( "keydown", function ( e ) {
		if ( e.key === "ArrowLeft" ) {
			step( -1 );
		}
		if ( e.key === "ArrowRight" ) {
			step( 1 );
		}
	} );
} )();
