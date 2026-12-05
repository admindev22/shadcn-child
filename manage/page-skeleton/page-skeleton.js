( function () {
	'use strict';

	if ( document.readyState !== 'loading' ) {
		return;
	}

	const root = document.documentElement;
	const loadingClass = 'shadcn-child-is-loading';
	const fallback = window.setTimeout( hideSkeleton, 3000 );

	function hideSkeleton() {
		root.classList.remove( loadingClass );
		window.clearTimeout( fallback );
		document.removeEventListener( 'DOMContentLoaded', hideSkeleton );
		window.removeEventListener( 'keydown', hideSkeleton );
	}

	document.addEventListener( 'DOMContentLoaded', hideSkeleton );
	window.addEventListener( 'keydown', hideSkeleton );
	root.classList.add( loadingClass );
}() );
