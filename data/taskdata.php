<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

include_once("../lib/database.php");
include_once("../lib/session.php");

$db = new Database();



if(isset($_POST['event'])){
    $event = $_POST['event'];
}

if(isset($_POST['id'])){
    $id = $_POST['id'];
}

if(isset($_POST['task'])){
    $task = $_POST['task'];
}

if(isset($_POST['status'])){
    $status = $_POST['status'];
}

if(isset($_POST['done'])){
    $done = $_POST['done'];
}

if(isset($_POST['keyword'])){
    $keyword = $_POST['keyword'];
}





if($event == 'save'){
    $sql= 'insert into newtask_tbl(task,done,startedDate,latestDate) values(:task,:done,now(),now())';
    $param = array(':task' => $task,':done' => $done);
    $val = $db->runQuery($sql,$param);

    if(!empty($val)){
        echo json_encode('success');    
    }else{
        echo json_encode('no record found');
    }   
    
}

if($event == 'update'){
    $sql= 'update newtask_tbl set done=:done where id =:id';
    $param = array(':done' => $done,':id' => $id);
    $val = $db->runQuery($sql,$param);

    if(!empty($val)){
        echo json_encode('success');    
    }else{
        echo json_encode('no record found');
    }   
    
}

if($event == 'delete'){
    $sql= 'delete from newtask_tbl where id =:id';
    $param = array(':id' => $id);
    $val = $db->runQuery($sql,$param);

    if(!empty($val)){
        echo json_encode('success');    
    }else{
        echo json_encode('no record found');
    }   
    
}

if($event == 'readTask'){
   // $sql = "select task,status from task_tbl  where task like :keyword limit 5;";
    $sql = "select id,task,done from newTask_tbl where task like :keyword;";
    $param = array(':keyword' => $keyword);
    $val = $db->getData($sql,$param);
    
    if(!empty($val)){
        echo json_encode($val);
    }else{
        echo json_encode('no record found');    
    }   

    
}