<?php
require __DIR__ . '/bootstrap.php';

$json = json_decode( file_get_contents( TN_THEME . '/theme.json' ), true );
T::check( 'theme.json is valid JSON, version 3', is_array( $json ) && 3 === $json['version'] );

preg_match_all( '/--tn-([a-z0-9-]+):\s*([^;]+);/', file_get_contents( TN_THEME . '/assets/css/tokens.css' ), $m );
$tokens = array_combine( $m[1], $m[2] );

$s        = $json['settings'];
$expected = array(
	'content-size' => $s['layout']['contentSize'],
	'wide-size'    => $s['layout']['wideSize'],
);
$names = array( 'ink' => 'text', 'mist' => 'background' ); // Palette slug => name in tokens.css.
foreach ( $s['color']['palette'] as $c ) {
	$expected[ $names[ $c['slug'] ] ?? $c['slug'] ] = $c['color'];
}
$slugs = array_column( $s['color']['palette'], 'slug' );
T::check( 'no palette slug is text, background, link or border', $slugs && ! array_intersect( $slugs, array( 'text', 'background', 'link', 'border' ) ) );
foreach ( $s['typography']['fontFamilies'] as $f ) {
	$expected[ 'font-' . $f['slug'] ] = $f['fontFamily'];
}
foreach ( $s['typography']['fontSizes'] as $f ) {
	$expected[ 'size-' . $f['slug'] ] = $f['size'];
}
foreach ( $s['spacing']['spacingSizes'] as $f ) {
	$expected[ 'space-' . $f['slug'] ] = $f['size'];
}
ksort( $expected );
ksort( $tokens );
T::check( 'theme.json and tokens.css have the same ' . count( $expected ) . ' values', $expected === $tokens );

$brief = array( 'navy' => '#132241', 'turquoise' => '#06d5d9', 'teal' => '#0b6f7c', 'yellow' => '#ffd166', 'text' => '#20364f', 'muted' => '#52677d', 'line' => '#d5e4eb', 'background' => '#eef6fb', 'white' => '#ffffff' );
T::check( 'the colours are those of the brief', $brief === array_intersect_key( array_merge( $brief, $tokens ), $brief ) );

// Colours and fonts only in theme.json and tokens.css.
$bad   = array();
$files = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( TN_THEME, FilesystemIterator::SKIP_DOTS ) );
foreach ( $files as $file ) {
	$path = str_replace( '\\', '/', substr( $file->getPathname(), strlen( TN_THEME ) ) );
	if ( preg_match( '#^/(\.git|briefs|tests)/|/tokens\.css$#', $path ) || ! preg_match( '/\.(css|php|js)$/', $path ) ) {
		continue;
	}
	$text = file_get_contents( $file->getPathname() );
	if ( preg_match( '/#[0-9a-f]{3,8}\b(?![\w-])|\brgba?\(|\bhsla?\(|font-family:(?!\s*(?:var|inherit))/i', $text ) ) {
		$bad[] = $path;
	}
	if ( preg_match( '/fonts\.(googleapis|gstatic)/', $text ) ) {
		$bad[] = $path;
	}
	if ( '.css' === substr( $path, -4 ) && preg_match_all( '/var\(\s*--tn-([a-z0-9-]+)/', $text, $used ) ) {
		preg_match_all( '/--tn-([a-z0-9-]+):/', $text, $local );
		$bad = array_merge( $bad, array_diff( $used[1], array_keys( $tokens ), $local[1] ) );
	}
}
T::check( 'no other file has a colour or font, and every variable exists ' . implode( ' ', $bad ), ! $bad );

function luminance( $hex ) {
	$sum = 0;
	foreach ( array( 0.2126, 0.7152, 0.0722 ) as $i => $weight ) {
		$v    = hexdec( substr( $hex, 1 + 2 * $i, 2 ) ) / 255;
		$sum += $weight * ( $v <= 0.04045 ? $v / 12.92 : pow( ( $v + 0.055 ) / 1.055, 2.4 ) );
	}
	return $sum;
}
$pairs = array( 'white navy', 'white teal', 'navy white', 'navy turquoise', 'navy background', 'text background', 'text white', 'muted background', 'teal white', 'teal background', 'light navy', 'turquoise navy', 'yellow navy', 'navy yellow', 'navy yellow-hover', 'navy turquoise-hover' );
foreach ( $pairs as $pair ) {
	list( $fg, $bg ) = explode( ' ', $pair );
	$a     = luminance( $tokens[ $fg ] );
	$b     = luminance( $tokens[ $bg ] );
	$ratio = ( max( $a, $b ) + 0.05 ) / ( min( $a, $b ) + 0.05 );
	T::check( sprintf( 'contrast %s on %s: %.1f (at least 4.5)', $fg, $bg, $ratio ), $ratio >= 4.5 );
}

/* Selectors: only our own classes, so that plugin pages never change. */
$bad = array();
foreach ( glob( TN_THEME . '/assets/css/*.css' ) as $file ) {
	$name = basename( $file );
	if ( 'tokens.css' === $name ) {
		continue;
	}
	$css = preg_replace( array( '#/\*.*?\*/#s', '/@media[^{]+\{/' ), '', file_get_contents( $file ) );
	preg_match_all( '/([^{}]+)\{[^{}]*\}/', $css, $rules );
	foreach ( $rules[1] as $list ) {
		// Commas inside brackets do not separate selectors.
		foreach ( preg_split( '/(\((?:[^()]|(?1))*\))(*SKIP)(*F)|,/', $list ) as $selector ) {
			$selector = trim( $selector );
			$own      = 'sections.css' === $name ? '/^(\.editor-styles-wrapper )?\.tn-/' : '/\.tn-|\.site-(header|footer)/';
			$allowed  = array(
				'base.css'  => '/^body(:not\(\.tq-chapter-lesson\):not\(\.tq-ws\))?$/',
				'tutor.css' => '/^body(:not\(\.logged-in\)( \.tutor-wrap .+)?|\.(single|post-type-archive)-courses \.tutor-.+)$/',
			);
			if ( ! preg_match( $own, $selector ) && ! ( isset( $allowed[ $name ] ) && preg_match( $allowed[ $name ], $selector ) ) ) {
				$bad[] = "$name: $selector";
			}
		}
	}
}
T::check( 'CSS selectors use only our classes ' . implode( ' | ', $bad ), ! $bad );

preg_match( '/^Version:\s*(\S+)/m', file_get_contents( TN_THEME . '/style.css' ), $v );
preg_match( "/define\( 'TNT_VERSION', '([^']+)'/", file_get_contents( TN_THEME . '/functions.php' ), $c );
T::check( 'style.css Version equals TNT_VERSION', $v[1] === $c[1] );
T::done();
