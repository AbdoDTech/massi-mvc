<?php 

	function lang( $phrase ) {

		static $lang = array(

			'message' => 'ahla',
			'admin' => '3odew'

		);

		return $lang[$phrase];

	}