<?php
/**
 * Tests for link identity (RPW_DB::hash). Run: php tests/test-url-hash.php
 *
 * @package RivalPriceWatch
 */

define( 'RPW_TESTING', true );
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' ); // Only so the class file loads; no WordPress function is called here.
}
require __DIR__ . '/../includes/class-rpw-db.php';

$failures = 0;
$count    = 0;

/**
 * Assert a condition.
 *
 * @param bool   $ok   Condition.
 * @param string $name Test name.
 */
function rpw_ok( $ok, $name ) {
	global $failures, $count;
	++$count;
	if ( $ok ) {
		echo "ok   {$name}\n";
		return;
	}
	++$failures;
	echo "FAIL {$name}\n";
}

$h = array( 'RPW_DB', 'hash' );

rpw_ok( $h( 'https://shop.example/p/AbC' ) !== $h( 'https://shop.example/p/abc' ), 'paths that differ only by case are different links' );
rpw_ok( $h( 'https://shop.example/p?id=XyZ' ) !== $h( 'https://shop.example/p?id=xyz' ), 'query values that differ only by case are different links' );
rpw_ok( $h( 'HTTPS://Shop.Example/p/AbC' ) === $h( 'https://shop.example/p/AbC' ), 'scheme and host are not case-sensitive' );
rpw_ok( $h( '  https://shop.example/p/1  ' ) === $h( 'https://shop.example/p/1' ), 'spaces around the link are ignored' );
rpw_ok( $h( 'https://SHOP.example' ) === $h( 'https://shop.example' ), 'host only' );
rpw_ok( $h( 'https://shop.example/a#Top' ) !== $h( 'https://shop.example/a#top' ), 'fragment case is kept' );
rpw_ok( RPW_DB::legacy_hash( 'https://shop.example/p/AbC' ) === md5( 'https://shop.example/p/abc' ), 'old hash is still available for upgrading' );
rpw_ok( 32 === strlen( $h( 'not a url' ) ), 'anything gives a hash' );

// Port, path slash, query and fragment shapes (issue #5). A default port is dropped
// since database version 4 (issue #14); upgrade_to_4() re-keys stored history.
rpw_ok( $h( 'https://shop.example:443/p' ) === $h( 'https://shop.example/p' ), 'an explicit default port (:443 on https) is the same link (#14)' );
rpw_ok( $h( 'http://shop.example:80/p' ) === $h( 'http://shop.example/p' ), 'an explicit default port (:80 on http) is the same link' );
rpw_ok( $h( 'HTTPS://Shop.Example:443/p' ) === $h( 'https://shop.example/p' ), 'default port dropped after lowering the scheme' );
rpw_ok( $h( 'http://shop.example:443/p' ) !== $h( 'http://shop.example/p' ), ':443 on http is not a default port' );
rpw_ok( $h( 'https://shop.example:80/p' ) !== $h( 'https://shop.example/p' ), ':80 on https is not a default port' );
rpw_ok( $h( 'https://shop.example:4430/p' ) !== $h( 'https://shop.example:443/p' ), 'a port that only starts with 443 is kept' );
rpw_ok( $h( 'https://[2001:db8::1]:443/p' ) === $h( 'https://[2001:db8::1]/p' ), 'default port dropped after an IPv6 host' );
rpw_ok( $h( 'https://shop.example/p:443' ) !== $h( 'https://shop.example/p' ), ':443 in the path is not a port' );
rpw_ok( RPW_DB::v3_hash( 'https://shop.example:443/p' ) === md5( 'https://shop.example:443/p' ), 'version 3 hash is still available for upgrading' );
rpw_ok( $h( 'https://shop.example/p/1' ) !== $h( 'https://shop.example/p/1/' ), 'a trailing slash is part of the link' );
rpw_ok( $h( 'HTTPS://Shop.Example:8080/p' ) === $h( 'https://shop.example:8080/p' ), 'scheme and host are lowered, but the port is kept' );
rpw_ok( $h( 'https://shop.example/p?a=1#top' ) !== $h( 'https://shop.example/p?a=2#top' ), 'query and fragment together still separate links' );
rpw_ok( $h( 'shop.example/p/AbC' ) !== $h( 'https://shop.example/p/AbC' ), 'a link without a scheme is hashed as written' );

echo "\n{$count} checks, {$failures} failed\n";
exit( $failures ? 1 : 0 );
