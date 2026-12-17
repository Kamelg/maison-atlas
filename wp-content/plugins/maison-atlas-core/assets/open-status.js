/**
 * Affiche « Ouvert maintenant / Fermé » selon l'heure de Bruxelles.
 * Calculé dans le navigateur pour rester juste même si la page est en cache.
 */
( function () {
	var nodes = document.querySelectorAll( '[data-ma-hours]' );
	if ( ! nodes.length || ! window.Intl ) {
		return;
	}
	var days = [ 'dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi' ];
	function parts( tz ) {
		var f = new Intl.DateTimeFormat( 'en-CA', {
			timeZone: tz, year: 'numeric', month: '2-digit', day: '2-digit',
			hour: '2-digit', minute: '2-digit', hourCycle: 'h23', weekday: 'short',
		} ).formatToParts( new Date() );
		var o = {};
		f.forEach( function ( p ) { o[ p.type ] = p.value; } );
		var wd = { Sun: 0, Mon: 1, Tue: 2, Wed: 3, Thu: 4, Fri: 5, Sat: 6 }[ o.weekday ];
		return { date: o.year + '-' + o.month + '-' + o.day, time: o.hour + ':' + o.minute, wd: wd };
	}
	function fmt( hhmm ) {
		var p = hhmm.split( ':' );
		return parseInt( p[ 0 ], 10 ) + ' h' + ( p[ 1 ] === '00' ? '' : ' ' + p[ 1 ] );
	}
	nodes.forEach( function ( node ) {
		var data;
		try {
			data = JSON.parse( node.getAttribute( 'data-ma-hours' ) );
		} catch ( e ) {
			return;
		}
		var now = parts( data.tz || 'Europe/Brussels' );
		var iso = now.wd === 0 ? 7 : now.wd;
		var today = data.closures.indexOf( now.date ) === -1 ? data.hours[ iso ] : null;
		var text;
		var open = false;
		if ( today && now.time >= today[ 0 ] && now.time < today[ 1 ] ) {
			open = true;
			text = 'Ouvert maintenant, jusqu’à ' + fmt( today[ 1 ] );
		} else if ( today && now.time < today[ 0 ] ) {
			text = 'Fermé pour le moment, ouverture à ' + fmt( today[ 0 ] );
		} else {
			for ( var i = 1; i <= 7; i++ ) {
				var d = ( ( iso - 1 + i ) % 7 ) + 1;
				if ( data.hours[ d ] ) {
					text = 'Fermé, réouverture ' + ( i === 1 ? 'demain' : days[ d % 7 ] ) + ' à ' + fmt( data.hours[ d ][ 0 ] );
					break;
				}
			}
		}
		node.classList.add( open ? 'is-open' : 'is-closed' );
		node.querySelector( '.ma-open-status__text' ).textContent = text || 'Fermé';
	} );
} )();
