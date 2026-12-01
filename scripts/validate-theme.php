<?php
/**
 * Lightweight release checks that do not require a complete WordPress install.
 *
 * Run with: php scripts/validate-theme.php
 */

$root   = dirname( __DIR__ );
$errors = array();

function kreativ_validation_error( &$errors, $message ) {
	$errors[] = $message;
}

$style_path = $root . '/style.css';
$style      = file_get_contents( $style_path );
$version    = '';

if ( false === $style ) {
	kreativ_validation_error( $errors, 'Unable to read style.css.' );
} else {
	foreach ( array( 'Theme Name', 'Version', 'Text Domain' ) as $header ) {
		if ( ! preg_match( '/^' . preg_quote( $header, '/' ) . ':\s*.+$/mi', $style ) ) {
			kreativ_validation_error( $errors, 'Missing required style.css header: ' . $header . '.' );
		}
	}

	if ( preg_match( '/^Version:\s*(.+)$/mi', $style, $matches ) ) {
		$version = trim( $matches[1] );
	}
}

$readme = (string) file_get_contents( $root . '/readme.txt' );

if ( ! preg_match( '/^Stable tag:\s*(.+)$/mi', $readme, $matches ) ) {
	kreativ_validation_error( $errors, 'readme.txt is missing a stable tag.' );
} elseif ( $version && $version !== trim( $matches[1] ) ) {
	kreativ_validation_error( $errors, 'style.css version and readme.txt stable tag must match.' );
}

$pot = (string) file_get_contents( $root . '/languages/kreativ-core.pot' );

if ( $version && false === strpos( $pot, 'Project-Id-Version: Kreativ Core ' . $version ) ) {
	kreativ_validation_error( $errors, 'Translation template version must match style.css.' );
}

$theme_json_path = $root . '/theme.json';
$theme_json      = json_decode( (string) file_get_contents( $theme_json_path ), true );

if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $theme_json ) ) {
	kreativ_validation_error( $errors, 'theme.json is not valid JSON.' );
} elseif ( 2 !== (int) ( $theme_json['version'] ?? 0 ) ) {
	kreativ_validation_error( $errors, 'theme.json must use version 2 for WordPress 6.4 compatibility.' );
}

$required_files = array(
	'functions.php',
	'header.php',
	'footer.php',
	'inc/patterns.php',
	'css/kreativ-woocommerce.css',
	'languages/kreativ-core-ro_RO.po',
	'languages/kreativ-core-ro_RO.mo',
);

foreach ( $required_files as $required_file ) {
	if ( ! is_readable( $root . '/' . $required_file ) ) {
		kreativ_validation_error( $errors, 'Missing required release file: ' . $required_file . '.' );
	}
}

$pattern_source = (string) file_get_contents( $root . '/inc/patterns.php' );

if ( substr_count( $pattern_source, 'register_block_pattern(' ) < 10 ) {
	kreativ_validation_error( $errors, 'The pattern library must contain at least ten registered patterns.' );
}

$romanian_catalogue = (string) file_get_contents( $root . '/languages/kreativ-core-ro_RO.po' );

if ( false === strpos( $romanian_catalogue, '"Language: ro\\n"' ) ) {
	kreativ_validation_error( $errors, 'The Romanian translation catalogue must declare the ro language.' );
}

if ( ! empty( $errors ) ) {
	fwrite( STDERR, "Theme validation failed:\n- " . implode( "\n- ", $errors ) . "\n" );
	exit( 1 );
}

echo "Theme validation passed.\n";
