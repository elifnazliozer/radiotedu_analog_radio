<?php
/**
 * Plugin Name:       RadioTEDU Analog Radio
 * Description:       Oynatıcı çubuğuna, eski usul bir analog radyo paneli açan buton ekler (istasyon seçme, ses/ayar düğmeleri, çalan şarkı ve son çalanlar). Temaya dokunmaz; devre dışı bırakınca tamamen kalkar.
 * Version:           1.0.0
 * Requires at least: 5.0
 * Requires PHP:      7.0
 * Text Domain:       radiotedu-analog-radio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'wp_enqueue_scripts',
	function () {
		$file = plugin_dir_path( __FILE__ ) . 'radiotedu-analog-radio.js';
		if ( ! file_exists( $file ) ) {
			return;
		}
		// Load after the theme's player script when it is registered (handle of assets/js/app.js).
		$deps = wp_script_is( 'radiotedu-app', 'registered' ) ? array( 'radiotedu-app' ) : array();
		wp_enqueue_script(
			'radiotedu-analog-radio',
			plugins_url( 'radiotedu-analog-radio.js', __FILE__ ),
			$deps,
			(string) filemtime( $file ),
			true
		);
	},
	20
);
