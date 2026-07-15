<?php

include_once("../lib/database.php");
include_once("../lib/session.php");


$db = new Database();

if(isset($_POST['action'])){
	$action = $_POST['action'];
}

if(isset($_POST['username'])){
	$username = $_POST['username'];
}

if(isset($_POST['password'])){
	$password = $_POST['password'];
}




if($action == "register"){
		$sql = "select user_id from user_tbl where username=:username";
		$param = array(':username' => $username);
		$val = $db->getValue($sql,$param);
		if(empty($val)){
			$sql = "insert into user_tbl(username,password) values(:username,:password)";
			$param = array(':username' => $username, ':password' => $password);
			$val =$db->runQuery($sql,$param);
			if (!empty($val)) {
				Session::init();
				Session::set('logIn',true);
				Session::set('user',$username);
				$userID = $db->getLastInsertID();
				Session::set('user_id',$userID);
				echo "success";
			}else{
				echo "invalid";
			}
			
		}
		/*
		if($id === "invalid")
		{
			echo "invalid";
			
		}else{
			echo "valid";
			
				

		}
		*/

	}
