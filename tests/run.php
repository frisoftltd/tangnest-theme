<?php
/**
 * Runs every test file, all at the same time: php tests/run.php
 *
 * @package Tangnest\Theme
 */

$jobs = array();
foreach ( glob( __DIR__ . '/*Test.php' ) as $file ) {
	$log                      = tempnam( sys_get_temp_dir(), 'tnt' );
	$out                      = array( 1 => array( 'file', $log, 'a' ), 2 => array( 'file', $log, 'a' ) );
	$jobs[ basename( $file ) ] = array( proc_open( array( PHP_BINARY, '-d', 'log_errors=0', $file ), $out, $pipes ), $log );
}

$failed = 0;
foreach ( $jobs as $name => $job ) {
	$code    = proc_close( $job[0] );
	$failed += 0 === $code ? 0 : 1;
	echo '== ' . $name . ( 0 === $code ? '' : ' FAILED' ) . "\n" . file_get_contents( $job[1] ) . "\n";
	unlink( $job[1] );
}
echo $failed ? "$failed test file(s) FAILED\n" : "All test files passed\n";
exit( $failed ? 1 : 0 );
