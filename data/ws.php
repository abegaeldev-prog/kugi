<?php
include_once("../lib/session.php");
include_once("../lib/database.php");


$db = new Database();

$event = '';
$username = '';
$password = '';

if(isset($_POST['event'])){
	$event = $_POST['event']; 
}

if($event == "login"){
	echo "php data";
}