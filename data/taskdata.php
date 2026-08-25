<?php
include_once("../lib/database.php");
include_once("../lib/session.php");

$db = new Database();

if(isset($_POST['event'])){
    $event = $_POST['event'];
}

if(isset($_POST['task'])){
    $task = $_POST['task'];
}

if(isset($_POST['status'])){
    $status = $_POST['status'];
}

if(isset($_POST['keyword'])){
    $keyword = $_POST['keyword'];
}





if($event == 'save'){
    $sql= 'insert into task_tbl(task,status) values(:task,:status)';
    $param = array(':task' => $task,':status' => $status);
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