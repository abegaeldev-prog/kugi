<?php

/**
 * 
 */
class Live extends Controller
{
	
	function __construct()
	{
		parent::__construct();
	}

	function index(){
		$this->_view->render("live");
	}
}