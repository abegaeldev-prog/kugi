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
if(isset($_POST['username'])){
	$username = $_POST['username']; 
}
if(isset($_POST['password'])){
	$password = $_POST['password']; 
}

function sessionStart($user,$id){
	    Session::init();
		Session::set('logIn',true);
		Session::set('user',$user);
		Session::set('user_id',$id);
}

if($event == "login"){
	$sql = "Select id,name,pass from users where name=:username and pass=:password;";
	$param = array(':username' => $username, ':password' => $password);
	$val = $db->getValue($sql,$param);
	if(!empty($val)){
		foreach ($val as $row => $data) {
			sessionStart($data['name'],$data['id']);
			echo "passed";
		}
		
	}else{
		echo "failed";
	}
}
/*
if(isset($_POST['login'])){
	$user = $_POST['username'];
	$pass = $_POST['password'];
	$sql = "Select * from users where user=:username and pass=:password;";
	$param = array(':username' => $user, ':password' => $pass);
	$val = $db->login($sql,$param);

	if (!empty($val)) {
		
		echo $val['username'];
		
	}else{
		echo "no";
	}

}

if(isset($_POST['logout'])){
	Session::init();
	Session::destroy();
	echo "okay";
}

*/

