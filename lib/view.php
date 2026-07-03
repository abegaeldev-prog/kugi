<?php

/**
 * 
 */
class View
{
	
	function __construct()
	{
		
	}

	function render($fileController){
		if(($fileController!="display") && ($fileController!="live") && ($fileController!="guide")){
			include_once("view/header.php");
		}	
		
		include_once("view/".$fileController."/index.php");

		if(($fileController!="display") && ($fileController!="live") && ($fileController!="guide")){
			include_once("view/footer.php");
		}
		
	}
}