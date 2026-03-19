<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPP_Plugin {

	public function run() {
		$this->load_admin();
		$this->load_frontend();
		$this->load_blocks();
	}

	private function load_admin() {
		if ( is_admin() ) {
			$admin = new WPP_Admin();
			$admin->init();
		}
	}

	private function load_frontend() {
		$frontend = new WPP_Frontend();
		$frontend->init();
	}
	
	private function load_blocks() {
		$blocks = new WPP_Blocks();
		$blocks->init();
	}
}